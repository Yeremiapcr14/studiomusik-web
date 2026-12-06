<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\StudioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(private readonly StudioDataService $data) {}

    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'upcoming');
        $showAllHistory = (bool) $request->boolean('all_history');
        $reservations = $this->data->reservations();

        $upcoming = array_values(array_filter($reservations, fn (array $r): bool => in_array($r['status'], ['Dikonfirmasi', 'Menunggu'], true)));
        $history = array_values(array_filter($reservations, fn (array $r): bool => in_array($r['status'], ['Selesai', 'Dibatalkan'], true)));

        return view('reservations.index', [
            'tab' => $tab,
            'showAllHistory' => $showAllHistory,
            'upcoming' => $upcoming,
            'history' => $history,
            'customer' => $this->data->currentCustomer(),
            'activeNav' => 'reservations',
        ]);
    }

    public function create(Request $request): View
    {
        $studios = $this->data->studios();
        $selectedSlug = (string) $request->query('studio', 'studio-a');
        $selectedStudio = $this->data->findStudio($selectedSlug) ?? $studios[0];
        $selectedDate = (string) $request->query('date', '2 November 2026');
        $selectedStart = (string) $request->query('start_time', '16.00');
        $customer = $this->data->currentCustomer() ?? $this->data->state()['customer'];

        return view('reservations.create', [
            'studios' => $studios,
            'selectedStudio' => $selectedStudio,
            'selectedDate' => $selectedDate,
            'selectedStart' => $selectedStart,
            'prefill' => $customer,
            'paymentChannels' => $this->data->paymentChannels(),
            'customer' => $this->data->currentCustomer(),
            'activeNav' => 'calendar',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'studio_slug' => ['required', 'string'],
            'date' => ['required', 'string'],
            'start_time' => ['required', 'string'],
            'duration' => ['required', 'integer', 'min:1', 'max:6'],
            'payment_method' => ['required', 'string', 'max:120'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,svg,pdf', 'max:5120'],
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'whatsapp' => ['required', 'string', 'max:40'],
            'band_name' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
            'agree' => ['accepted'],
        ], [
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Masukkan alamat email yang valid.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'payment_proof.mimes' => 'Bukti transaksi harus berformat JPG, PNG, atau PDF.',
            'agree.accepted' => 'Kamu harus menyetujui syarat reservasi dan kebijakan pembatalan.',
        ]);

        $studio = $this->data->findStudio($validated['studio_slug']) ?? $this->data->studios()[0];
        $startHour = (int) explode('.', $validated['start_time'])[0];
        $endTime = str_pad((string) ($startHour + (int) $validated['duration']), 2, '0', STR_PAD_LEFT).'.00';
        $total = $studio['price'] * (int) $validated['duration'];

        $state = $this->data->state();
        $nextNumber = count($state['reservations']) + 21;
        $code = 'RSV-261102-0'.$nextNumber;

        $proofPath = $this->storeUploadedProof($request, $code);
        $hasProof = $proofPath !== null;

        $dayMap = [
            '2 November 2026' => ['key' => '2026-11-02', 'full' => 'Senin, 2 November 2026', 'short' => '2 Nov'],
            '3 November 2026' => ['key' => '2026-11-03', 'full' => 'Selasa, 3 November 2026', 'short' => '3 Nov'],
            '4 November 2026' => ['key' => '2026-11-04', 'full' => 'Rabu, 4 November 2026', 'short' => '4 Nov'],
            '5 November 2026' => ['key' => '2026-11-05', 'full' => 'Kamis, 5 November 2026', 'short' => '5 Nov'],
            '6 November 2026' => ['key' => '2026-11-06', 'full' => 'Jumat, 6 November 2026', 'short' => '6 Nov'],
        ];
        $dateMeta = $dayMap[$validated['date']] ?? ['key' => '2026-11-02', 'full' => $validated['date'], 'short' => $validated['date']];

        $newReservation = [
            'code' => $code,
            'studio_slug' => $studio['slug'],
            'studio_name' => $studio['name'],
            'studio_short' => $studio['short_name'],
            'day_key' => $dateMeta['key'],
            'date_full' => $dateMeta['full'],
            'date_short' => $dateMeta['short'],
            'start_time' => $validated['start_time'],
            'end_time' => $endTime,
            'duration' => (int) $validated['duration'],
            'rate' => $studio['price'],
            'total' => $total,
            'status' => 'Menunggu',
            'payment_method' => $validated['payment_method'],
            'payment_status' => $hasProof ? 'Menunggu Verifikasi' : 'Belum Dibayar',
            'payment_proof' => $proofPath,
            'payment_uploaded_at' => $hasProof ? '2 Nov 2026 · Baru saja' : null,
            'payment_verified_at' => null,
            'customer_name' => $validated['customer_name'],
            'band_name' => $validated['band_name'] ?: '-',
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'notes' => $validated['notes'] ?: '-',
            'created_at' => '2 November 2026',
            'created_time' => '2 Nov 2026 · Baru saja',
            'confirmed_time' => 'Menunggu konfirmasi admin',
            'cancel_deadline' => $dateMeta['short'].', 10.00 WIB',
            'is_upcoming' => true,
            'admin_note' => '',
        ];

        array_unshift($state['reservations'], $newReservation);
        $this->data->saveState($state);

        return redirect()
            ->route('reservations.show', $code)
            ->with('toast', [
                'icon' => 'icons/circle-check-20.svg',
                'title' => 'Reservasi berhasil dibuat',
                'message' => $hasProof
                    ? "Kode {$code} & bukti transaksi tersimpan. Menunggu verifikasi admin."
                    : "Kode {$code} tersimpan. Silakan unggah bukti transfer di halaman detail.",
            ]);
    }

    public function show(string $code): View
    {
        $reservation = $this->data->findReservation($code) ?? $this->data->reservations()[0];

        return view('reservations.show', [
            'reservation' => $reservation,
            'paymentChannels' => $this->data->paymentChannels(),
            'customer' => $this->data->currentCustomer(),
            'activeNav' => 'reservations',
        ]);
    }

    public function uploadProof(Request $request, string $code): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'max:120'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,svg,pdf', 'max:5120'],
        ], [
            'payment_proof.required' => 'Pilih file bukti transaksi terlebih dahulu.',
            'payment_proof.mimes' => 'Bukti transaksi harus berformat JPG, PNG, atau PDF.',
        ]);

        $proofPath = $this->storeUploadedProof($request, $code);
        $state = $this->data->state();

        foreach ($state['reservations'] as &$reservation) {
            if ($reservation['code'] === $code) {
                $reservation['payment_method'] = $validated['payment_method'];
                $reservation['payment_proof'] = $proofPath;
                $reservation['payment_status'] = 'Menunggu Verifikasi';
                $reservation['payment_uploaded_at'] = '2 Nov 2026 · Baru saja';
                $reservation['payment_verified_at'] = null;
                break;
            }
        }
        unset($reservation);

        $this->data->saveState($state);

        return redirect()
            ->route('reservations.show', $code)
            ->with('toast', [
                'icon' => 'icons/circle-check-20.svg',
                'title' => 'Bukti transaksi diunggah',
                'message' => "Bukti pembayaran untuk {$code} menunggu verifikasi admin.",
            ]);
    }

    public function cancel(Request $request, string $code): RedirectResponse
    {
        $reason = (string) $request->input('reason', 'Jadwal latihan berubah');
        $state = $this->data->state();

        foreach ($state['reservations'] as &$reservation) {
            if ($reservation['code'] === $code) {
                $reservation['status'] = 'Dibatalkan';
                $reservation['is_upcoming'] = false;
                $reservation['confirmed_time'] = 'Dibatalkan: '.$reason;
                break;
            }
        }
        unset($reservation);

        $this->data->saveState($state);

        return redirect()
            ->route('reservations.show', $code)
            ->with('toast', [
                'icon' => 'icons/check-20.svg',
                'title' => 'Reservasi dibatalkan',
                'message' => "Jadwal untuk {$code} telah dilepas kembali.",
            ]);
    }

    private function storeUploadedProof(Request $request, string $code): ?string
    {
        if (! $request->hasFile('payment_proof')) {
            return null;
        }

        $file = $request->file('payment_proof');
        if ($file === null || ! $file->isValid()) {
            return null;
        }

        $dir = public_path('uploads/payments');
        File::ensureDirectoryExists($dir);
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = $code.'-'.time().'.'.$ext;
        $file->move($dir, $filename);

        return 'uploads/payments/'.$filename;
    }
}
