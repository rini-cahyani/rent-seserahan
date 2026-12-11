document.addEventListener("DOMContentLoaded", function () {

    // =====================================
    // 1. NAVBAR MOBILE
    // =====================================
    const navbarMenu = document.querySelector("#navbarMenu");
    const navLinks = document.querySelectorAll(".navbar-nav .nav-link");

    navLinks.forEach(function (link) {
        link.addEventListener("click", function () {
            if (window.innerWidth < 992 && navbarMenu) {
                const bsCollapse = bootstrap.Collapse.getInstance(navbarMenu);
                if (bsCollapse) {
                    bsCollapse.hide();
                }
            }
        });
    });

    // =====================================
    // 2. NAVBAR SCROLL EFFECT
    // =====================================
    const navbar = document.querySelector(".navbar");

    function handleNavbarScroll() {
        if (!navbar) return;
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    }

    window.addEventListener("scroll", handleNavbarScroll);
    handleNavbarScroll();

    // =====================================
    // 3. ACTIVE NAVBAR SECTION
    // =====================================
    const sections = document.querySelectorAll("section[id]");

    function updateActiveNav() {
        let currentSection = "";

        sections.forEach(function (section) {
            const sectionTop = section.offsetTop - 150;
            const sectionBottom = sectionTop + section.offsetHeight;

            if (window.scrollY >= sectionTop && window.scrollY < sectionBottom) {
                currentSection = section.getAttribute("id");
            }
        });

        navLinks.forEach(function (link) {
            link.classList.remove("active");
            if (link.getAttribute("href") === "#" + currentSection) {
                link.classList.add("active");
            }
        });
    }

    window.addEventListener("scroll", updateActiveNav);
    updateActiveNav();

}); // <-- Penutup DOMContentLoaded yang sebelumnya hilang


/* =========================================
   5. SCRIPT KATALOG SLIDER - TWINSART
   (Harus berada di luar DOMContentLoaded agar terbaca oleh onclick)
   ========================================= */
function geserSlider(sliderId, arah) {
    const slider = document.getElementById(sliderId);
    if (!slider) return;

    const itemPertama = slider.querySelector('.catalog-slide-item');
    if (!itemPertama) return;

    // Menggeser sejauh lebar 1 kartu + jarak antar kartu (gap 1.5rem = 24px)
    const lebarGeser = itemPertama.offsetWidth + 24;

    slider.scrollBy({
        left: arah * lebarGeser,
        behavior: 'smooth'
    });
}

document.addEventListener("DOMContentLoaded", function () {

    // =====================================
    // 1. ANIMASI MUNCUL SAAT DIBUKA & DI-SCROLL (SCROLL REVEAL)
    // =====================================
    const elemenAnimasi = document.querySelectorAll(
        ".hero-content, .about-section img, .about-section .col-lg-6, " +
        ".section-heading, .product-card, .info-card, .cek-booking-card, " +
        ".status-code-card, .status-content-card"
    );

    // Beri class awal tersembunyi pada elemen-elemen tersebut
    elemenAnimasi.forEach(function (el) {
        el.classList.add("reveal-on-scroll");
    });

    const observerScroll = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add("is-visible");
                // Hentikan pantauan setelah elemen muncul agar performa tetap ringan
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12, // Muncul saat 12% bagian elemen masuk ke layar
        rootMargin: "0px 0px -30px 0px"
    });

    elemenAnimasi.forEach(function (el) {
        observerScroll.observe(el);
    });


    // =====================================
    // 2. SMOOTH SCROLL UNTUK LINK ANCHOR (#)
    // =====================================
    document.querySelectorAll('a[href^="#"], a[href*="/#"]').forEach(function (anchor) {
        anchor.addEventListener("click", function (e) {
            const href = this.getAttribute("href");
            const hashIndex = href.indexOf("#");
            if (hashIndex === -1) return;

            const targetId = href.substring(hashIndex);
            if (targetId.length <= 1) return;

            const targetEl = document.querySelector(targetId);
            // Jika target section ada di halaman yang sedang dibuka, scroll dengan halus
            if (targetEl) {
                e.preventDefault();
                const tinggiNavbar = document.querySelector(".navbar")?.offsetHeight || 75;
                const posisiTarget = targetEl.getBoundingClientRect().top + window.scrollY - tinggiNavbar;

                window.scrollTo({
                    top: posisiTarget,
                    behavior: "smooth"
                });
            }
        });
    });


    // =====================================
    // 3. TOMBOL KEMBALI KE ATAS (BACK TO TOP) OTOMATIS
    // =====================================
    const btnTop = document.createElement("button");
    btnTop.innerHTML = '<i class="bi bi-arrow-up"></i>';
    btnTop.className = "btn-back-to-top";
    btnTop.setAttribute("aria-label", "Kembali ke atas");
    document.body.appendChild(btnTop);

    window.addEventListener("scroll", function () {
        if (window.scrollY > 350) {
            btnTop.classList.add("show");
        } else {
            btnTop.classList.remove("show");
        }
    });

    btnTop.addEventListener("click", function () {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });

});

function bukaPreviewFoto(src, label) {
    const gambarEl = document.getElementById('previewGambar');
    const badgeEl = document.getElementById('previewBadge');
    const modalEl = document.getElementById('modalPreviewFoto');

    if (!gambarEl || !badgeEl || !modalEl) return;

    gambarEl.src = src;
    badgeEl.textContent = label;

    const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
    modalInstance.show();
}