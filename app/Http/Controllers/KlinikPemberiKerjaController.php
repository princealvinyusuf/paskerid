<?php

namespace App\Http\Controllers;

use App\Models\KlinikPemberiKerjaSubmission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KlinikPemberiKerjaController extends Controller
{
    public function index()
    {
        return view('klinik_pemberi_kerja.index', [
            'sectors' => self::kbli2025Sectors(),
        ]);
    }

    public function store(Request $request)
    {
        $sectors = self::kbli2025Sectors();

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:180'],
            'company_sector_code' => ['required', 'string', Rule::in(array_keys($sectors))],
            'company_location' => ['required', 'string', 'max:255'],
            'company_pic' => ['required', 'string', 'max:150'],
            'pic_whatsapp' => ['required', 'string', 'max:30', 'regex:/^(?:\+62|62|0)8[1-9][0-9]{6,12}$/'],
            'company_challenges' => ['required', 'string', 'max:5000'],
        ], [
            'company_sector_code.in' => 'Sektor perusahaan yang dipilih tidak valid.',
            'pic_whatsapp.regex' => 'Kontak PIC harus berupa nomor WhatsApp Indonesia yang valid.',
        ]);

        KlinikPemberiKerjaSubmission::create([
            ...$validated,
            'company_sector_name' => $sectors[$validated['company_sector_code']],
        ]);

        return redirect()
            ->route('klinik-pemberi-kerja.index')
            ->with('success', 'Terima kasih! Permohonan pendampingan perusahaan Anda sudah terkirim.');
    }

    public static function kbli2025Sectors(): array
    {
        return [
            'A' => 'Pertanian, Kehutanan, dan Perikanan',
            'B' => 'Pertambangan dan Penggalian',
            'C' => 'Industri',
            'D' => 'Penyediaan Listrik, Gas, Uap/Air Panas, dan Udara Dingin',
            'E' => 'Penyediaan Air, Pengelolaan Air Limbah, Penanganan Limbah, dan Remediasi',
            'F' => 'Konstruksi',
            'G' => 'Perdagangan Besar dan Eceran',
            'H' => 'Transportasi dan Penyimpanan',
            'I' => 'Aktivitas Penyediaan Akomodasi dan Makan Minum',
            'J' => 'Aktivitas Penerbitan, Penyiaran, serta Produksi dan Distribusi Konten',
            'K' => 'Aktivitas Telekomunikasi, Pemrograman Komputer, Konsultansi, Infrastruktur Komputasi, dan Jasa Informasi Lainnya',
            'L' => 'Aktivitas Keuangan dan Asuransi',
            'M' => 'Aktivitas Real Estat',
            'N' => 'Aktivitas Profesional, Ilmiah, dan Teknis',
            'O' => 'Aktivitas Administratif dan Penunjang Usaha',
            'P' => 'Administrasi Pemerintahan dan Pertahanan, serta Jaminan Sosial Wajib',
            'Q' => 'Pendidikan',
            'R' => 'Aktivitas Kesehatan Manusia dan Aktivitas Sosial',
            'S' => 'Kesenian, Olahraga, dan Rekreasi',
            'T' => 'Aktivitas Jasa Lainnya',
            'U' => 'Aktivitas Rumah Tangga sebagai Pemberi Kerja dan Aktivitas Produksi Barang dan Jasa oleh Rumah Tangga untuk Keperluan Sendiri yang Tidak Terdiferensiasi',
            'V' => 'Aktivitas Badan Internasional dan Badan Ekstra Internasional Lainnya',
        ];
    }
}
