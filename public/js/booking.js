document.addEventListener('DOMContentLoaded', function () {
    initCopyButtons();
    initBookingForm();
    initPaymentUpload();
});

function initCopyButtons() {
    document.querySelectorAll('[data-copy-text]').forEach(function (button) {
        button.addEventListener('click', function () {
            const text = button.getAttribute('data-copy-text') || '';
            if (!text) return;

            const originalHtml = button.innerHTML;
            const markCopied = function () {
                button.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
                setTimeout(function () {
                    button.innerHTML = originalHtml;
                }, 1800);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(markCopied).catch(function () {
                    fallbackCopy(text, markCopied);
                });
            } else {
                fallbackCopy(text, markCopied);
            }
        });
    });
}

function fallbackCopy(text, callback) {
    const temp = document.createElement('textarea');
    temp.value = text;
    temp.style.position = 'fixed';
    temp.style.opacity = '0';
    document.body.appendChild(temp);
    temp.select();
    try {
        document.execCommand('copy');
        if (callback) callback();
    } catch (e) {
        // abaikan jika gagal
    }
    document.body.removeChild(temp);
}

function initBookingForm() {
    const form = document.getElementById('bookingForm');
    const configEl = document.getElementById('bookingConfig');
    if (!form || !configEl) return;

    let config = {};
    try {
        config = JSON.parse(configEl.textContent || '{}');
    } catch (e) {
        return;
    }

    const products = Array.isArray(config.products) ? config.products : [];
    const productMap = {};
    products.forEach(function (p) {
        productMap[String(p.id_produk)] = p;
    });

    const persenDp = Number(config.persenDp || 20);
    const hariBatasKembali = Number(config.hariBatasKembali || 2);
    const stokUrl = config.stokUrl || '';

    let stokPerProduk = {};
    let stokSiap = false;
    let stokLoading = false;
    let stokError = '';
    let nomorPermintaanStok = 0;
    let stokCukup = false;

    const itemsContainer = document.getElementById('bookingItemsContainer');
    const itemTemplate = document.getElementById('bookingItemTemplate');
    const addItemBtn = document.getElementById('btnAddItem');
    const tanggalInput = document.getElementById('tanggal_acara');
    const stockPeriodLabel = document.getElementById('stockPeriodLabel');
    const stockListEl = document.getElementById('stockList');

    const summaryDateEl = document.getElementById('summaryDate');
    const summaryItemsEl = document.getElementById('summaryItems');
    const summaryTotalLabelEl = document.getElementById('summaryTotalLabel');
    const summaryTotalPriceEl = document.getElementById('summaryTotalPrice');
    const summaryDpPriceEl = document.getElementById('summaryDpPrice');
    const summarySisaPriceEl = document.getElementById('summarySisaPrice');
    const summaryPickupDateEl = document.getElementById('summaryPickupDate');
    const summaryReturnDateEl = document.getElementById('summaryReturnDate');
    const stockWarningEl = document.getElementById('stockWarningBanner');
    const submitBtn = document.getElementById('btnSubmitBooking');

    const alamatWrapper = document.getElementById('alamatPengirimanWrapper');
    const alamatInput = document.getElementById('alamat');
    const methodRadios = form.querySelectorAll('input[name="metode_pengambilan"]');

    const NAMA_HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const NAMA_BULAN = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    const NAMA_BULAN_SINGKAT = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    ];

        function formatRupiah(nominal) {
            return 'Rp ' + Math.round(nominal).toLocaleString('id-ID');
        }
        async function loadStock() {
        const tanggal = tanggalInput ? tanggalInput.value : '';

        if (!stokUrl || !tanggal) {
        nomorPermintaanStok++;
        stokSiap = false;
        stokLoading = false;
        stokCukup = false;
        stokPerProduk = {};
        stokError = !stokUrl ? 'URL pengecekan stok belum tersedia.' : '';
        updateAll();
        return;
    }

        const nomorPermintaan = ++nomorPermintaanStok;

        stokLoading = true;
        stokSiap = false;
        stokError = '';
        updateAll();

        try {
            const url = new URL(stokUrl, window.location.origin);
            url.searchParams.set('tanggal_acara', tanggal);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil informasi stok.');
            }

            const data = await response.json();

            if (nomorPermintaan !== nomorPermintaanStok) return;

            stokPerProduk = {};

            (data.daftar_stok || []).forEach(function (item) {
                stokPerProduk[String(item.id_produk)] = item;
            });

            stokSiap = true;
        } catch (error) {
            if (nomorPermintaan !== nomorPermintaanStok) return;

            stokPerProduk = {};
            stokSiap = false;
            stokError = 'Informasi stok gagal dimuat. Silakan coba kembali.';
        } finally {
            if (nomorPermintaan === nomorPermintaanStok) {
                stokLoading = false;
                updateAll();
            }
        }
    }
    function parseDateString(dateStr) {
        if (!dateStr || !/^\d{4}-\d{2}-\d{2}$/.test(dateStr)) return null;
        const parts = dateStr.split('-').map(Number);
        return new Date(parts[0], parts[1] - 1, parts[2]);
    }

    function addDays(date, days) {
        const copy = new Date(date.getTime());
        copy.setDate(copy.getDate() + days);
        return copy;
    }

    function formatTanggalIndonesia(date, withDay) {
        if (!date) return '-';
        const text = date.getDate() + ' ' + NAMA_BULAN[date.getMonth()] + ' ' + date.getFullYear();
        return withDay ? NAMA_HARI[date.getDay()] + ', ' + text : text;
    }

    function formatPeriodeStok(date) {
        if (!date) return 'Pilih tanggal acara';
        const day = date.getDay();
        if (day === 6 || day === 0) {
            const sabtu = day === 6 ? date : addDays(date, -1);
            const minggu = addDays(sabtu, 1);
            if (sabtu.getMonth() === minggu.getMonth()) {
                return sabtu.getDate() + '–' + minggu.getDate() + ' ' + NAMA_BULAN_SINGKAT[sabtu.getMonth()] + ' ' + sabtu.getFullYear();
            }
            return sabtu.getDate() + ' ' + NAMA_BULAN_SINGKAT[sabtu.getMonth()] + ' – ' +
                minggu.getDate() + ' ' + NAMA_BULAN_SINGKAT[minggu.getMonth()] + ' ' + minggu.getFullYear();
        }
        return date.getDate() + ' ' + NAMA_BULAN_SINGKAT[date.getMonth()] + ' ' + date.getFullYear();
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function getRows() {
        return Array.from(itemsContainer.querySelectorAll('.booking-item-row'));
    }

    function syncRowState(row, index) {
        const productSelect = row.querySelector('[data-field="id_produk"]');
        const qtyInput = row.querySelector('[data-field="jumlah"]');
        const flowerSelect = row.querySelector('[data-field="warna_bunga"]');
        const fabricSelect = row.querySelector('[data-field="warna_kain"]');
        const fabricLabel = row.querySelector('[data-role="fabric-label"]');
        const fabricHint = row.querySelector('[data-role="fabric-disabled-box"]');
        const noteInput = row.querySelector('[data-field="catatan_dekorasi"]');
        const headingEl = row.querySelector('[data-role="row-heading"]');
        const priceEl = row.querySelector('[data-role="row-price"]');
        const removeBtn = row.querySelector('[data-role="remove-row"]');

        // Update input names sequentially so Laravel receives items[0], items[1], ...
        if (productSelect) productSelect.name = 'items[' + index + '][id_produk]';
        if (qtyInput) qtyInput.name = 'items[' + index + '][jumlah]';
        if (flowerSelect) flowerSelect.name = 'items[' + index + '][warna_bunga]';
        if (fabricSelect) fabricSelect.name = 'items[' + index + '][warna_kain]';
        if (noteInput) noteInput.name = 'items[' + index + '][catatan_dekorasi]';

        const product = productSelect ? productMap[String(productSelect.value)] : null;
        const labelProduk = product ? product.nama_produk : 'Pilih Produk';

        if (headingEl) {
            headingEl.textContent = 'Baris Item #' + (index + 1) + ' — ' + labelProduk;
        }
        if (priceEl) {
            priceEl.textContent = product ? formatRupiah(product.harga_sewa) + ' / unit' : 'Rp 0 / unit';
        }

        // Aturan warna kain: wajib untuk hidden_box, nonaktif untuk crystal_box
        const needsFabric = !product || Boolean(product.memiliki_warna_kain);
        if (fabricSelect) {
            if (needsFabric) {
                fabricSelect.disabled = false;
                fabricSelect.required = true;
                fabricSelect.classList.remove('d-none');
                if (fabricHint) fabricHint.classList.add('d-none');
                if (fabricLabel) fabricLabel.innerHTML = 'Warna Kain <span class="text-danger">*</span>';
            } else {
                fabricSelect.value = '';
                fabricSelect.disabled = true;
                fabricSelect.required = false;
                fabricSelect.classList.add('d-none');
                if (fabricHint) fabricHint.classList.remove('d-none');
                if (fabricLabel) fabricLabel.textContent = 'Warna Kain';
            }
        }

        const totalRows = getRows().length;
        if (removeBtn) {
            removeBtn.classList.toggle('d-none', totalRows <= 1);
        }
    }

    function updateAll() {
        const rows = getRows();
        const usedPerProduct = {};
        let totalUnit = 0;
        let totalSewa = 0;
        const summaryHtmlParts = [];

        rows.forEach(function (row, idx) {
            syncRowState(row, idx);

            const productSelect = row.querySelector('[data-field="id_produk"]');
            const qtyInput = row.querySelector('[data-field="jumlah"]');
            const flowerSelect = row.querySelector('[data-field="warna_bunga"]');
            const fabricSelect = row.querySelector('[data-field="warna_kain"]');

            const product = productSelect ? productMap[String(productSelect.value)] : null;
            const qty = Math.max(0, parseInt(qtyInput ? qtyInput.value : '0', 10) || 0);

            if (product && qty > 0) {
                const pid = String(product.id_produk);
                usedPerProduct[pid] = (usedPerProduct[pid] || 0) + qty;

                const subtotal = qty * Number(product.harga_sewa || 0);
                totalUnit += qty;
                totalSewa += subtotal;

                const bungaText = flowerSelect && flowerSelect.value ? 'Bunga: ' + flowerSelect.value : 'Bunga: belum dipilih';
                const kainText = product.memiliki_warna_kain
                    ? (fabricSelect && fabricSelect.value ? 'Kain: ' + fabricSelect.value : 'Kain: belum dipilih')
                    : 'Tanpa Kain';

                summaryHtmlParts.push(
                    '<div class="summary-item-row">' +
                        '<div>' +
                            '<div class="summary-item-name">' + qty + ' × ' + escapeHtml(product.nama_produk) + '</div>' +
                            '<div class="summary-item-meta">' + escapeHtml(bungaText) + ' · ' + escapeHtml(kainText) + '</div>' +
                        '</div>' +
                        '<div class="summary-item-subtotal">' + formatRupiah(subtotal) + '</div>' +
                    '</div>'
                );
            }
        });

        // Update Summary Items
        if (summaryItemsEl) {
            summaryItemsEl.innerHTML = summaryHtmlParts.length > 0
                ? summaryHtmlParts.join('')
                : '<p class="text-muted small mb-0">Belum ada item produk yang dipilih.</p>';
        }

        // Update Totals
        const nominalDp = totalSewa > 0 ? Math.ceil((totalSewa * persenDp) / 100) : 0;
        const sisaPelunasan = Math.max(0, totalSewa - nominalDp);

        if (summaryTotalLabelEl) summaryTotalLabelEl.textContent = 'Total Sewa (' + totalUnit + ' unit)';
        if (summaryTotalPriceEl) summaryTotalPriceEl.textContent = formatRupiah(totalSewa);
        if (summaryDpPriceEl) summaryDpPriceEl.textContent = formatRupiah(nominalDp);
        if (summarySisaPriceEl) summarySisaPriceEl.textContent = formatRupiah(sisaPelunasan);

        // Update Dates
        const selectedDate = parseDateString(tanggalInput ? tanggalInput.value : '');
        if (stockPeriodLabel) {
            stockPeriodLabel.textContent = 'STOK TERSEDIA (' + formatPeriodeStok(selectedDate) + ')';
        }
        if (summaryDateEl) {
            summaryDateEl.textContent = selectedDate
                ? 'Acara: ' + formatTanggalIndonesia(selectedDate, true)
                : 'Pilih tanggal acara terlebih dahulu';
        }
        if (summaryPickupDateEl) {
            summaryPickupDateEl.textContent = selectedDate ? formatTanggalIndonesia(addDays(selectedDate, -1), false) : '-';
        }
        if (summaryReturnDateEl) {
            summaryReturnDateEl.textContent = selectedDate ? formatTanggalIndonesia(addDays(selectedDate, hariBatasKembali), false) : '-';
        }

        // Update Stock List & Over-stock check
        const overStockMessages = [];

        if (stockListEl) {
            if (stokLoading) {
                stockListEl.innerHTML =
                    '<li class="text-muted small">Memuat informasi stok...</li>';
            } else if (!stokSiap) {
                stockListEl.innerHTML =
                    '<li class="text-danger small">' +
                    escapeHtml(stokError || 'Pilih tanggal untuk melihat stok.') +
                    '</li>';
            } else {
                stockListEl.innerHTML = products.map(function (p) {
                    const pid = String(p.id_produk);
                    const requested = usedPerProduct[pid] || 0;
                    const stok = stokPerProduk[pid];

                    if (!stok) {
                        return '<li class="stock-list-item">' +
                            '<span class="stock-product-name">' + escapeHtml(p.nama_produk) + '</span>' +
                            '<span class="stock-product-count">Data stok tidak tersedia</span>' +
                        '</li>';
                    }

                    const tersedia = Number(stok.sisa || 0);
                    const kapasitas = Number(stok.kapasitas || 0);
                    const remaining = tersedia - requested;

                    let stateClass = '';

                    if (requested > tersedia) {
                        stateClass = 'is-over';

                        overStockMessages.push(
                            p.nama_produk + ': stok tersedia ' + tersedia +
                            ' unit, sedangkan jumlah yang dipilih ' + requested + ' unit.'
                        );
                    } else if (remaining <= 2) {
                        stateClass = 'is-low';
                    }

                    return '<li class="stock-list-item">' +
                        '<span class="stock-product-name">' + escapeHtml(p.nama_produk) + '</span>' +
                        '<span class="stock-product-count ' + stateClass + '">' +
                            '<strong>' + Math.max(0, remaining) + '</strong> / ' +
                            kapasitas + ' unit' +
                        '</span>' +
                    '</li>';
                }).join('');
            }
        }
        stokCukup = stokSiap &&
        !stokLoading &&
        overStockMessages.length === 0 &&
        products.every(function (p) {
            return Boolean(stokPerProduk[String(p.id_produk)]);
        });

        if (stockWarningEl) {
            if (stokError) {
                stockWarningEl.textContent = stokError;
                stockWarningEl.classList.add('show');
            } else if (stokLoading) {
                stockWarningEl.textContent = 'Sedang memeriksa ketersediaan stok...';
                stockWarningEl.classList.add('show');
            } else if (overStockMessages.length > 0) {
                stockWarningEl.textContent = overStockMessages.join(' ');
                stockWarningEl.classList.add('show');
            } else {
                stockWarningEl.classList.remove('show');
                stockWarningEl.textContent = '';
            }
        }

        if (submitBtn) {
            submitBtn.disabled = !stokCukup;
        }
        // if (stockListEl) {
        //     stockListEl.innerHTML = products.map(function (p) {
        //         const pid = String(p.id_produk);
        //         const requested = usedPerProduct[pid] || 0;
        //         const remaining = Number(p.stok_fisik || 0) - requested;
        //         let stateClass = '';
        //         if (remaining < 0) {
        //             stateClass = 'is-over';
        //             overStockMessages.push(p.nama_produk + ' melebihi stok fisik (' + requested + '/' + p.stok_fisik + ' unit).');
        //         } else if (remaining <= 2) {
        //             stateClass = 'is-low';
        //         }

        //         return '<li class="stock-list-item">' +
        //             '<span class="stock-product-name">' + escapeHtml(p.nama_produk) + '</span>' +
        //             '<span class="stock-product-count ' + stateClass + '"><strong>' + Math.max(0, remaining) + '</strong> / ' + p.stok_fisik + ' unit</span>' +
        //         '</li>';
        //     }).join('');
        // }

        // if (stockWarningEl) {
        //     if (overStockMessages.length > 0) {
        //         stockWarningEl.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> ' + escapeHtml(overStockMessages.join(' '));
        //         stockWarningEl.classList.add('show');
        //     } else {
        //         stockWarningEl.classList.remove('show');
        //         stockWarningEl.textContent = '';
        //     }
        // }
    }

    function bindRowEvents(row) {
        row.querySelectorAll('select, input').forEach(function (el) {
            el.addEventListener('change', updateAll);
            el.addEventListener('input', updateAll);
        });

        const removeBtn = row.querySelector('[data-role="remove-row"]');
        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
                if (getRows().length <= 1) return;
                row.remove();
                updateAll();
            });
        }
    }

    function syncMetodePengambilan() {
        const selected = form.querySelector('input[name="metode_pengambilan"]:checked');
        const isKirim = selected && selected.value === 'Jasa Kirim';
        if (alamatWrapper) {
            alamatWrapper.classList.toggle('d-none', !isKirim);
        }
        if (alamatInput) {
            alamatInput.required = Boolean(isKirim);
        }
    }

    // Bind existing rows
    getRows().forEach(bindRowEvents);

    // Add new row
    if (addItemBtn && itemTemplate) {
        addItemBtn.addEventListener('click', function () {
            const clone = itemTemplate.content.firstElementChild.cloneNode(true);
            itemsContainer.appendChild(clone);
            bindRowEvents(clone);
            updateAll();
        });
    }

    // Bind date & metode pengambilan
