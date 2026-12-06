<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\StudioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DamageReportController extends Controller
{
    public function __construct(private readonly StudioDataService $data) {}

    public function index(): View
    {
        return view('damage-reports.index', [
            'reservations' => $this->data->reservations(),
            'studios' => $this->data->studios(),
            'inventory' => $this->data->inventory(),
            'reports' => $this->data->damageReports(),
            'customer' => $this->data->currentCustomer(),
            'activeNav' => 'damage-reports',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reservation_code' => ['required', 'string'],
            'studio_slug' => ['required', 'string'],
            'equipment' => ['required', 'string'],
            'description' => ['required', 'string', 'min:5'],
        ], [
            'description.required' => 'Deskripsi kerusakan wajib diisi.',
        ]);

        $studio = $this->data->findStudio($validated['studio_slug']) ?? $this->data->studios()[1];
        $state = $this->data->state();
        $code = 'LPR-0'.(count($state['damage_reports']) + 27);
        $customerName = $this->data->currentCustomer()['name'] ?? 'Andi Pratama';

        $newReport = [
            'code' => $code,
            'reservation_code' => $validated['reservation_code'],
            'studio_slug' => $studio['slug'],
            'studio_label' => $studio['short_name'].' / '.explode(' · ', $validated['equipment'])[1] ?? $validated['equipment'],
            'studio_name' => $studio['name'],
            'equipment' => $validated['equipment'],
            'summary' => "{$code} · {$validated['equipment']} / {$studio['name']}",
            'reporter' => $customerName,
            'date' => '2 Nov 2026',
            'status' => 'Dilaporkan',
            'description' => $validated['description'],
            'photo' => $studio['image'],
            'technician' => 'Belum ditugaskan',
            'inventory_action' => 'Menunggu pengecekan',
            'admin_note' => '',
            'timeline' => [
                ['step' => '01', 'title' => 'Laporan dikirim pelanggan', 'time' => '2 Nov 2026 · Baru saja'],
                ['step' => '02', 'title' => 'Menunggu verifikasi admin', 'time' => 'Maksimal 1 × 24 jam'],
                ['step' => '03', 'title' => 'Tindak lanjut teknisi', 'time' => 'Menunggu'],
            ],
        ];

        array_unshift($state['damage_reports'], $newReport);
        $this->data->saveState($state);

        return redirect()
            ->route('damage-reports.index')
            ->with('toast', [
                'icon' => 'icons/send-20.svg',
                'title' => 'Laporan terkirim',
                'message' => 'Admin akan meninjau laporan maksimal 1 × 24 jam.',
            ]);
    }
}
