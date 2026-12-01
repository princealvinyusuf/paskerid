<?php

namespace Tests\Feature;

use App\Models\KlinikPemberiKerjaSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KlinikPemberiKerjaTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_is_accessible_and_shows_kbli_sectors(): void
    {
        $this->get('/klinik-pemberi-kerja')
            ->assertOk()
            ->assertSee('Klinik Pemberi Kerja (KPK)')
            ->assertSee('KBLI 2025')
            ->assertSee('Aktivitas Badan Internasional dan Badan Ekstra Internasional Lainnya');
    }

    public function test_company_can_submit_assistance_request(): void
    {
        $response = $this->post('/klinik-pemberi-kerja', [
            'company_name' => 'PT Contoh Indonesia',
            'company_sector_code' => 'K',
            'company_location' => 'Jakarta Selatan',
            'company_pic' => 'Budi',
            'pic_whatsapp' => '081234567890',
            'company_challenges' => 'Kesulitan membuat dan mempublikasikan lowongan.',
        ]);

        $response
            ->assertRedirect(route('klinik-pemberi-kerja.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('klinik_pemberi_kerja_submissions', [
            'company_name' => 'PT Contoh Indonesia',
            'company_sector_code' => 'K',
            'company_sector_name' => 'Aktivitas Telekomunikasi, Pemrograman Komputer, Konsultansi, Infrastruktur Komputasi, dan Jasa Informasi Lainnya',
            'pic_whatsapp' => '081234567890',
        ]);
    }

    public function test_invalid_sector_is_rejected(): void
    {
        $this->from('/klinik-pemberi-kerja')
            ->post('/klinik-pemberi-kerja', [
                'company_name' => 'PT Contoh Indonesia',
                'company_sector_code' => 'Z',
                'company_location' => 'Jakarta Selatan',
                'company_pic' => 'Budi',
                'pic_whatsapp' => '081234567890',
                'company_challenges' => 'Kesulitan menggunakan KarirHub.',
            ])
            ->assertRedirect('/klinik-pemberi-kerja')
            ->assertSessionHasErrors('company_sector_code');

        $this->assertSame(0, KlinikPemberiKerjaSubmission::count());
    }
}
