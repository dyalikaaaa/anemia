<?php
// dashboard.php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/auth.php';
wajib_login();

$total_pasien  = (int)$pdo->query('SELECT COUNT(*) FROM pasien')->fetchColumn();
$total_periksa = (int)$pdo->query('SELECT COUNT(*) FROM pemeriksaan_darah')->fetchColumn();
$total_dx      = (int)$pdo->query('SELECT COUNT(*) FROM riwayat_diagnosis')->fetchColumn();

$per_jenis_rows = $pdo->query(
    'SELECT jenis_anemia, COUNT(*) AS jumlah
     FROM riwayat_diagnosis
     GROUP BY jenis_anemia
     ORDER BY jumlah DESC'
)->fetchAll();

$per_tingkat_rows = $pdo->query(
    'SELECT tingkat_keparahan, COUNT(*) AS jumlah
     FROM riwayat_diagnosis
     GROUP BY tingkat_keparahan'
)->fetchAll();
$tingkatMap = array_fill_keys(TINGKAT_KEPARAHAN_LIST, 0);
foreach ($per_tingkat_rows as $row) {
    $tingkatMap[$row['tingkat_keparahan']] = (int)$row['jumlah'];
}

$terbaru = $pdo->query(
    'SELECT d.id_pemeriksaan, d.id_pasien, p.no_rekam_medis, p.nama_pasien,
            d.tanggal_pemeriksaan, d.hemoglobin, d.hematokrit, d.mcv, d.mch, d.mchc
     FROM pemeriksaan_darah d
     JOIN pasien p ON p.id_pasien = d.id_pasien
     ORDER BY d.tanggal_pemeriksaan DESC, d.id_pemeriksaan DESC
     LIMIT 5'
)->fetchAll();

$grafik_hb = $pdo->query(
    'SELECT t.id_pemeriksaan, t.tanggal_pemeriksaan, t.hemoglobin, t.nama_pasien
     FROM (
         SELECT d.id_pemeriksaan, d.tanggal_pemeriksaan, d.hemoglobin, p.nama_pasien
         FROM pemeriksaan_darah d
         JOIN pasien p ON p.id_pasien = d.id_pasien
         ORDER BY d.tanggal_pemeriksaan DESC, d.id_pemeriksaan DESC
         LIMIT 8
     ) t
     ORDER BY t.tanggal_pemeriksaan ASC, t.id_pemeriksaan ASC'
)->fetchAll();

$belum_dx = $pdo->query(
    'SELECT d.id_pemeriksaan, d.tanggal_pemeriksaan, d.hemoglobin,
            p.id_pasien, p.nama_pasien, p.no_rekam_medis
     FROM pemeriksaan_darah d
     JOIN pasien p ON p.id_pasien = d.id_pasien
     LEFT JOIN riwayat_diagnosis r ON r.id_pemeriksaan = d.id_pemeriksaan
     WHERE r.id_diagnosis IS NULL
     ORDER BY d.tanggal_pemeriksaan DESC, d.id_pemeriksaan DESC
     LIMIT 4'
)->fetchAll();

// Warna segmen donut mengikuti palet laporan (biru, biru tua, hijau, biru muda, abu-abu)
$jenisColors = [
    'Mikrositik hipokrom'  => '#2563EB',
    'Normositik normokrom' => '#0284C7',
    'Makrositik'           => '#D97706',
    'Tidak anemia'         => '#16A34A',
    'Lainnya'              => '#64748B',
];

$activeMenu   = 'dashboard';
$pageTitle    = 'Dashboard';
$pageSubtitle = 'Selamat datang kembali, ' . ($_SESSION['nama'] ?? 'Pengguna');

require __DIR__ . '/includes/header.php';
?>

