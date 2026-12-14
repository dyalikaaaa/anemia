<?php
// pengaturan/pengguna.php (Khusus Administrator)
require __DIR__ . '/../config/koneksi.php';
require __DIR__ . '/../includes/auth.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'toggle_status') {
        $targetId = (int)($_POST['id_user'] ?? 0);
        if ($targetId === (int)$_SESSION['id_user']) {
            set_flash('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
        } elseif ($targetId > 0) {
            $pdo->prepare('UPDATE users SET status_aktif = IF(status_aktif = 1, 0, 1) WHERE id_user = ?')
                ->execute([$targetId]);
            set_flash('sukses', 'Status keaktifan akun berhasil diperbarui.');
        }
        header('Location: ' . base_url('pengaturan/pengguna.php'));
        exit;
    }

    if ($aksi === 'simpan_user') {
        $idEdit   = (int)($_POST['id_user'] ?? 0);
        $nama     = trim($_POST['nama_lengkap'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $role     = $_POST['role'] ?? 'tenaga_kesehatan';
        $password = $_POST['password'] ?? '';

        $errors = [];
        if ($nama === '' || mb_strlen($nama) > 100) {
            $errors[] = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
        }
        if ($username === '' || mb_strlen($username) > 50) {
            $errors[] = 'Username wajib diisi (maksimal 50 karakter).';
        }
        if (!in_array($role, ['admin', 'tenaga_kesehatan'], true)) {
            $errors[] = 'Peran pengguna tidak valid.';
        }
        if ($idEdit === 0 && strlen($password) < 6) {
            $errors[] = 'Kata sandi untuk akun baru minimal 6 karakter.';
        }
        if ($idEdit > 0 && $password !== '' && strlen($password) < 6) {
            $errors[] = 'Jika diisi, kata sandi baru minimal 6 karakter.';
        }

        if ($errors) {
            set_flash('error', $errors);
            set_old($_POST);
            header('Location: ' . base_url('pengaturan/pengguna.php' . ($idEdit > 0 ? '?edit=' . $idEdit : '')));
            exit;
        }

        try {
            if ($idEdit > 0) {
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $pdo->prepare('UPDATE users SET nama_lengkap = ?, username = ?, role = ?, password = ? WHERE id_user = ?')
                        ->execute([$nama, $username, $role, $hash, $idEdit]);
                } else {
                    $pdo->prepare('UPDATE users SET nama_lengkap = ?, username = ?, role = ? WHERE id_user = ?')
                        ->execute([$nama, $username, $role, $idEdit]);
                }
                if ($idEdit === (int)$_SESSION['id_user']) {
                    $_SESSION['nama'] = $nama;
                    $_SESSION['role'] = $role;
                }
                set_flash('sukses', 'Data akun pengguna berhasil diperbarui.');
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $pdo->prepare('INSERT INTO users (nama_lengkap, username, password, role, status_aktif) VALUES (?, ?, ?, ?, 1)')
                    ->execute([$nama, $username, $hash, $role]);
                set_flash('sukses', 'Akun pengguna baru berhasil ditambahkan.');
            }
        } catch (PDOException $ex) {
            if ((string)$ex->getCode() === '23000') {
                set_flash('error', 'Username "' . $username . '" sudah digunakan oleh akun lain.');
            } else {
                set_flash('error', 'Gagal menyimpan data pengguna.');
            }
            set_old($_POST);
            header('Location: ' . base_url('pengaturan/pengguna.php' . ($idEdit > 0 ? '?edit=' . $idEdit : '')));
            exit;
        }

        header('Location: ' . base_url('pengaturan/pengguna.php'));
        exit;
    }
}

$editId = (int)($_GET['edit'] ?? 0);
$formUser = [
    'id_user'      => 0,
    'nama_lengkap' => '',
    'username'     => '',
    'role'         => 'tenaga_kesehatan',
];

if ($editId > 0) {
    $st = $pdo->prepare('SELECT id_user, nama_lengkap, username, role FROM users WHERE id_user = ?');
    $st->execute([$editId]);
    $found = $st->fetch();
    if ($found) {
        $formUser = $found;
    }
}

$old = take_old();
if ($old) {
    $formUser['nama_lengkap'] = $old['nama_lengkap'] ?? $formUser['nama_lengkap'];
    $formUser['username']     = $old['username'] ?? $formUser['username'];
    $formUser['role']         = $old['role'] ?? $formUser['role'];
}

