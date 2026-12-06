<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StudioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DamageReportController extends Controller
{
    public function __construct(private readonly StudioDataService $data) {}

    public function index(Request $request): View
    {
        $reports = $this->data->damageReports();
        $search = trim((string) $request->query('q', ''));
        $studioFilter = (string) $request->query('studio', 'all');
        $statusFilter = (string) $request->query('status', 'Semua');
        $selectedCode = (string) $request->query('code', 'LPR-026');

        $counts = [
            'Semua' => count($reports),
            'Dilaporkan' => count(array_filter($reports, fn (array $r): bool => $r['status'] === 'Dilaporkan')),
            'Diproses' => count(array_filter($reports, fn (array $r): bool => $r['status'] === 'Diproses')),
            'Selesai Diperbaiki' => count(array_filter($reports, fn (array $r): bool => $r['status'] === 'Selesai Diperbaiki')),
        ];

        $filtered = array_values(array_filter($reports, function (array $rep) use ($search, $studioFilter, $statusFilter): bool {
            if ($statusFilter !== 'Semua' && $rep['status'] !== $statusFilter) {
                return false;
            }
            if ($studioFilter !== 'all' && $rep['studio_slug'] !== $studioFilter) {
                return false;
            }
            if ($search !== '') {
                $haystack = strtolower($rep['code'].' '.$rep['equipment'].' '.$rep['reporter']);
                if (! str_contains($haystack, strtolower($search))) {
                    return false;
                }
            }

            return true;
        }));

        $selected = $reports[1] ?? $reports[0];
        foreach ($reports as $rep) {
            if ($rep['code'] === $selectedCode) {
                $selected = $rep;
                break;
            }
        }

        return view('admin.reports.index', [
            'reports' => $filtered,
            'selected' => $selected,
            'studios' => $this->data->studios(),
            'counts' => $counts,
            'filters' => [
                'q' => $search,
                'studio' => $studioFilter,
                'status' => $statusFilter,
            ],
            'activeAdminNav' => 'reports',
        ]);
    }

    public function update(Request $request, string $code): RedirectResponse
    {
        $status = (string) $request->input('status', 'Diproses');
        $technician = (string) $request->input('technician', 'Budi — Teknisi');
        $targetDate = (string) $request->input('target_date', '3 November 2026');
        $note = trim((string) $request->input('admin_note', ''));

        $state = $this->data->state();
        foreach ($state['damage_reports'] as &$rep) {
            if ($rep['code'] === $code) {
                $rep['status'] = $status;
                $rep['technician'] = $technician;
                $rep['admin_note'] = $note !== '' ? $note : $rep['admin_note'];
                $rep['timeline'][2] = [
                    'step' => '03',
                    'title' => $status === 'Selesai Diperbaiki' ? 'Selesai diperbaiki & siap pakai' : 'Dalam perbaikan',
                    'time' => $status === 'Selesai Diperbaiki' ? "{$targetDate} — {$technician}" : "{$targetDate} — {$note}",
                ];
                break;
            }
        }
        unset($rep);

        $this->data->saveState($state);

        return redirect()
            ->route('admin.reports.index', ['code' => $code])
            ->with('toast', [
                'icon' => 'icons/check-20.svg',
                'title' => 'Penanganan diperbarui',
                'message' => "Status laporan {$code} diperbarui menjadi {$status}.",
            ]);
    }
}
