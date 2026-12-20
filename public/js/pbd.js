(function () {
  var modal = document.getElementById('modal');
  var flash = document.getElementById('flash');
  if (flash) setTimeout(function () { flash.style.display = 'none'; }, 4000);
  if (!modal) return;

  function closeModal() {
    if (modal.dataset.edit === '1') { location.href = location.pathname; } // keluar dari mode edit
    else { modal.classList.remove('open'); }
  }
  document.querySelectorAll('[data-open]').forEach(function (b) {
    b.addEventListener('click', function () {
      modal.classList.add('open');
      var f = modal.querySelector('input:not([type=hidden]), select');
      if (f) f.focus();
    });
  });
  document.querySelectorAll('[data-close]').forEach(function (b) {
    b.addEventListener('click', function (e) { e.preventDefault(); closeModal(); });
  });
  modal.addEventListener('mousedown', function (e) { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
})();
