<?php
// pasien/detail.php
require __DIR__ . '/../config/koneksi.php';
require __DIR__ . '/../includes/auth.php';
wajib_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare(
    'SELECT *, TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) AS umur
     FROM pasien
     WHERE id_pasien = ?'
);
$stmt->execute([$id]);
$pasien = $stmt->fetch();

if (!$pasien) {
    set_flash('error', 'Data pasien tidak ditemukan.');
    header('Location: ' . base_url('pasien/index.php'));
    exit;
}

$stmtPeriksa = $pdo->prepare(
    'SELECT d.*, u.nama_lengkap AS penginput
     FROM pemeriksaan_darah d
     JOIN users u ON u.id_user = d.id_user
     WHERE d.id_pasien = ?
     ORDER BY d.tanggal_pemeriksaan DESC, d.id_pemeriksaan DESC'
);
$stmtPeriksa->execute([$id]);
$riwayat_periksa = $stmtPeriksa->fetchAll();

$stmtDx = $pdo->prepare(
    'SELECT r.id_diagnosis, r.tanggal_diagnosis, r.jenis_anemia, r.tingkat_keparahan, r.keterangan,
            d.tanggal_pemeriksaan, d.hemoglobin, u.nama_lengkap AS penetap
     FROM riwayat_diagnosis r
     JOIN pemeriksaan_darah d ON d.id_pemeriksaan = r.id_pemeriksaan
     JOIN users u ON u.id_user = r.id_user
     WHERE d.id_pasien = ?
     ORDER BY r.tanggal_diagnosis DESC, r.id_diagnosis DESC'
);
$stmtDx->execute([$id]);
$riwayat_dx = $stmtDx->fetchAll();

$activeMenu   = 'pasien';
$pageTitle    = 'Detail Data Pasien';
$pageSubtitle = $pasien['nama_pasien'] . ' (' . $pasien['no_rekam_medis'] . ')';

require __DIR__ . '/../includes/header.php';
?>

<div class="print-header">
  <h2 style="margin:0;">SIM ANEMIA — Rekam Parameter Darah &amp; Diagnosis Pasien</h2>
  <p style="margin:4px 0 0;font-size:12px;color:#475569;">Dicetak pada <?= date('d/m/Y H:i') ?></p>
</div>

