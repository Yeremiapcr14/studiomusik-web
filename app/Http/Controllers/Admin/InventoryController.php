<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StudioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(private readonly StudioDataService $data) {}

    public function index(Request $request): View
    {
        $items = $this->data->inventory();
        $search = trim((string) $request->query('q', ''));
        $studioFilter = (string) $request->query('studio', 'all');
        $conditionFilter = (string) $request->query('condition', 'Semua');
        $editCode = (string) $request->query('edit', 'MIC-04');

        $filtered = array_values(array_filter($items, function (array $item) use ($search, $studioFilter, $conditionFilter): bool {
            if ($conditionFilter !== 'Semua' && $item['condition'] !== $conditionFilter) {
                return false;
            }
            if ($studioFilter !== 'all' && $item['studio_slug'] !== $studioFilter) {
                return false;
            }
            if ($search !== '') {
                $haystack = strtolower($item['code'].' '.$item['name']);
                if (! str_contains($haystack, strtolower($search))) {
                    return false;
                }
            }

            return true;
        }));

        $editing = $items[2] ?? $items[0];
        foreach ($items as $item) {
            if ($item['code'] === $editCode) {
                $editing = $item;
                break;
            }
        }

        return view('admin.inventory.index', [
            'items' => $filtered,
            'allCount' => count($items),
            'goodCount' => count(array_filter($items, fn (array $i): bool => $i['condition'] === 'Baik')),
            'repairCount' => count(array_filter($items, fn (array $i): bool => $i['condition'] === 'Perlu servis')),
            'editing' => $editing,
            'studios' => $this->data->studios(),
            'filters' => [
                'q' => $search,
                'studio' => $studioFilter,
                'condition' => $conditionFilter,
            ],
            'activeAdminNav' => 'inventory',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30'],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string'],
            'qty' => ['required', 'string'],
            'studio_slug' => ['required', 'string'],
            'condition' => ['required', 'string'],
            'note' => ['nullable', 'string'],
            'next_service' => ['nullable', 'string'],
        ]);

        $studio = $this->data->findStudio($validated['studio_slug']) ?? $this->data->studios()[0];
        $state = $this->data->state();
        $found = false;

        foreach ($state['inventory'] as &$item) {
            if ($item['code'] === $validated['code']) {
                $item['name'] = $validated['name'];
                $item['category'] = $validated['category'];
                $item['qty'] = $validated['qty'];
                $item['studio_slug'] = $studio['slug'];
                $item['studio_name'] = $studio['name'];
                $item['condition'] = $validated['condition'];
                $item['note'] = $validated['note'] ?: '';
                $item['next_service'] = $validated['next_service'] ?: $item['next_service'];
                $found = true;
                break;
            }
        }
        unset($item);

        if (! $found) {
            $state['inventory'][] = [
                'code' => strtoupper($validated['code']),
                'name' => $validated['name'],
                'category' => $validated['category'],
                'qty' => $validated['qty'],
                'studio_slug' => $studio['slug'],
                'studio_name' => $studio['name'],
                'condition' => $validated['condition'],
                'note' => $validated['note'] ?: '',
                'next_service' => $validated['next_service'] ?: '26 Oktober 2026',
            ];
        }

        $this->data->saveState($state);

        return redirect()
            ->route('admin.inventory.index', ['edit' => strtoupper($validated['code'])])
            ->with('toast', [
                'icon' => 'icons/check-20.svg',
                'title' => 'Data alat disimpan',
                'message' => "Inventaris {$validated['code']} berhasil diperbarui.",
            ]);
    }
}
