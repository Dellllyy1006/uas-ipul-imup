<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\StorePointRedemptionRequest;
use App\Models\PointRedemption;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PointRedemptionController extends Controller
{
    /**
     * Display the point redemption form and history for the authenticated peserta.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $redemptions = $user->pointRedemptions()
            ->latest()
            ->paginate(10);

        return view('peserta.redemptions.index', compact('user', 'redemptions'));
    }

    /**
     * Store a new point redemption request and deduct the participant's balance immediately.
     */
    public function store(StorePointRedemptionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $pointsSpent = (int) $validated['points_spent'];
        $rupiahAmount = PointRedemption::calculateRupiah($pointsSpent);
        $rewardName = trim((string) ($validated['reward_name'] ?? '')) ?: 'Penukaran Rupiah';

        DB::transaction(function () use ($request, $pointsSpent, $rupiahAmount, $rewardName, $validated): void {
            /** @var User $lockedUser */
            $lockedUser = User::whereKey($request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedUser->points < $pointsSpent) {
                throw ValidationException::withMessages([
                    'points_spent' => "Saldo poin Anda ({$lockedUser->points} poin) tidak mencukupi untuk menukar {$pointsSpent} poin.",
                ]);
            }

            $lockedUser->decrement('points', $pointsSpent);

            PointRedemption::create([
                'user_id' => $lockedUser->id,
                'reward_name' => $rewardName,
                'points_spent' => $pointsSpent,
                'rupiah_amount' => $rupiahAmount,
                'status' => PointRedemption::STATUS_PENDING,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        $formattedRupiah = number_format($rupiahAmount, 0, ',', '.');

        return redirect()->route('peserta.redemptions.index')
            ->with('success', "Pengajuan penukaran {$pointsSpent} poin (Rp {$formattedRupiah}) berhasil dikirim. Saldo poin Anda langsung terpotong.");
    }
}
