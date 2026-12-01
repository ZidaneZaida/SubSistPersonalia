<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;

/**
 * Landing page publik: titik masuk sebelum layar autentikasi.
 */
class LandingPageTest extends TestCase
{
    /**
     * Halaman akar menampilkan landing page, bukan pengalihan ke login.
     */
    public function test_root_renders_landing_page(): void
    {
        $this->get('/')->assertOk()->assertSee('Masuk ke Sistem', escape: false);
    }

    /**
     * Landing menautkan portal Oprec publik dan layar masuk.
     */
    public function test_landing_links_login_and_public_portal(): void
    {
        $response = $this->get('/');

        $response->assertSee(route('login'), escape: false);
        $response->assertSee(route('oprec.index'), escape: false);
    }

    /**
     * Landing tidak membocorkan nominal gaji, NIP, atau data pegawai.
     */
    public function test_landing_does_not_leak_internal_data(): void
    {
        $response = $this->get('/');

        $response->assertDontSee('Rp9.000.000', escape: false);
        $response->assertDontSee('9000001', escape: false);
        $response->assertDontSee('Raka Pratama', escape: false);
        $response->assertDontSee('CONTOH FIKTIF', escape: false);
    }

    /**
     * Keterangan tiga event ASI dan catatan kepatuhan tampil.
     */
    public function test_landing_states_three_events_and_compliance(): void
    {
        $response = $this->get('/');

        foreach (['Penerimaan Pegawai', 'Pengembangan SDM', 'Kompensasi', 'UU PDP'] as $text) {
            $response->assertSee($text, escape: false);
        }
    }

    /**
     * Layar masuk menyediakan jalan kembali ke landing page.
     */
    public function test_login_page_links_back_to_landing(): void
    {
        $this->get('/login')->assertSee('Kembali ke halaman utama', escape: false);
    }
}
