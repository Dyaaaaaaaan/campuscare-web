// =========================
// DOM ELEMENTS
// =========================

const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');
const navLinks = document.querySelectorAll('.nav-link');
const searchInput = document.querySelector('.search-input');
const filterButtons = document.querySelectorAll('.filter-btn');
const categoryCards = document.querySelectorAll('.category-card');
const buttons = document.querySelectorAll('button');

// =========================
// HAMBURGER MENU TOGGLE
// =========================


/* =========================
   HAMBURGER MENU TOGGLE
========================= */

const navActions = navMenu?.parentElement.querySelector(
    ':scope > .flex.items-center.gap-3'
);

const mobileActionsItem = document.createElement('li');
mobileActionsItem.className = 'mobile-nav-actions';

function updateMobileNavbar() {
    if (!navMenu || !navActions || !hamburger) return;

    if (window.innerWidth <= 768) {
        // Pindahkan tombol yang sudah ada ke menu mobile
        if (navActions.parentElement !== mobileActionsItem) {
            mobileActionsItem.appendChild(navActions);
            navMenu.appendChild(mobileActionsItem);
        }
    } else {
        // Kembalikan tombol ke posisi desktop semula
        if (navActions.parentElement === mobileActionsItem) {
            navMenu.removeChild(mobileActionsItem);
            navMenu.parentElement.insertBefore(navActions, hamburger);
        }

        navMenu.classList.remove('active');
        hamburger.classList.remove('active');
    }
}

if (hamburger) {
    hamburger.addEventListener('click', () => {
        navMenu?.classList.toggle('active');
        hamburger.classList.toggle('active');
    });
}

updateMobileNavbar();
window.addEventListener('resize', updateMobileNavbar);

// Tutup menu setelah link navigasi ditekan
navLinks.forEach(link => {
    link.addEventListener('click', () => {
        navMenu?.classList.remove('active');
        hamburger?.classList.remove('active');
    });
});

// =========================
// SMOOTH SCROLL
// =========================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// =========================
// SEARCH FUNCTIONALITY
// =========================

if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase();
        
        categoryCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const description = card.querySelector('p').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || description.includes(searchTerm)) {
                card.style.display = 'flex';
                card.classList.add('fade-in-up');
            } else {
                card.style.display = 'none';
            }
        });

        // Reset if search is empty
        if (searchTerm === '') {
            categoryCards.forEach(card => {
                card.style.display = 'flex';
            });
        }
    });
}

// =========================
// FILTER FUNCTIONALITY
// =========================

filterButtons.forEach(button => {
    button.addEventListener('click', (e) => {
        // Remove active class from all buttons
        filterButtons.forEach(btn => btn.classList.remove('active'));
        
        // Add active class to clicked button
        e.target.classList.add('active');
        
        const filterValue = e.target.textContent.trim();
        
        // For demo purposes, just show all cards
        // In a real app, this would filter based on status
        categoryCards.forEach(card => {
            card.style.display = 'flex';
            card.classList.add('fade-in-up');
        });
    });
});

// =========================
// BUTTON CLICK HANDLERS
// =========================

