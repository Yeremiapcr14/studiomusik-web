<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StudioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(private readonly StudioDataService $data) {}

    public function index(Request $request): View
    {
        $reservations = $this->data->reservations();
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', 'Semua');
        $paymentFilter = (string) $request->query('payment', 'Semua');
        $studioFilter = (string) $request->query('studio', 'all');
        $dateFilter = (string) $request->query('date', 'all');
        $selectedCode = (string) $request->query('code', 'RSV-261104-025');

        $counts = [
            'Semua' => count($reservations),
            'Menunggu' => count(array_filter($reservations, fn (array $r): bool => $r['status'] === 'Menunggu')),
            'Dikonfirmasi' => count(array_filter($reservations, fn (array $r): bool => $r['status'] === 'Dikonfirmasi')),
            'Selesai' => count(array_filter($reservations, fn (array $r): bool => $r['status'] === 'Selesai')),
            'Dibatalkan' => count(array_filter($reservations, fn (array $r): bool => $r['status'] === 'Dibatalkan')),
        ];

        $filtered = array_values(array_filter($reservations, function (array $res) use ($search, $statusFilter, $paymentFilter, $studioFilter, $dateFilter): bool {
            if ($statusFilter !== 'Semua' && $res['status'] !== $statusFilter) {
                return false;
            }
            if ($paymentFilter !== 'Semua' && ($res['payment_status'] ?? 'Belum Dibayar') !== $paymentFilter) {
                return false;
            }
            if ($studioFilter !== 'all' && $res['studio_slug'] !== $studioFilter) {
                return false;
            }
            if ($dateFilter !== 'all' && $res['day_key'] !== $dateFilter) {
                return false;
            }
            if ($search !== '') {
                $haystack = strtolower($res['code'].' '.$res['customer_name'].' '.$res['email']);
                if (! str_contains($haystack, strtolower($search))) {
                    return false;
                }
            }

            return true;
        }));

        $selected = $this->data->findReservation($selectedCode) ?? ($filtered[0] ?? $reservations[0]);

        return view('admin.reservations.index', [
            'reservations' => $filtered,
            'selected' => $selected,
            'studios' => $this->data->studios(),
            'financial' => $this->data->financialSummary(),
            'counts' => $counts,
            'filters' => [
                'q' => $search,
                'status' => $statusFilter,
                'payment' => $paymentFilter,
                'studio' => $studioFilter,
                'date' => $dateFilter,
            ],
            'activeAdminNav' => 'reservations',
        ]);
    }

    public function updateStatus(Request $request, string $code): RedirectResponse
    {
        $newStatus = (string) $request->input('status', 'Dikonfirmasi');
        $adminNote = trim((string) $request->input('admin_note', ''));
        $state = $this->data->state();

        foreach ($state['reservations'] as &$reservation) {
            if ($reservation['code'] === $code) {
                $reservation['status'] = $newStatus;
                $reservation['is_upcoming'] = in_array($newStatus, ['Dikonfirmasi', 'Menunggu'], true);
                if ($adminNote !== '') {
                    $reservation['admin_note'] = $adminNote;
                }
                if ($newStatus === 'Dikonfirmasi') {
                    $reservation['confirmed_time'] = '2 Nov 2026 · Dikonfirmasi admin';
                } elseif ($newStatus === 'Dibatalkan') {
                    $reservation['confirmed_time'] = 'Dibatalkan oleh admin';
                }
                break;
            }
        }
        unset($reservation);

        $this->data->saveState($state);

        return redirect()
            ->route('admin.reservations.index', ['code' => $code])
            ->with('toast', [
                'icon' => 'icons/circle-check-20.svg',
                'title' => 'Status reservasi diperbarui',
                'message' => "{$code} kini berstatus {$newStatus}.",
            ]);
    }

    public function updatePayment(Request $request, string $code): RedirectResponse
    {
        $paymentStatus = (string) $request->input('payment_status', 'Sudah Masuk');
        $adminNote = trim((string) $request->input('admin_note', ''));
        $state = $this->data->state();

        foreach ($state['reservations'] as &$reservation) {
            if ($reservation['code'] === $code) {
                $reservation['payment_status'] = $paymentStatus;
                if ($adminNote !== '') {
                    $reservation['admin_note'] = $adminNote;
                }
                if ($paymentStatus === 'Sudah Masuk') {
                    $reservation['payment_verified_at'] = '2 Nov 2026 · Terverifikasi admin';
                    if ($reservation['status'] === 'Menunggu') {
                        $reservation['status'] = 'Dikonfirmasi';
                        $reservation['confirmed_time'] = '2 Nov 2026 · Pembayaran masuk & dikonfirmasi';
                    }
                } else {
                    $reservation['payment_verified_at'] = null;
                }
                break;
            }
        }
        unset($reservation);

        $this->data->saveState($state);

        return redirect()
            ->route('admin.reservations.index', ['code' => $code])
            ->with('toast', [
                'icon' => 'icons/circle-check-20.svg',
                'title' => 'Status pembayaran diperbarui',
                'message' => $paymentStatus === 'Sudah Masuk'
                    ? "Pembayaran {$code} telah ditandai Sudah Masuk dan ditambahkan ke total keuangan."
                    : "Pembayaran {$code} ditandai {$paymentStatus}.",
            ]);
    }
}