if (tanggalInput) {
    tanggalInput.addEventListener('change', function () {
        updateAll();
        loadStock();
    });
}

    methodRadios.forEach(function (radio) {
        radio.addEventListener('change', syncMetodePengambilan);
    });

    // Popup konfirmasi booking + prevent double submit
    const confirmModal = document.getElementById('bookingConfirmModal');
    const btnCloseConfirm = document.getElementById('btnCloseConfirmModal');
    const btnCancelConfirm = document.getElementById('btnCancelConfirmModal');
    const btnConfirmBooking = document.getElementById('btnConfirmBooking');
    let isBookingConfirmed = false;

    function openConfirmModal() {
        if (!confirmModal) return;
        confirmModal.classList.add('is-open');
        confirmModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        if (btnConfirmBooking) {
            btnConfirmBooking.focus();
        }
    }

    function closeConfirmModal() {
        if (!confirmModal) return;
        confirmModal.classList.remove('is-open');
        confirmModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function setSubmittingState() {
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Mengirim Booking...';
        }
        if (btnConfirmBooking) {
            btnConfirmBooking.disabled = true;
            btnConfirmBooking.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
        }
        if (btnCancelConfirm) {
            btnCancelConfirm.disabled = true;
        }
    }

    if (confirmModal) {
        if (btnCloseConfirm) {
            btnCloseConfirm.addEventListener('click', closeConfirmModal);
        }
        if (btnCancelConfirm) {
            btnCancelConfirm.addEventListener('click', closeConfirmModal);
        }
        confirmModal.addEventListener('click', function (event) {
            if (event.target === confirmModal && !isBookingConfirmed) {
                closeConfirmModal();
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && confirmModal.classList.contains('is-open') && !isBookingConfirmed) {
                closeConfirmModal();
            }
        });
        if (btnConfirmBooking) {
            btnConfirmBooking.addEventListener('click', function () {
                if (isBookingConfirmed) return;
                isBookingConfirmed = true;
                setSubmittingState();
                form.submit();
            });
        }
    }
    form.addEventListener('submit', function (event) {
    if (!stokCukup) {
        event.preventDefault();

        if (stockWarningEl) {
            stockWarningEl.textContent =
                'Booking belum dapat dikirim. Pastikan stok sudah berhasil diperiksa dan jumlah pesanan tersedia.';
            stockWarningEl.classList.add('show');
        }

        return;
    }

    if (confirmModal && !isBookingConfirmed) {
        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        openConfirmModal();
        return;
    }

    setSubmittingState();
});

    // form.addEventListener('submit', function (event) {
    //     if (confirmModal && !isBookingConfirmed) {
    //         event.preventDefault();
    //         if (!form.checkValidity()) {
    //             form.reportValidity();
    //             return;
    //         }
    //         openConfirmModal();
    //         return;
    //     }
    //     setSubmittingState();
    // });

    syncMetodePengambilan();
    updateAll();
    loadStock();
}

