<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StudioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudioController extends Controller
{
    public function __construct(private readonly StudioDataService $data) {}

    public function index(Request $request): View
    {
        $studios = $this->data->studios();
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', 'all');
        $sort = (string) $request->query('sort', 'name_asc');

        $filtered = array_values(array_filter($studios, function (array $studio) use ($search, $statusFilter): bool {
            if ($search !== '' && ! str_contains(strtolower($studio['name']), strtolower($search))) {
                return false;
            }
            if ($statusFilter !== 'all' && $statusFilter !== '' && $studio['status'] !== $statusFilter) {
                return false;
            }

            return true;
        }));

        if ($sort === 'price_asc') {
            usort($filtered, fn (array $a, array $b): int => $a['price'] <=> $b['price']);
        } elseif ($sort === 'price_desc') {
            usort($filtered, fn (array $a, array $b): int => $b['price'] <=> $a['price']);
        } else {
            usort($filtered, fn (array $a, array $b): int => strcmp($a['name'], $b['name']));
        }

        $totalCapacity = array_sum(array_column($studios, 'capacity'));
        $prices = array_column($studios, 'price');
        $minPrice = ! empty($prices) ? min($prices) : 80000;
        $maxPrice = ! empty($prices) ? max($prices) : 150000;

        return view('admin.studios.index', [
            'studios' => $filtered,
            'totalCapacity' => $totalCapacity,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'activeCount' => count(array_filter($studios, fn (array $s): bool => $s['active'] ?? true)),
            'filters' => [
                'q' => $search,
                'status' => $statusFilter,
                'sort' => $sort,
            ],
            'activeAdminNav' => 'studios',
        ]);
    }

    public function create(): View
    {
        return view('admin.studios.form', [
            'mode' => 'create',
            'studio' => [
                'slug' => '',
                'name' => '',
                'description' => '',
                'category' => 'Studio band',
                'capacity' => 6,
                'price' => 100000,
                'area' => '24 m²',
                'open_time' => '10.00 WIB',
                'close_time' => '22.00 WIB',
                'facilities' => ['AC', 'Wi-Fi'],
                'active' => true,
                'summary_line_2' => '',
                'image' => 'images/login-studio.png',
            ],
            'activeAdminNav' => 'studios',
        ]);
    }

    public function edit(string $slug): View
    {
        $studio = $this->data->findStudio($slug) ?? $this->data->studios()[0];
        $studio['open_time'] = '10.00 WIB';
        $studio['close_time'] = '22.00 WIB';

        return view('admin.studios.form', [
            'mode' => 'edit',
            'studio' => $studio,
            'activeAdminNav' => 'studios',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'slug' => ['nullable', 'string'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string'],
            'capacity' => ['required', 'string'],
            'price' => ['required', 'string'],
            'area' => ['nullable', 'string'],
            'open_time' => ['nullable', 'string'],
            'close_time' => ['nullable', 'string'],
            'main_equipment' => ['nullable', 'string'],
        ]);

        $capacityNum = max(1, (int) preg_replace('/\D+/', '', $validated['capacity']));
        $priceNum = max(10000, (int) preg_replace('/\D+/', '', $validated['price']));
        $facilities = (array) $request->input('facilities', ['AC', 'Wi-Fi']);
        $isActive = $request->boolean('studio_active', true);

        $state = $this->data->state();
        $slug = $validated['slug'] ?: Str::slug($validated['name']);
        $updated = false;

        foreach ($state['studios'] as &$studio) {
            if ($studio['slug'] === $slug) {
                $studio['name'] = $validated['name'];
                $studio['description'] = $validated['description'];
                $studio['category'] = $validated['category'];
                $studio['capacity'] = $capacityNum;
                $studio['price'] = $priceNum;
                $studio['area'] = $validated['area'] ?: $studio['area'];
                $studio['facilities'] = $facilities;
                $studio['facilities_text'] = implode(' · ', $facilities);
                $studio['summary_line_1'] = "{$capacityNum} orang · ".implode(' · ', array_slice($facilities, 0, 2));
                $studio['summary_line_2'] = $validated['main_equipment'] ?: $studio['summary_line_2'];
                $studio['active'] = $isActive;
                $updated = true;
                break;
            }
        }
        unset($studio);

        if (! $updated) {
            $state['studios'][] = [
                'slug' => $slug,
                'name' => $validated['name'],
                'short_name' => $validated['name'],
                'category' => $validated['category'],
                'status' => 'Tersedia',
                'active' => $isActive,
                'capacity' => $capacityNum,
                'area' => $validated['area'] ?: '24 m²',
                'facilities' => $facilities,
                'facilities_text' => implode(' · ', $facilities),
                'summary_line_1' => "{$capacityNum} orang · ".implode(' · ', array_slice($facilities, 0, 2)),
                'summary_line_2' => $validated['main_equipment'] ?: 'Peralatan lengkap',
                'home_line_2' => $validated['main_equipment'] ?: 'Peralatan lengkap',
                'description' => $validated['description'],
                'hours' => '10.00–22.00 WIB',
                'price' => $priceNum,
                'image' => 'images/studio-a.png',
                'booked_hours_today' => 0,
                'equipment' => [],
            ];
        }

        $this->data->saveState($state);

        return redirect()
            ->route('admin.studios.index')
            ->with('toast', [
                'icon' => 'icons/check-20.svg',
                'title' => 'Perubahan berhasil disimpan',
                'message' => 'Data studio sudah diperbarui.',
            ]);
    }
}
