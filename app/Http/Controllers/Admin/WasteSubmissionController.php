<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminNotesRequest;
use App\Http\Requests\Admin\ApproveWasteSubmissionRequest;
use App\Http\Requests\Admin\UpdateWasteSubmissionRequest;
use App\Models\PointRedemption;
use App\Models\User;
use App\Models\WasteSubmission;
use App\Services\PointCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class WasteSubmissionController extends Controller
{
    public function __construct(
        private readonly PointCalculatorService $pointCalculator
    ) {}

    /**
     * Display the admin dashboard with submission overview counts.
     */
    public function dashboard(): View
    {
        $pendingSubmissions = WasteSubmission::where('status', WasteSubmission::STATUS_PENDING)->count();
        $pendingRedemptions = PointRedemption::where('status', PointRedemption::STATUS_PENDING)->count();

        $stats = [
            'peserta' => User::where('role', User::ROLE_PESERTA)->count(),
            'total_kaleng_grams' => (int) WasteSubmission::where('waste_type', WasteSubmission::TYPE_KALENG)
                ->where('status', WasteSubmission::STATUS_APPROVED)
                ->sum('weight_grams'),
            'total_botol_pcs' => (int) WasteSubmission::where('waste_type', WasteSubmission::TYPE_BOTOL)
                ->where('status', WasteSubmission::STATUS_APPROVED)
                ->sum('quantity'),
            'pending' => $pendingSubmissions,
            'pending_redemptions' => $pendingRedemptions,
            'total_pending' => $pendingSubmissions + $pendingRedemptions,
            'approved' => WasteSubmission::where('status', WasteSubmission::STATUS_APPROVED)->count(),
            'rejected' => WasteSubmission::where('status', WasteSubmission::STATUS_REJECTED)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Display waste submissions for admin review and history, filtered by status.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', WasteSubmission::STATUS_PENDING);
        $allowedFilters = [
            'all',
            WasteSubmission::STATUS_PENDING,
            WasteSubmission::STATUS_APPROVED,
            WasteSubmission::STATUS_REJECTED,
        ];

        if (! in_array($statusFilter, $allowedFilters, true)) {
            $statusFilter = WasteSubmission::STATUS_PENDING;
        }

        $query = WasteSubmission::with(['user', 'verifier'])->latest();

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $submissions = $query->paginate(10)->withQueryString();

        $groupedCounts = WasteSubmission::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'pending' => (int) ($groupedCounts[WasteSubmission::STATUS_PENDING] ?? 0),
            'approved' => (int) ($groupedCounts[WasteSubmission::STATUS_APPROVED] ?? 0),
            'rejected' => (int) ($groupedCounts[WasteSubmission::STATUS_REJECTED] ?? 0),
        ];
        $statusCounts['all'] = array_sum($statusCounts);

        return view('admin.submissions.index', compact('submissions', 'statusFilter', 'statusCounts'));
    }

    /**
     * Display the detail and grading page for a specific waste submission.
     */
    public function show(WasteSubmission $submission): View
    {
        $submission->load(['user', 'verifier']);
        $estimatedPoints = $submission->grade
            ? $this->pointCalculator->calculate($submission)
            : null;

        return view('admin.submissions.show', compact('submission', 'estimatedPoints'));
    }

    /**
     * Update the grade and actual quantity/weight for a pending waste submission.
     */
    public function update(UpdateWasteSubmissionRequest $request, WasteSubmission $submission): RedirectResponse
    {
        if ($submission->status !== WasteSubmission::STATUS_PENDING) {
            return back()->with('error', 'Setoran yang sudah diverifikasi tidak dapat diubah lagi.');
        }

        $validated = $request->validated();
        $isBotol = $submission->waste_type === WasteSubmission::TYPE_BOTOL;

        $payload = [
            'grade' => $validated['grade'],
            'notes' => $validated['notes'] ?? $submission->notes,
        ];

        if ($isBotol) {
            $payload['quantity'] = (int) $validated['quantity'];
        } else {
            $actualGrams = (int) $validated['weight_grams'];
            $payload['weight_grams'] = $actualGrams;
            $payload['weight_kg'] = round($actualGrams / 1000, 2);
        }

        $submission->update($payload);

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Grade dan ukuran aktual setoran berhasil disimpan.');
    }

    /**
     * Approve a pending submission, calculate points automatically, and credit the participant's balance.
     */
    public function approve(ApproveWasteSubmissionRequest $request, WasteSubmission $submission): RedirectResponse
    {
        try {
            $approved = $this->pointCalculator->approve($submission, $request->user(), $request->validated());
        } catch (InvalidArgumentException $e) {
            return redirect()->route('admin.submissions.show', $submission)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.submissions.index')
            ->with('success', "Setoran #{$approved->id} disetujui! +{$approved->points_earned} poin ditambahkan ke saldo {$approved->user->name}.");
    }

    /**
     * Reject a pending waste submission without awarding points.
     */
    public function reject(AdminNotesRequest $request, WasteSubmission $submission): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $rejected = $this->pointCalculator->reject($submission, $request->user(), $validated['notes'] ?? null);
        } catch (InvalidArgumentException $e) {
            return redirect()->route('admin.submissions.show', $submission)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.submissions.index')
            ->with('success', "Setoran #{$rejected->id} telah ditolak tanpa penambahan poin.");
    }
}
