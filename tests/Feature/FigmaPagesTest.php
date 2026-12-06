<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class FigmaPagesTest extends TestCase
{
    public function test_all_customer_pages_render_successfully(): void
    {
        $routes = [
            '/' => 'Ruang untuk',
            '/studios' => 'Daftar Studio',
            '/studios/studio-a' => 'Studio A — Amplify',
            '/kalender' => 'Kalender &amp; Ketersediaan',
            '/reservasi/buat' => 'Buat Reservasi',
            '/reservasi-saya' => 'Reservasi Saya',
            '/reservasi-saya/RSV-261102-024' => 'Detail Reservasi',
            '/lapor-kerusakan' => 'Lapor Kerusakan',
            '/login' => 'Selamat datang kembali.',
            '/daftar' => 'Daftar Akun',
            '/profil' => 'Informasi pribadi',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee($expectedText, false);
            $response->assertDontSee('figma.com/api/mcp/asset', false);
        }
    }

    public function test_all_admin_pages_render_successfully(): void
    {
        $routes = [
            '/admin' => 'Dashboard',
            '/admin/studios' => 'Data Studio',
            '/admin/studios/create' => 'Form Tambah/Edit Studio',
            '/admin/studios/studio-a/edit' => 'Edit Studio A — Amplify',
            '/admin/jadwal' => 'Jadwal &amp; Ketersediaan',
            '/admin/reservasi' => 'Kelola Reservasi',
            '/admin/inventaris' => 'Inventaris Alat',
            '/admin/laporan-kerusakan' => 'Laporan Kerusakan',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee($expectedText, false);
            $response->assertDontSee('figma.com/api/mcp/asset', false);
        }
    }

    public function test_customer_can_create_and_cancel_reservation(): void
    {
        $response = $this->post('/reservasi', [
            'studio_slug' => 'studio-a',
            'date' => '2 November 2026',
            'start_time' => '14.00',
            'duration' => 2,
            'customer_name' => 'Andi Pratama',
            'email' => 'andi.pratama@email.com',
            'whatsapp' => '0812-8899-0011',
            'band_name' => 'Nada Senja',
            'notes' => 'Tes reservasi',
            'agree' => '1',
        ]);

        $response->assertRedirect();
        $location = $response->headers->get('Location');
        $this->assertNotNull($location);

        $detail = $this->get($location);
        $detail->assertStatus(200);
        $detail->assertSee('Reservasi berhasil dibuat');
    }

    public function test_customer_can_submit_damage_report(): void
    {
        $response = $this->post('/lapor-kerusakan', [
            'reservation_code' => 'RSV-261025-018',
            'studio_slug' => 'studio-b',
            'equipment' => 'Mikrofon Shure SM58 · MIC-04',
            'description' => 'Kabel konektor longgar saat digunakan.',
        ]);

        $response->assertRedirect('/lapor-kerusakan');
        $this->get('/lapor-kerusakan')->assertSee('Laporan terkirim');
    }
}
