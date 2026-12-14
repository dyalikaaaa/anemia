<?php
// pemeriksaan/hapus.php (Khusus Administrator)
require __DIR__ . '/../config/koneksi.php';
require __DIR__ . '/../includes/auth.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_pemeriksaan'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare('DELETE FROM pemeriksaan_darah WHERE id_pemeriksaan = ?');
        $stmt->execute([$id]);
        set_flash('sukses', 'Data pemeriksaan berhasil dihapus.');
    }
}

header('Location: ' . base_url('pemeriksaan/index.php'));
exit;
