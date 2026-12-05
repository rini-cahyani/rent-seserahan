/**
 * Interaktivitas halaman Formulir Booking Seserahan.
 * - Cek stok periode via endpoint GET /booking/cek-stok (dengan fallback bila DB belum siap).
 * - Tambah & hapus baris item produk secara dinamis.
 * - Otomatis nonaktifkan pilihan Warna Kain jika produk berjenis crystal_box.
 * - Live calculation di panel kanan Ringkasan Booking.
 */

const NAMA_HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const NAMA_BULAN = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];

function formatRupiah(nominal) {
    return 'Rp ' + Math.round(Number(nominal) || 0).toLocaleString('id-ID');
}

function formatTanggalIndo(dateObj, denganHari = false) {
    const teks = `${dateObj.getDate()} ${NAMA_BULAN[dateObj.getMonth()]} ${dateObj.getFullYear()}`;
    return denganHari ? `${NAMA_HARI[dateObj.getDay()]}, ${teks}` : teks;
}

function parseYmd(ymd) {
    if (!ymd || !/^\d{4}-\d{2}-\d{2}$/.test(ymd)) {
        return null;
    }
    const [y, m, d] = ymd.split('-').map(Number);
    return new Date(y, m - 1, d);
}

function initBookingForm() {
    const form = document.getElementById('booking-form');
    if (!form) {
        return;
    }

    const configEl = document.getElementById('booking-config');
    if (!configEl) {
        return;
    }

    const config = JSON.parse(configEl.textContent || '{}');
    const produkMap = new Map((config.daftarProduk || []).map((p) => [String(p.id_produk), p]));
    const stokMap = new Map((config.daftarProduk || []).map((p) => [String(p.id_produk), Number(p.stok_fisik || 0)]));
    const persenDp = Number(config.persenDp || 20);
    const hariBatasKembali = Number(config.hariBatasKembali || 2);

    const dateInput = document.getElementById('tanggal_acara');
    const stockTitle = document.getElementById('stock-period-title');
    const stockList = document.getElementById('stock-list');
    const itemsContainer = document.getElementById('items-container');
    const itemTemplate = document.getElementById('item-row-template');
    const addBtn = document.getElementById('btn-add-item');
    const stockWarning = document.getElementById('client-stock-warning');

    const summaryDate = document.getElementById('summary-event-date');
    const summaryItems = document.getElementById('summary-items');
    const summaryUnitLabel = document.getElementById('summary-total-unit');
    const summaryTotal = document.getElementById('summary-total-biaya');
    const summaryDp = document.getElementById('summary-nominal-dp');
    const summarySisa = document.getElementById('summary-sisa-bayar');
    const schedulePickup = document.getElementById('schedule-pickup');
    const scheduleReturn = document.getElementById('schedule-return');

    function updateFabricField(card) {
        const productSelect = card.querySelector('[data-field="id_produk"]');
        const fabricSelect = card.querySelector('[data-field="warna_kain"]');
        const fabricDisabled = card.querySelector('[data-field="warna_kain_disabled"]');
        const fabricReqMark = card.querySelector('[data-fabric-req]');
        const priceEl = card.querySelector('[data-item-price]');
        const titleEl = card.querySelector('[data-item-title]');

        const produk = produkMap.get(String(productSelect?.value || ''));
        const memilikiKain = produk ? Boolean(produk.memiliki_warna_kain) : true;
        const idx = Number(card.dataset.rowNumber || 1);

        if (titleEl && produk) {
            titleEl.textContent = `Baris Item #${idx} — ${produk.nama_produk}`;
        }
        if (priceEl && produk) {
            priceEl.textContent = `${formatRupiah(produk.harga_sewa)} / unit`;
        }

        if (fabricSelect && fabricDisabled) {
            if (memilikiKain) {
                fabricSelect.hidden = false;
                fabricSelect.disabled = false;
                fabricSelect.required = true;
                fabricDisabled.hidden = true;
                if (fabricReqMark) fabricReqMark.hidden = false;
            } else {
                fabricSelect.hidden = true;
                fabricSelect.disabled = true;
                fabricSelect.required = false;
                fabricSelect.value = '';
                fabricDisabled.hidden = false;
                if (fabricReqMark) fabricReqMark.hidden = true;
            }
        }
    }

    function reindexRows() {
        const cards = Array.from(itemsContainer.querySelectorAll('.ta-item-card'));
        cards.forEach((card, idx) => {
            card.dataset.rowNumber = String(idx + 1);
            card.querySelectorAll('[name]').forEach((el) => {
                el.name = el.name.replace(/items\[\d+\]/, `items[${idx}]`);
            });
            const removeBtn = card.querySelector('[data-remove-row]');
            if (removeBtn) {
                removeBtn.hidden = cards.length <= 1;
            }
            updateFabricField(card);
        });
    }

    function updateSummary() {
        const cards = Array.from(itemsContainer.querySelectorAll('.ta-item-card'));
        const totalPerProduk = new Map();
        let totalUnit = 0;
        let totalBiaya = 0;
        let html = '';

        cards.forEach((card) => {
            const idProduk = String(card.querySelector('[data-field="id_produk"]')?.value || '');
            const produk = produkMap.get(idProduk);
            const jumlah = Math.max(0, parseInt(card.querySelector('[data-field="jumlah"]')?.value || '0', 10) || 0);
            const warnaBunga = card.querySelector('[data-field="warna_bunga"]')?.value || '-';
            const warnaKain = card.querySelector('[data-field="warna_kain"]')?.value || '';

            if (!produk || jumlah <= 0) {
                return;
            }

            const subtotal = jumlah * Number(produk.harga_sewa || 0);
            totalUnit += jumlah;
            totalBiaya += subtotal;
            totalPerProduk.set(idProduk, (totalPerProduk.get(idProduk) || 0) + jumlah);

            const metaKain = produk.memiliki_warna_kain
                ? `Kain: ${warnaKain || '-'}`
                : 'Tanpa Kain';

            html += `
                <li class="ta-summary-item">
                    <div class="ta-summary-item__top">
                        <span class="ta-summary-item__name">${jumlah} &times; ${produk.nama_produk}</span>
                        <span class="ta-summary-item__price">${formatRupiah(subtotal)}</span>
                    </div>
                    <p class="ta-summary-item__meta">Bunga: ${warnaBunga} &bull; ${metaKain}</p>
                </li>
            `;
        });

        if (summaryItems) {
            summaryItems.innerHTML = html || '<li class="ta-summary-item__meta">Belum ada item dipilih.</li>';
        }

        const nominalDp = Math.ceil((totalBiaya * persenDp) / 100);
        const sisaBayar = totalBiaya - nominalDp;

        if (summaryUnitLabel) summaryUnitLabel.textContent = `Total Sewa (${totalUnit} unit)`;
        if (summaryTotal) summaryTotal.textContent = formatRupiah(totalBiaya);
        if (summaryDp) summaryDp.textContent = formatRupiah(nominalDp);
        if (summarySisa) summarySisa.textContent = formatRupiah(sisaBayar);

        // Peringatan ringan jika jumlah unit melebihi sisa stok periode
        const peringatan = [];
        totalPerProduk.forEach((diminta, idProduk) => {
            const produk = produkMap.get(idProduk);
            const sisa = stokMap.get(idProduk);
            if (produk && typeof sisa === 'number' && diminta > sisa) {
                peringatan.push(`Total ${produk.nama_produk} (${diminta} unit) melebihi sisa stok (${sisa} unit).`);
            }
        });

        if (stockWarning) {
            if (peringatan.length > 0) {
                stockWarning.hidden = false;
                stockWarning.textContent = peringatan.join(' ');
            } else {
                stockWarning.hidden = true;
                stockWarning.textContent = '';
            }
        }
    }

    function updateDateLabels(ymd) {
        const d = parseYmd(ymd);
        if (!d) {
            return;
        }
        const pickup = new Date(d);
        pickup.setDate(pickup.getDate() - 1);
        const ret = new Date(d);
        ret.setDate(ret.getDate() + hariBatasKembali);

        if (summaryDate) summaryDate.textContent = `Acara: ${formatTanggalIndo(d, true)}`;
        if (schedulePickup) schedulePickup.textContent = `Pengambilan H-1: ${formatTanggalIndo(pickup)}`;
        if (scheduleReturn) scheduleReturn.textContent = `Pengembalian maks. H+${hariBatasKembali}: ${formatTanggalIndo(ret)}`;
    }

    async function fetchStock(ymd) {
        if (!ymd || !config.cekStokUrl) {
            return;
        }

        try {
            const res = await fetch(`${config.cekStokUrl}?tanggal=${encodeURIComponent(ymd)}`, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) {
                return;
            }
            const data = await res.json();
            if (data.periode?.label_periode && stockTitle) {
                stockTitle.textContent = `STOK TERSEDIA (${data.periode.label_periode.toUpperCase()})`;
            }
            if (Array.isArray(data.produk) && stockList) {
                stockList.innerHTML = data.produk.map((p) => {
                    stokMap.set(String(p.id_produk), Number(p.tersedia));
                    const emptyClass = p.tersedia <= 0 ? ' ta-stock-box__qty--empty' : '';
                    return `
                        <div class="ta-stock-box__row">
                            <dt class="ta-stock-box__name">${p.nama_produk}</dt>
                            <dd class="ta-stock-box__qty${emptyClass}">${p.status_teks}</dd>
                        </div>
                    `;
                }).join('');
                updateSummary();
            }
        } catch {
            // (data dummy - sementara) Jika database belum aktif, pertahankan tampilan stok awal tanpa mengganggu UI.
        }
    }

    function bindCardEvents(card) {
        card.addEventListener('change', () => {
            updateFabricField(card);
            updateSummary();
        });
        card.addEventListener('input', () => {
            updateSummary();
        });
        const removeBtn = card.querySelector('[data-remove-row]');
        if (removeBtn) {
            removeBtn.addEventListener('click', () => {
                card.remove();
                reindexRows();
                updateSummary();
            });
        }
    }

    if (addBtn && itemTemplate) {
        addBtn.addEventListener('click', () => {
            const fragment = itemTemplate.content.cloneNode(true);
            const card = fragment.querySelector('.ta-item-card');
            if (card) {
                itemsContainer.appendChild(card);
                bindCardEvents(card);
                reindexRows();
                updateSummary();
            }
        });
    }

    if (dateInput) {
        dateInput.addEventListener('change', () => {
            updateDateLabels(dateInput.value);
            fetchStock(dateInput.value);
        });
        updateDateLabels(dateInput.value);
    }

    itemsContainer.querySelectorAll('.ta-item-card').forEach(bindCardEvents);
    reindexRows();
    updateSummary();
}

document.addEventListener('DOMContentLoaded', initBookingForm);
