<?php
// ===== KONFIGURASI =====
session_start();

define('DATA_FILE', __DIR__ . '/data/content.json');
define('UPLOAD_DIR', __DIR__ . '/uploads/');

// Password admin default: admin123
// Ganti lewat menu "Ganti Password" di panel admin.
define('PASS_FILE', __DIR__ . '/data/password.txt');

function get_password_hash() {
    if (!file_exists(PASS_FILE)) {
        file_put_contents(PASS_FILE, password_hash('admin123', PASSWORD_DEFAULT));
    }
    return trim(file_get_contents(PASS_FILE));
}

function default_content() {
    return [
        'site_name'   => 'Kopi Senja',
        'tagline'     => 'Kopi lokal, diseduh dengan tenang.',
        'hero_title'  => 'Secangkir kopi untuk sore yang lebih pelan',
        'hero_text'   => 'Kami menyangrai biji kopi dari petani Jawa Barat dan menyajikannya setiap hari.',
        'hero_button' => 'Lihat menu',
        'hero_image'  => '',
        'about_title' => 'Tentang kami',
        'about_text'  => 'Kopi Senja berdiri sejak 2020. Kami percaya kopi yang baik berawal dari biji yang dipilih dengan teliti.',
        'services_title' => 'Menu andalan',
        'services'    => [
            ['name' => 'Kopi Susu Senja', 'desc' => 'Espresso, susu segar, gula aren.', 'price' => 'Rp 22.000'],
            ['name' => 'V60 Single Origin', 'desc' => 'Seduhan manual, rasa buah dan floral.', 'price' => 'Rp 28.000'],
            ['name' => 'Roti Bakar Cokelat', 'desc' => 'Roti tebal, cokelat leleh.', 'price' => 'Rp 18.000'],
        ],
        'contact_title' => 'Kontak',
        'address'     => 'Jl. Contoh No. 12, Jakarta',
        'phone'       => '0812-3456-7890',
        'email'       => 'halo@kopisenja.id',
        'footer'      => '© 2026 Kopi Senja. Semua hak dilindungi.',
        'color_main'  => '#3b2a20',
        'color_accent'=> '#c8553d',
        'color_bg'    => '#faf7f2',
    ];
}

function load_content() {
    if (!file_exists(DATA_FILE)) {
        save_content(default_content());
    }
    $data = json_decode(file_get_contents(DATA_FILE), true);
    return is_array($data) ? array_merge(default_content(), $data) : default_content();
}

function save_content($data) {
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function is_admin() { return !empty($_SESSION['admin']); }

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_check() {
    if (empty($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
        http_response_code(400);
        die('Token tidak valid. Muat ulang halaman.');
    }
}