function initPaymentUpload() {
    const form = document.getElementById('paymentUploadForm');
    const dropzone = document.getElementById('uploadDropzone');
    const fileInput = document.getElementById('bukti_pembayaran');
    const previewBox = document.getElementById('uploadFilePreview');
    const fileNameEl = document.getElementById('uploadFileName');
    const fileSizeEl = document.getElementById('uploadFileSize');
    const removeBtn = document.getElementById('btnRemoveFile');
    const errorEl = document.getElementById('uploadClientError');
    const submitBtn = document.getElementById('btnSubmitPayment');

    if (!form || !dropzone || !fileInput) return;

    const MAX_SIZE_BYTES = 2 * 1024 * 1024;
    const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'application/pdf'];
    const ALLOWED_EXTS = ['jpg', 'jpeg', 'png', 'pdf'];

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return Math.round(bytes / 1024) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function showError(message) {
        if (!errorEl) return;
        if (message) {
            errorEl.textContent = message;
            errorEl.classList.remove('d-none');
            dropzone.classList.add('is-invalid');
        } else {
            errorEl.textContent = '';
            errorEl.classList.add('d-none');
            dropzone.classList.remove('is-invalid');
        }
    }

    function clearSelection() {
        fileInput.value = '';
        if (previewBox) previewBox.classList.add('d-none');
    }

    function handleFile(file) {
        showError('');

        if (!file) {
            clearSelection();
            return;
        }

        const ext = (file.name.split('.').pop() || '').toLowerCase();
        const typeOk = ALLOWED_TYPES.includes(file.type) || ALLOWED_EXTS.includes(ext);

        if (!typeOk) {
            clearSelection();
            showError('Format berkas tidak didukung. Gunakan JPG, PNG, atau PDF.');
            return;
        }

        if (file.size > MAX_SIZE_BYTES) {
            clearSelection();
            showError('Ukuran berkas melebihi 2 MB. Silakan kompres atau pilih berkas lain.');
            return;
        }

        if (fileNameEl) fileNameEl.textContent = file.name;
        if (fileSizeEl) fileSizeEl.textContent = formatSize(file.size) + ' · Siap diunggah';
        if (previewBox) previewBox.classList.remove('d-none');
    }

    fileInput.addEventListener('change', function () {
        handleFile(fileInput.files && fileInput.files[0] ? fileInput.files[0] : null);
    });

    ['dragenter', 'dragover'].forEach(function (eventName) {
        dropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropzone.classList.add('is-dragover');
        });
    });

    ['dragleave', 'drop'].forEach(function (eventName) {
        dropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropzone.classList.remove('is-dragover');
        });
    });

    dropzone.addEventListener('drop', function (event) {
        const files = event.dataTransfer && event.dataTransfer.files;
        if (!files || !files.length) return;

        try {
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            fileInput.files = dt.files;
        } catch (e) {
            // Browser lama tanpa DataTransfer constructor
        }
        handleFile(files[0]);
    });

    if (removeBtn) {
        removeBtn.addEventListener('click', function () {
            clearSelection();
            showError('');
        });
    }

    form.addEventListener('submit', function () {
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Mengunggah Bukti...';
        }
    });
}
