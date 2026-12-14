// assets/js/app.js
(function () {
  'use strict';

  // 1. Toggle Sidebar pada layar kecil
  var sidebar = document.getElementById('sidebar');
  var backdrop = document.getElementById('sidebarBackdrop');
  var openBtn = document.getElementById('sidebarToggle');
  var closeBtn = document.getElementById('sidebarClose');

  function setSidebar(open) {
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
  }

  if (openBtn) {
    openBtn.addEventListener('click', function () {
      setSidebar(true);
    });
  }
  if (closeBtn) {
    closeBtn.addEventListener('click', function () {
      setSidebar(false);
    });
  }
  if (backdrop) {
    backdrop.addEventListener('click', function () {
      setSidebar(false);
    });
  }

  // 2. Toggle tampilkan / sembunyikan kata sandi
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-toggle-password');
      var input = document.getElementById(targetId);
      if (!input) return;
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-pressed', show ? 'true' : 'false');
      var iconOpen = btn.querySelector('.icon-eye-open');
      var iconClosed = btn.querySelector('.icon-eye-closed');
      if (iconOpen && iconClosed) {
        iconOpen.hidden = show;
        iconClosed.hidden = !show;
      }
    });
  });

  // 3. Status kehamilan hanya aktif jika jenis kelamin Perempuan ('P')
  var jkInputs = document.querySelectorAll('input[name="jenis_kelamin"]');
  var hamilInput = document.getElementById('status_kehamilan');
  var hamilWrap = document.getElementById('kehamilanWrap');

  function syncKehamilanState() {
    if (!hamilInput || jkInputs.length === 0) return;
    var selected = document.querySelector('input[name="jenis_kelamin"]:checked');
    var isFemale = selected && selected.value === 'P';
    hamilInput.disabled = !isFemale;
    if (!isFemale) {
      hamilInput.checked = false;
    }
    if (hamilWrap) {
      hamilWrap.classList.toggle('is-disabled', !isFemale);
    }
  }

  if (jkInputs.length > 0 && hamilInput) {
    jkInputs.forEach(function (radio) {
      radio.addEventListener('change', syncKehamilanState);
    });
    syncKehamilanState();
  }

  // 4. Dialog konfirmasi hapus kustom (untuk form dengan atribut data-confirm)
  var modal = document.getElementById('confirmModal');
  var modalMsg = document.getElementById('confirmMessage');
  var cancelBtn = document.getElementById('confirmCancel');
  var proceedBtn = document.getElementById('confirmProceed');
  var pendingForm = null;

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      if (form.dataset.confirmed === '1') {
        return;
      }
      ev.preventDefault();
      var message = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin menghapus data ini?';
      if (modal && modalMsg && proceedBtn) {
        pendingForm = form;
        modalMsg.textContent = message;
        modal.hidden = false;
        proceedBtn.focus();
      } else if (window.confirm(message)) {
        form.dataset.confirmed = '1';
        form.submit();
      }
    });
  });

  function closeConfirmModal() {
    if (modal) modal.hidden = true;
    pendingForm = null;
  }

  if (cancelBtn) {
    cancelBtn.addEventListener('click', closeConfirmModal);
  }
  if (modal) {
    modal.addEventListener('click', function (ev) {
      if (ev.target === modal) {
        closeConfirmModal();
      }
    });
  }
  if (proceedBtn) {
    proceedBtn.addEventListener('click', function () {
      if (pendingForm) {
        pendingForm.dataset.confirmed = '1';
        pendingForm.submit();
      }
    });
  }

  // 5. Tooltip interaktif pada grafik tren Hemoglobin
  var chartContainer = document.getElementById('hbChartContainer');
  var chartTooltip = document.getElementById('hbChartTooltip');
  if (chartContainer && chartTooltip) {
    chartContainer.querySelectorAll('[data-point-label]').forEach(function (dot) {
      dot.addEventListener('mouseenter', function () {
        var label = dot.getAttribute('data-point-label');
        var x = parseFloat(dot.getAttribute('cx'));
        var y = parseFloat(dot.getAttribute('cy'));
        var svg = dot.ownerSVGElement;
        if (!svg) return;
        var vb = svg.viewBox.baseVal;
        var leftPct = (x / vb.width) * 100;
        var topPct = (y / vb.height) * 100;
        chartTooltip.textContent = label;
        chartTooltip.style.left = leftPct + '%';
        chartTooltip.style.top = topPct + '%';
        chartTooltip.hidden = false;
      });
      dot.addEventListener('mouseleave', function () {
        chartTooltip.hidden = true;
      });
    });
  }
})();