buttons.forEach(button => {
    button.addEventListener('click', function(e) {
        // Create ripple effect
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;

        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            left: ${x}px;
            top: ${y}px;
            pointer-events: none;
            animation: ripple 0.6s ease-out;
        `;

        // Check if element already has position property
        if (window.getComputedStyle(this).position === 'static') {
            this.style.position = 'relative';
        }

        this.appendChild(ripple);
        ripple.addEventListener('animationend', () => ripple.remove());

        // Handle button actions
        if (this.textContent.includes('Buat Laporan') || 
            this.textContent.includes('Mulai Laporan') ||
            this.textContent.includes('Lapor Sekarang') ||
            this.textContent.includes('Buat Laporan Pertama')) {
            
            // Simulate navigation or modal
            console.log('Navigating to report form...');
            // In a real app, this would navigate to the report form
            openReportModal(this.closest('.category-card')?.querySelector('h3').textContent);
        }
        
        if (this.textContent.includes('Pelajari Lebih Lanjut')) {
            console.log('Opening details...');
            document.querySelector('#tentang').scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// =========================
// NOTIFICATION SYSTEM
// =========================

function showNotification(message) {
    const notification = document.createElement('div');
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #0066cc;
        color: white;
        padding: 16px 24px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 102, 204, 0.3);
        font-weight: 500;
        z-index: 1000;
        animation: slideInUp 0.3s ease-out;
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOutDown 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// =========================
// INTERSECTION OBSERVER
// =========================

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function countUp(el) {
    const m = el.textContent.match(/^([\d.]+)(.*)$/);
    if (!m || m[2].startsWith('/') || reduceMotion) return;
    const end = parseFloat(m[1]), dec = (m[1].split('.')[1] || '').length, t0 = performance.now();
    const tick = (t) => {
        const p = Math.min((t - t0) / 1400, 1);
        el.textContent = (end * (1 - Math.pow(1 - p, 3))).toFixed(dec) + m[2];
        if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
}

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('in');
        if (entry.target.classList.contains('stat-card')) countUp(entry.target.querySelector('.stat-number'));
        observer.unobserve(entry.target);
    });
}, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.category-card, .section-header, .stat-card, .step-card, .chart-card, .testi-card, .welcome-container').forEach(el => {
    el.classList.add('reveal');
    el.style.setProperty('--d', ([...el.parentElement.children].indexOf(el) % 3) * 90 + 'ms');
    observer.observe(el);
});

// =========================
// NAVBAR SCROLL EFFECT
// =========================

const navbar = document.querySelector('.navbar');
const progressBar = document.querySelector('.progress-bar');

// Highlight the nav link of the section currently in view
const spy = new IntersectionObserver((entries) => {
   entries.forEach(e => e.isIntersecting && navLinks.forEach(l =>
     l.classList.toggle('active', l.getAttribute('href') === '#' + e.target.id || l.hasAttribute('data-current')))); 
}, { rootMargin: '-45% 0px -50% 0px' });
document.querySelectorAll('main section[id]').forEach(s => spy.observe(s));

/*window.addEventListener('scroll', () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    navbar?.classList.toggle('scrolled', window.scrollY > 40);
    if (progressBar) progressBar.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
}, { passive: true });*/

const BUBBLE_OFFSET = 80; // jarak scroll (px) sebelum bubble muncul

function onScroll() {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    navbar?.classList.toggle('scrolled', window.scrollY > BUBBLE_OFFSET);
    if (progressBar) progressBar.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
}

window.addEventListener('scroll', onScroll, { passive: true });
onScroll(); // cek posisi awal

// =========================
// FORM VALIDATION (Future use)
// =========================

function validateForm(formData) {
    const { category, category_id, title, description, location } = formData;
    const hasCategory = Boolean((category_id && String(category_id).trim() !== '') || (category && String(category).trim() !== ''));

    if (!hasCategory) {
        showNotification('Silakan pilih kategori');
        return false;
    }

    if (!title || String(title).trim() === '') {
        showNotification('Silakan masukkan judul laporan');
        return false;
    }

    if (!description || String(description).trim() === '') {
        showNotification('Silakan masukkan deskripsi masalah');
        return false;
    }

    if (!location || String(location).trim() === '') {
        showNotification('Silakan masukkan lokasi');
        return false;
    }

    return true;
}

// =========================
// API: AMBIL DATA LAPORAN (Week 13 - CORS & REST API Integration)
// =========================

const API_BASE = (window.CAMPUSCARE_API_BASE || 'http://localhost:8000/api').replace(/\/+$/, '');
const STORAGE_BASE = (window.CAMPUSCARE_STORAGE_BASE || 'http://localhost:8000/storage').replace(/\/+$/, '');
const REPORTS_API_URL = `${API_BASE}/reports`;
const CATEGORIES_API_URL = `${API_BASE}/categories`;
const LOGIN_API_URL = `${API_BASE}/login`;
const ME_API_URL = `${API_BASE}/me`;
const TOKEN_STORAGE_KEY = 'campuscare_jwt_token';
const SESSION_STORAGE_KEY = 'campuscare_session';
const DEFAULT_CATEGORIES = [
    'Ruang Kelas',
    'Listrik & Penerangan',
    'Fasilitas Air',
    'AC & Pendingin',
    'Peralatan IT',
    'Jaringan Wi-Fi',
    'Pintu & Jendela',
    'Struktur Bangunan',
    'Kebersihan'
];

let apiReports = [];
let apiCategories = [];
let apiState = 'loading';              // 'loading' | 'success' | 'error'
let jwtToken = localStorage.getItem(TOKEN_STORAGE_KEY) || '';

function authHeaders(extra = {}) {
    const headers = {
        Accept: 'application/json',
        ...extra
    };
    if (jwtToken) {
        headers.Authorization = `Bearer ${jwtToken}`;
    }
    return headers;
}

function resolveReportImageUrl(rawImage, rawImageUrl) {
    if (rawImageUrl) return rawImageUrl;
    if (!rawImage) return '';
    if (/^(https?:\/\/|data:)/i.test(rawImage)) return rawImage;
    return `${STORAGE_BASE}/${String(rawImage).replace(/^\/+/, '')}`;
}

function normalizeLocation(loc) {
    if (!loc) return '-';
    if (typeof loc === 'string') return loc;
    return [loc.building, loc.floor, loc.room].filter(Boolean).join(', ') || '-';
}

function normalizeReport(item) {
    const categoryName = typeof item.category === 'object' && item.category !== null
        ? item.category.name
        : (item.category || 'Umum');
    const userName = typeof item.user === 'object' && item.user !== null
        ? item.user.name
        : (item.user_name || 'Pengguna');

    return {
        id: item.id,
        user_id: item.user_id ?? item.user?.id ?? null,
        user_name: userName,
        category_id: item.category_id ?? item.category?.id ?? '',
        category: categoryName || 'Umum',
        title: item.title || '',
        description: item.description || '',
        location: normalizeLocation(item.location),
        status: item.status || 'Menunggu',
        image: item.image || null,
        image_url: resolveReportImageUrl(item.image, item.image_url),
        reported_at: item.reported_at || item.date || ''
    };
}

async function extractApiError(response, fallbackMessage) {
    try {
        const body = await response.json();
        if (body?.errors && typeof body.errors === 'object') {
            const messages = Object.values(body.errors).flat().filter(Boolean);
            if (messages.length) return messages.join(' ');
        }
        if (body?.message) return body.message;
    } catch (e) {
        // ignore parse errors
    }
    return fallbackMessage;
}

async function loadCategories() {
    const select = document.getElementById('reportCategorySelect');
    if (!select) return;

    try {
        const response = await fetch(CATEGORIES_API_URL, {
            headers: authHeaders()
        });
        if (!response.ok) throw new Error('Gagal mengambil kategori');
        const payload = await response.json();
        apiCategories = Array.isArray(payload.data) ? payload.data : [];
    } catch (err) {
        apiCategories = [];
    }

    if (apiCategories.length > 0) {
        select.innerHTML = apiCategories
            .map(c => `<option value="${esc(c.id)}" data-name="${esc(c.name)}">${esc(c.name)}</option>`)
            .join('');
    } else {
        select.innerHTML = DEFAULT_CATEGORIES
            .map(name => `<option value="${esc(name)}" data-name="${esc(name)}">${esc(name)}</option>`)
            .join('');
    }
}

async function loadReports() {
    apiState = 'loading';
    renderReports();                   // tampilkan loading

    try {
        const response = await fetch(REPORTS_API_URL, {
            headers: authHeaders()
        });
        if (!response.ok) {
            throw new Error(await extractApiError(response, 'Gagal mengambil data dari Laravel API'));
        }
        const payload = await response.json();
        const rows = Array.isArray(payload.data) ? payload.data : (Array.isArray(payload) ? payload : []);
        apiReports = rows.map(normalizeReport);
        apiState = 'success';
    } catch (error) {
        console.error(error);
        apiReports = [];
        apiState = 'error';
    }

    renderReports();
    renderCharts();
}

// =========================
// LOCAL STORAGE
// =========================

function saveReport(reportData) {
    const reports = JSON.parse(localStorage.getItem('campuscare_reports')) || [];
    reports.push({
        ...reportData,
        id: Date.now(),
        date: new Date().toISOString(),
        status: 'Menunggu'
    });
    localStorage.setItem('campuscare_reports', JSON.stringify(reports));
    return true;
}

function getReports() {
    return JSON.parse(localStorage.getItem('campuscare_reports')) || [];
}

// =========================
// KEYBOARD NAVIGATION
// =========================

document.addEventListener('keydown', (e) => {
    // ESC to close menu
    if (e.key === 'Escape' && navMenu?.classList.contains('active')) {
        navMenu.classList.remove('active');
        hamburger?.classList.remove('active');
    }

    // Tab key for accessibility
    if (e.key === 'Tab') {
        document.body.classList.add('keyboard-nav');
    }
});

document.addEventListener('mousedown', () => {
    document.body.classList.remove('keyboard-nav');
});

// =========================
// INITIALIZATION
// =========================

document.addEventListener('DOMContentLoaded', () => {
    console.log('CampusCare initialized');
    
    // Add fade-in animation to hero section
    const hero = document.querySelector('.hero');
    if (hero) {
        hero.classList.add('fade-in');
    }

});

// =========================
// CSS ANIMATIONS (Runtime)
// =========================

const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }

    @keyframes slideInUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes slideOutDown {
        from {
            transform: translateY(0);
            opacity: 1;
        }
        to {
            transform: translateY(20px);
            opacity: 0;
        }
    }

    .keyboard-nav *:focus {
        outline: 2px solid #0066cc;
        outline-offset: 2px;
    }
`;
document.head.appendChild(style);

// =========================
// REPORT LIST, CHARTS & MODAL
// =========================

const STATUS = ['Menunggu', 'Diajukan', 'Diverifikasi', 'Diproses', 'Selesai'];
const reportList = document.getElementById('reportList');
const modal = document.getElementById('reportModal');
const reportForm = document.getElementById('reportForm');
const reportFormError = document.getElementById('reportFormError');
const reportIdInput = document.getElementById('reportIdInput');
const reportStatusWrap = document.getElementById('reportStatusWrap');
const reportStatusSelect = document.getElementById('reportStatusSelect');
const reportModalTitle = document.getElementById('modalTitle');
const reportSubmitBtn = document.getElementById('reportSubmitBtn');
const uploadLabelText = document.getElementById('uploadLabelText');
let activeFilter = 'Semua';
let lastFocus = null;
let editingReportId = null;

const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const allReports = () => apiReports;

const reportImageInput = document.getElementById('reportImage');
const imagePreviewContainer = document.getElementById('imagePreviewContainer');
const imagePreview = document.getElementById('imagePreview');
const removeImageBtn = document.getElementById('removeImageBtn');

if (reportImageInput) {
    reportImageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            showNotification('File harus berupa gambar (JPG, PNG, GIF, WEBP).');
            reportImageInput.value = '';
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            showNotification('Ukuran foto maksimal 2 MB (2048 KB).');
        }
        const reader = new FileReader();
        reader.onload = function(evt) {
            imagePreview.src = evt.target.result;
            imagePreviewContainer.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });

    removeImageBtn?.addEventListener('click', () => {
        resetImageUpload();
    });
}

function resetImageUpload() {
    if (reportImageInput) reportImageInput.value = '';
    if (imagePreview) imagePreview.src = '';
    imagePreviewContainer?.classList.add('hidden');
}

function showReportFormError(message) {
    if (!reportFormError) {
        showNotification(message);
        return;
    }
    reportFormError.textContent = message;
    reportFormError.classList.remove('hidden');
}

function clearReportFormError() {
    if (!reportFormError) return;
    reportFormError.textContent = '';
    reportFormError.classList.add('hidden');
}

window.openLightbox = function(src) {
    let lb = document.getElementById('lightboxModal');
    if (!lb) {
        lb = document.createElement('div');
        lb.id = 'lightboxModal';
        lb.className = 'fixed inset-0 z-[500] flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm cursor-pointer';
        lb.onclick = () => lb.classList.add('hidden');
        lb.innerHTML = `<img id="lightboxImg" class="max-h-[90vh] max-w-[90vw] rounded-2xl object-contain shadow-2xl">`;
        document.body.appendChild(lb);
    }
    document.getElementById('lightboxImg').src = src;
    lb.classList.remove('hidden');
};

function renderReports() {
    if (!reportList) return;

    if (apiState === 'loading') {
        reportList.innerHTML = '<p class="empty"><span class="spinner"></span>Mengambil data dari Laravel API...</p>';
        return;
    }
    if (apiState === 'error') {
        reportList.innerHTML = `<div class="empty">
            <p><b>Gagal mengambil data dari Laravel API</b></p>
            <p>Pastikan server Laravel berjalan di ${esc(API_BASE)} dan CORS aktif.</p>
            <button type="button" id="retryBtn" class="btn-secondary" style="margin-top:12px">Coba Lagi</button>
        </div>`;
        return;
    }

    const q = searchInput ? searchInput.value.toLowerCase() : '';
    const rows = allReports().filter(r =>
        (activeFilter === 'Semua' || r.status === activeFilter) &&
        `${r.title} ${r.category} ${r.location} ${r.description}`.toLowerCase().includes(q));

    reportList.innerHTML = rows.length
        ? rows.map(r => `<article class="report-item" style="display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;">
            <i class="dot ${esc(r.status)}"></i>
            ${r.image_url ? `<img src="${esc(r.image_url)}" alt="${esc(r.title)}" class="h-12 w-12 shrink-0 rounded-xl object-cover border border-solid border-[#e0e0e0] cursor-pointer transition hover:scale-105" onclick="openLightbox('${esc(r.image_url)}')" title="Klik untuk memperbesar foto">` : ''}
            <div style="flex: 1; min-width: 180px;">
                <h4>${esc(r.title)}</h4>
                <p>${esc(r.category)} · ${esc(r.location)}${r.user_name ? ` · ${esc(r.user_name)}` : ''}</p>
                ${r.description ? `<p class="mt-0.5 text-xs text-[#5b6b86]">${esc(r.description)}</p>` : ''}
            </div>
            ${statusControl(r)}
        </article>`).join('')
        : '<p class="empty">Belum ada laporan dengan filter ini. Coba status lain atau buat laporan baru.</p>';
}

function renderCharts() {
    // Elemen grafik (#donut, #donutLegend, #bars) tidak ada di halaman ini.
    // Tanpa pengecekan ini, error akan menghentikan seluruh script (termasuk tombol Masuk).
    if (!document.getElementById('donut')) return;
    const st = { Selesai: 0, Diproses: 0, Diverifikasi: 0, Diajukan: 0, Menunggu: 0 };
    const cat = {};
    allReports().forEach(r => {
        st[r.status] = (st[r.status] || 0) + 1;
        cat[r.category] = (cat[r.category] || 0) + 1;
    });
    const total = STATUS.reduce((a, s) => a + (st[s] || 0), 0);
    let off = 25;
    document.getElementById('donut').innerHTML = STATUS.map(s => {
        const p = total > 0 ? (st[s] / total * 100) : 0;
        const c = `<circle class="seg ${s}" cx="21" cy="21" r="16" pathLength="100" stroke-dasharray="${p} ${100 - p}" stroke-dashoffset="${off}"/>`;
        off -= p;
        return c;
    }).join('') + `<text x="21" y="22.5" class="tot">${total}</text><text x="21" y="27" class="sub">laporan</text>`;
    document.getElementById('donutLegend').innerHTML = STATUS.map(s =>
        `<li><i class="dot ${s}"></i>${s}<b>${st[s] || 0}</b></li>`).join('');
    const top = Object.entries(cat).sort((a, b) => b[1] - a[1]).slice(0, 5);
    const max = top.length ? top[0][1] : 1;
    document.getElementById('bars').innerHTML = top.map(([n, v]) =>
        `<div class="bar"><span>${esc(n)}</span><i style="--w:${v / max * 100}%"><b>${v}</b></i></div>`).join('');
}

function selectCategoryOption(categoryNameOrId) {
    const sel = reportForm?.elements.category_id;
    if (!sel || !categoryNameOrId) return;
    const match = [...sel.options].find(
        o => String(o.value) === String(categoryNameOrId) ||
             (o.dataset.name && o.dataset.name.toLowerCase() === String(categoryNameOrId).toLowerCase()) ||
             o.textContent.trim().toLowerCase() === String(categoryNameOrId).toLowerCase()
    );
    if (match) sel.value = match.value;
}

function openReportModal(category) {
    if (!requireAuthenticated()) return;
    editingReportId = null;
    if (reportIdInput) reportIdInput.value = '';
    if (reportModalTitle) reportModalTitle.textContent = 'Buat laporan baru';
    if (reportSubmitBtn) reportSubmitBtn.textContent = 'Kirim laporan';
    if (uploadLabelText) uploadLabelText.textContent = 'Unggah Foto Bukti (Opsional)';
    reportStatusWrap?.classList.add('hidden');
    clearReportFormError();
    reportForm?.reset();
    resetImageUpload();

    lastFocus = document.activeElement;
    selectCategoryOption(category);
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    setTimeout(() => reportForm.elements.title.focus(), 250);
}

window.openEditModal = function(reportId) {
    if (!requireAuthenticated()) return;
    const report = allReports().find(r => Number(r.id) === Number(reportId));
    if (!report) {
        showNotification('Data laporan tidak ditemukan.');
        return;
    }

    editingReportId = report.id;
    if (reportIdInput) reportIdInput.value = String(report.id);
    if (reportModalTitle) reportModalTitle.textContent = `Edit laporan #${report.id}`;
    if (reportSubmitBtn) reportSubmitBtn.textContent = 'Simpan perubahan';
    if (uploadLabelText) uploadLabelText.textContent = 'Ganti Foto Bukti (Opsional)';
    clearReportFormError();
    resetImageUpload();

    selectCategoryOption(report.category_id || report.category);
    reportForm.elements.title.value = report.title || '';
    reportForm.elements.location.value = report.location === '-' ? '' : (report.location || '');
    reportForm.elements.description.value = report.description || '';

    if (reportStatusWrap && reportStatusSelect) {
        if (isAdmin()) {
            reportStatusWrap.classList.remove('hidden');
            reportStatusSelect.value = report.status || 'Menunggu';
        } else {
            reportStatusWrap.classList.add('hidden');
        }
    }

    if (report.image_url && imagePreview && imagePreviewContainer) {
        imagePreview.src = report.image_url;
        imagePreviewContainer.classList.remove('hidden');
    }

    lastFocus = document.activeElement;
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    setTimeout(() => reportForm.elements.title.focus(), 250);
};

function closeReportModal() {
    editingReportId = null;
    if (reportIdInput) reportIdInput.value = '';
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    clearReportFormError();
    resetImageUpload();
    lastFocus?.focus();
}

if (modal) {
    loadCategories();

    modal.addEventListener('click', e => {
        if (e.target === modal || e.target.closest('.modal-close, .modal-cancel')) closeReportModal();
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && modal.classList.contains('open')) closeReportModal();
    });

    reportForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearReportFormError();

        if (!jwtToken || !currentUser) {
            closeReportModal();
            openLogin();
            return;
        }

        const rawForm = Object.fromEntries(new FormData(reportForm));
        if (!validateForm(rawForm)) return;

        const file = reportImageInput?.files?.[0] || null;
        const selectedCategoryOption = reportForm.elements.category_id?.selectedOptions?.[0];
        const categoryValue = rawForm.category_id || '';
        const isNumericCategoryId = /^\d+$/.test(String(categoryValue));

        try {
            let response;

            if (editingReportId) {
                if (file) {
                    const formData = new FormData();
                    formData.append('_method', 'PUT');
                    formData.append('title', rawForm.title.trim());
                    formData.append('location', rawForm.location.trim());
                    formData.append('description', rawForm.description.trim());
                    if (isNumericCategoryId) {
                        formData.append('category_id', categoryValue);
                    } else {
                        formData.append('category', selectedCategoryOption?.dataset.name || categoryValue);
                    }
                    if (isAdmin() && rawForm.status) {
                        formData.append('status', rawForm.status);
                    }
                    formData.append('image', file);

                    response = await fetch(`${REPORTS_API_URL}/${encodeURIComponent(editingReportId)}`, {
                        method: 'POST',
                        headers: authHeaders(),
                        body: formData
                    });
                } else {
                    const payload = {
                        title: rawForm.title.trim(),
                        location: rawForm.location.trim(),
                        description: rawForm.description.trim()
                    };
                    if (isNumericCategoryId) {
                        payload.category_id = Number(categoryValue);
                    } else {
                        payload.category = selectedCategoryOption?.dataset.name || categoryValue;
                    }
                    if (isAdmin() && rawForm.status) {
                        payload.status = rawForm.status;
                    }

                    response = await fetch(`${REPORTS_API_URL}/${encodeURIComponent(editingReportId)}`, {
                        method: 'PUT',
                        headers: authHeaders({ 'Content-Type': 'application/json' }),
                        body: JSON.stringify(payload)
                    });
                }
            } else {
                const formData = new FormData();
                formData.append('title', rawForm.title.trim());
                formData.append('location', rawForm.location.trim());
                formData.append('description', rawForm.description.trim());
                if (isNumericCategoryId) {
                    formData.append('category_id', categoryValue);
                } else {
                    formData.append('category', selectedCategoryOption?.dataset.name || categoryValue);
                }
                if (file) {
                    formData.append('image', file);
                }

                response = await fetch(REPORTS_API_URL, {
                    method: 'POST',
                    headers: authHeaders(),
                    body: formData
                });
            }

            if (response.status === 401) {
                clearSessionState();
                closeReportModal();
                openLogin();
                showNotification('Sesi login berakhir. Silakan masuk kembali.');
                return;
            }

            if (!response.ok) {
                const errMsg = await extractApiError(response, 'Gagal menyimpan laporan ke server.');
                showReportFormError(errMsg);
                return;
            }

            const wasEditing = Boolean(editingReportId);
            resetImageUpload();
            reportForm.reset();
            closeReportModal();
            activeFilter = 'Semua';
            filterButtons.forEach(b => b.classList.toggle('active', b.textContent.trim() === 'Semua'));

            await loadReports();
            showNotification(wasEditing ? 'Laporan berhasil diperbarui.' : 'Laporan terkirim ke Laravel API.');
        } catch (err) {
            console.error(err);
            showReportFormError('Tidak dapat terhubung ke server Laravel API.');
        }
    });

    filterButtons.forEach(b => b.addEventListener('click', () => { activeFilter = b.textContent.trim(); renderReports(); }));
    searchInput?.addEventListener('input', renderReports);

    // Cursor spotlight on cards
    document.querySelectorAll('.category-card, .testi-card').forEach(c => c.addEventListener('pointermove', e => {
        const r = c.getBoundingClientRect();
        c.style.setProperty('--mx', e.clientX - r.left + 'px');
        c.style.setProperty('--my', e.clientY - r.top + 'px');
    }));

    renderReports();
    renderCharts();
}

