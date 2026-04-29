/* =============================================
   COMPANY EVENTS — MAIN APP
   ============================================= */

// ─── KONFIGURASI ──────────────────────────────
const API_BASE = 'module_mobile_api.php/events.json';

// ─── STATE APLIKASI ───────────────────────────
const state = {
  currentPage: 'events',       // halaman aktif
  nextUrl: null,               // URL halaman berikutnya (infinite scroll)
  isLoading: false,            // sedang fetch data atau tidak
  hasMore: true,               // masih ada data berikutnya atau tidak
  filterStart: '',             // filter tanggal mulai
  filterEnd: '',               // filter tanggal akhir
  loadedIds: new Set(),        // ID event yang sudah dimuat (cegah duplikat)
};

// ─── ELEMENT REFERENCES ───────────────────────
const els = {
  headerTitle:    document.getElementById('header-title'),
  btnBack:        document.getElementById('btn-back'),
  pageEvents:     document.getElementById('page-events'),
  pageSetting:    document.getElementById('page-setting'),
  eventsList:     document.getElementById('events-list'),
  loadingIndicator: document.getElementById('loading-indicator'),
  scrollSentinel: document.getElementById('scroll-sentinel'),
  navEvents:      document.getElementById('nav-events'),
  navSetting:     document.getElementById('nav-setting'),
  dateStart:      document.getElementById('date-start'),
  dateEnd:        document.getElementById('date-end'),
  btnReset:       document.getElementById('btn-reset-filter'),
  mainContent:    document.getElementById('main-content'),
  themeButtons:   document.querySelectorAll('.theme-btn'),
};

// ─── TEMA ─────────────────────────────────────

/**
 * Terapkan tema ke <body> dan update meta theme-color
 */
function applyTheme(theme) {
  const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const resolved = theme === 'system' ? (systemDark ? 'dark' : 'light') : theme;

  document.body.setAttribute('data-theme', resolved);

  const themeColors = { dark: '#0f172a', light: '#f8fafc' };
  document.getElementById('theme-color-meta').setAttribute('content', themeColors[resolved]);

  // Update tombol tema
  els.themeButtons.forEach(btn => {
    const pressed = btn.dataset.theme === theme;
    btn.setAttribute('aria-pressed', pressed.toString());
  });

  localStorage.setItem('theme', theme);
}

/**
 * Load preferensi tema dari localStorage
 */
function loadTheme() {
  const saved = localStorage.getItem('theme') || 'dark';
  applyTheme(saved);
}

// ─── NAVIGASI ─────────────────────────────────

/**
 * Pindah ke halaman tertentu ('events' atau 'setting')
 */
function navigateTo(page) {
  state.currentPage = page;

  // Toggle pages
  els.pageEvents.classList.toggle('active', page === 'events');
  els.pageEvents.classList.toggle('hidden', page !== 'events');
  els.pageSetting.classList.toggle('active', page === 'setting');
  els.pageSetting.classList.toggle('hidden', page !== 'setting');

  // Update nav buttons
  els.navEvents.classList.toggle('active', page === 'events');
  els.navEvents.setAttribute('aria-current', page === 'events' ? 'page' : 'false');
  els.navSetting.classList.toggle('active', page === 'setting');
  els.navSetting.setAttribute('aria-current', page === 'setting' ? 'page' : 'false');

  // Update header title
  els.headerTitle.textContent = page === 'events' ? 'Events' : 'Setting';

  // Scroll ke atas saat ganti halaman
  els.mainContent.scrollTo({ top: 0, behavior: 'smooth' });
}

// ─── FORMAT TANGGAL ───────────────────────────

/**
 * Format tanggal ke format Indonesia (misal: 12 Jan 2025)
 */
function formatDate(dateStr) {
  if (!dateStr) return '-';
  try {
    const date = new Date(dateStr);
    return date.toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'short',
      year: 'numeric',
    });
  } catch {
    return dateStr;
  }
}

// ─── RENDER ───────────────────────────────────

/**
 * Render satu event card ke dalam list
 */
function renderEventCard(event) {
  const card = document.createElement('article');
  card.className = 'event-card';
  card.setAttribute('role', 'listitem');
  card.setAttribute('aria-label', event.title || 'Event');

  const imgSrc = event.image || event.photo || event.thumbnail || '';
  const title = event.title || event.name || 'Event';
  const date = event.date || event.event_date || event.start_date || '';

  card.innerHTML = `
    ${imgSrc
      ? `<img class="event-card-image" src="${imgSrc}" alt="${title}" loading="lazy" />`
      : `<div class="event-card-image placeholder" aria-hidden="true">📅</div>`
    }
    <div class="event-card-body">
      <h3 class="event-card-title">${title}</h3>
      <p class="event-card-date">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
          <line x1="16" y1="2" x2="16" y2="6"></line>
          <line x1="8" y1="2" x2="8" y2="6"></line>
          <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        ${formatDate(date)}
      </p>
    </div>
  `;

  els.eventsList.appendChild(card);
}

