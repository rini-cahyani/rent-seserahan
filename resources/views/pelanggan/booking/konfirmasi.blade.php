{{-- POPUP KONFIRMASI PENGAJUAN BOOKING --}}
<div
    class="booking-modal-overlay"
    id="bookingConfirmModal"
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
    aria-labelledby="bookingConfirmTitle"
    aria-describedby="bookingConfirmDesc"
>
    <div class="booking-modal-dialog">
        <button
            type="button"
            class="booking-modal-close"
            id="btnCloseConfirmModal"
            aria-label="Tutup popup"
        >
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>

        <div class="booking-modal-icon" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>

        <span class="booking-modal-eyebrow">Konfirmasi Booking</span>
        <h2 class="booking-modal-title" id="bookingConfirmTitle">
            Apakah Anda yakin ingin melanjutkan booking?
        </h2>
        <p class="booking-modal-message" id="bookingConfirmDesc">
            Pastikan data pemesan, tanggal acara, serta pilihan produk dan warna dekorasi sudah sesuai sebelum pesanan dikirim.
        </p>

        <div class="booking-modal-actions">
            <button type="button" class="btn-modal-cancel" id="btnCancelConfirmModal">
                Batal
            </button>
            <button type="button" class="btn-modal-confirm" id="btnConfirmBooking">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>
