<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\StudioDataService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudioController extends Controller
{
    public function __construct(private readonly StudioDataService $data) {}

    public function index(Request $request): View
    {
        $studios = $this->data->studios();
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', 'Semua studio');
        $sort = (string) $request->query('sort', 'price_asc');
        $priceRange = (string) $request->query('price_range', 'all');
        $capacity = (string) $request->query('capacity', 'all');
        $selectedFacilities = (array) $request->query('facilities', ['AC', 'Wi-Fi']);
        $date = (string) $request->query('date', '2 November 2026');

        // Apply filters only when user submits or selects non-default filter
        $filtered = array_values(array_filter($studios, function (array $studio) use ($search, $category, $priceRange, $capacity, $selectedFacilities, $request): bool {
            if (! ($studio['active'] ?? true)) {
                return false;
            }

            if ($category !== '' && $category !== 'Semua studio' && $studio['category'] !== $category) {
                return false;
            }

            if ($search !== '') {
                $haystack = strtolower($studio['name'].' '.$studio['summary_line_2'].' '.$studio['facilities_text']);
                if (! str_contains($haystack, strtolower($search))) {
                    return false;
                }
            }

            if ($priceRange === 'under_100' && $studio['price'] > 100000) {
                return false;
            }
            if ($priceRange === 'above_100' && $studio['price'] <= 100000) {
                return false;
            }

            if ($capacity === '4' && $studio['capacity'] < 4) {
                return false;
            }
            if ($capacity === '6' && $studio['capacity'] < 6) {
                return false;
            }
            if ($capacity === '8' && $studio['capacity'] < 8) {
                return false;
            }

            if ($request->has('apply_filter') && ! empty($selectedFacilities)) {
                foreach ($selectedFacilities as $facility) {
                    if (! in_array($facility, $studio['facilities'], true)) {
                        return false;
                    }
                }
            }

            return true;
        }));

        if ($sort === 'price_desc') {
            usort($filtered, fn (array $a, array $b): int => $b['price'] <=> $a['price']);
        } elseif ($sort === 'capacity_desc') {
            usort($filtered, fn (array $a, array $b): int => $b['capacity'] <=> $a['capacity']);
        } else {
            usort($filtered, fn (array $a, array $b): int => $a['price'] <=> $b['price']);
        }

        return view('studios.index', [
            'studios' => $filtered,
            'customer' => $this->data->currentCustomer(),
            'activeNav' => 'studios',
            'filters' => [
                'q' => $search,
                'category' => $category,
                'sort' => $sort,
                'price_range' => $priceRange,
                'capacity' => $capacity,
                'facilities' => $selectedFacilities,
                'date' => $date,
            ],
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $studio = $this->data->findStudio($slug) ?? $this->data->studios()[0];
        $selectedDate = (string) $request->query('date', '2 November 2026');
        $dayKey = '2026-11-02';
        $matrix = $this->data->scheduleMatrix($dayKey);
        $slots = $matrix[$studio['slug']] ?? [];

        return view('studios.show', [
            'studio' => $studio,
            'slots' => $slots,
            'selectedDate' => $selectedDate,
            'customer' => $this->data->currentCustomer(),
            'activeNav' => 'studios',
        ]);
    }
}
