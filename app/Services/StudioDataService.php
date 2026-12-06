<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Session;

class StudioDataService
{
    private const SESSION_KEY = 'studioku_state_v2';

    /**
     * Retrieve or initialize the full application state in session.
     *
     * @return array<string, mixed>
     */
    public function state(): array
    {
        if (! Session::has(self::SESSION_KEY)) {
            Session::put(self::SESSION_KEY, $this->defaultState());
        }

        return Session::get(self::SESSION_KEY);
    }

    /**
     * Persist updated state to session.
     *
     * @param  array<string, mixed>  $state
     */
    public function saveState(array $state): void
    {
        Session::put(self::SESSION_KEY, $state);
    }

    /**
     * Get currently signed-in customer user, or null if guest.
     *
     * @return array<string, mixed>|null
     */
    public function currentCustomer(): ?array
    {
        $state = $this->state();

        if (! ($state['auth']['logged_in'] ?? false)) {
            return null;
        }

        return $state['customer'];
    }

    /**
     * Get payment bank accounts & QRIS details.
     *
     * @return array<string, mixed>
     */
    public function paymentChannels(): array
    {
        return [
            'banks' => [
                [
                    'bank' => 'Bank BCA',
                    'account_number' => '1234-5678-90',
                    'account_holder' => 'Studio Positif (StudioKu)',
                ],
                [
                    'bank' => 'Bank Mandiri',
                    'account_number' => '9876-5432-10',
                    'account_holder' => 'Studio Positif (StudioKu)',
                ],
            ],
            'qris' => [
                'merchant' => 'STUDIO POSITIF BANDUNG',
                'nmid' => 'ID1020304050607',
                'image' => 'images/qris-studiopositif.svg',
            ],
        ];
    }

    /**
     * Calculate financial summary metrics across all reservations.
     *
     * @return array<string, int>
     */
    public function financialSummary(): array
    {
        $reservations = $this->reservations();
        $paidTotal = 0;
        $paidCount = 0;
        $pendingTotal = 0;
        $pendingCount = 0;
        $unpaidTotal = 0;
        $unpaidCount = 0;

        foreach ($reservations as $res) {
            if ($res['status'] === 'Dibatalkan') {
                continue;
            }

            $paymentStatus = $res['payment_status'] ?? 'Belum Dibayar';
            $amount = (int) ($res['total'] ?? 0);

            if ($paymentStatus === 'Sudah Masuk') {
                $paidTotal += $amount;
                $paidCount++;
            } elseif ($paymentStatus === 'Menunggu Verifikasi') {
                $pendingTotal += $amount;
                $pendingCount++;
            } else {
                $unpaidTotal += $amount;
                $unpaidCount++;
            }
        }

        return [
            'paid_total' => $paidTotal,
            'paid_count' => $paidCount,
            'pending_total' => $pendingTotal,
            'pending_count' => $pendingCount,
            'unpaid_total' => $unpaidTotal,
            'unpaid_count' => $unpaidCount,
            'gross_total' => $paidTotal + $pendingTotal + $unpaidTotal,
        ];
    }

    /**
     * Get all studios.
     *
     * @return array<int, array<string, mixed>>
     */
    public function studios(): array
    {
        return $this->state()['studios'];
    }

    /**
     * Find a single studio by slug.
     *
     * @return array<string, mixed>|null
     */
    public function findStudio(string $slug): ?array
    {
        foreach ($this->studios() as $studio) {
            if ($studio['slug'] === $slug) {
                return $studio;
            }
        }

        return null;
    }

    /**
     * Get all reservations.
     *
     * @return array<int, array<string, mixed>>
     */
    public function reservations(): array
    {
        return $this->state()['reservations'];
    }

    /**
     * Find a reservation by its code.
     *
     * @return array<string, mixed>|null
     */
    public function findReservation(string $code): ?array
    {
        foreach ($this->reservations() as $reservation) {
            if ($reservation['code'] === $code) {
                return $reservation;
            }
        }

        return null;
    }

    /**
     * Get all damage reports.
     *
     * @return array<int, array<string, mixed>>
     */
    public function damageReports(): array
    {
        return $this->state()['damage_reports'];
    }

    /**
     * Get all inventory items.
     *
     * @return array<int, array<string, mixed>>
     */
    public function inventory(): array
    {
        return $this->state()['inventory'];
    }

