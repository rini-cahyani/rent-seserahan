@extends('booking.layouts.booking')

@section('title', 'Cek Status Booking — TwinsArt Rent Seserahan')

@section('content')
<div class="ta-container ta-container--sm">
    <header class="ta-hero ta-hero--center">
        <p class="ta-eyebrow">PANTAU PESANAN TANPA AKUN</p>
        <h1 class="ta-hero__title">Cek Status Booking</h1>
        <p class="ta-hero__desc">
            Masukkan Kode Booking dan Nomor WhatsApp yang Anda gunakan saat mengajukan penyewaan.
        </p>
    </header>

    @if ($errors->any())
        <aside class="ta-alert ta-alert--danger" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </aside>
    @endif

    <form class="ta-card" action="{{ route('booking.verify') }}" method="POST">
        @csrf

        <fieldset class="ta-fieldset ta-stack">
            <legend class="ta-sr-only">Verifikasi Kode Booking dan Nomor WhatsApp</legend>

            <div class="ta-field">
                <label class="ta-field__label" for="kode_booking">Kode Booking <span class="ta-req">*</span></label>
                <input
                    type="text"
                    id="kode_booking"
                    name="kode_booking"
                    class="ta-input ta-input--filled"
                    maxlength="12"
                    placeholder="Contoh: TWA-7K3M9QXP"
                    value="{{ old('kode_booking') }}"
                    required
                >
            </div>

            <div class="ta-field">
                <label class="ta-field__label" for="nomor_whatsapp">Nomor WhatsApp Aktif <span class="ta-req">*</span></label>
                <input
                    type="tel"
                    id="nomor_whatsapp"
                    name="nomor_whatsapp"
                    class="ta-input ta-input--filled"
                    placeholder="Contoh: 081298765432"
                    value="{{ old('nomor_whatsapp') }}"
                    required
                >
                <p class="ta-field__hint">Gunakan nomor WhatsApp yang sama saat mengisi formulir booking.</p>
            </div>

            <button type="submit" class="ta-btn ta-btn--primary ta-btn--full">Lihat Status Booking</button>
        </fieldset>
    </form>
</div>
@endsection
