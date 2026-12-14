<?php

declare(strict_types=1);

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class StudioDataService
{
    private const SESSION_KEY = 'studioku_state_v3';

    public const STUDIO_ADDRESS = 'Kec. Sukajadi, Pekanbaru, Riau';

    public const STUDIO_NAME = 'Studio Positif';

    public const OPEN_HOUR = 10;

    public const CLOSE_HOUR = 23;

    public const PAYMENT_METHODS = [
        'Cash',
        'QRIS',
        'Transfer Bank',
    ];

    /**
     * Studio start time slots from 10.00 WIB until closing at 23.00 WIB.
     *
     * @return array<int, string>
     */
    public function operatingHours(): array
    {
        $slots = [];
        for ($hour = self::OPEN_HOUR; $hour < self::CLOSE_HOUR; $hour++) {
            $slots[] = str_pad((string) $hour, 2, '0', STR_PAD_LEFT).'.00';
        }

        return $slots;
    }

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
     * Get payment methods, cash instructions, bank accounts & QRIS details.
     *
     * @return array<string, mixed>
     */
    public function paymentChannels(): array
    {
        return [
            'methods' => [
                [
                    'value' => 'Cash',
                    'label' => 'Cash (Bayar Tunai di Studio)',
                    'description' => 'Bayar langsung di meja kasir Studio Positif saat tiba sebelum sesi dimulai.',
                ],
                [
                    'value' => 'QRIS',
                    'label' => 'QRIS Studio Positif',
                    'description' => 'Scan QRIS resmi Studio Positif dan unggah bukti transaksi.',
                ],
                [
                    'value' => 'Transfer Bank',
                    'label' => 'Transfer Bank (BCA / Mandiri)',
                    'description' => 'Transfer ke rekening resmi Studio Positif lalu unggah bukti transfer.',
                ],
            ],
            'cash' => [
                'title' => 'Pembayaran Tunai (Cash)',
                'location' => 'Kasir Studio Positif · '.self::STUDIO_ADDRESS,
                'note' => 'Tunjukkan kode reservasi di kasir dan bayar tunai sebelum sesi latihan dimulai.',
            ],
            'banks' => [
                [
                    'bank' => 'Bank BCA',
                    'account_number' => '1234-5678-90',
                    'account_holder' => 'Studio Positif',
                ],
                [
                    'bank' => 'Bank Mandiri',
                    'account_number' => '9876-5432-10',
                    'account_holder' => 'Studio Positif',
                ],
            ],
            'qris' => [
                'merchant' => 'STUDIO POSITIF PEKANBARU',
                'nmid' => 'ID1020304050607',
                'image' => 'images/qris-studiopositif.svg',
            ],
        ];
    }

    /**
     * Current real-time timestamp in Pekanbaru / WIB timezone.
     */
    public function nowWib(): Carbon
    {
        return Carbon::now('Asia/Jakarta');
    }

    public function formatFullDate(Carbon $date): string
    {
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return $days[$date->dayOfWeek].', '.$this->formatLongDate($date);
    }

    public function formatLongDate(Carbon $date): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return $date->day.' '.$months[$date->month].' '.$date->year;
    }

    public function formatShortDate(Carbon $date): string
    {
        $shortMonths = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        return $date->day.' '.$shortMonths[$date->month];
    }

    public function formatTimestampWib(?Carbon $date = null): string
    {
        $dt = $date ?? $this->nowWib();

        return $this->formatShortDate($dt).' '.$dt->year.' · '.$dt->format('H.i').' WIB';
    }

    /**
     * Build a rolling list of upcoming real-time days starting today.
     *
     * @return array<int, array<string, string>>
     */
    public function upcomingDays(int $count = 7): array
    {
        $shortDays = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $start = $this->nowWib()->startOfDay();
        $days = [];

        for ($i = 0; $i < $count; $i++) {
            $dt = $start->copy()->addDays($i);
            $long = $this->formatLongDate($dt);
            $days[] = [
                'key' => $dt->format('Y-m-d'),
                'pill' => $shortDays[$dt->dayOfWeek].' '.$dt->day,
                'full' => $this->formatFullDate($dt),
                'long' => $long,
                'short' => $long,
                'compact' => $this->formatShortDate($dt),
            ];
        }

        return $days;
    }

    /**
     * Human-readable date range label for a list of day entries.
     *
     * @param  array<int, array<string, string>>  $days
     */
    public function weekRangeLabel(array $days): string
    {
        if (empty($days)) {
            return $this->formatLongDate($this->nowWib());
        }

        $first = Carbon::parse($days[0]['key'], 'Asia/Jakarta');
        $last = Carbon::parse($days[count($days) - 1]['key'], 'Asia/Jakarta');

        if ($first->month === $last->month && $first->year === $last->year) {
            return $first->day.'–'.$this->formatLongDate($last);
        }

        return $this->formatShortDate($first).' '.$first->year.' – '.$this->formatShortDate($last).' '.$last->year;
    }

    /**
     * Build a full-month calendar from day 1 through the last day (28/29/30/31).
     *
     * @return array{
     *     year: int,
     *     month: int,
     *     month_label: string,
     *     range_label: string,
     *     prev_month_day: string,
     *     next_month_day: string,
     *     leading_empty: int,
     *     days: array<int, array<string, int|string>>
     * }
     */
    public function monthCalendar(?string $referenceDayKey = null): array
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $weekdays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $shortDays = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

        $ref = $this->nowWib()->startOfDay();
        if ($referenceDayKey !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($referenceDayKey)) === 1) {
            $ref = Carbon::parse(trim($referenceDayKey), 'Asia/Jakarta')->startOfDay();
        }

        $firstOfMonth = $ref->copy()->startOfMonth();
        $daysInMonth = $firstOfMonth->daysInMonth;
        $leadingEmpty = ($firstOfMonth->dayOfWeek + 6) % 7; // Monday = 0 .. Sunday = 6
        $days = [];

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dt = $firstOfMonth->copy()->day($d);
            $long = $this->formatLongDate($dt);
            $days[] = [
                'key' => $dt->format('Y-m-d'),
                'day_num' => $d,
                'weekday' => $weekdays[$dt->dayOfWeek],
                'short_weekday' => $shortDays[$dt->dayOfWeek],
                'pill' => $shortDays[$dt->dayOfWeek].' '.$d,
                'full' => $this->formatFullDate($dt),
                'long' => $long,
                'short' => $long,
                'compact' => $this->formatShortDate($dt),
            ];
        }

        return [
            'year' => $firstOfMonth->year,
            'month' => $firstOfMonth->month,
            'month_label' => $months[$firstOfMonth->month].' '.$firstOfMonth->year,
            'range_label' => '1–'.$daysInMonth.' '.$months[$firstOfMonth->month].' '.$firstOfMonth->year,
            'prev_month_day' => $firstOfMonth->copy()->subMonth()->format('Y-m-d'),
            'next_month_day' => $firstOfMonth->copy()->addMonth()->format('Y-m-d'),
            'leading_empty' => $leadingEmpty,
            'days' => $days,
        ];
    }

    /**
     * Resolve user-submitted date (Y-m-d or Indonesian text) into standard date metadata.
     *
     * @return array{key: string, full: string, long: string, short: string}
     */
    public function resolveDateMeta(string $input): array
    {
        $trimmed = trim($input);
        foreach ($this->upcomingDays(14) as $day) {
            if ($trimmed === $day['key'] || $trimmed === $day['long'] || $trimmed === $day['full']) {
                return [
                    'key' => $day['key'],
                    'full' => $day['full'],
                    'long' => $day['long'],
                    'short' => $day['compact'],
                ];
            }
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $trimmed) === 1) {
            $parsed = Carbon::parse($trimmed, 'Asia/Jakarta');

            return [
                'key' => $parsed->format('Y-m-d'),
                'full' => $this->formatFullDate($parsed),
                'long' => $this->formatLongDate($parsed),
                'short' => $this->formatShortDate($parsed),
            ];
        }

        $monthMap = [
            'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
            'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
            'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
        ];
        $clean = preg_replace('/^[A-Za-z]+,\s*/', '', $trimmed) ?? $trimmed;
        if (preg_match('/^(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})$/', $clean, $matches) === 1) {
            $monthNum = $monthMap[strtolower($matches[2])] ?? null;
            if ($monthNum !== null) {
                $parsed = Carbon::createFromDate((int) $matches[3], $monthNum, (int) $matches[1], 'Asia/Jakarta');

                return [
                    'key' => $parsed->format('Y-m-d'),
                    'full' => $this->formatFullDate($parsed),
                    'long' => $this->formatLongDate($parsed),
                    'short' => $this->formatShortDate($parsed),
                ];
            }
        }

        $today = $this->nowWib();

        return [
            'key' => $today->format('Y-m-d'),
            'full' => $this->formatFullDate($today),
            'long' => $this->formatLongDate($today),
            'short' => $this->formatShortDate($today),
        ];
    }

    /**
     * Check whether the customer already has an active reservation on the date
     * or if the requested studio time slot overlaps another booking/blocked slot.
     *
     * @return array{field: string, message: string}|null
     */
    public function findReservationConflict(
        string $studioSlug,
        string $dayKey,
        string $startTime,
        int $duration,
        string $email,
        string $whatsapp
    ): ?array {
        $normEmail = strtolower(trim($email));
        $normPhone = preg_replace('/\D+/', '', $whatsapp) ?? '';
        $reqStart = (int) explode('.', $startTime)[0];
        $reqEnd = $reqStart + $duration;
        $state = $this->state();

        foreach ($state['reservations'] as $res) {
            if (! in_array($res['status'], ['Dikonfirmasi', 'Menunggu'], true)) {
                continue;
            }

            $resEmail = strtolower(trim((string) ($res['email'] ?? '')));
            $resPhone = preg_replace('/\D+/', '', (string) ($res['whatsapp'] ?? '')) ?? '';
            $sameCustomer = ($normEmail !== '' && $resEmail === $normEmail)
                || ($normPhone !== '' && $resPhone !== '' && $resPhone === $normPhone);

            if ($sameCustomer && $res['day_key'] === $dayKey) {
                return [
                    'field' => 'customer_name',
                    'message' => "Reservasi sudah ada (already exists): {$res['customer_name']} sudah memiliki reservasi aktif pada {$res['date_full']} (Kode: {$res['code']}).",
                ];
            }

            if ($res['studio_slug'] === $studioSlug && $res['day_key'] === $dayKey) {
                $resStart = (int) explode('.', (string) $res['start_time'])[0];
                $resEnd = $resStart + (int) ($res['duration'] ?? 2);
                if ($reqStart < $resEnd && $reqEnd > $resStart) {
                    return [
                        'field' => 'start_time',
                        'message' => "Jadwal sudah terisi (already exists): {$res['studio_name']} pada {$res['date_full']} pukul {$res['start_time']}–{$res['end_time']} WIB sudah dipesan.",
                    ];
                }
            }
        }

        foreach ($state['blocked_slots'] as $block) {
            if ($block['studio_slug'] === $studioSlug && $block['day_key'] === $dayKey) {
                $blockStart = (int) explode('.', (string) $block['time'])[0];
                $blockEnd = $blockStart + 2;
                if ($reqStart < $blockEnd && $reqEnd > $blockStart) {
                    return [
                        'field' => 'start_time',
                        'message' => "Slot tidak tersedia: {$block['studio_name']} pada pukul {$block['time']} WIB sedang diblokir ({$block['reason']}).",
                    ];
                }
            }
        }

        return null;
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
        $times = $this->operatingHours();
        $matrix = [];
        $state = $this->state();

        foreach ($state['studios'] as $studio) {
            $slug = $studio['slug'];
            foreach ($times as $time) {
                $status = 'Tersedia';

                $slotHour = (int) explode('.', $time)[0];
                foreach ($state['reservations'] as $res) {
                    if (
                        $res['studio_slug'] === $slug &&
                        $res['day_key'] === $dayKey &&
                        in_array($res['status'], ['Dikonfirmasi', 'Menunggu'], true)
                    ) {
                        $resStart = (int) explode('.', (string) $res['start_time'])[0];
                        $resEnd = $resStart + (int) ($res['duration'] ?? 2);
                        if ($slotHour >= $resStart && $slotHour < $resEnd) {
                            $status = 'Dipesan';
                            break;
                        }
                    }
                }

                foreach ($state['blocked_slots'] as $block) {
                    if ($block['studio_slug'] === $slug && $block['day_key'] === $dayKey) {
                        $blockStart = (int) explode('.', (string) $block['time'])[0];
                        $blockEnd = $blockStart + 2;
                        if ($slotHour >= $blockStart && $slotHour < $blockEnd) {
                            $status = 'Diblokir';
                            break;
                        }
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
        $today = $this->nowWib()->startOfDay();
        $dayPlus1 = $today->copy()->addDay();
        $dayPlus2 = $today->copy()->addDays(2);
        $dayMinus1 = $today->copy()->subDay();
        $dayMinus7 = $today->copy()->subDays(7);
        $dayPlus14 = $today->copy()->addDays(14);
        $dayPlus30 = $today->copy()->addDays(30);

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
                'password' => 'positif123',
                'joined' => 'Bergabung '.$this->formatLongDate($dayMinus7),
                'email_notifications' => true,
            ],
            'admin' => [
                'name' => 'Admin Studio Positif',
                'email' => 'admin@studiopositif.id',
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
                    'hours' => '10.00–23.00 WIB',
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
                    'hours' => '10.00–23.00 WIB',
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
                    'hours' => '10.00–23.00 WIB',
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
                    'day_key' => $dayPlus1->format('Y-m-d'),
                    'date_full' => $this->formatFullDate($dayPlus1),
                    'date_short' => $this->formatShortDate($dayPlus1),
                    'start_time' => '18.00',
                    'end_time' => '20.00',
                    'duration' => 2,
                    'rate' => 80000,
                    'total' => 160000,
                    'status' => 'Dikonfirmasi',
                    'payment_method' => 'Transfer Bank',
                    'payment_status' => 'Sudah Masuk',
                    'payment_proof' => 'images/sample-bukti-transfer.svg',
                    'payment_uploaded_at' => $this->formatShortDate($dayMinus1).' '.$dayMinus1->year.' · 14.25 WIB',
                    'payment_verified_at' => $this->formatShortDate($dayMinus1).' '.$dayMinus1->year.' · 14.35 WIB',
                    'customer_name' => 'Andi Pratama',
                    'band_name' => 'Nada Senja',
                    'email' => 'andi.pratama@email.com',
                    'whatsapp' => '0812-8899-0011',
                    'notes' => 'Mohon siapkan 3 mikrofon untuk latihan vokal.',
                    'created_at' => $this->formatLongDate($dayMinus1),
                    'created_time' => $this->formatShortDate($dayMinus1).' '.$dayMinus1->year.' · 14.20 WIB',
                    'confirmed_time' => $this->formatShortDate($dayMinus1).' '.$dayMinus1->year.' · 14.35 WIB',
                    'cancel_deadline' => $this->formatShortDate($dayPlus1).', 12.00 WIB',
                    'is_upcoming' => true,
                    'admin_note' => 'Sudah disiapkan 3 mikrofon Shure SM58. Transfer Bank terverifikasi.',
                ],
                [
                    'code' => 'RSV-261104-025',
                    'studio_slug' => 'studio-b',
                    'studio_name' => 'Studio B — Rhythm',
                    'studio_short' => 'B — Rhythm',
                    'day_key' => $dayPlus2->format('Y-m-d'),
                    'date_full' => $this->formatFullDate($dayPlus2),
                    'date_short' => $this->formatShortDate($dayPlus2),
                    'start_time' => '16.00',
                    'end_time' => '18.00',
                    'duration' => 2,
                    'rate' => 80000,
                    'total' => 160000,
                    'status' => 'Menunggu',
                    'payment_method' => 'QRIS',
                    'payment_status' => 'Menunggu Verifikasi',
                    'payment_proof' => 'images/sample-bukti-transfer.svg',
                    'payment_uploaded_at' => $this->formatShortDate($today).' '.$today->year.' · 09.12 WIB',
                    'payment_verified_at' => null,
                    'customer_name' => 'Andi Pratama',
                    'band_name' => 'Nada Senja',
                    'email' => 'andi.pratama@email.com',
                    'whatsapp' => '0812-8899-0011',
                    'notes' => 'Latihan persiapan akustik.',
                    'created_at' => $this->formatLongDate($today),
                    'created_time' => $this->formatShortDate($today).' '.$today->year.' · 09.10 WIB',
                    'confirmed_time' => 'Menunggu konfirmasi admin',
                    'cancel_deadline' => $this->formatShortDate($dayPlus2).', 10.00 WIB',
                    'is_upcoming' => true,
                    'admin_note' => '',
                ],
                [
                    'code' => 'RSV-261102-023',
                    'studio_slug' => 'studio-c',
                    'studio_name' => 'Studio C — Session',
                    'studio_short' => 'C — Session',
                    'day_key' => $today->format('Y-m-d'),
                    'date_full' => $this->formatFullDate($today),
                    'date_short' => $this->formatShortDate($today),
                    'start_time' => '14.00',
                    'end_time' => '16.00',
                    'duration' => 2,
                    'rate' => 80000,
                    'total' => 160000,
                    'status' => 'Selesai',
                    'payment_method' => 'Transfer Bank',
                    'payment_status' => 'Sudah Masuk',
                    'payment_proof' => 'images/sample-bukti-transfer.svg',
                    'payment_uploaded_at' => $this->formatShortDate($dayMinus1).' '.$dayMinus1->year.' · 11.05 WIB',
                    'payment_verified_at' => $this->formatShortDate($dayMinus1).' '.$dayMinus1->year.' · 11.20 WIB',
                    'customer_name' => 'Rani Putri',
                    'band_name' => 'Senja Akustik',
                    'email' => 'rani.putri@email.com',
                    'whatsapp' => '0813-4455-6677',
                    'notes' => 'Sesi rekaman demo.',
                    'created_at' => $this->formatLongDate($dayMinus1),
                    'created_time' => $this->formatShortDate($dayMinus1).' '.$dayMinus1->year.' · 11.00 WIB',
                    'confirmed_time' => $this->formatShortDate($dayMinus1).' '.$dayMinus1->year.' · 11.20 WIB',
                    'cancel_deadline' => 'Sesi selesai',
                    'is_upcoming' => false,
                    'admin_note' => 'Sesi berjalan lancar.',
                ],
                [
                    'code' => 'RSV-261025-018',
                    'studio_slug' => 'studio-b',
                    'studio_name' => 'Studio B — Rhythm',
                    'studio_short' => 'B — Rhythm',
                    'day_key' => $dayMinus7->format('Y-m-d'),
                    'date_full' => $this->formatFullDate($dayMinus7),
                    'date_short' => $this->formatShortDate($dayMinus7),
                    'start_time' => '18.00',
                    'end_time' => '20.00',
                    'duration' => 2,
                    'rate' => 80000,
                    'total' => 160000,
                    'status' => 'Selesai',
                    'payment_method' => 'Cash',
                    'payment_status' => 'Sudah Masuk',
                    'payment_proof' => null,
                    'payment_uploaded_at' => null,
                    'payment_verified_at' => $this->formatShortDate($dayMinus7).' '.$dayMinus7->year.' · 17.55 WIB',
                    'customer_name' => 'Andi Pratama',
                    'band_name' => 'Nada Senja',
                    'email' => 'andi.pratama@email.com',
                    'whatsapp' => '0812-8899-0011',
                    'notes' => 'Latihan rutin mingguan.',
                    'created_at' => $this->formatLongDate($dayMinus7),
                    'created_time' => $this->formatShortDate($dayMinus7).' '.$dayMinus7->year.' · 10.15 WIB',
                    'confirmed_time' => $this->formatShortDate($dayMinus7).' '.$dayMinus7->year.' · 10.30 WIB',
                    'cancel_deadline' => 'Sesi selesai',
                    'is_upcoming' => false,
                    'admin_note' => 'Dibayar tunai (Cash) di studio.',
                ],
                [
                    'code' => 'RSV-261025-017',
                    'studio_slug' => 'studio-a',
                    'studio_name' => 'Studio A — Amplify',
                    'studio_short' => 'A — Amplify',
                    'day_key' => $dayMinus7->format('Y-m-d'),
                    'date_full' => $this->formatFullDate($dayMinus7),
                    'date_short' => $this->formatShortDate($dayMinus7),
                    'start_time' => '12.00',
                    'end_time' => '14.00',
                    'duration' => 2,
                    'rate' => 80000,
                    'total' => 160000,
                    'status' => 'Dibatalkan',
                    'payment_method' => 'Transfer Bank',
                    'payment_status' => 'Belum Dibayar',
                    'payment_proof' => null,
                    'payment_uploaded_at' => null,
                    'payment_verified_at' => null,
                    'customer_name' => 'Andi Pratama',
                    'band_name' => 'Nada Senja',
                    'email' => 'andi.pratama@email.com',
                    'whatsapp' => '0812-8899-0011',
                    'notes' => 'Jadwal latihan berubah.',
                    'created_at' => $this->formatLongDate($dayMinus7),
                    'created_time' => $this->formatShortDate($dayMinus7).' '.$dayMinus7->year.' · 16.00 WIB',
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
                    'day_key' => $today->format('Y-m-d'),
                    'date_label' => $this->formatShortDate($today).' '.$today->year,
                    'time' => '16.00',
                    'time_range' => '16.00–18.00 WIB',
                    'reason' => 'Perawatan mikrofon dan kalibrasi mixer',
                ],
                [
                    'id' => 'BLK-002',
                    'studio_slug' => 'studio-c',
                    'studio_name' => 'Studio C — Session',
                    'day_key' => $dayPlus1->format('Y-m-d'),
                    'date_label' => $this->formatShortDate($dayPlus1).' '.$dayPlus1->year,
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
                    'date' => $this->formatShortDate($today).' '.$today->year,
                    'status' => 'Dilaporkan',
                    'description' => 'Pegas pedal bass drum terasa kendur dan berdecit saat dimainkan cepat.',
                    'photo' => 'images/studio-c.png',
                    'technician' => 'Teknisi Budi',
                    'inventory_action' => 'Perlu pengecekan',
                    'admin_note' => 'Menunggu jadwal pemeriksaan teknisi sore ini.',
                    'timeline' => [
                        ['step' => '01', 'title' => 'Laporan dikirim pelanggan', 'time' => $this->formatShortDate($today).' '.$today->year.' · 09.15 WIB'],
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
                    'date' => $this->formatShortDate($dayMinus7).' '.$dayMinus7->year,
                    'status' => 'Diproses',
                    'description' => 'Suara mikrofon terputus-putus saat kabel digerakkan. Sudah mencoba kabel lain, masalah tetap muncul.',
                    'photo' => 'images/studio-b.png',
                    'technician' => 'Teknisi Budi',
                    'inventory_action' => 'Ganti konektor XLR',
                    'admin_note' => 'Unit MIC-04 sedang diperiksa bagian soket XLR.',
                    'timeline' => [
                        ['step' => '01', 'title' => 'Laporan dikirim pelanggan', 'time' => $this->formatShortDate($dayMinus7).' '.$dayMinus7->year.' · 20.15 WIB'],
                        ['step' => '02', 'title' => 'Ditinjau & ditugaskan ke teknisi', 'time' => $this->formatShortDate($dayMinus1).' '.$dayMinus1->year.' · 09.30 WIB'],
                        ['step' => '03', 'title' => 'Dalam perbaikan', 'time' => 'Estimasi selesai '.$this->formatLongDate($today)],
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
                    'date' => $this->formatShortDate($dayMinus7).' '.$dayMinus7->year,
                    'status' => 'Selesai Diperbaiki',
                    'description' => 'Potensiometer gain berbunyi kresek saat diputar.',
                    'photo' => 'images/studio-a.png',
                    'technician' => 'Teknisi Dimas',
                    'inventory_action' => 'Pembersihan contact cleaner',
                    'admin_note' => 'Sudah dibersihkan dan diuji coba normal.',
                    'timeline' => [
                        ['step' => '01', 'title' => 'Laporan dikirim pelanggan', 'time' => $this->formatShortDate($dayMinus7).' '.$dayMinus7->year.' · 16.40 WIB'],
                        ['step' => '02', 'title' => 'Pembersihan potensiometer', 'time' => $this->formatShortDate($dayMinus1).' '.$dayMinus1->year.' · 11.00 WIB'],
                        ['step' => '03', 'title' => 'Selesai diperbaiki & siap pakai', 'time' => $this->formatShortDate($dayMinus1).' '.$dayMinus1->year.' · 15.10 WIB'],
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
                    'note' => 'Head snare diganti berkala.',
                    'next_service' => $this->formatLongDate($dayPlus14),
                ],
                [
                    'code' => 'AMP-01',
                    'name' => 'Marshall MG100 Combo',
                    'category' => 'Amplifier',
                    'qty' => '2 unit',
                    'studio_slug' => 'studio-a',
                    'studio_name' => 'Studio A — Amplify',
                    'condition' => 'Baik',
                    'note' => 'Potensiometer dibersihkan rutin.',
                    'next_service' => $this->formatLongDate($dayPlus30),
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
                    'next_service' => $this->formatLongDate($today),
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
                    'next_service' => $this->formatLongDate($dayPlus14),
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
                    'next_service' => $this->formatLongDate($dayPlus1),
                ],
            ],
        ];
    }
}
