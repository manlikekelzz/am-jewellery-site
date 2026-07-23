/**
 * AM JEWELLERY & PARFUMS — MAIN FRONTEND INTERACTION & THEME MANAGER
 */

document.addEventListener('DOMContentLoaded', () => {
  
  /* ==========================================================================
     1. THEME SWITCHER MANAGEMENT (SOFT LUXURY DEFAULT vs MIDNIGHT LUXURY)
     ========================================================================== */
  const themeToggleBtn = document.getElementById('theme-toggle-btn');
  const savedTheme = localStorage.getItem('am_theme') || 'soft';

  function applyTheme(theme) {
    if (theme === 'midnight') {
      document.documentElement.setAttribute('data-theme', 'midnight');
      if (themeToggleBtn) {
        themeToggleBtn.innerHTML = '<i class="fa-solid fa-sun text-amber-300 mr-1.5"></i> Soft Luxury';
        themeToggleBtn.setAttribute('title', 'Switch to Soft Luxury Theme');
      }
    } else {
      document.documentElement.removeAttribute('data-theme');
      if (themeToggleBtn) {
        themeToggleBtn.innerHTML = '<i class="fa-solid fa-moon text-indigo-400 mr-1.5"></i> Midnight';
        themeToggleBtn.setAttribute('title', 'Switch to Midnight Luxury Theme');
      }
    }
    localStorage.setItem('am_theme', theme);
  }

  // Initialize theme on load
  applyTheme(savedTheme);

  if (themeToggleBtn) {
    themeToggleBtn.addEventListener('click', () => {
      const currentTheme = document.documentElement.getAttribute('data-theme');
      const newTheme = (currentTheme === 'midnight') ? 'soft' : 'midnight';
      applyTheme(newTheme);
    });
  }

  /* ==========================================================================
     2. MOBILE NAVIGATION MENU TOGGLE
     ========================================================================== */
  const mobileMenuBtn = document.getElementById('mobile-menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');

  if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
  }

  /* ==========================================================================
     3. PRODUCT IMAGE THUMBNAIL SWITCHER (PDP)
     ========================================================================== */
  const mainImg = document.getElementById('main-product-img');
  const thumbnails = document.querySelectorAll('.product-thumb');

  if (mainImg && thumbnails.length > 0) {
    thumbnails.forEach(thumb => {
      thumb.addEventListener('click', () => {
        const newSrc = thumb.getAttribute('src');
        if (newSrc) {
          mainImg.setAttribute('src', newSrc);
        }
      });
    });
  }

});
