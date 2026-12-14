<?php
// pemeriksaan/simpan.php
require __DIR__ . '/../config/koneksi.php';
require __DIR__ . '/../includes/auth.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('pemeriksaan/index.php'));
    exit;
}

$id      = (int)($_POST['id_pemeriksaan'] ?? 0);
$pasien  = (int)($_POST['id_pasien'] ?? 0);
$tanggal = trim($_POST['tanggal_pemeriksaan'] ?? '');

$nilai = [];
$error = [];

if ($pasien <= 0) {
    $error[] = 'Pasien wajib dipilih.';
} else {
    $cekPasien = $pdo->prepare('SELECT id_pasien FROM pasien WHERE id_pasien = ?');
    $cekPasien->execute([$pasien]);
    if (!$cekPasien->fetchColumn()) {
        $error[] = 'Pasien yang dipilih tidak ditemukan di database.';
    }
}

if ($tanggal === '' || !strtotime($tanggal)) {
    $error[] = 'Tanggal pemeriksaan wajib diisi dengan format yang valid.';
}

foreach (BATAS_PARAMETER_DARAH as $kolom => $meta) {
    $raw = str_replace(',', '.', trim((string)($_POST[$kolom] ?? '')));
    if ($raw === '' || !is_numeric($raw)) {
        $error[] = 'Nilai ' . $meta['label'] . ' wajib diisi berupa angka.';
    } else {
        $angka = (float)$raw;
        if ($angka < $meta['min'] || $angka > $meta['maks']) {
            $error[] = 'Nilai ' . $meta['label'] . ' harus berada di antara ' . $meta['min'] . ' dan ' . $meta['maks'] . ' ' . $meta['satuan'] . '.';
        } else {
            $nilai[$kolom] = round($angka, 1);
        }
    }
}

if ($error) {
    set_flash('error', $error);
    set_old($_POST);
    header('Location: ' . base_url('pemeriksaan/form.php' . ($id > 0 ? '?id=' . $id : '')));
    exit;
}

if ($id > 0) {
    $sql = 'UPDATE pemeriksaan_darah
            SET id_pasien = ?, tanggal_pemeriksaan = ?,
                hemoglobin = ?, hematokrit = ?, mcv = ?, mch = ?, mchc = ?
            WHERE id_pemeriksaan = ?';
    $pdo->prepare($sql)->execute([
        $pasien,
        $tanggal,
        $nilai['hemoglobin'],
        $nilai['hematokrit'],
        $nilai['mcv'],
        $nilai['mch'],
        $nilai['mchc'],
        $id,
    ]);
    set_flash('sukses', 'Data pemeriksaan berhasil diperbarui.');
} else {
    $sql = 'INSERT INTO pemeriksaan_darah
            (id_pasien, id_user, tanggal_pemeriksaan, hemoglobin, hematokrit, mcv, mch, mchc)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
    $pdo->prepare($sql)->execute([
        $pasien,
        $_SESSION['id_user'],
        $tanggal,
        $nilai['hemoglobin'],
        $nilai['hematokrit'],
        $nilai['mcv'],
        $nilai['mch'],
        $nilai['mchc'],
    ]);
    set_flash('sukses', 'Data pemeriksaan berhasil disimpan.');
}

header('Location: ' . base_url('pemeriksaan/index.php'));
exit;
