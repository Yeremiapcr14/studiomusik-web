<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\StudioDataService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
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
        $selectedTime = (string) $request->query('start_time', '16.00');

        $currentDay = $days[0];
        foreach ($days as $day) {
            if ($day['key'] === $selectedDayKey) {
                $currentDay = $day;
                break;
            }
        }

        $studios = $this->data->studios();
        if ($selectedStudioSlug !== 'all' && $selectedStudioSlug !== '') {
            $filteredStudios = array_values(array_filter(
                $studios,
                fn (array $s): bool => $s['slug'] === $selectedStudioSlug
            ));
            if (! empty($filteredStudios)) {
                $studios = $filteredStudios;
            }
        }

        $matrix = $this->data->scheduleMatrix($currentDay['key']);
        $chosenStudio = $studios[0];

        return view('calendar.index', [
            'days' => $days,
            'currentDay' => $currentDay,
            'allStudios' => $this->data->studios(),
            'studios' => $studios,
            'selectedStudioSlug' => $selectedStudioSlug,
            'selectedTime' => $selectedTime,
            'chosenStudio' => $chosenStudio,
            'matrix' => $matrix,
            'customer' => $this->data->currentCustomer(),
            'activeNav' => 'calendar',
        ]);
    }
}
