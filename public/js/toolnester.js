/* ToolNester — front-end interactions (Alpine + vanilla, Livewire-friendly).
 * Re-binds after Livewire morphs so filter/grid/dark-mode keep working on SPA navigation.
 */
(function () {
  'use strict';

  // ---------- Dark Mode ----------
  function applyTheme(theme) {
    const body = document.body;
    if (theme === 'dark') { body.classList.remove('light'); body.classList.add('dark'); }
    else                  { body.classList.remove('dark');  body.classList.add('light'); }
    const tgl = document.getElementById('dark-mode-toggle');
    if (tgl) tgl.checked = (theme === 'dark');
    try { localStorage.setItem('theme', theme); } catch (e) {}
  }
  const saved = (function(){ try { return localStorage.getItem('theme'); } catch(e){ return null; }})();
  const initial = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  applyTheme(initial);
  document.addEventListener('change', function (e) {
    if (e.target && e.target.id === 'dark-mode-toggle') {
      applyTheme(e.target.checked ? 'dark' : 'light');
    }
  });

  // ---------- Mobile menu ----------
  document.addEventListener('click', function (e) {
    const t = e.target.closest('[data-action]');
    if (!t) return;
    const action = t.dataset.action;
    const menu    = document.getElementById('mobileMenu');
    const sb      = document.getElementById('mobileSidebar');
    const overlay = document.getElementById('mobileSidebarOverlay');

    if (action === 'open-mobile-menu'  && menu) { menu.classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
    if (action === 'close-mobile-menu' && menu) { menu.classList.add('hidden');    document.body.style.overflow = 'auto';   }
    if (action === 'open-sidebar'  && sb && overlay) { sb.classList.add('open');    overlay.classList.add('open');    document.body.style.overflow = 'hidden'; }
    if (action === 'close-sidebar' && sb && overlay) { sb.classList.remove('open'); overlay.classList.remove('open'); document.body.style.overflow = 'auto';   }
    if (action === 'scroll-top') window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // ---------- Scroll to top button ----------
  window.addEventListener('scroll', function () {
    const btn = document.getElementById('scrollToTop');
    if (!btn) return;
    btn.classList.toggle('visible', window.pageYOffset > 300);
  }, { passive: true });
})();