/**
 * Tampilkan empty state
 */
function renderEmptyState() {
  els.eventsList.innerHTML = `
    <div class="empty-state" role="status" aria-live="polite">
      <span class="empty-state-icon" aria-hidden="true">🗓️</span>
      <p>Tidak ada event ditemukan</p>
    </div>
  `;
}

// ─── FETCH DATA ───────────────────────────────

/**
 * Bangun URL API dengan filter tanggal jika ada
 */
function buildApiUrl() {
  const url = new URL(API_BASE, window.location.href);
  if (state.filterStart) url.searchParams.set('beginning_date', state.filterStart);
  if (state.filterEnd)   url.searchParams.set('ending_date', state.filterEnd);
  return url.toString();
}

/**
 * Fetch events dari API
 * @param {string|null} url - URL spesifik (untuk infinite scroll) atau null untuk URL baru
 */
async function fetchEvents(url = null) {
  if (state.isLoading || !state.hasMore) return;

  state.isLoading = true;
  els.loadingIndicator.classList.remove('hidden');

  try {
    const fetchUrl = url || buildApiUrl();
    const response = await fetch(fetchUrl);

    if (!response.ok) throw new Error(`HTTP ${response.status}`);

    const data = await response.json();

    // Ambil array events — coba beberapa kemungkinan key
    const events = data.data || data.events || data.items || data.results || [];

    // Simpan URL halaman berikutnya
    const nextUrl = data.pages?.next || data.next || data.next_url || null;
    state.nextUrl = nextUrl;
    state.hasMore = !!nextUrl;

    // Render events (cegah duplikat)
    let rendered = 0;
    events.forEach(event => {
      const id = event.id || event.slug || JSON.stringify(event);
      if (!state.loadedIds.has(id)) {
        state.loadedIds.add(id);
        renderEventCard(event);
        rendered++;
      }
    });

    // Tampilkan empty state jika tidak ada data sama sekali
    if (state.loadedIds.size === 0) {
      renderEmptyState();
    }

  } catch (error) {
    console.error('Gagal memuat events:', error);
    if (state.loadedIds.size === 0) {
      els.eventsList.innerHTML = `
        <div class="empty-state" role="alert">
          <span class="empty-state-icon" aria-hidden="true">⚠️</span>
          <p>Gagal memuat data. Pastikan server PHP sudah berjalan.</p>
        </div>
      `;
    }
  } finally {
    state.isLoading = false;
    els.loadingIndicator.classList.add('hidden');
  }
}

// ─── RESET & RELOAD ───────────────────────────

/**
 * Reset state dan kosongkan list, lalu fetch ulang dari awal
 */
function resetAndFetch() {
  state.nextUrl = null;
  state.hasMore = true;
  state.loadedIds.clear();
  els.eventsList.innerHTML = '';
  els.mainContent.scrollTo({ top: 0 });
  fetchEvents();
}

// ─── INFINITE SCROLL ──────────────────────────

/**
 * IntersectionObserver: load data berikutnya saat sentinel terlihat
 */
const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting && state.hasMore && !state.isLoading && state.nextUrl) {
        fetchEvents(state.nextUrl);
      }
    });
  },
  {
    root: els.mainContent,
    rootMargin: '200px', // mulai load sebelum mencapai bawah
    threshold: 0,
  }
);

observer.observe(els.scrollSentinel);

// ─── EVENT LISTENERS ──────────────────────────

// Navigasi
els.navEvents.addEventListener('click', () => navigateTo('events'));
els.navSetting.addEventListener('click', () => navigateTo('setting'));

// Filter tanggal — update saat input berubah
let filterDebounce;
function onFilterChange() {
  clearTimeout(filterDebounce);
  filterDebounce = setTimeout(() => {
    state.filterStart = els.dateStart.value;
    state.filterEnd = els.dateEnd.value;
    resetAndFetch();
  }, 400);
}

els.dateStart.addEventListener('change', onFilterChange);
els.dateEnd.addEventListener('change', onFilterChange);

// Reset filter
els.btnReset.addEventListener('click', () => {
  els.dateStart.value = '';
  els.dateEnd.value = '';
  state.filterStart = '';
  state.filterEnd = '';
  resetAndFetch();
});

// Tombol tema
els.themeButtons.forEach(btn => {
  btn.addEventListener('click', () => applyTheme(btn.dataset.theme));
});

// System theme berubah
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
  const current = localStorage.getItem('theme') || 'dark';
  if (current === 'system') applyTheme('system');
});

// ─── INIT ─────────────────────────────────────
loadTheme();
fetchEvents();
