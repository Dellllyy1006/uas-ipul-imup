<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminNotesRequest;
use App\Models\PointRedemption;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use InvalidArgumentException;

class PointRedemptionController extends Controller
{
    /**
     * Display the list of point redemption requests for admin management.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', 'all');
        $allowedFilters = ['all', PointRedemption::STATUS_PENDING, PointRedemption::STATUS_COMPLETED, PointRedemption::STATUS_REJECTED];
        if (! in_array($statusFilter, $allowedFilters, true)) {
            $statusFilter = 'all';
        }

        $query = PointRedemption::with(['user', 'processor'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest();

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $redemptions = $query->paginate(10)->withQueryString();
        $pendingCount = PointRedemption::where('status', PointRedemption::STATUS_PENDING)->count();

        return view('admin.redemptions.index', compact('redemptions', 'statusFilter', 'pendingCount'));
    }

    /**
     * Approve and mark a pending point redemption as completed.
     */
    public function complete(AdminNotesRequest $request, PointRedemption $redemption): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $completed = DB::transaction(function () use ($request, $redemption, $validated): PointRedemption {
                /** @var PointRedemption $lockedRedemption */
                $lockedRedemption = PointRedemption::whereKey($redemption->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedRedemption->status !== PointRedemption::STATUS_PENDING) {
                    throw new InvalidArgumentException('Pengajuan penukaran ini sudah diproses sebelumnya.');
                }

                $lockedRedemption->status = PointRedemption::STATUS_COMPLETED;
                $lockedRedemption->processed_by = $request->user()->id;
                $lockedRedemption->processed_at = now();

                if (! empty($validated['notes'])) {
                    $lockedRedemption->notes = $validated['notes'];
                }

                $lockedRedemption->save();

                return $lockedRedemption->fresh(['user', 'processor']);
            });
        } catch (InvalidArgumentException $e) {
            return redirect()->route('admin.redemptions.index')
                ->with('error', $e->getMessage());
        }

        $rupiah = number_format($completed->rupiah_amount, 0, ',', '.');

        return redirect()->route('admin.redemptions.index')
            ->with('success', "Penukaran poin #{$completed->id} ({$completed->points_spent} poin / Rp {$rupiah}) disetujui dan berstatus completed.");
    }

    /**
     * Reject a pending point redemption and automatically refund the deducted points to the participant.
     */
    public function reject(AdminNotesRequest $request, PointRedemption $redemption): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $rejected = DB::transaction(function () use ($request, $redemption, $validated): PointRedemption {
                /** @var PointRedemption $lockedRedemption */
                $lockedRedemption = PointRedemption::whereKey($redemption->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedRedemption->status !== PointRedemption::STATUS_PENDING) {
                    throw new InvalidArgumentException('Pengajuan penukaran ini sudah diproses sebelumnya.');
                }

                /** @var User $lockedUser */
                $lockedUser = User::whereKey($lockedRedemption->user_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedRedemption->status = PointRedemption::STATUS_REJECTED;
                $lockedRedemption->processed_by = $request->user()->id;
                $lockedRedemption->processed_at = now();

                if (! empty($validated['notes'])) {
                    $lockedRedemption->notes = $validated['notes'];
                }

                $lockedRedemption->save();

                // Automatically refund the points that were deducted on submission.
                $lockedUser->increment('points', $lockedRedemption->points_spent);

                return $lockedRedemption->fresh(['user', 'processor']);
            });
        } catch (InvalidArgumentException $e) {
            return redirect()->route('admin.redemptions.index')
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.redemptions.index')
            ->with('success', "Penukaran poin #{$rejected->id} ditolak. {$rejected->points_spent} poin telah dikembalikan (refund) ke saldo {$rejected->user->name}.");
    }
}