// =========================
// EXPORT FUNCTIONS
// =========================

window.CampusCare = {
    saveReport,
    getReports,
    validateForm,
    showNotification
};


// =========================
// LOGIN MAHASISWA & ADMIN (JWT Laravel API)
// =========================

const ROLE_INFO = {
    mahasiswa: {
        label: 'Email Mahasiswa',
        placeholder: '2024001@student.umm.ac.id',
        hint: 'Akun demo: 2024001@student.umm.ac.id · kata sandi: mahasiswa123'
    },
    admin: {
        label: 'Email Admin',
        placeholder: 'admin@campuscare.id',
        hint: 'Akun demo: admin@campuscare.id · kata sandi: admin123'
    }
};

var currentUser = null; // var: dipakai renderReports() yang berjalan lebih awal
try { currentUser = JSON.parse(localStorage.getItem(SESSION_STORAGE_KEY)); } catch (e) { currentUser = null; }
if (!jwtToken) currentUser = null;
let loginRole = 'mahasiswa';

const loginModal = document.getElementById('loginModal');
const loginForm = document.getElementById('loginForm');
const loginError = document.getElementById('loginError');

function isAdmin() { return !!currentUser && currentUser.role === 'admin'; }

function clearSessionState() {
    jwtToken = '';
    currentUser = null;
    localStorage.removeItem(TOKEN_STORAGE_KEY);
    localStorage.removeItem(SESSION_STORAGE_KEY);
    updateAuthUI();
}

