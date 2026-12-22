<?php

namespace Tests\Feature;

use Tests\TestCase;

class UiLayoutTest extends TestCase
{
    public function test_dashboard_renders_sidebar_and_cards_for_admin_role(): void
    {
        $response = $this->get('/dashboard?role=admin');

        $response->assertOk();
        $response->assertSee('Data Master Santri');
        $response->assertSee('Relasi Family / Sibling ID');
        $response->assertSee('Ringkasan Eksekutif &amp; Operasional Yayasan', false);
        $response->assertSee('684 Santri');
        $response->assertSee('Sebaran Santri &amp; Progres Infaq (7 Jenjang)', false);
    }

    public function test_dashboard_renders_sidebar_and_cards_for_ustadz_role(): void
    {
        $response = $this->get('/dashboard?role=ustadz');

        $response->assertOk();
        $response->assertSee('Setoran Infaq (Adik-Kakak)');
        $response->assertSee('Presensi Harian');
        $response->assertSee('Ringkasan Operasional Kelas Ampuan');
        $response->assertSee('TPQ B');
    }

    public function test_dashboard_renders_sidebar_and_cards_for_wali_murid_role(): void
    {
        $response = $this->get('/dashboard?role=wali_murid');

        $response->assertOk();
        $response->assertSee('Infaq Keluarga');
        $response->assertSee('Perkembangan Mengaji');
        $response->assertSee('FAM-2024-089');
        $response->assertSee('Ahmad Farhan');
        $response->assertSee('Zaskia Nur');
    }
}