    /**
     * Get blocked schedule entries.
     *
     * @return array<int, array<string, mixed>>
     */
    public function blockedSlots(): array
    {
        return $this->state()['blocked_slots'];
    }

    /**
     * Compute slot statuses for each studio on a given day key.
     *
     * @return array<string, array<string, string>>
     */
    public function scheduleMatrix(string $dayKey): array
    {
        $times = ['10.00', '12.00', '14.00', '16.00', '18.00', '20.00'];
        $matrix = [];
        $state = $this->state();

        foreach ($state['studios'] as $studio) {
            $slug = $studio['slug'];
            foreach ($times as $time) {
                $status = 'Tersedia';

                foreach ($state['reservations'] as $res) {
                    if (
                        $res['studio_slug'] === $slug &&
                        $res['day_key'] === $dayKey &&
                        $res['start_time'] === $time &&
                        in_array($res['status'], ['Dikonfirmasi', 'Menunggu'], true)
                    ) {
                        $status = 'Dipesan';
                        break;
                    }
                }

                foreach ($state['blocked_slots'] as $block) {
                    if (
                        $block['studio_slug'] === $slug &&
                        $block['day_key'] === $dayKey &&
                        $block['time'] === $time
                    ) {
                        $status = 'Diblokir';
                        break;
                    }
                }

                $matrix[$slug][$time] = $status;
            }
        }

        return $matrix;
    }

