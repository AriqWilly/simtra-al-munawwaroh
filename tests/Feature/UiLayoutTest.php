<?php

namespace Tests\Feature;

use Tests\TestCase;

class UiLayoutTest extends TestCase
{
    public function test_dashboard_renders_sidebar_and_cards_for_admin_role(): void
    {
        $response = $this->get('/dashboard?role=admin');

        $response->assertOk();
        $response->assertSee('Admin / Kepala Sekolah');
        $response->assertSee('Data Santri (7 Jenjang)');
        $response->assertSee('Relasi Family / Sibling ID');
        $response->assertSee('186 Santri');
    }

    public function test_dashboard_renders_sidebar_and_cards_for_ustadz_role(): void
    {
        $response = $this->get('/dashboard?role=ustadz');

        $response->assertOk();
        $response->assertSee('Ustadz / Wali Kelas');
        $response->assertSee('Input Setoran Infaq');
        $response->assertSee('Presensi Harian Santri');
        $response->assertSee('TPQ A');
    }

    public function test_dashboard_renders_sidebar_and_cards_for_wali_murid_role(): void
    {
        $response = $this->get('/dashboard?role=wali_murid');

        $response->assertOk();
        $response->assertSee('Wali Murid / Santri');
        $response->assertSee('Riwayat Infaq Keluarga');
        $response->assertSee('Progres Mengaji & Nilai');
        $response->assertSee('FAM-0012');
    }
}
