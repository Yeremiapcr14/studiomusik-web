<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StudioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __construct(private readonly StudioDataService $data) {}

    public function index(Request $request): View
    {
        $days = [
            ['key' => '2026-11-02', 'pill' => 'Sen 2', 'full' => 'Senin, 2 November 2026', 'short' => '2 November 2026'],
            ['key' => '2026-11-03', 'pill' => 'Sel 3', 'full' => 'Selasa, 3 November 2026', 'short' => '3 November 2026'],
            ['key' => '2026-11-04', 'pill' => 'Rab 4', 'full' => 'Rabu, 4 November 2026', 'short' => '4 November 2026'],
            ['key' => '2026-11-05', 'pill' => 'Kam 5', 'full' => 'Kamis, 5 November 2026', 'short' => '5 November 2026'],
            ['key' => '2026-11-06', 'pill' => 'Jum 6', 'full' => 'Jumat, 6 November 2026', 'short' => '6 November 2026'],
            ['key' => '2026-11-07', 'pill' => 'Sab 7', 'full' => 'Sabtu, 7 November 2026', 'short' => '7 November 2026'],
            ['key' => '2026-11-08', 'pill' => 'Min 8', 'full' => 'Minggu, 8 November 2026', 'short' => '8 November 2026'],
        ];

        $selectedDayKey = (string) $request->query('day', '2026-11-02');
        $selectedStudioSlug = (string) $request->query('studio', 'all');
        $viewMode = (string) $request->query('view', 'mingguan');

        $currentDay = $days[0];
        foreach ($days as $day) {
            if ($day['key'] === $selectedDayKey) {
                $currentDay = $day;
                break;
            }
        }

        $allStudios = $this->data->studios();
        $studios = $allStudios;
        if ($selectedStudioSlug !== 'all' && $selectedStudioSlug !== '') {
            $filtered = array_values(array_filter($allStudios, fn (array $s): bool => $s['slug'] === $selectedStudioSlug));
            if (! empty($filtered)) {
                $studios = $filtered;
            }
        }

        $blockedSlots = $this->data->blockedSlots();
        $blockedOnDay = array_values(array_filter(
            $blockedSlots,
            fn (array $b): bool => $b['day_key'] === $currentDay['key']
        ));

        return view('admin.schedule.index', [
            'days' => $days,
            'currentDay' => $currentDay,
            'allStudios' => $allStudios,
            'studios' => $studios,
            'selectedStudioSlug' => $selectedStudioSlug,
            'viewMode' => $viewMode,
            'matrix' => $this->data->scheduleMatrix($currentDay['key']),
            'blockedOnDay' => $blockedOnDay,
            'activeAdminNav' => 'schedule',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'studio_slug' => ['required', 'string'],
            'day_key' => ['required', 'string'],
            'status' => ['required', 'string'],
            'start_time' => ['required', 'string'],
            'end_time' => ['required', 'string'],
            'reason' => ['nullable', 'string'],
        ]);

        $studio = $this->data->findStudio($validated['studio_slug']) ?? $this->data->studios()[1];
        $state = $this->data->state();

        if ($validated['status'] === 'Tersedia') {
            $state['blocked_slots'] = array_values(array_filter(
                $state['blocked_slots'],
                fn (array $b): bool => ! (
                    $b['studio_slug'] === $validated['studio_slug'] &&
                    $b['day_key'] === $validated['day_key'] &&
                    $b['time'] === $validated['start_time']
                )
            ));
            $message = "Slot {$validated['start_time']} pada {$studio['name']} dibuka kembali.";
        } else {
            $state['blocked_slots'][] = [
                'id' => 'BLK-'.(count($state['blocked_slots']) + 10),
                'studio_slug' => $studio['slug'],
                'studio_name' => $studio['name'],
                'day_key' => $validated['day_key'],
                'date_label' => '2 Nov 2026',
                'time' => $validated['start_time'],
                'time_range' => "{$validated['start_time']}–{$validated['end_time']} WIB",
                'reason' => $validated['reason'] ?: 'Perawatan alat',
            ];
            $message = "Slot {$validated['start_time']} pada {$studio['name']} berhasil diblokir.";
        }

        $this->data->saveState($state);

        return redirect()
            ->route('admin.schedule.index', ['day' => $validated['day_key']])
            ->with('toast', [
                'icon' => 'icons/check-20.svg',
                'title' => 'Jadwal diperbarui',
                'message' => $message,
            ]);
    }

    public function unblock(Request $request): RedirectResponse
    {
        $id = (string) $request->input('block_id', '');
        $state = $this->data->state();
        $state['blocked_slots'] = array_values(array_filter(
            $state['blocked_slots'],
            fn (array $b): bool => $b['id'] !== $id
        ));
        $this->data->saveState($state);

        return redirect()
            ->route('admin.schedule.index')
            ->with('toast', [
                'icon' => 'icons/check-20.svg',
                'title' => 'Blokir dihapus',
                'message' => 'Slot jadwal kembali tersedia untuk dipesan.',
            ]);
    }
}