    /**
     * Default seed data aligned across every Figma screen.
     *
     * @return array<string, mixed>
     */
    private function defaultState(): array
    {
        return [
            'auth' => [
                'logged_in' => true,
                'admin_logged_in' => true,
            ],
            'customer' => [
                'name' => 'Andi Pratama',
                'initials' => 'AP',
                'email' => 'andi.pratama@email.com',
                'whatsapp' => '0812-8899-0011',
                'band' => 'Nada Senja',
                'joined' => 'Bergabung Oktober 2026',
                'email_notifications' => true,
            ],
            'admin' => [
                'name' => 'Admin StudioKu',
                'email' => 'admin@studioku.id',
            ],
            'studios' => [
                [
                    'slug' => 'studio-a',
                    'name' => 'Studio A — Amplify',
                    'short_name' => 'A — Amplify',
                    'category' => 'Studio band',
                    'status' => 'Tersedia',
                    'active' => true,
                    'capacity' => 6,
                    'area' => '24 m²',
                    'facilities' => ['AC', 'Wi-Fi'],
                    'facilities_text' => 'AC · Wi-Fi',
                    'summary_line_1' => '6 orang · AC · Wi-Fi',
                    'summary_line_2' => 'Drum Pearl · Marshall · Yamaha PA',
                    'home_line_2' => 'bass elektrik - Keyboard - Gitar Elektrik - Gitar Akustik - drum',
                    'description' => 'Ruang latihan band dengan akustik seimbang dan peralatan lengkap. Nyaman untuk latihan rutin, jamming, dan persiapan tampil.',
                    'hours' => '10.00–22.00 WIB',
                    'price' => 80000,
                    'image' => 'images/studio-a.png',
                    'booked_hours_today' => 8,
                    'equipment' => [
                        ['name' => 'Drum set', 'spec' => 'Pearl Export + cymbal', 'qty' => '1 set'],
                        ['name' => 'Amplifier gitar', 'spec' => 'Marshall MG100', 'qty' => '2 unit'],
                        ['name' => 'Amplifier bass', 'spec' => 'Hartke HD150', 'qty' => '1 unit'],
                        ['name' => 'Mikrofon', 'spec' => 'Shure SM58', 'qty' => '3 unit'],
                        ['name' => 'Sound system', 'spec' => 'Yamaha PA + mixer', 'qty' => '1 set'],
                    ],
                ],
                [
                    'slug' => 'studio-b',
                    'name' => 'Studio B — Rhythm',
                    'short_name' => 'B — Rhythm',
                    'category' => 'Studio latihan',
                    'status' => 'Tersedia',
                    'active' => true,
                    'capacity' => 4,
                    'area' => '18 m²',
                    'facilities' => ['AC', 'Wi-Fi'],
                    'facilities_text' => 'AC · Wi-Fi',
                    'summary_line_1' => '4 orang · AC · Wi-Fi',
                    'summary_line_2' => 'Drum Yamaha · Roland · Mixer 8 ch',
                    'home_line_2' => 'Drum Yamaha · Roland · Mixer 8 ch',
                    'description' => 'Studio latihan ringkas dan nyaman untuk trio atau kuartet dengan tata suara bersih dan monitor responsif.',
                    'hours' => '10.00–22.00 WIB',
                    'price' => 80000,
                    'image' => 'images/studio-b.png',
                    'booked_hours_today' => 6,
                    'equipment' => [
                        ['name' => 'Drum set', 'spec' => 'Yamaha Stage Custom', 'qty' => '1 set'],
                        ['name' => 'Keyboard', 'spec' => 'Roland XPS-10', 'qty' => '1 unit'],
                        ['name' => 'Mixer', 'spec' => 'Mackie 8 Channel', 'qty' => '1 unit'],
                        ['name' => 'Mikrofon', 'spec' => 'Shure SM58 · MIC-04', 'qty' => '2 unit'],
                    ],
                ],
                [
                    'slug' => 'studio-c',
                    'name' => 'Studio C — Session',
                    'short_name' => 'C — Session',
                    'category' => 'Studio premium',
                    'status' => 'Tersedia',
                    'active' => true,
                    'capacity' => 8,
                    'area' => '32 m²',
                    'facilities' => ['AC', 'Wi-Fi', 'Rekaman stereo', 'Parkir luas'],
                    'facilities_text' => 'AC · Wi-Fi · Rekaman stereo',
                    'summary_line_1' => '8 orang · AC · Wi-Fi',
                    'summary_line_2' => 'Drum Tama · Fender · Rekaman stereo',
                    'home_line_2' => 'Drum Tama · Fender · Rekaman stereo',
                    'description' => 'Ruang premium berkapasitas besar untuk full band, aransemen, dan kebutuhan rekaman live stereo.',
                    'hours' => '10.00–22.00 WIB',
                    'price' => 80000,
                    'image' => 'images/studio-c.png',
                    'booked_hours_today' => 10,
                    'equipment' => [
                        ['name' => 'Drum set', 'spec' => 'Tama Superstar Classic', 'qty' => '1 set'],
                        ['name' => 'Amplifier gitar', 'spec' => 'Fender Twin Reverb', 'qty' => '2 unit'],
                        ['name' => 'Recorder', 'spec' => 'Zoom LiveTrak Stereo', 'qty' => '1 unit'],
                        ['name' => 'Mikrofon', 'spec' => 'Sennheiser e835', 'qty' => '4 unit'],
                    ],
                ],
            ],
            'reservations' => [
                [
                    'code' => 'RSV-261102-024',
                    'studio_slug' => 'studio-a',
                    'studio_name' => 'Studio A — Amplify',
                    'studio_short' => 'A — Amplify',
                    'day_key' => '2026-11-02',
                    'date_full' => 'Senin, 2 November 2026',
                    'date_short' => '2 Nov',
                    'start_time' => '18.00',
                    'end_time' => '20.00',
                    'duration' => 2,
                    'rate' => 80000,
                    'total' => 160000,
                    'status' => 'Dikonfirmasi',
                    'payment_method' => 'Transfer Bank BCA (1234-5678-90)',
                    'payment_status' => 'Sudah Masuk',
                    'payment_proof' => 'images/sample-bukti-transfer.svg',
                    'payment_uploaded_at' => '1 Nov 2026 · 14.25 WIB',
                    'payment_verified_at' => '1 Nov 2026 · 14.35 WIB',
                    'customer_name' => 'Andi Pratama',
                    'band_name' => 'Nada Senja',
                    'email' => 'andi.pratama@email.com',
                    'whatsapp' => '0812-8899-0011',
                    'notes' => 'Mohon siapkan 3 mikrofon untuk latihan vokal.',
                    'created_at' => '1 November 2026',
                    'created_time' => '1 Nov 2026 · 14.20 WIB',
                    'confirmed_time' => '1 Nov 2026 · 14.35 WIB',
                    'cancel_deadline' => '2 Nov, 12.00 WIB',
                    'is_upcoming' => true,
                    'admin_note' => 'Sudah disiapkan 3 mikrofon Shure SM58. Transfer BCA terverifikasi.',
                ],
                [
                    'code' => 'RSV-261104-025',
                    'studio_slug' => 'studio-b',
                    'studio_name' => 'Studio B — Rhythm',
                    'studio_short' => 'B — Rhythm',
                    'day_key' => '2026-11-04',
                    'date_full' => 'Rabu, 4 November 2026',
                    'date_short' => '4 Nov',
                    'start_time' => '16.00',
                    'end_time' => '18.00',
                    'duration' => 2,
                    'rate' => 80000,
                    'total' => 160000,
                    'status' => 'Menunggu',
                    'payment_method' => 'QRIS Studio Positif',
                    'payment_status' => 'Menunggu Verifikasi',
                    'payment_proof' => 'images/sample-bukti-transfer.svg',
                    'payment_uploaded_at' => '2 Nov 2026 · 09.12 WIB',
                    'payment_verified_at' => null,
                    'customer_name' => 'Andi Pratama',
                    'band_name' => 'Nada Senja',
                    'email' => 'andi.pratama@email.com',
                    'whatsapp' => '0812-8899-0011',
                    'notes' => 'Latihan persiapan akustik.',
                    'created_at' => '2 November 2026',
                    'created_time' => '2 Nov 2026 · 09.10 WIB',
                    'confirmed_time' => 'Menunggu konfirmasi admin',
                    'cancel_deadline' => '4 Nov, 10.00 WIB',
                    'is_upcoming' => true,
                    'admin_note' => '',
                ],
                [
                    'code' => 'RSV-261102-023',
                    'studio_slug' => 'studio-c',
                    'studio_name' => 'Studio C — Session',
                    'studio_short' => 'C — Session',
                    'day_key' => '2026-11-02',
                    'date_full' => 'Senin, 2 November 2026',
                    'date_short' => '2 Nov',
                    'start_time' => '14.00',
                    'end_time' => '16.00',
                    'duration' => 2,
                    'rate' => 80000,
                    'total' => 160000,
                    'status' => 'Selesai',
                    'payment_method' => 'Transfer Bank Mandiri (9876-5432-10)',
                    'payment_status' => 'Sudah Masuk',
                    'payment_proof' => 'images/sample-bukti-transfer.svg',
                    'payment_uploaded_at' => '30 Okt 2026 · 11.05 WIB',
                    'payment_verified_at' => '30 Okt 2026 · 11.20 WIB',
                    'customer_name' => 'Rani Putri',
                    'band_name' => 'Senja Akustik',
                    'email' => 'rani.putri@email.com',
                    'whatsapp' => '0813-4455-6677',
                    'notes' => 'Sesi rekaman demo.',
                    'created_at' => '30 Oktober 2026',
                    'created_time' => '30 Okt 2026 · 11.00 WIB',
                    'confirmed_time' => '30 Okt 2026 · 11.20 WIB',
                    'cancel_deadline' => 'Sesi selesai',
                    'is_upcoming' => false,
                    'admin_note' => 'Sesi berjalan lancar.',
                ],
                [
                    'code' => 'RSV-261025-018',
                    'studio_slug' => 'studio-b',
                    'studio_name' => 'Studio B — Rhythm',
                    'studio_short' => 'B — Rhythm',
                    'day_key' => '2026-10-25',
                    'date_full' => 'Minggu, 25 Oktober 2026',
                    'date_short' => '25 Okt',
                    'start_time' => '18.00',
                    'end_time' => '20.00',
                    'duration' => 2,
                    'rate' => 80000,
                    'total' => 160000,
                    'status' => 'Selesai',
                    'payment_method' => 'QRIS Studio Positif',
                    'payment_status' => 'Sudah Masuk',
                    'payment_proof' => 'images/sample-bukti-transfer.svg',
                    'payment_uploaded_at' => '24 Okt 2026 · 10.18 WIB',
                    'payment_verified_at' => '24 Okt 2026 · 10.30 WIB',
                    'customer_name' => 'Andi Pratama',
                    'band_name' => 'Nada Senja',
                    'email' => 'andi.pratama@email.com',
                    'whatsapp' => '0812-8899-0011',
                    'notes' => 'Latihan rutin mingguan.',
                    'created_at' => '24 Oktober 2026',
                    'created_time' => '24 Okt 2026 · 10.15 WIB',
                    'confirmed_time' => '24 Okt 2026 · 10.30 WIB',
                    'cancel_deadline' => 'Sesi selesai',
                    'is_upcoming' => false,
                    'admin_note' => 'Sesi selesai tepat waktu.',
                ],
                [
                    'code' => 'RSV-261025-017',
                    'studio_slug' => 'studio-a',
                    'studio_name' => 'Studio A — Amplify',
                    'studio_short' => 'A — Amplify',
                    'day_key' => '2026-10-25',
                    'date_full' => 'Minggu, 25 Oktober 2026',
                    'date_short' => '25 Okt',
                    'start_time' => '12.00',
                    'end_time' => '14.00',
                    'duration' => 2,
                    'rate' => 80000,
                    'total' => 160000,
                    'status' => 'Dibatalkan',
                    'payment_method' => 'Transfer Bank BCA (1234-5678-90)',
                    'payment_status' => 'Belum Dibayar',
                    'payment_proof' => null,
                    'payment_uploaded_at' => null,
                    'payment_verified_at' => null,
                    'customer_name' => 'Andi Pratama',
                    'band_name' => 'Nada Senja',
                    'email' => 'andi.pratama@email.com',
                    'whatsapp' => '0812-8899-0011',
                    'notes' => 'Jadwal latihan berubah.',
                    'created_at' => '23 Oktober 2026',
                    'created_time' => '23 Okt 2026 · 16.00 WIB',
                    'confirmed_time' => 'Dibatalkan pelanggan',
                    'cancel_deadline' => 'Dibatalkan',
                    'is_upcoming' => false,
                    'admin_note' => 'Slot sudah dilepas kembali.',
                ],
            ],
            'blocked_slots' => [
                [
                    'id' => 'BLK-001',
                    'studio_slug' => 'studio-b',
                    'studio_name' => 'Studio B — Rhythm',
                    'day_key' => '2026-11-02',
                    'date_label' => '2 Nov 2026',
                    'time' => '16.00',
                    'time_range' => '16.00–18.00 WIB',
                    'reason' => 'Perawatan mikrofon dan kalibrasi mixer',
                ],
                [
                    'id' => 'BLK-002',
                    'studio_slug' => 'studio-c',
                    'studio_name' => 'Studio C — Session',
                    'day_key' => '2026-11-03',
                    'date_label' => '3 Nov 2026',
                    'time' => '10.00',
                    'time_range' => '10.00–12.00 WIB',
                    'reason' => 'Pembersihan akustik ruangan',
                ],
            ],
            'damage_reports' => [
                [
                    'code' => 'LPR-028',
                    'reservation_code' => 'RSV-261102-023',
                    'studio_slug' => 'studio-c',
                    'studio_label' => 'C — Session / DRM-03',
                    'studio_name' => 'Studio C — Session',
                    'equipment' => 'Pedal drum · DRM-03',
                    'summary' => 'LPR-028 · Pedal drum / Studio C',
                    'reporter' => 'Rani Putri',
                    'date' => '2 Nov 2026',
                    'status' => 'Dilaporkan',
                    'description' => 'Pegas pedal bass drum terasa kendur dan berdecit saat dimainkan cepat.',
                    'photo' => 'images/studio-c.png',
                    'technician' => 'Teknisi Budi',
                    'inventory_action' => 'Perlu pengecekan',
                    'admin_note' => 'Menunggu jadwal pemeriksaan teknisi sore ini.',
                    'timeline' => [
                        ['step' => '01', 'title' => 'Laporan dikirim pelanggan', 'time' => '2 Nov 2026 · 09.15 WIB'],
                        ['step' => '02', 'title' => 'Menunggu verifikasi admin', 'time' => 'Sedang antre'],
                        ['step' => '03', 'title' => 'Tindak lanjut teknisi', 'time' => 'Belum dimulai'],
                    ],
                ],
                [
                    'code' => 'LPR-026',
                    'reservation_code' => 'RSV-261025-018',
                    'studio_slug' => 'studio-b',
                    'studio_label' => 'B — Rhythm / MIC-04',
                    'studio_name' => 'Studio B — Rhythm',
                    'equipment' => 'Mikrofon Shure SM58 · MIC-04',
                    'summary' => 'LPR-026 · Mikrofon MIC-04 / Studio B',
                    'reporter' => 'Andi Pratama',
                    'date' => '25 Okt 2026',
                    'status' => 'Diproses',
                    'description' => 'Suara mikrofon terputus-putus saat kabel digerakkan. Sudah mencoba kabel lain, masalah tetap muncul.',
                    'photo' => 'images/studio-b.png',
                    'technician' => 'Teknisi Budi',
                    'inventory_action' => 'Ganti konektor XLR',
                    'admin_note' => 'Unit MIC-04 sedang diperiksa bagian soket XLR.',
                    'timeline' => [
                        ['step' => '01', 'title' => 'Laporan dikirim pelanggan', 'time' => '25 Okt 2026 · 20.15 WIB'],
                        ['step' => '02', 'title' => 'Ditinjau & ditugaskan ke teknisi', 'time' => '26 Okt 2026 · 09.30 WIB'],
                        ['step' => '03', 'title' => 'Dalam perbaikan', 'time' => 'Estimasi selesai 2 Nov 2026'],
                    ],
                ],
                [
                    'code' => 'LPR-019',
                    'reservation_code' => 'RSV-261025-017',
                    'studio_slug' => 'studio-a',
                    'studio_label' => 'A — Amplify / AMP-01',
                    'studio_name' => 'Studio A — Amplify',
                    'equipment' => 'Amplifier Gitar Marshall · AMP-01',
                    'summary' => 'LPR-019 · Amplifier AMP-01 / Studio A',
                    'reporter' => 'Andi Pratama',
                    'date' => '18 Okt 2026',
                    'status' => 'Selesai Diperbaiki',
                    'description' => 'Potensiometer gain berbunyi kresek saat diputar.',
                    'photo' => 'images/studio-a.png',
                    'technician' => 'Teknisi Dimas',
                    'inventory_action' => 'Pembersihan contact cleaner',
                    'admin_note' => 'Sudah dibersihkan dan diuji coba normal.',
                    'timeline' => [
                        ['step' => '01', 'title' => 'Laporan dikirim pelanggan', 'time' => '18 Okt 2026 · 16.40 WIB'],
                        ['step' => '02', 'title' => 'Pembersihan potensiometer', 'time' => '19 Okt 2026 · 11.00 WIB'],
                        ['step' => '03', 'title' => 'Selesai diperbaiki & siap pakai', 'time' => '19 Okt 2026 · 15.10 WIB'],
                    ],
                ],
            ],
            'inventory' => [
                [
                    'code' => 'DRM-01',
                    'name' => 'Drum Pearl Export + Cymbal',
                    'category' => 'Drum & Perkusi',
                    'qty' => '1 set',
                    'studio_slug' => 'studio-a',
                    'studio_name' => 'Studio A — Amplify',
                    'condition' => 'Baik',
                    'note' => 'Head snare diganti Oktober 2026.',
                    'next_service' => '15 Desember 2026',
                ],
                [
                    'code' => 'AMP-01',
                    'name' => 'Marshall MG100 Combo',
                    'category' => 'Amplifier',
                    'qty' => '2 unit',
                    'studio_slug' => 'studio-a',
                    'studio_name' => 'Studio A — Amplify',
                    'condition' => 'Baik',
                    'note' => 'Potensiometer dibersihkan 19 Okt 2026.',
                    'next_service' => '20 Januari 2027',
                ],
                [
                    'code' => 'MIC-04',
                    'name' => 'Mikrofon Shure SM58',
                    'category' => 'Mikrofon',
                    'qty' => '1 unit',
                    'studio_slug' => 'studio-b',
                    'studio_name' => 'Studio B — Rhythm',
                    'condition' => 'Perlu servis',
                    'note' => 'Konektor XLR longgar (terkait LPR-026).',
                    'next_service' => '2 November 2026',
                ],
                [
                    'code' => 'KEY-02',
                    'name' => 'Keyboard Roland XPS-10',
                    'category' => 'Keyboard',
                    'qty' => '1 unit',
                    'studio_slug' => 'studio-b',
                    'studio_name' => 'Studio B — Rhythm',
                    'condition' => 'Baik',
                    'note' => 'Stand dan sustain pedal normal.',
                    'next_service' => '10 Desember 2026',
                ],
                [
                    'code' => 'DRM-03',
                    'name' => 'Pedal Drum Tama Iron Cobra',
                    'category' => 'Drum & Perkusi',
                    'qty' => '1 unit',
                    'studio_slug' => 'studio-c',
                    'studio_name' => 'Studio C — Session',
                    'condition' => 'Perlu servis',
                    'note' => 'Pegas perlu pelumasan (terkait LPR-028).',
                    'next_service' => '3 November 2026',
                ],
            ],
        ];
    }
}
