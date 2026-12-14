// ===== JAVASCRIPT WEBSITE UTAMA =====

// Menu mobile
const menuBtn = document.getElementById('menuBtn');
const menu = document.getElementById('menu');
if (menuBtn && menu) {
  menuBtn.addEventListener('click', () => menu.classList.toggle('open'));
  menu.querySelectorAll('a').forEach(a =>
    a.addEventListener('click', () => menu.classList.remove('open'))
  );
}

// ===== JAVASCRIPT PANEL ADMIN =====

// Tambah baris menu/layanan
const list = document.getElementById('serviceList');
const addBtn = document.getElementById('addService');

function bindDelete(btn) {
  btn.addEventListener('click', () => btn.closest('.row3').remove());
}

if (list && addBtn) {
  list.querySelectorAll('.btn-del').forEach(bindDelete);

  addBtn.addEventListener('click', () => {
    const row = document.createElement('div');
    row.className = 'row3';
    row.innerHTML =
      '<div><label>Nama</label><input type="text" name="s_name[]"></div>' +
      '<div><label>Deskripsi</label><input type="text" name="s_desc[]"></div>' +
      '<div><label>Harga</label><input type="text" name="s_price[]"></div>' +
      '<button type="button" class="btn-del" aria-label="Hapus baris">Hapus</button>';
    list.appendChild(row);
    bindDelete(row.querySelector('.btn-del'));
    row.querySelector('input').focus();
  });
}

// Pratinjau gambar sebelum diupload
const imgInput = document.getElementById('heroImage');
const imgPreview = document.getElementById('imgPreview');
if (imgInput && imgPreview) {
  imgInput.addEventListener('change', () => {
    const file = imgInput.files[0];
    if (file) {
      imgPreview.src = URL.createObjectURL(file);
      imgPreview.style.display = 'block';
    }
  });
}

// Peringatan jika keluar halaman admin sebelum menyimpan
const form = document.getElementById('adminForm');
if (form) {
  let changed = false, submitting = false;
  form.addEventListener('input', () => changed = true);
  form.addEventListener('submit', () => submitting = true);
  window.addEventListener('beforeunload', e => {
    if (changed && !submitting) { e.preventDefault(); e.returnValue = ''; }
  });
}
