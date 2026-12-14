<?php
// pemeriksaan/form.php
require __DIR__ . '/../config/koneksi.php';
require __DIR__ . '/../includes/auth.php';
wajib_login();

$id = (int)($_GET['id'] ?? 0);
$preselectPasien = (int)($_GET['id_pasien'] ?? 0);

$data = [
    'id_pemeriksaan'      => 0,
    'id_pasien'           => $preselectPasien,
    'tanggal_pemeriksaan' => date('Y-m-d'),
    'hemoglobin'          => '',
    'hematokrit'          => '',
    'mcv'                 => '',
    'mch'                 => '',
    'mchc'                => '',
];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM pemeriksaan_darah WHERE id_pemeriksaan = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        set_flash('error', 'Data pemeriksaan tidak ditemukan.');
        header('Location: ' . base_url('pemeriksaan/index.php'));
        exit;
    }
    $data = $row;
}

$old = take_old();
if ($old) {
    foreach (['id_pasien', 'tanggal_pemeriksaan', 'hemoglobin', 'hematokrit', 'mcv', 'mch', 'mchc'] as $k) {
        if (array_key_exists($k, $old)) {
            $data[$k] = $old[$k];
        }
    }
}

$daftarPasien = $pdo->query('SELECT id_pasien, no_rekam_medis, nama_pasien FROM pasien ORDER BY nama_pasien ASC')->fetchAll();

$isEdit       = $id > 0;
$activeMenu   = 'pemeriksaan';
$pageTitle    = $isEdit ? 'Ubah Hasil Pemeriksaan Darah' : 'Input Hasil Pemeriksaan Darah';
$pageSubtitle = 'Masukkan hasil laboratorium lima parameter darah pasien';

require __DIR__ . '/../includes/header.php';
?>

<div class="card form-card">
  <div class="card-header">
    <div>
      <h2 class="card-title"><?= e($pageTitle) ?></h2>
      <p class="card-subtitle">Rentang kewajaran input digunakan untuk mencegah kesalahan ketik angka</p>
    </div>
    <a href="<?= e(base_url('pemeriksaan/index.php')) ?>" class="btn btn-outline btn-sm">Kembali</a>
  </div>

  <?php if (!$daftarPasien): ?>
    <div class="alert alert-danger">
      <div>Belum ada data pasien. Tambahkan pasien terlebih dahulu sebelum menginput pemeriksaan.</div>
    </div>
    <a href="<?= e(base_url('pasien/form.php')) ?>" class="btn btn-primary">+ Tambah Pasien</a>
  <?php else: ?>
    <form method="post" action="<?= e(base_url('pemeriksaan/simpan.php')) ?>" novalidate>
      <input type="hidden" name="id_pemeriksaan" value="<?= (int)$data['id_pemeriksaan'] ?>">

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="id_pasien">Pasien <span class="req">*</span></label>
          <select id="id_pasien" name="id_pasien" class="form-select" required>
            <option value="">-- Pilih pasien --</option>
            <?php foreach ($daftarPasien as $p): ?>
              <option value="<?= (int)$p['id_pasien'] ?>" <?= (int)$data['id_pasien'] === (int)$p['id_pasien'] ? 'selected' : '' ?>>
                <?= e($p['no_rekam_medis'] . ' - ' . $p['nama_pasien']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="tanggal_pemeriksaan">Tanggal Pemeriksaan <span class="req">*</span></label>
          <input
            type="date"
            id="tanggal_pemeriksaan"
            name="tanggal_pemeriksaan"
            class="form-control"
            value="<?= e($data['tanggal_pemeriksaan']) ?>"
            required
          >
        </div>

        <?php foreach (BATAS_PARAMETER_DARAH as $kolom => $meta): ?>
          <div class="form-group">
            <label class="form-label" for="<?= e($kolom) ?>"><?= e($meta['label']) ?> <span class="req">*</span></label>
            <div class="input-unit-wrap">
              <input
                type="number"
                id="<?= e($kolom) ?>"
                name="<?= e($kolom) ?>"
                class="form-control tabular"
                step="0.1"
                min="<?= $meta['min'] ?>"
                max="<?= $meta['maks'] ?>"
                value="<?= e($data[$kolom]) ?>"
                placeholder="Rentang <?= $meta['min'] ?> - <?= $meta['maks'] ?>"
                required
              >
              <span class="input-unit-tag"><?= e($meta['satuan']) ?></span>
            </div>
            <span class="form-help">Batas input wajar: <?= $meta['min'] ?> – <?= $meta['maks'] ?> <?= e($meta['satuan']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="form-actions">
        <a href="<?= e(base_url('pemeriksaan/index.php')) ?>" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Pemeriksaan</button>
      </div>
    </form>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