$daftarUsers = $pdo->query('SELECT id_user, nama_lengkap, username, role, status_aktif, created_at FROM users ORDER BY id_user ASC')->fetchAll();

$activeMenu   = 'pengguna';
$pageTitle    = 'Kelola Akun Pengguna';
$pageSubtitle = 'Tambah, ubah, atau nonaktifkan akun Administrator dan Tenaga Kesehatan';

require __DIR__ . '/../includes/header.php';
?>

<div class="stack-lg">
  <!-- Form Tambah / Ubah Pengguna -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title"><?= $formUser['id_user'] > 0 ? 'Ubah Akun Pengguna' : 'Tambah Akun Pengguna Baru' ?></h2>
        <p class="card-subtitle">Akun yang sudah pernah menginput pemeriksaan atau diagnosis tidak dihapus melainkan dinonaktifkan</p>
      </div>
      <div class="table-actions">
        <?php if ($formUser['id_user'] > 0): ?>
          <a href="<?= e(base_url('pengaturan/pengguna.php')) ?>" class="btn btn-outline btn-sm">Batal Ubah</a>
        <?php endif; ?>
        <a href="<?= e(base_url('pengaturan/index.php')) ?>" class="btn btn-secondary btn-sm">Kembali ke Pengaturan</a>
      </div>
    </div>

    <form method="post" action="">
      <input type="hidden" name="aksi" value="simpan_user">
      <input type="hidden" name="id_user" value="<?= (int)$formUser['id_user'] ?>">

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="u_nama">Nama Lengkap <span class="req">*</span></label>
          <input type="text" id="u_nama" name="nama_lengkap" class="form-control" maxlength="100" value="<?= e($formUser['nama_lengkap']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="u_username">Username <span class="req">*</span></label>
          <input type="text" id="u_username" name="username" class="form-control" maxlength="50" value="<?= e($formUser['username']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="u_role">Role <span class="req">*</span></label>
          <select id="u_role" name="role" class="form-select" required>
            <option value="tenaga_kesehatan" <?= $formUser['role'] === 'tenaga_kesehatan' ? 'selected' : '' ?>>Tenaga Kesehatan</option>
            <option value="admin" <?= $formUser['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="u_password">
            Kata Sandi <?= $formUser['id_user'] > 0 ? '(kosongkan jika tidak diubah)' : '<span class="req">*</span>' ?>
          </label>
          <input type="password" id="u_password" name="password" class="form-control" <?= $formUser['id_user'] === 0 ? 'required minlength="6"' : '' ?>>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $formUser['id_user'] > 0 ? 'Simpan Perubahan' : 'Tambah Akun' ?></button>
      </div>
    </form>
  </div>

  <!-- Daftar Akun -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Daftar Akun Terdaftar (<?= count($daftarUsers) ?>)</h2>
        <p class="card-subtitle">Status nonaktif akan menolak proses login pengguna tersebut</p>
      </div>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Nama Lengkap</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Dibuat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($daftarUsers as $u): ?>
            <tr>
              <td style="font-weight:600;"><?= e($u['nama_lengkap']) ?></td>
              <td><?= e($u['username']) ?></td>
              <td>
                <span class="badge <?= $u['role'] === 'admin' ? 'badge-primary' : 'badge-info' ?>">
                  <?= e(role_label($u['role'])) ?>
                </span>
              </td>
              <td>
                <span class="badge <?= $u['status_aktif'] ? 'badge-success' : 'badge-danger' ?>">
                  <?= $u['status_aktif'] ? 'Aktif' : 'Nonaktif' ?>
                </span>
              </td>
              <td class="tabular"><?= e(format_tanggal($u['created_at'])) ?></td>
              <td>
                <div class="table-actions">
                  <a href="<?= e(base_url('pengaturan/pengguna.php?edit=' . (int)$u['id_user'])) ?>" class="btn btn-outline btn-sm">Ubah</a>
                  <?php if ((int)$u['id_user'] !== (int)$_SESSION['id_user']): ?>
                    <form method="post" action="" style="display:inline;">
                      <input type="hidden" name="aksi" value="toggle_status">
                      <input type="hidden" name="id_user" value="<?= (int)$u['id_user'] ?>">
                      <button type="submit" class="btn <?= $u['status_aktif'] ? 'btn-soft-danger' : 'btn-success' ?> btn-sm">
                        <?= $u['status_aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