<!-- Baris Atas Bento: Kartu Sambutan + 3 Kartu Statistik -->
<section class="bento-top-grid" aria-label="Ringkasan utama">
  <div class="card hero-card">
    <div>
      <span class="hero-card-eyebrow"><?= e(role_label($_SESSION['role'] ?? 'tenaga_kesehatan')) ?></span>
      <h2 class="hero-card-title">Ringkasan Data Anemia</h2>
      <p class="hero-card-desc">
        Pantau hasil pemeriksaan lima parameter darah dan catatan riwayat diagnosis pasien secara terstruktur.
      </p>
    </div>
    <div class="hero-actions">
      <a href="<?= e(base_url('pasien/form.php')) ?>" class="btn btn-primary btn-pill">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Pasien
      </a>
      <a href="<?= e(base_url('pemeriksaan/form.php')) ?>" class="btn btn-outline btn-pill">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Input Pemeriksaan
      </a>
    </div>
    <svg class="hero-motif" viewBox="0 0 120 120" fill="none" aria-hidden="true">
      <circle cx="66" cy="66" r="44" stroke="currentColor" stroke-width="8"/>
      <circle cx="66" cy="66" r="24" stroke="currentColor" stroke-width="6"/>
      <path d="M22 68h22l9-18 11 32 10-20 8 6h22" stroke="currentColor" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </div>

  <div class="card kpi-card">
    <div class="kpi-head">
      <span class="kpi-label">Total Pasien</span>
      <span class="kpi-icon-tile is-blue" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
          <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
      </span>
    </div>
    <div class="kpi-value tabular"><?= $total_pasien ?></div>
    <div class="kpi-foot">Pasien tercatat di basis data</div>
  </div>

  <div class="card kpi-card">
    <div class="kpi-head">
      <span class="kpi-label">Pemeriksaan Darah</span>
      <span class="kpi-icon-tile is-sky" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
        </svg>
      </span>
    </div>
    <div class="kpi-value tabular"><?= $total_periksa ?></div>
    <div class="kpi-foot">Total hasil pemeriksaan parameter</div>
  </div>

  <div class="card kpi-card">
    <div class="kpi-head">
      <span class="kpi-label">Riwayat Diagnosis</span>
      <span class="kpi-icon-tile is-green" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M9 11l3 3L22 4"/>
          <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
        </svg>
      </span>
    </div>
    <div class="kpi-value tabular"><?= $total_dx ?></div>
    <div class="kpi-foot">Catatan ditetapkan tenaga kesehatan</div>
  </div>
</section>

<!-- Baris Tengah Bento: Pemeriksaan Terbaru + Distribusi Jenis Anemia -->
<section class="bento-mid-grid">
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Pemeriksaan Terbaru</h2>
        <p class="card-subtitle">Lima pemeriksaan parameter darah terkini</p>
      </div>
      <a href="<?= e(base_url('pemeriksaan/index.php')) ?>" class="btn btn-outline btn-sm btn-pill">Lihat semua</a>
    </div>

    <?php if (!$terbaru): ?>
      <div class="empty-state">
        <strong>Belum ada data pemeriksaan</strong>
        Mulai dengan menambahkan hasil pemeriksaan darah pasien.
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Pasien</th>
              <th>Hb</th>
              <th>HCT</th>
              <th>MCV</th>
              <th>MCH</th>
              <th>MCHC</th>
            </tr>
          </thead>
          <tbody class="tabular">
            <?php foreach ($terbaru as $row): ?>
              <tr>
                <td><?= e(format_tanggal($row['tanggal_pemeriksaan'])) ?></td>
                <td>
                  <a href="<?= e(base_url('pasien/detail.php?id=' . (int)$row['id_pasien'])) ?>" style="font-weight:600;">
                    <?= e($row['nama_pasien']) ?>
                  </a>
                </td>
                <td><strong><?= number_format((float)$row['hemoglobin'], 1) ?></strong></td>
                <td><?= number_format((float)$row['hematokrit'], 1) ?>%</td>
                <td><?= number_format((float)$row['mcv'], 1) ?></td>
                <td><?= number_format((float)$row['mch'], 1) ?></td>
                <td><?= number_format((float)$row['mchc'], 1) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Diagnosis per Jenis Anemia</h2>
        <p class="card-subtitle">Distribusi catatan pada tabel riwayat_diagnosis</p>
      </div>
      <a href="<?= e(base_url('diagnosis/index.php')) ?>" class="btn btn-outline btn-sm btn-pill">Detail</a>
    </div>

    <?php if ($total_dx === 0): ?>
      <div class="empty-state">
        <strong>Belum ada catatan diagnosis</strong>
        Catat diagnosis berdasarkan pemeriksaan darah yang tersedia.
      </div>
    <?php else: ?>
      <?php
        $radius = 52;
        $circumference = 2 * M_PI * $radius;
        $offset = 0;
      ?>
      <div class="donut-layout">
        <div class="donut-wrap">
          <svg viewBox="0 0 140 140" width="148" height="148" aria-label="Grafik donat distribusi jenis anemia">
            <circle cx="70" cy="70" r="<?= $radius ?>" fill="none" stroke="#EAF0F7" stroke-width="18" />
            <?php foreach ($per_jenis_rows as $item):
                $pct = $total_dx > 0 ? ((int)$item['jumlah'] / $total_dx) : 0;
                $dash = $pct * $circumference;
                $color = $jenisColors[$item['jenis_anemia']] ?? '#64748B';
            ?>
              <circle
                cx="70" cy="70" r="<?= $radius ?>"
                fill="none"
                stroke="<?= e($color) ?>"
                stroke-width="18"
                stroke-dasharray="<?= number_format($dash, 2, '.', '') ?> <?= number_format($circumference, 2, '.', '') ?>"
                stroke-dashoffset="<?= number_format(-$offset, 2, '.', '') ?>"
                transform="rotate(-90 70 70)"
              />
            <?php $offset += $dash; endforeach; ?>
          </svg>
          <div class="donut-center">
            <strong class="tabular"><?= $total_dx ?></strong>
            <span>Diagnosis</span>
          </div>
        </div>

        <div class="donut-legend">
          <?php foreach ($per_jenis_rows as $item):
              $jumlah = (int)$item['jumlah'];
              $persen = $total_dx > 0 ? round(($jumlah / $total_dx) * 100) : 0;
              $color  = $jenisColors[$item['jenis_anemia']] ?? '#64748B';
          ?>
            <div class="legend-row">
              <span class="legend-left">
                <span class="legend-dot" style="background: <?= e($color) ?>;"></span>
                <span><?= e($item['jenis_anemia']) ?></span>
              </span>
              <span class="legend-right tabular"><?= $jumlah ?> (<?= $persen ?>%)</span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Baris Bawah Bento: Tren Hemoglobin Terbaru + Pemeriksaan Menunggu Diagnosis -->
