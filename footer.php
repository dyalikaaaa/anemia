<?php
// includes/footer.php
?>
      </main>
    </div>
  </div>

  <!-- Dialog Konfirmasi Hapus -->
  <div class="modal-overlay" id="confirmModal" hidden>
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
      <div class="modal-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/>
          <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
          <line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/>
        </svg>
      </div>
      <h2 class="modal-title" id="confirmTitle">Konfirmasi Penghapusan</h2>
      <p class="modal-desc" id="confirmMessage">Apakah Anda yakin ingin menghapus data ini?</p>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" id="confirmCancel">Batal</button>
        <button type="button" class="btn btn-danger" id="confirmProceed">Ya, Hapus</button>
      </div>
    </div>
  </div>

  <script src="<?= e(base_url('assets/js/app.js')) ?>"></script>
</body>
</html>