function normalizeLoginEmail(rawInput, role) {
    const trimmed = String(rawInput || '').trim();
    if (trimmed === '2024001') return '2024001@student.umm.ac.id';
    if (trimmed === 'admin') return 'admin@campuscare.id';
    if (!trimmed.includes('@') && role === 'admin') return `${trimmed}@campuscare.id`;
    if (!trimmed.includes('@') && role === 'mahasiswa' && trimmed !== '') return `${trimmed}@student.umm.ac.id`;
    return trimmed;
}

// Render kontrol aksi per laporan (Admin: ubah status + edit + hapus; Pemilik: edit + hapus)
function statusControl(r) {
    const canModify = Boolean(currentUser) && (isAdmin() || Number(r.user_id) === Number(currentUser.id));
    const statusMarkup = isAdmin()
        ? `<select data-id="${esc(r.id)}" aria-label="Ubah status laporan" class="rounded-full border border-solid border-[#e0e0e0] bg-white px-3 py-1 text-xs font-semibold text-ink outline-none focus:border-brand">
            ${STATUS.map(s => `<option value="${s}"${s === r.status ? ' selected' : ''}>${s}</option>`).join('')}
           </select>`
        : `<span class="status ${esc(r.status)}">${esc(r.status)}</span>`;

    if (!canModify) {
        return `<div style="margin-left: auto; display: flex; align-items: center; gap: 8px;">${statusMarkup}</div>`;
    }

    return `
        <div style="margin-left: auto; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            ${statusMarkup}
            <button type="button" onclick="openEditModal('${esc(r.id)}')" class="rounded-full bg-blue-100 text-blue-700 px-3 py-1 text-xs font-semibold hover:bg-blue-600 hover:text-white transition cursor-pointer">
                Edit
            </button>
            <button type="button" onclick="deleteReportFromWeb('${esc(r.id)}')" class="rounded-full bg-red-100 text-red-600 px-3 py-1 text-xs font-semibold hover:bg-red-600 hover:text-white transition cursor-pointer">
                Hapus
            </button>
        </div>
    `;
}

