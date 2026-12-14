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
        $todayKey = $this->data->nowWib()->format('Y-m-d');
        $selectedSlug = (string) $request->query('studio', 'studio-a');
        $selectedStudio = $this->data->findStudio($selectedSlug) ?? $studios[0];
        $selectedDateInput = (string) old('date', $request->query('date', $todayKey));
        $dateMeta = $this->data->resolveDateMeta($selectedDateInput);
        $calendar = $this->data->monthCalendar($dateMeta['key']);
        $selectedStart = (string) $request->query('start_time', '16.00');
        $customer = $this->data->currentCustomer() ?? $this->data->state()['customer'];

        return view('reservations.create', [
            'studios' => $studios,
            'calendar' => $calendar,
            'days' => $calendar['days'],
            'operatingHours' => $this->data->operatingHours(),
            'selectedStudio' => $selectedStudio,
            'selectedDateKey' => $dateMeta['key'],
            'selectedDate' => $dateMeta['long'],
            'selectedDateFull' => $dateMeta['full'],
            'selectedDateShort' => $dateMeta['short'],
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
            'payment_method' => ['required', 'string', 'in:Cash,QRIS,Transfer Bank'],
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
            'payment_method.in' => 'Pilih metode pembayaran Cash, QRIS, atau Transfer Bank.',
            'payment_proof.mimes' => 'Bukti transaksi harus berformat JPG, PNG, atau PDF.',
            'agree.accepted' => 'Kamu harus menyetujui syarat reservasi dan kebijakan pembatalan.',
        ]);

        $studio = $this->data->findStudio($validated['studio_slug']) ?? $this->data->studios()[0];
        $dateMeta = $this->data->resolveDateMeta($validated['date']);
        $startHour = (int) explode('.', $validated['start_time'])[0];
        $endHour = $startHour + (int) $validated['duration'];

        if ($startHour < StudioDataService::OPEN_HOUR || $endHour > StudioDataService::CLOSE_HOUR) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'start_time' => 'Jam operasional Studio Positif adalah 10.00–23.00 WIB. Pilih jam mulai atau durasi agar selesai maksimal 23.00 WIB.',
                ]);
        }

        $conflict = $this->data->findReservationConflict(
            $studio['slug'],
            $dateMeta['key'],
            $validated['start_time'],
            (int) $validated['duration'],
            $validated['email'],
            $validated['whatsapp']
        );

        if ($conflict !== null) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    $conflict['field'] => $conflict['message'],
                    'duplicate' => $conflict['message'],
                ]);
        }

        $startHour = (int) explode('.', $validated['start_time'])[0];
        $endTime = str_pad((string) ($startHour + (int) $validated['duration']), 2, '0', STR_PAD_LEFT).'.00';
        $total = $studio['price'] * (int) $validated['duration'];

        $state = $this->data->state();
        $now = $this->data->nowWib();
        $nextNumber = count($state['reservations']) + 21;
        $code = 'RSV-'.$now->format('ymd').'-0'.$nextNumber;

        $proofPath = $this->storeUploadedProof($request, $code);
        $hasProof = $proofPath !== null;
        $timestampWib = $this->data->formatTimestampWib($now);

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
            'payment_uploaded_at' => $hasProof ? $timestampWib : null,
            'payment_verified_at' => null,
            'customer_name' => $validated['customer_name'],
            'band_name' => ($validated['band_name'] ?? '') ?: '-',
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'notes' => ($validated['notes'] ?? '') ?: '-',
            'created_at' => $this->data->formatLongDate($now),
            'created_time' => $timestampWib,
            'confirmed_time' => 'Menunggu konfirmasi admin',
            'cancel_deadline' => $dateMeta['short'].', 10.00 WIB',
            'is_upcoming' => true,
            'admin_note' => '',
        ];

        array_unshift($state['reservations'], $newReservation);
        $this->data->saveState($state);

        $toastMessage = match (true) {
            $hasProof => "Kode {$code} & bukti transaksi tersimpan. Menunggu verifikasi admin.",
            $validated['payment_method'] === 'Cash' => "Kode {$code} tersimpan. Silakan lakukan pembayaran Cash saat tiba di Studio Positif.",
            default => "Kode {$code} tersimpan. Silakan unggah bukti pembayaran di halaman detail.",
        };

        return redirect()
            ->route('reservations.show', $code)
            ->with('toast', [
                'icon' => 'icons/circle-check-20.svg',
                'title' => 'Reservasi berhasil dibuat',
                'message' => $toastMessage,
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
            'payment_method' => ['required', 'string', 'in:Cash,QRIS,Transfer Bank'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,svg,pdf', 'max:5120'],
        ], [
            'payment_proof.mimes' => 'Bukti transaksi harus berformat JPG, PNG, atau PDF.',
        ]);

        if ($validated['payment_method'] !== 'Cash' && ! $request->hasFile('payment_proof')) {
            return redirect()
                ->back()
                ->withErrors(['payment_proof' => 'Pilih file bukti transaksi terlebih dahulu untuk pembayaran QRIS / Transfer Bank.']);
        }

        $proofPath = $this->storeUploadedProof($request, $code);
        $timestampWib = $this->data->formatTimestampWib();
        $state = $this->data->state();

        foreach ($state['reservations'] as &$reservation) {
            if ($reservation['code'] === $code) {
                $reservation['payment_method'] = $validated['payment_method'];
                if ($proofPath !== null) {
                    $reservation['payment_proof'] = $proofPath;
                    $reservation['payment_status'] = 'Menunggu Verifikasi';
                    $reservation['payment_uploaded_at'] = $timestampWib;
                    $reservation['payment_verified_at'] = null;
                } elseif ($validated['payment_method'] === 'Cash') {
                    $reservation['payment_status'] = 'Belum Dibayar';
                }
                break;
            }
        }
        unset($reservation);

        $this->data->saveState($state);

        return redirect()
            ->route('reservations.show', $code)
            ->with('toast', [
                'icon' => 'icons/circle-check-20.svg',
                'title' => $validated['payment_method'] === 'Cash' && $proofPath === null
                    ? 'Metode pembayaran diperbarui ke Cash'
                    : 'Bukti transaksi diunggah',
                'message' => $validated['payment_method'] === 'Cash' && $proofPath === null
                    ? "Pembayaran untuk {$code} diset ke Cash (bayar tunai di Studio Positif)."
                    : "Bukti pembayaran untuk {$code} menunggu verifikasi admin.",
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
