<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;

/**
 * Verifikasi Sprint FE-0: routing dasar, halaman masuk, dan seluruh komponen
 * pada styleguide internal.
 */
class StyleguideTest extends TestCase
{
    /**
     * Halaman akar menampilkan landing page publik, bukan pengalihan.
     */
    public function test_root_renders_landing_page(): void
    {
        $this->get('/')->assertOk()->assertSee('Masuk ke Sistem', escape: false);
    }

    /**
     * Layar masuk menampilkan label baku dan pesan keamanan ASVS L2.
     */
    public function test_login_screen_renders_required_labels(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Masuk ke Sistem', escape: false);
        $response->assertSee('Email Perusahaan', escape: false);
        $response->assertSee('Minimal 12 karakter (OWASP ASVS L2).', escape: false);
        $response->assertSee('name="_token"', escape: false);
    }

    /**
     * Styleguide menampilkan seluruh komponen FE-0 beserta varian wajibnya.
     */
    public function test_styleguide_renders_every_fe0_component(): void
    {
        $response = $this->get('/_styleguide');

        $response->assertOk();

        foreach (['CMP-01', 'CMP-02', 'CMP-03', 'CMP-04', 'CMP-08', 'CMP-09', 'CMP-10', 'CMP-14'] as $componentId) {
            $response->assertSee($componentId, escape: false);
        }
    }

    /**
     * Seluruh 10 status baku tampil sebagai badge dengan ikon geometris + label teks.
     */
    public function test_status_badges_render_all_ten_standard_statuses(): void
    {
        $response = $this->get('/_styleguide');

        $statuses = ['Draf', 'Menunggu', 'Diusulkan', 'Lulus', 'Tidak Lulus', 'Terverifikasi', 'Di-ACC', 'Terkunci', 'Aktif', 'Nonaktif'];

        foreach ($statuses as $status) {
            $response->assertSee($status, escape: false);
        }

        $this->assertSame(10, substr_count($response->getContent(), '<svg width="12" height="12"'));
    }

    /**
     * Kontrol input yang gagal validasi menautkan pesan error lewat aria-describedby
     * dan menandai aria-invalid (WCAG 3.3.1 & 3.3.2).
     */
    public function test_invalid_input_is_wired_to_its_error_message(): void
    {
        $response = $this->get('/_styleguide');

        $response->assertSee('aria-invalid="true"', escape: false);
        $response->assertSee('id="field-email-error"', escape: false);
        $response->assertSee('aria-describedby="field-email-error"', escape: false);
        $response->assertSee('role="alert"', escape: false);
    }

    /**
     * Tombol utama memakai tinggi minimum 44px (WCAG SC 2.5.8, melampaui 24px).
     */
    public function test_action_buttons_meet_minimum_touch_target(): void
    {
        $response = $this->get('/_styleguide');

        $response->assertSee('min-h-11', escape: false);
    }
}