<div class="stack-lg">
  <!-- Kartu Profil Pasien -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Profil Pasien</h2>
        <p class="card-subtitle">Informasi identitas dan kondisi pendukung penilaian hemoglobin</p>
      </div>
      <div class="table-actions no-print">
        <a href="<?= e(base_url('pasien/form.php?id=' . (int)$pasien['id_pasien'])) ?>" class="btn btn-outline btn-sm">Ubah Data</a>
        <a href="<?= e(base_url('pemeriksaan/form.php?id_pasien=' . (int)$pasien['id_pasien'])) ?>" class="btn btn-primary btn-sm">+ Input Pemeriksaan</a>
        <button type="button" class="btn btn-outline btn-sm" onclick="window.print()">Cetak</button>
        <a href="<?= e(base_url('pasien/index.php')) ?>" class="btn btn-secondary btn-sm">Kembali</a>
      </div>
    </div>

    <div class="detail-profile-grid">
      <div class="detail-item">
        <label>No. Rekam Medis</label>
        <strong class="tabular"><?= e($pasien['no_rekam_medis']) ?></strong>
      </div>
      <div class="detail-item">
        <label>Nama Lengkap</label>
        <strong><?= e($pasien['nama_pasien']) ?></strong>
      </div>
      <div class="detail-item">
        <label>Jenis Kelamin</label>
        <strong><?= $pasien['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></strong>
      </div>
      <div class="detail-item">
        <label>Tanggal Lahir &amp; Umur</label>
        <strong class="tabular"><?= e(format_tanggal($pasien['tanggal_lahir'])) ?> (<?= (int)$pasien['umur'] ?> tahun)</strong>
      </div>
      <div class="detail-item">
        <label>Status Kehamilan</label>
        <strong>
          <?php if ($pasien['jenis_kelamin'] === 'P'): ?>
            <?= $pasien['status_kehamilan'] ? 'Sedang hamil' : 'Tidak hamil' ?>
          <?php else: ?>
            Tidak berlaku
          <?php endif; ?>
        </strong>
      </div>
      <div class="detail-item">
        <label>No. Telepon</label>
        <strong class="tabular"><?= e($pasien['no_telepon'] ?: '-') ?></strong>
      </div>
      <div class="detail-item" style="grid-column: 1 / -1;">
        <label>Alamat</label>
        <strong><?= e($pasien['alamat'] ?: '-') ?></strong>
      </div>
    </div>
  </div>

  <!-- Riwayat Pemeriksaan Parameter Darah -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Riwayat Pemeriksaan Darah (<?= count($riwayat_periksa) ?>)</h2>
        <p class="card-subtitle">Diurutkan dari tanggal pemeriksaan terbaru</p>
      </div>
      <a href="<?= e(base_url('pemeriksaan/form.php?id_pasien=' . (int)$pasien['id_pasien'])) ?>" class="btn btn-soft-primary btn-sm no-print">+ Input Pemeriksaan</a>
    </div>

    <?php if (!$riwayat_periksa): ?>
      <div class="empty-state">
        <strong>Belum ada riwayat pemeriksaan darah</strong>
        Tambahkan hasil pemeriksaan darah untuk pasien ini.
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Hb (g/dL)</th>
              <th>HCT (%)</th>
              <th>MCV (fL)</th>
              <th>MCH (pg)</th>
              <th>MCHC (g/dL)</th>
              <th>Penginput</th>
              <th class="no-print">Aksi</th>
            </tr>
          </thead>
          <tbody class="tabular">
            <?php foreach ($riwayat_periksa as $r): ?>
              <tr>
                <td><?= e(format_tanggal($r['tanggal_pemeriksaan'])) ?></td>
                <td><strong><?= number_format((float)$r['hemoglobin'], 1) ?></strong></td>
                <td><?= number_format((float)$r['hematokrit'], 1) ?></td>
                <td><?= number_format((float)$r['mcv'], 1) ?></td>
                <td><?= number_format((float)$r['mch'], 1) ?></td>
                <td><?= number_format((float)$r['mchc'], 1) ?></td>
                <td><?= e($r['penginput']) ?></td>
                <td class="no-print">
                  <div class="table-actions">
                    <a href="<?= e(base_url('diagnosis/form.php?id_pemeriksaan=' . (int)$r['id_pemeriksaan'])) ?>" class="btn btn-soft-primary btn-sm">Catat Diagnosis</a>
                    <a href="<?= e(base_url('pemeriksaan/form.php?id=' . (int)$r['id_pemeriksaan'])) ?>" class="btn btn-outline btn-sm">Ubah</a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <!-- Riwayat Diagnosis Anemia -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Riwayat Diagnosis Anemia (<?= count($riwayat_dx) ?>)</h2>
        <p class="card-subtitle">Catatan diagnosis yang ditetapkan tenaga kesehatan berdasarkan pemeriksaan acuan</p>
      </div>
    </div>

    <?php if (!$riwayat_dx): ?>
      <div class="empty-state">
        <strong>Belum ada catatan diagnosis</strong>
        Pilih pemeriksaan di atas dan tekan Catat Diagnosis bila penilaian klinis telah dilakukan.
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Tgl Diagnosis</th>
              <th>Tgl Periksa Acuan</th>
              <th>Hb Acuan</th>
              <th>Jenis Anemia</th>
              <th>Tingkat Keparahan</th>
              <th>Keterangan</th>
              <th>Penetap</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($riwayat_dx as $dx): ?>
              <tr>
                <td class="tabular"><?= e(format_tanggal($dx['tanggal_diagnosis'])) ?></td>
                <td class="tabular"><?= e(format_tanggal($dx['tanggal_pemeriksaan'])) ?></td>
                <td class="tabular"><?= number_format((float)$dx['hemoglobin'], 1) ?> g/dL</td>
                <td><span class="badge <?= e(badge_jenis_anemia($dx['jenis_anemia'])) ?>"><?= e($dx['jenis_anemia']) ?></span></td>
                <td><span class="badge <?= e(badge_keparahan($dx['tingkat_keparahan'])) ?>"><?= e($dx['tingkat_keparahan']) ?></span></td>
                <td><?= e($dx['keterangan'] ?: '-') ?></td>
                <td><?= e($dx['penetap']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
