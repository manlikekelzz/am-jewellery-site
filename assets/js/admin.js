/**
 * AM JEWELLERY & PARFUMS — ADMIN PANEL JAVASCRIPT
 */

document.addEventListener('DOMContentLoaded', () => {
  // Modal Handlers
  const addModal = document.getElementById('add-product-modal');
  const openAddBtn = document.getElementById('open-add-modal-btn');
  const closeAddBtn = document.getElementById('close-add-modal-btn');

  if (openAddBtn && addModal) {
    openAddBtn.addEventListener('click', () => {
      addModal.classList.remove('hidden');
    });
  }

  if (closeAddBtn && addModal) {
    closeAddBtn.addEventListener('click', () => {
      addModal.classList.add('hidden');
    });
  }

  // Toggle Status Buttons (Mark Sold / Mark Available)
  const statusBtns = document.querySelectorAll('.toggle-status-btn');
  statusBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const statusBadge = btn.closest('tr').querySelector('.status-badge');
      if (statusBadge) {
        if (statusBadge.textContent.trim() === 'Available') {
          statusBadge.textContent = 'Sold Out';
          statusBadge.className = 'status-badge text-xs px-2.5 py-1 rounded-xs bg-red-900/40 text-red-400 border border-red-800/40';
          btn.textContent = 'Mark Available';
        } else {
          statusBadge.textContent = 'Available';
          statusBadge.className = 'status-badge text-xs px-2.5 py-1 rounded-xs bg-emerald-900/40 text-emerald-400 border border-emerald-800/40';
          btn.textContent = 'Mark Sold';
        }
      }
    });
  });
});