function setLoginRole(role) {
    loginRole = role;
    document.querySelectorAll('.role-tab').forEach(t => {
        const on = t.dataset.role === role;
        t.classList.toggle('bg-white', on);
        t.classList.toggle('text-brand', on);
        t.classList.toggle('shadow-sm', on);
        t.classList.toggle('text-[#5b6b86]', !on);
    });
    const idLabel = document.getElementById('idLabel');
    const loginHint = document.getElementById('loginHint');
    const emailInput = loginForm?.elements.email;
    if (idLabel) idLabel.textContent = ROLE_INFO[role].label;
    if (loginHint) loginHint.textContent = ROLE_INFO[role].hint;
    if (emailInput) emailInput.placeholder = ROLE_INFO[role].placeholder;
    loginError?.classList.add('hidden');
}

function openLogin() {
    setLoginRole(loginRole);
    loginModal.classList.replace('hidden', 'flex');
    loginModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    setTimeout(() => loginForm.elements.email.focus(), 50);
}

function closeLogin() {
    loginModal.classList.replace('flex', 'hidden');
    loginModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

function updateAuthUI() {
    const on = !!currentUser && !!jwtToken;
    const chip = document.getElementById('userChip');
    const loginBtn = document.getElementById('loginBtn');
    if (loginBtn) loginBtn.classList.toggle('hidden', on);
    if (chip) {
        chip.classList.toggle('hidden', !on);
        chip.classList.toggle('flex', on);
    }
    if (on) {
        document.getElementById('userName').textContent = currentUser.name;
        document.getElementById('userRole').textContent = isAdmin() ? 'Admin' : 'Mahasiswa';
    }
    if (reportList) { renderReports(); renderCharts(); }
}

function requireAuthenticated() {
    if (!currentUser || !jwtToken) {
        showNotification('Silakan masuk terlebih dahulu untuk membuat atau mengubah laporan.');
        openLogin();
        return false;
    }
    return true;
}

async function verifySavedJwtSession() {
    if (!jwtToken) {
        updateAuthUI();
        return;
    }

    try {
        const response = await fetch(ME_API_URL, {
            headers: authHeaders()
        });
        if (!response.ok) {
            clearSessionState();
            return;
        }
        const payload = await response.json();
        if (payload?.data) {
            currentUser = payload.data;
            localStorage.setItem(SESSION_STORAGE_KEY, JSON.stringify(currentUser));
            updateAuthUI();
        }
    } catch (err) {
        // Pertahankan state lokal sementara jika server belum menyala
        updateAuthUI();
    }
}

if (loginModal) {
    document.getElementById('loginBtn').addEventListener('click', openLogin);
    document.getElementById('loginClose').addEventListener('click', closeLogin);
    loginModal.addEventListener('click', e => { if (e.target === loginModal) closeLogin(); });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !loginModal.classList.contains('hidden')) closeLogin();
    });
    document.querySelectorAll('.role-tab').forEach(t => t.addEventListener('click', () => setLoginRole(t.dataset.role)));

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        loginError.classList.add('hidden');

        const formValues = Object.fromEntries(new FormData(loginForm));
        const email = normalizeLoginEmail(formValues.email, loginRole);
        const password = formValues.password || '';

        if (!email || !password) {
            loginError.textContent = 'Email dan kata sandi wajib diisi.';
            loginError.classList.remove('hidden');
            return;
        }

        try {
            const response = await fetch(LOGIN_API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json'
                },
                body: JSON.stringify({ email, password })
            });

            if (!response.ok) {
                loginError.textContent = await extractApiError(response, 'Email atau kata sandi salah.');
                loginError.classList.remove('hidden');
                return;
            }

            const loginData = await response.json();
            jwtToken = loginData.access_token || '';
            if (!jwtToken) {
                throw new Error('Token JWT tidak diterima dari server.');
            }
            localStorage.setItem(TOKEN_STORAGE_KEY, jwtToken);

            // Ambil profil pengguna dari protected endpoint /api/me menggunakan Bearer token
            const meResponse = await fetch(ME_API_URL, {
                headers: authHeaders()
            });
            if (meResponse.ok) {
                const mePayload = await meResponse.json();
                currentUser = mePayload.data || loginData.user;
            } else {
                currentUser = loginData.user || { email, name: email, role: loginRole };
            }

            localStorage.setItem(SESSION_STORAGE_KEY, JSON.stringify(currentUser));
            loginForm.reset();
            closeLogin();
            updateAuthUI();
            await loadReports();
            showNotification('Masuk sebagai ' + currentUser.name);
        } catch (err) {
            console.error(err);
            loginError.textContent = 'Gagal terhubung ke Laravel API untuk login.';
            loginError.classList.remove('hidden');
        }
    });

    document.getElementById('logoutBtn').addEventListener('click', () => {
        clearSessionState();
        showNotification('Kamu sudah keluar.');
    });

    // Admin: Ubah status laporan via HTTP PUT + JWT Bearer Token
    reportList?.addEventListener('change', async (e) => {
        const sel = e.target.closest('select[data-id]');
        if (!sel || !isAdmin()) return;

        e.preventDefault();
        e.stopPropagation();

        const reportId = sel.dataset.id;
        const newStatus = sel.value;

        try {
            const response = await fetch(`${REPORTS_API_URL}/${encodeURIComponent(reportId)}`, {
                method: 'PUT',
                headers: authHeaders({ 'Content-Type': 'application/json' }),
                body: JSON.stringify({ status: newStatus })
            });

            if (response.status === 401) {
                clearSessionState();
                openLogin();
                showNotification('Sesi login berakhir. Silakan masuk kembali.');
                return;
            }

            if (!response.ok) {
                throw new Error(await extractApiError(response, 'Gagal memperbarui status'));
            }

            await loadReports();
            showNotification('Status laporan berhasil diperbarui.');
        } catch (err) {
            console.error(err);
            showNotification('Gagal memperbarui status: ' + err.message);
        }
    });

    // Hapus laporan via HTTP DELETE + JWT Bearer Token
    window.deleteReportFromWeb = async function(id) {
        if (!requireAuthenticated()) return;
        if (!id || id === 'undefined') {
            showNotification('ID laporan tidak valid.');
            return;
        }

        if (!confirm('Apakah Anda yakin ingin menghapus laporan ini?')) return;

        try {
            const response = await fetch(`${REPORTS_API_URL}/${encodeURIComponent(id)}`, {
                method: 'DELETE',
                headers: authHeaders()
            });

            if (response.status === 401) {
                clearSessionState();
                openLogin();
                showNotification('Sesi login berakhir. Silakan masuk kembali.');
                return;
            }

            if (!response.ok) {
                throw new Error(await extractApiError(response, 'Gagal menghapus laporan'));
            }

            await loadReports();
            showNotification('Laporan berhasil dihapus.');
        } catch (err) {
            console.error(err);
            showNotification('Gagal menghapus laporan: ' + err.message);
        }
    };

    // =========================
