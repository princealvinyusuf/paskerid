@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <section class="kpk-hero rounded-4 p-4 p-md-5 mb-4 text-white shadow-sm">
                <div class="row align-items-center g-4">
                    <div class="col-md-8">
                        <span class="badge rounded-pill bg-white text-success mb-3">Layanan Pemberi Kerja</span>
                        <h1 class="display-6 fw-bold mb-3">Klinik Pemberi Kerja (KPK)</h1>
                        <p class="lead mb-0 opacity-90">Pendampingan Pemberi Kerja dalam Penggunaan KarirHub</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <i class="fa-solid fa-building-circle-check kpk-hero-icon" aria-hidden="true"></i>
                    </div>
                </div>
            </section>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <h2 class="h4 fw-bold mb-2">Form Pendampingan Perusahaan</h2>
                        <p class="text-muted mb-0">Ceritakan kendala perusahaan dalam menggunakan KarirHub. Tim kami akan menghubungi PIC melalui WhatsApp.</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <div class="fw-semibold mb-2">Mohon periksa kembali isian berikut:</div>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('klinik-pemberi-kerja.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="company_name" class="form-label fw-semibold">Nama Perusahaan</label>
                                <input type="text" id="company_name" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name') }}" maxlength="180" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="company_sector_code" class="form-label fw-semibold">Sektor Perusahaan</label>
                                <select id="company_sector_code" name="company_sector_code" class="form-select @error('company_sector_code') is-invalid @enderror" required>
                                    <option value="" disabled {{ old('company_sector_code') ? '' : 'selected' }}>Pilih sektor KBLI 2025</option>
                                    @foreach($sectors as $code => $name)
                                        <option value="{{ $code }}" {{ old('company_sector_code') === $code ? 'selected' : '' }}>{{ $code }} — {{ $name }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Kategori lapangan usaha mengacu pada KBLI 2025.</div>
                            </div>

                            <div class="col-12">
                                <label for="company_location" class="form-label fw-semibold">Lokasi Perusahaan</label>
                                <input type="text" id="company_location" name="company_location" class="form-control @error('company_location') is-invalid @enderror" value="{{ old('company_location') }}" maxlength="255" placeholder="Contoh: Kota Jakarta Selatan, DKI Jakarta" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="company_pic" class="form-label fw-semibold">PIC Perusahaan</label>
                                <input type="text" id="company_pic" name="company_pic" class="form-control @error('company_pic') is-invalid @enderror" value="{{ old('company_pic') }}" maxlength="150" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="pic_whatsapp" class="form-label fw-semibold">Kontak PIC (WA)</label>
                                <input type="tel" id="pic_whatsapp" name="pic_whatsapp" class="form-control @error('pic_whatsapp') is-invalid @enderror" value="{{ old('pic_whatsapp') }}" maxlength="30" placeholder="Contoh: 081234567890" required>
                                <div class="form-text">Gunakan nomor WhatsApp Indonesia yang aktif.</div>
                            </div>

                            <div class="col-12">
                                <label for="company_challenges" class="form-label fw-semibold">Kendala Perusahaan</label>
                                <textarea id="company_challenges" name="company_challenges" class="form-control @error('company_challenges') is-invalid @enderror" rows="5" maxlength="5000" placeholder="Jelaskan kendala yang dialami saat menggunakan KarirHub" required>{{ old('company_challenges') }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mt-4">
                            <small class="text-muted"><i class="fa-solid fa-lock me-1"></i>Data digunakan untuk kebutuhan tindak lanjut pendampingan.</small>
                            <button type="submit" class="btn btn-success btn-lg px-4">
                                <i class="fa-solid fa-paper-plane me-2"></i>Kirim Permohonan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('head')
<style>
    .kpk-hero {
        background:
            radial-gradient(circle at 90% 15%, rgba(255,255,255,.22), transparent 28%),
            linear-gradient(135deg, #146c43 0%, #00a38a 100%);
    }
    .kpk-hero-icon {
        font-size: clamp(4rem, 9vw, 7rem);
        opacity: .8;
    }
    .card .form-control,
    .card .form-select {
        min-height: 48px;
    }
    .card textarea.form-control {
        min-height: 140px;
    }
</style>
@endpush
