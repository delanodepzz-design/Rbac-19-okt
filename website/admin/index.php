<?php
require __DIR__ . '/../config.php';
if (!is_admin()) { header('Location: login.php'); exit; }

$c = load_content();
$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    // --- Ganti password ---
    if (isset($_POST['change_pass'])) {
        $new = $_POST['new_password'] ?? '';
        if (strlen($new) < 6) {
            $err = 'Password baru minimal 6 karakter.';
        } elseif (!password_verify($_POST['old_password'] ?? '', get_password_hash())) {
            $err = 'Password lama salah.';
        } else {
            file_put_contents(PASS_FILE, password_hash($new, PASSWORD_DEFAULT));
            $msg = 'Password berhasil diganti.';
        }
    }
    // --- Simpan konten ---
    else {
        $fields = ['site_name','tagline','hero_title','hero_text','hero_button','about_title','about_text',
                   'services_title','contact_title','address','phone','email','footer'];
        foreach ($fields as $f) $c[$f] = trim($_POST[$f] ?? '');

        // Warna (validasi format hex)
        foreach (['color_main','color_accent','color_bg'] as $col) {
            $v = $_POST[$col] ?? '';
            if (preg_match('/^#[0-9a-fA-F]{6}$/', $v)) $c[$col] = $v;
        }

        // Daftar menu/layanan
        $services = [];
        $names = $_POST['s_name'] ?? []; $descs = $_POST['s_desc'] ?? []; $prices = $_POST['s_price'] ?? [];
        foreach ($names as $i => $n) {
            if (trim($n) === '') continue;
            $services[] = ['name' => trim($n), 'desc' => trim($descs[$i] ?? ''), 'price' => trim($prices[$i] ?? '')];
        }
        $c['services'] = $services;

        // Upload gambar hero
        if (!empty($_FILES['hero_image']['name'])) {
            $f = $_FILES['hero_image'];
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];
            if ($f['error'] !== UPLOAD_ERR_OK) {
                $err = 'Upload gagal. Coba lagi.';
            } elseif (!in_array($ext, $allowed, true) || !getimagesize($f['tmp_name'])) {
                $err = 'File harus berupa gambar JPG, PNG, atau WEBP.';
            } elseif ($f['size'] > 3 * 1024 * 1024) {
                $err = 'Ukuran gambar maksimal 3 MB.';
            } else {
                $name = 'hero_' . time() . '.' . $ext;
                if (move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $name)) {
                    if ($c['hero_image'] && file_exists(UPLOAD_DIR . $c['hero_image'])) unlink(UPLOAD_DIR . $c['hero_image']);
                    $c['hero_image'] = $name;
                }
            }
        }
        if (!empty($_POST['remove_image']) && $c['hero_image']) {
            @unlink(UPLOAD_DIR . $c['hero_image']);
            $c['hero_image'] = '';
        }

        if (!$err) { save_content($c); $msg = 'Perubahan tersimpan.'; }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Panel Admin</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body class="admin-body">
<div class="admin-wrap">

  <div class="admin-top">
    <h1>Panel admin</h1>
    <div class="links">
      <a href="../index.php" target="_blank">Lihat website</a>
      <a href="logout.php">Keluar</a>
    </div>
  </div>

  <?php if ($msg): ?><div class="alert ok"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>

  <form method="post" enctype="multipart/form-data" id="adminForm">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <div class="card">
      <h2>Identitas website</h2>
      <label>Nama website</label>
      <input type="text" name="site_name" value="<?= e($c['site_name']) ?>">
      <label>Slogan</label>
      <input type="text" name="tagline" value="<?= e($c['tagline']) ?>">
    </div>

    <div class="card">
      <h2>Bagian utama (hero)</h2>
      <label>Judul besar</label>
      <input type="text" name="hero_title" value="<?= e($c['hero_title']) ?>">
      <label>Teks pengantar</label>
      <textarea name="hero_text"><?= e($c['hero_text']) ?></textarea>
      <label>Teks tombol</label>
      <input type="text" name="hero_button" value="<?= e($c['hero_button']) ?>">
      <label for="heroImage">Gambar (JPG/PNG/WEBP, maks 3 MB)</label>
      <input type="file" id="heroImage" name="hero_image" accept="image/*">
      <img id="imgPreview" class="preview-img" alt="Pratinjau"
           src="<?= $c['hero_image'] ? '../uploads/' . e($c['hero_image']) : '' ?>"
           style="<?= $c['hero_image'] ? '' : 'display:none' ?>">
      <?php if ($c['hero_image']): ?>
        <label style="font-weight:400"><input type="checkbox" name="remove_image" value="1"> Hapus gambar saat ini</label>
      <?php endif; ?>
    </div>

    <div class="card">
      <h2>Tentang</h2>
      <label>Judul bagian</label>
      <input type="text" name="about_title" value="<?= e($c['about_title']) ?>">
      <label>Isi</label>
      <textarea name="about_text"><?= e($c['about_text']) ?></textarea>
    </div>

    <div class="card">
      <h2>Daftar menu / layanan / produk</h2>
      <label>Judul bagian</label>
      <input type="text" name="services_title" value="<?= e($c['services_title']) ?>">
      <div id="serviceList" style="margin-top:14px">
        <?php foreach ($c['services'] as $s): ?>
          <div class="row3">
            <div><label>Nama</label><input type="text" name="s_name[]" value="<?= e($s['name']) ?>"></div>
            <div><label>Deskripsi</label><input type="text" name="s_desc[]" value="<?= e($s['desc']) ?>"></div>
            <div><label>Harga</label><input type="text" name="s_price[]" value="<?= e($s['price']) ?>"></div>
            <button type="button" class="btn-del" aria-label="Hapus baris">Hapus</button>
          </div>
        <?php endforeach; ?>
      </div>
      <button type="button" class="btn-light" id="addService">+ Tambah baris</button>
    </div>

    <div class="card">
      <h2>Kontak &amp; footer</h2>
      <label>Judul bagian</label>
      <input type="text" name="contact_title" value="<?= e($c['contact_title']) ?>">
      <label>Alamat</label>
      <input type="text" name="address" value="<?= e($c['address']) ?>">
      <label>Telepon</label>
      <input type="text" name="phone" value="<?= e($c['phone']) ?>">
      <label>Email</label>
      <input type="email" name="email" value="<?= e($c['email']) ?>">
      <label>Teks footer</label>
      <input type="text" name="footer" value="<?= e($c['footer']) ?>">
    </div>

    <div class="card">
      <h2>Warna</h2>
      <div class="colors">
        <div><label>Warna utama (teks)</label><input type="color" name="color_main" value="<?= e($c['color_main']) ?>"></div>
        <div><label>Warna aksen (tombol)</label><input type="color" name="color_accent" value="<?= e($c['color_accent']) ?>"></div>
        <div><label>Warna latar</label><input type="color" name="color_bg" value="<?= e($c['color_bg']) ?>"></div>
      </div>
    </div>

    <div class="save-bar"><button class="btn-admin" type="submit">Simpan perubahan</button></div>
  </form>

  <form method="post" class="card">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="change_pass" value="1">
    <h2>Ganti password</h2>
    <label>Password lama</label>
    <input type="password" name="old_password" required>
    <label>Password baru (min. 6 karakter)</label>
    <input type="password" name="new_password" required minlength="6">
    <p style="margin-top:14px"><button class="btn-admin" type="submit">Ganti password</button></p>
  </form>

</div>
<script src="../assets/script.js"></script>
</body>
</html>
