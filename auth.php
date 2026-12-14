<?php
// includes/auth.php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

const JENIS_ANEMIA_LIST = [
    'Tidak anemia',
    'Mikrositik hipokrom',
    'Normositik normokrom',
    'Makrositik',
    'Lainnya',
];

const TINGKAT_KEPARAHAN_LIST = [
    'Tidak ada',
    'Ringan',
    'Sedang',
    'Berat',
];

const BATAS_PARAMETER_DARAH = [
    'hemoglobin' => ['label' => 'Hemoglobin (Hb)', 'satuan' => 'g/dL', 'min' => 1.0,  'maks' => 25.0],
    'hematokrit' => ['label' => 'Hematokrit (HCT)', 'satuan' => '%',    'min' => 5.0,  'maks' => 70.0],
    'mcv'        => ['label' => 'MCV',              'satuan' => 'fL',   'min' => 40.0, 'maks' => 150.0],
    'mch'        => ['label' => 'MCH',              'satuan' => 'pg',   'min' => 10.0, 'maks' => 60.0],
    'mchc'       => ['label' => 'MCHC',             'satuan' => 'g/dL', 'min' => 20.0, 'maks' => 45.0],
];

function wajib_login(): void
{
    if (empty($_SESSION['id_user'])) {
        $target = function_exists('base_url') ? base_url('login.php') : '/anemia/login.php';
        header('Location: ' . $target);
        exit;
    }
}

function is_admin(): bool
{
    return ($_SESSION['role'] ?? '') === 'admin';
}

function wajib_admin(): void
{
    wajib_login();
    if (!is_admin()) {
        http_response_code(403);
        exit('Akses ditolak. Fitur ini hanya tersedia untuk Administrator.');
    }
}

function e($teks): string
{
    return htmlspecialchars((string)($teks ?? ''), ENT_QUOTES, 'UTF-8');
}

function role_label(string $role): string
{
    return $role === 'admin' ? 'Administrator' : 'Tenaga Kesehatan';
}

function inisial_nama(string $nama): string
{
    $parts = preg_split('/\s+/', trim($nama)) ?: [];
    if (count($parts) >= 2) {
        return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
    }
    return strtoupper(substr(trim($nama) ?: 'U', 0, 2));
}

function format_tanggal(?string $tanggal): string
{
    if (!$tanggal) {
        return '-';
    }
    $ts = strtotime($tanggal);
    if ($ts === false) {
        return e($tanggal);
    }
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];
    $d = date('d', $ts);
    $m = $bulan[(int)date('n', $ts)] ?? date('M', $ts);
    $y = date('Y', $ts);
    return "$d $m $y";
}

function hitung_umur(?string $tanggal_lahir): string
{
    if (!$tanggal_lahir) {
        return '-';
    }
    try {
        $lahir = new DateTime($tanggal_lahir);
        $hari_ini = new DateTime('today');
        return $lahir->diff($hari_ini)->y . ' th';
    } catch (Exception $e) {
        return '-';
    }
}

function badge_keparahan(string $tingkat): string
{
    switch ($tingkat) {
        case 'Tidak ada':
            return 'badge-success';
        case 'Ringan':
            return 'badge-info';
        case 'Sedang':
            return 'badge-warning';
        case 'Berat':
            return 'badge-danger';
        default:
            return 'badge-neutral';
    }
}

function badge_jenis_anemia(string $jenis): string
{
    switch ($jenis) {
        case 'Tidak anemia':
            return 'badge-success';
        case 'Mikrositik hipokrom':
            return 'badge-primary';
        case 'Normositik normokrom':
            return 'badge-info';
        case 'Makrositik':
            return 'badge-warning';
        default:
            return 'badge-neutral';
    }
}

function set_flash(string $type, $messages): void
{
    $_SESSION[$type] = is_array($messages) ? $messages : [$messages];
}

function take_flash(string $type): array
{
    if (empty($_SESSION[$type])) {
        return [];
    }
    $val = $_SESSION[$type];
    unset($_SESSION[$type]);
    return is_array($val) ? $val : [$val];
}

function set_old(array $data): void
{
    $_SESSION['old_input'] = $data;
}

function take_old(): array
{
    if (empty($_SESSION['old_input']) || !is_array($_SESSION['old_input'])) {
        return [];
    }
    $val = $_SESSION['old_input'];
    unset($_SESSION['old_input']);
    return $val;
}

function render_pagination(int $page, int $totalPages, array $params = []): string
{
    if ($totalPages <= 1) {
        return '';
    }
    $buildUrl = function (int $p) use ($params): string {
        $params['hal'] = $p;
        return '?' . http_build_query($params);
    };

    $html = '<nav class="pagination" aria-label="Navigasi halaman">';
    if ($page > 1) {
        $html .= '<a class="page-link" href="' . e($buildUrl($page - 1)) . '" aria-label="Sebelumnya">&lsaquo;</a>';
    } else {
        $html .= '<span class="page-link is-disabled">&lsaquo;</span>';
    }

    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i === $page) {
            $html .= '<span class="page-link is-active">' . $i . '</span>';
        } elseif ($i === 1 || $i === $totalPages || abs($i - $page) <= 2) {
            $html .= '<a class="page-link" href="' . e($buildUrl($i)) . '">' . $i . '</a>';
        } elseif (abs($i - $page) === 3) {
            $html .= '<span class="page-ellipsis">&hellip;</span>';
        }
    }

    if ($page < $totalPages) {
        $html .= '<a class="page-link" href="' . e($buildUrl($page + 1)) . '" aria-label="Berikutnya">&rsaquo;</a>';
    } else {
        $html .= '<span class="page-link is-disabled">&rsaquo;</span>';
    }
    $html .= '</nav>';
    return $html;
}
