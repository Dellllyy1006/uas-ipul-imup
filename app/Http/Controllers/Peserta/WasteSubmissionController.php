<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\StoreWasteSubmissionRequest;
use App\Models\WasteSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WasteSubmissionController extends Controller
{
    /**
     * Display the peserta dashboard with submission summary.
     */
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $recentSubmissions = $user->wasteSubmissions()
            ->latest()
            ->limit(5)
            ->get();

        $stats = [
            'total' => $user->wasteSubmissions()->count(),
            'pending' => $user->wasteSubmissions()->where('status', WasteSubmission::STATUS_PENDING)->count(),
            'approved' => $user->wasteSubmissions()->where('status', WasteSubmission::STATUS_APPROVED)->count(),
            'points' => $user->points,
        ];

        return view('peserta.dashboard', compact('recentSubmissions', 'stats'));
    }

    /**
     * Display the authenticated peserta's waste submission history.
     */
    public function index(Request $request): View
    {
        $submissions = $request->user()
            ->wasteSubmissions()
            ->latest()
            ->paginate(10);

        return view('peserta.submissions.index', compact('submissions'));
    }

    /**
     * Show the dynamic form for submitting botol or kaleng waste.
     */
    public function create(): View
    {
        return view('peserta.submissions.create');
    }

    /**
     * Store a newly created waste submission for the authenticated peserta.
     */
    public function store(StoreWasteSubmissionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $isBotol = $validated['waste_type'] === WasteSubmission::TYPE_BOTOL;

        $request->user()->wasteSubmissions()->create([
            'waste_type' => $validated['waste_type'],
            'quantity' => $isBotol ? (int) $validated['quantity'] : null,
            'weight_grams' => $isBotol ? null : (int) $validated['weight_grams'],
            'weight_kg' => $isBotol ? null : round(((int) $validated['weight_grams']) / 1000, 2),
            'points_earned' => 0,
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('peserta.submissions.index')
            ->with('status', 'Setoran limbah berhasil dikirim dan menunggu verifikasi admin.');
    }
}