<section class="bento-bot-grid">
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Tren Hemoglobin (Hb) Pemeriksaan Terkini</h2>
        <p class="card-subtitle">Plot kadar Hb (g/dL) pada delapan pemeriksaan terakhir</p>
      </div>
      <span class="badge badge-primary">Satuan: g/dL</span>
    </div>

    <?php if (count($grafik_hb) < 2): ?>
      <div class="empty-state">
        <strong>Data belum cukup untuk grafik</strong>
        Minimal dibutuhkan 2 hasil pemeriksaan untuk menampilkan tren.
      </div>
    <?php else: ?>
      <?php
        $vbW = 540;
        $vbH = 210;
        $padL = 40;
        $padR = 20;
        $padT = 18;
        $padB = 34;
        $plotW = $vbW - $padL - $padR;
        $plotH = $vbH - $padT - $padB;

        $vals = array_map(fn($r) => (float)$r['hemoglobin'], $grafik_hb);
        $minVal = max(0, (int)(floor(min(min($vals), 7.0) / 2) * 2));
        $rawMax = (int)(ceil(max(max($vals), 16.0) / 2) * 2);
        $span   = max(8, $rawMax - $minVal);
        if ($span % 4 !== 0) {
            $rawMax += (4 - ($span % 4));
        }
        $maxVal = $rawMax;
        $range  = max(4, $maxVal - $minVal);

        $n = count($grafik_hb);
        $pts = [];
        foreach ($grafik_hb as $idx => $g) {
            $x = $padL + ($n > 1 ? ($idx * ($plotW / ($n - 1))) : ($plotW / 2));
            $y = $padT + $plotH - ((($g['hemoglobin'] - $minVal) / $range) * $plotH);
            $pts[] = [
                'x' => round($x, 1),
                'y' => round($y, 1),
                'label' => $g['nama_pasien'] . ' • ' . format_tanggal($g['tanggal_pemeriksaan']) . ' • ' . number_format((float)$g['hemoglobin'], 1) . ' g/dL',
                'tgl' => date('d/m', strtotime($g['tanggal_pemeriksaan'])),
            ];
        }
        $linePath = implode(' ', array_map(fn($i, $p) => ($i === 0 ? 'M' : 'L') . $p['x'] . ',' . $p['y'], array_keys($pts), $pts));
        $firstPt = $pts[0];
        $lastPt = $pts[count($pts) - 1];
        $areaPath = $linePath . " L{$lastPt['x']}," . ($padT + $plotH) . " L{$firstPt['x']}," . ($padT + $plotH) . ' Z';
        $yRef12 = round($padT + $plotH - (((12.0 - $minVal) / $range) * $plotH), 1);
      ?>
      <div class="chart-container" id="hbChartContainer">
        <div class="chart-tooltip" id="hbChartTooltip" hidden></div>
        <svg class="chart-svg" viewBox="0 0 <?= $vbW ?> <?= $vbH ?>" role="img" aria-label="Grafik tren kadar hemoglobin terbaru">
          <defs>
            <linearGradient id="hbAreaGrad" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#2563EB" stop-opacity="0.24"/>
              <stop offset="100%" stop-color="#2563EB" stop-opacity="0.01"/>
            </linearGradient>
          </defs>

          <?php for ($step = 0; $step <= 4; $step++):
              $valTick = $minVal + ($range * ($step / 4));
              $yTick = round($padT + $plotH - (($step / 4) * $plotH), 1);
          ?>
            <line x1="<?= $padL ?>" y1="<?= $yTick ?>" x2="<?= $vbW - $padR ?>" y2="<?= $yTick ?>" stroke="#E9EFF7" stroke-width="1"/>
            <text x="<?= $padL - 8 ?>" y="<?= $yTick + 4 ?>" text-anchor="end" font-size="11" fill="#64748B"><?= number_format($valTick, 0) ?></text>
          <?php endfor; ?>

          <?php if ($yRef12 >= $padT && $yRef12 <= ($padT + $plotH)): ?>
            <line x1="<?= $padL ?>" y1="<?= $yRef12 ?>" x2="<?= $vbW - $padR ?>" y2="<?= $yRef12 ?>" stroke="#16A34A" stroke-width="1.2" stroke-dasharray="4 4"/>
            <text x="<?= $vbW - $padR ?>" y="<?= $yRef12 - 5 ?>" text-anchor="end" font-size="10.5" fill="#16A34A">12.0 g/dL</text>
          <?php endif; ?>

          <path d="<?= $areaPath ?>" fill="url(#hbAreaGrad)"/>
          <path d="<?= $linePath ?>" fill="none" stroke="#2563EB" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>

          <?php foreach ($pts as $p): ?>
            <circle cx="<?= $p['x'] ?>" cy="<?= $p['y'] ?>" r="4.5" fill="#FFFFFF" stroke="#2563EB" stroke-width="2.5" data-point-label="<?= e($p['label']) ?>" style="cursor:pointer;"/>
            <text x="<?= $p['x'] ?>" y="<?= $vbH - 10 ?>" text-anchor="middle" font-size="10.5" fill="#64748B"><?= e($p['tgl']) ?></text>
          <?php endforeach; ?>
        </svg>
      </div>
    <?php endif; ?>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Pemeriksaan Belum Didiagnosis</h2>
        <p class="card-subtitle">Pemeriksaan darah tanpa catatan diagnosis</p>
      </div>
      <a href="<?= e(base_url('diagnosis/form.php')) ?>" class="btn btn-soft-primary btn-sm btn-pill">+ Catat</a>
    </div>

    <?php if (!$belum_dx): ?>
      <div class="alert alert-success" style="margin-bottom:0;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <div>Semua pemeriksaan darah sudah memiliki catatan diagnosis.</div>
      </div>
    <?php else: ?>
      <div class="pending-list">
        <?php foreach ($belum_dx as $item): ?>
          <div class="pending-item">
            <div class="pending-info">
              <strong><?= e($item['nama_pasien']) ?> <span style="font-weight:500;color:#64748B;">(<?= e($item['no_rekam_medis']) ?>)</span></strong>
              <span class="tabular"><?= e(format_tanggal($item['tanggal_pemeriksaan'])) ?> · Hb <?= number_format((float)$item['hemoglobin'], 1) ?> g/dL</span>
            </div>
            <a href="<?= e(base_url('diagnosis/form.php?id_pemeriksaan=' . (int)$item['id_pemeriksaan'])) ?>" class="btn btn-primary btn-sm">Catat</a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="severity-strip" aria-label="Ringkasan tingkat keparahan">
      <?php foreach ($tingkatMap as $label => $count): ?>
        <div class="severity-box">
          <strong class="tabular"><?= $count ?></strong>
          <span><?= e($label) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