// WHY SHOWCASE (Mengapa Memilih CampusCare)
// =========================
(function () {
    const root = document.querySelector('[data-why]');
    if (!root) return;

    const cards  = [...root.querySelectorAll('[data-why-card]')];
    const slides = [...root.querySelectorAll('[data-why-slide]')];
    const dots   = [...root.querySelectorAll('[data-why-dot]')];

    const DELAY = 5500; // jeda ganti otomatis (ms)
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let index = 0, timer = null, locked = false;

    function show(n) {
        index = n;
        cards.forEach((c, k) => {
            c.dataset.active = k === n;
            c.querySelector('button').setAttribute('aria-expanded', k === n);
        });
        slides.forEach((s, k) => {
            s.dataset.active = k === n;
            s.setAttribute('aria-hidden', k !== n);
        });
        dots.forEach((d, k) => { d.dataset.active = k === n; });
    }

    function stop() { clearInterval(timer); timer = null; }
    function start() {
        if (reduce || locked || timer) return;
        timer = setInterval(() => show((index + 1) % cards.length), DELAY);
    }

    // klik manual = berhenti autoplay
    function pick(k) { locked = true; stop(); show(k); }
    cards.forEach((c, k) => c.querySelector('button').addEventListener('click', () => pick(k)));
    dots.forEach((d, k) => d.addEventListener('click', () => pick(k)));

    // jeda saat hover / fokus
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);

    // hanya jalan saat terlihat di layar
    new IntersectionObserver(([e]) => (e.isIntersecting ? start() : stop()), { threshold: 0.3 }).observe(root);

    show(0);
})();

    updateAuthUI();
    verifySavedJwtSession();
}

