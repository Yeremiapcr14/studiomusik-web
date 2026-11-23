<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use Illuminate\Http\Request;

class StudioController extends Controller
{
    // Jam operasional 10.00-22.00 = 12 jam. Kalau terisi penuh, status jadi "Penuh".
    private const OPERATING_HOURS = 12;

    public function index(Request $request)
    {
        // Validasi input filter dari query string (?q=..&sort=..)
        $request->validate([
            'q'          => 'nullable|string|max:100',
            'date'       => 'nullable|date',
            'sort'       => 'nullable|in:price_asc,price_desc,capacity_desc,name',
            'type'       => 'nullable|string|max:50',
            'price'      => 'nullable|string|max:20',
            'capacity'   => 'nullable|integer|min:1',
            'facilities' => 'nullable|array',
        ]);

        $date = $request->input('date', now()->toDateString());
        $sort = $request->input('sort', 'price_asc');

        $query = Studio::where('is_active', true)
            // Hitung total jam yang sudah dipesan pada tanggal terpilih (untuk status Tersedia/Penuh)
            ->withSum(['bookings as booked_hours' => function ($q) use ($date) {
                $q->whereDate('booking_date', $date)->where('status', '!=', 'cancelled');
            }], 'duration_hours');

        // 1. Cari berdasarkan nama, fasilitas, atau peralatan
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('facilities', 'like', "%{$keyword}%")
                  ->orWhere('equipment', 'like', "%{$keyword}%");
            });
        }

        // 2. Kategori (tombol pill: Studio band / latihan / premium)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // 3. Rentang harga, format "min-max" (contoh: 80000-150000)
        if ($request->filled('price') && str_contains($request->price, '-')) {
            [$min, $max] = array_map('intval', explode('-', $request->price));
            $query->whereBetween('price_per_hour', [$min, $max]);
        }

        // 4. Kapasitas minimal
        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        // 5. Fasilitas (checkbox): studio harus punya SEMUA fasilitas yang dicentang
        foreach ($request->input('facilities', []) as $facility) {
            $query->whereJsonContains('facilities', $facility);
        }

        // 6. Urutkan
        match ($sort) {
            'price_desc'    => $query->orderByDesc('price_per_hour'),
            'capacity_desc' => $query->orderByDesc('capacity'),
            'name'          => $query->orderBy('name'),
            default         => $query->orderBy('price_per_hour')->orderBy('name'),
        };

        // 7. Pagination 6 studio per halaman; withQueryString menjaga filter saat pindah halaman
        $studios = $query->paginate(6)->withQueryString();

        return view('customer.studios.index', [
            'studios'       => $studios,
            'date'          => $date,
            'sort'          => $sort,
            'operatingHours' => self::OPERATING_HOURS,
            // Pilihan untuk tombol/filter di view
            'types'         => ['Studio band', 'Studio latihan', 'Studio premium'],
            'facilityOptions' => ['AC', 'Wi-Fi', 'Rekaman stereo', 'Parkir luas'],
        ]);
    }
        // Halaman detail satu studio (dicari lewat slug di URL)
    public function show(Studio $studio)
    {
        // Studio nonaktif tidak boleh dibuka pelanggan
        abort_unless($studio->is_active, 404);

        return view('customer.studios.show', ['studio' => $studio]);
    }
}