// =========================
// START: AMBIL DATA DARI API + TOMBOL "COBA LAGI"
// =========================

reportList?.addEventListener('click', e => {
    if (e.target.closest('#retryBtn')) {
        loadReports();
    }
});

loadReports();

// =========================
// MEGA MENU + PAGE WIPE TRANSITION (antar halaman & dalam halaman)
// =========================
(function () {
    const items = document.querySelectorAll('.has-mega');
    const navMenu = document.querySelector('.nav-menu');
    const hamburger = document.querySelector('.hamburger');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const closeAll = () => items.forEach(i => i.classList.remove('open'));
    const norm = url => [
        url.pathname.replace(/index\.(?:html|php)$/, ''),
        url.searchParams.get('route') || ''
    ].join('|');

    items.forEach(item => {
        item.addEventListener('mouseleave', () => item.classList.remove('suppress'));
    });
    document.addEventListener('click', e => { if (!e.target.closest('.has-mega')) closeAll(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeAll(); });
    window.addEventListener('resize', closeAll);

    /* ---------- overlay kolom warna ---------- */
    const COLORS = ['#fffbfd', '#5798f9', '#1400ee', '#5798f9', '#fffbfd'];
    const DURATION = [520, 440, 580, 480, 540];
    const STAGGER = 60;
    const EASE = 'cubic-bezier(.76,0,.24,1)';

    const wipe = document.createElement('div');
    wipe.className = 'wipe';
    wipe.setAttribute('aria-hidden', 'true');
   const cols = COLORS.map((c, i) => {
    const d = document.createElement('div');
    d.className = 'wipe-col';
    d.style.background = c;
    // posisi absolut + sedikit overlap supaya tidak ada celah
    d.style.position = 'absolute';
    d.style.top = '0';
    d.style.bottom = '0';
    d.style.left = `calc(${i * 20}% - 1px)`;
    d.style.width = 'calc(20% + 2px)';
    d.style.willChange = 'transform';
    wipe.appendChild(d);
    return d;
});
    // logo di tengah layar saat kolom menutup halaman
    const logo = document.createElement('div');
    logo.className = 'wipe-logo';
    logo.innerHTML = '<div class="tile"><img alt=""></div><span>CampusCare</span>';
    logo.querySelector('img').src = window.CAMPUSCARE_LOGO_URL;
    wipe.appendChild(logo);

    document.body.appendChild(wipe);

    const play = (from, to) => Promise.all(cols.map((el, i) =>
        el.animate(
            [{ transform: `scaleY(${from})` }, { transform: `scaleY(${to})` }],
            { duration: DURATION[i], delay: i * STAGGER, easing: EASE, fill: 'both' }
        ).finished
    ));
    const wait = ms => new Promise(r => setTimeout(r, ms));

    const logoIn = () => logo.animate(
        [{ opacity: 0, transform: 'scale(.7)' }, { opacity: 1, transform: 'scale(1)' }],
        { duration: 380, easing: 'cubic-bezier(.34,1.56,.64,1)', fill: 'forwards' }
    ).finished;
    const logoOut = () => logo.animate(
        [{ opacity: 1, transform: 'scale(1)' }, { opacity: 0, transform: 'scale(.9)' }],
        { duration: 220, easing: 'ease-in', fill: 'forwards' }
    ).finished;

    // buka kartu "Tentang CampusCare" (kartu ke-4) saat tujuannya section #tentang
    const openAbout = el => {
        if (el && el.id === 'tentang') document.querySelector('[data-why-card]:nth-child(4) button')?.click();
    };

    let busy = false;

    function resetWipe() {
        cols.forEach(c => { c.getAnimations().forEach(a => a.cancel()); c.style.transform = ''; });
        logo.getAnimations().forEach(a => a.cancel());
        logo.style.opacity = '';
        wipe.classList.remove('on');
        document.documentElement.classList.remove('wipe-pending');
        busy = false;
    }

    /* scroll dalam halaman yang sama */
    async function goTo(el) {
        if (reduce) { el.scrollIntoView({ behavior: 'smooth', block: 'start' }); openAbout(el); return; }
        busy = true;
        cols.forEach(c => c.style.transformOrigin = 'top');
        wipe.classList.add('on');

        await play(0, 1);                                            // kolom turun menutup layar
        el.scrollIntoView({ behavior: 'instant', block: 'start' });  // pindah diam-diam
        openAbout(el);                                               // buka kartu Tentang bila perlu
        await logoIn();                                              // logo muncul di tengah
        await wait(250);

        cols.forEach(c => c.style.transformOrigin = 'bottom');
        logoOut();
        await play(1, 0);                                            // kolom jatuh ke bawah

        resetWipe();
        el.classList.add('flash-target');
        setTimeout(() => el.classList.remove('flash-target'), 1800);
    }

    /* pindah ke halaman lain: tutup layar dulu, lalu buka halaman */
    async function leaveTo(href) {
        if (reduce) { location.href = href; return; }
        busy = true;
        cols.forEach(c => c.style.transformOrigin = 'top');
        wipe.classList.add('on');
        await play(0, 1);
        await logoIn();                                              // logo muncul sebelum pindah halaman
        await wait(150);
        sessionStorage.setItem('ccWipe', '1');
        location.href = href;
    }

    /* baru tiba dari halaman lain: layar tertutup, lalu kolom jatuh membuka */
    async function arrive() {
        sessionStorage.removeItem('ccWipe');
        if (reduce) { document.documentElement.classList.remove('wipe-pending'); return; }
        busy = true;
        cols.forEach(c => { c.style.transformOrigin = 'bottom'; c.style.transform = 'scaleY(1)'; });
        wipe.classList.add('on');
        logo.style.opacity = '1';                                    // logo langsung terlihat di tengah
        document.documentElement.classList.remove('wipe-pending');   // halaman tersembunyi di balik kolom
        if (location.hash) {
            const t = document.querySelector(location.hash);
            t?.scrollIntoView({ behavior: 'instant', block: 'start' });
            openAbout(t);
        }
        await wait(450);
        logoOut();
        await play(1, 0);
        resetWipe();
        if (location.hash) {
            const el = document.querySelector(location.hash);
            el?.classList.add('flash-target');
            setTimeout(() => el?.classList.remove('flash-target'), 1800);
        }
    }

    if (sessionStorage.getItem('ccWipe')) arrive();

    // tombol Back (bfcache): jangan biarkan kolom menutupi halaman
    window.addEventListener('pageshow', e => { if (e.persisted) { sessionStorage.removeItem('ccWipe'); resetWipe(); } });

    /* ---------- klik semua link navbar + item mega menu ---------- */
    document.addEventListener('click', e => {
        const a = e.target.closest('.mega a, .nav-menu a.nav-link, a.brand');
        if (!a) return;

        const href = a.getAttribute('href');
        if (!href || href === '#' && a.dataset.action !== 'report') return;

        e.preventDefault();
        e.stopPropagation();                                // cegah smooth-scroll bawaan script.js
        if (busy) return;

        closeAll();
        a.closest('.has-mega')?.classList.add('suppress');
        a.blur();
        navMenu?.classList.remove('active');
        hamburger?.classList.remove('active');

        if (a.dataset.action === 'report') {                // tombol "Mulai Lapor"
            if (typeof openReportModal === 'function') openReportModal();
            return;
        }

        const url = new URL(href, location.href);
        if (norm(url) !== norm(new URL(location.href))) { leaveTo(url.href); return; }  // halaman lain

        const target = url.hash ? document.querySelector(url.hash) : null;                  // halaman ini
        if (target) goTo(target);
    }, true);
})();