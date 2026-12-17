'use strict';

const tokenInput = document.getElementById('tokenInput');
const btnMuatSemua = document.getElementById('btnMuatSemua');
const statusAuth = document.getElementById('statusAuth');

const formMhs = document.getElementById('formMhs');
const mhsId = document.getElementById('mhsId');
const mhsNama = document.getElementById('mhsNama');
const mhsNim = document.getElementById('mhsNim');
const mhsEmail = document.getElementById('mhsEmail');
const btnSimpanMhs = document.getElementById('btnSimpanMhs');
const btnBatalMhs = document.getElementById('btnBatalMhs');
const statusMhs = document.getElementById('statusMhs');
const tbodyMhs = document.getElementById('tbodyMhs');

const formKat = document.getElementById('formKat');
const katId = document.getElementById('katId');
const katNama = document.getElementById('katNama');
const katDeskripsi = document.getElementById('katDeskripsi');
const btnSimpanKat = document.getElementById('btnSimpanKat');
const btnBatalKat = document.getElementById('btnBatalKat');
const statusKat = document.getElementById('statusKat');
const tbodyKat = document.getElementById('tbodyKat');

function tampilStatus(el, pesan, tipe = '') {
  el.textContent = pesan;
  el.className = 'status show' + (tipe ? ' ' + tipe : '');
}

function getHeaders(withJson = false) {
  const headers = {};
  const token = tokenInput.value.trim();
  if (token !== '') headers['Authorization'] = 'Bearer ' + token;
  if (withJson) headers['Content-Type'] = 'application/json';
  return headers;
}

async function panggilApi(url, options = {}) {
  const res = await fetch(url, options);
  const text = await res.text();
  let json = {};
  try { json = text ? JSON.parse(text) : {}; }
  catch { json = { galat: text || 'Respons bukan JSON valid.' }; }
  return { status: res.status, ok: res.ok, json };
}

function formatGalat(json, status) {
  let msg = `HTTP ${status}: ${json.galat || 'Permintaan gagal.'}`;
  if (json.rinci && typeof json.rinci === 'object') {
    const detail = Object.entries(json.rinci).map(([k, v]) => `${k}: ${v}`).join(' | ');
    if (detail) msg += ` (${detail})`;
  } else if (typeof json.rinci === 'string') {
    msg += ` (${json.rinci})`;
  }
  return msg;
}

function resetFormMhs() {
  mhsId.value = ''; mhsNama.value = ''; mhsNim.value = ''; mhsEmail.value = '';
  btnSimpanMhs.textContent = 'Tambah Mahasiswa';
  btnBatalMhs.classList.add('hidden');
}

function resetFormKat() {
  katId.value = ''; katNama.value = ''; katDeskripsi.value = '';
  btnSimpanKat.textContent = 'Tambah Kategori';
  btnBatalKat.classList.add('hidden');
}

function renderMahasiswa(daftar) {
  tbodyMhs.textContent = '';
  for (const row of daftar) {
    const tr = document.createElement('tr');
    const tdId = document.createElement('td'); tdId.textContent = String(row.id);
    const tdNama = document.createElement('td'); tdNama.textContent = row.nama ?? '';
    const tdNim = document.createElement('td'); tdNim.textContent = row.nim ?? '';
    const tdEmail = document.createElement('td'); tdEmail.textContent = row.email ?? '';
    const tdAksi = document.createElement('td');
    const div = document.createElement('div'); div.className = 'actions';

    const btnEdit = document.createElement('button');
    btnEdit.type = 'button'; btnEdit.className = 'secondary'; btnEdit.textContent = 'Ubah';
    btnEdit.addEventListener('click', () => {
      mhsId.value = String(row.id); mhsNama.value = row.nama ?? ''; mhsNim.value = row.nim ?? ''; mhsEmail.value = row.email ?? '';
      btnSimpanMhs.textContent = 'Simpan Perubahan'; btnBatalMhs.classList.remove('hidden');
    });

    const btnHapus = document.createElement('button');
    btnHapus.type = 'button'; btnHapus.className = 'danger'; btnHapus.textContent = 'Hapus';
    btnHapus.addEventListener('click', async () => {
      if (!confirm(`Hapus mahasiswa ID ${row.id}?`)) return;
      const { status, ok, json } = await panggilApi(`api/mahasiswa.php?id=${encodeURIComponent(row.id)}`, { method: 'DELETE', headers: getHeaders() });
      if (!ok) { tampilStatus(statusMhs, formatGalat(json, status), 'error'); return; }
      tampilStatus(statusMhs, `HTTP ${status}: Data mahasiswa ID ${row.id} dihapus.`, 'ok');
      await muatMahasiswa();
    });

    div.append(btnEdit, btnHapus); tdAksi.append(div);
    tr.append(tdId, tdNama, tdNim, tdEmail, tdAksi); tbodyMhs.append(tr);
  }
}

function renderKategori(daftar) {
  tbodyKat.textContent = '';
  for (const row of daftar) {
    const tr = document.createElement('tr');
    const tdId = document.createElement('td'); tdId.textContent = String(row.kategori_id);
    const tdNama = document.createElement('td'); tdNama.textContent = row.nama_kategori ?? '';
    const tdDesk = document.createElement('td'); tdDesk.textContent = row.deskripsi ?? '-';
    const tdAksi = document.createElement('td');
    const div = document.createElement('div'); div.className = 'actions';

    const btnEdit = document.createElement('button');
    btnEdit.type = 'button'; btnEdit.className = 'secondary'; btnEdit.textContent = 'Ubah';
    btnEdit.addEventListener('click', () => {
      katId.value = String(row.kategori_id); katNama.value = row.nama_kategori ?? ''; katDeskripsi.value = row.deskripsi ?? '';
      btnSimpanKat.textContent = 'Simpan Perubahan'; btnBatalKat.classList.remove('hidden');
    });

    const btnHapus = document.createElement('button');
    btnHapus.type = 'button'; btnHapus.className = 'danger'; btnHapus.textContent = 'Hapus';
    btnHapus.addEventListener('click', async () => {
      if (!confirm(`Hapus kategori wisata ID ${row.kategori_id}?`)) return;
      const { status, ok, json } = await panggilApi(`api/kategori-wisata.php?id=${encodeURIComponent(row.kategori_id)}`, { method: 'DELETE', headers: getHeaders() });
      if (!ok) { tampilStatus(statusKat, formatGalat(json, status), 'error'); return; }
      tampilStatus(statusKat, `HTTP ${status}: Kategori ID ${row.kategori_id} dihapus.`, 'ok');
      await muatKategori();
    });

    div.append(btnEdit, btnHapus); tdAksi.append(div);
    tr.append(tdId, tdNama, tdDesk, tdAksi); tbodyKat.append(tr);
  }
}

async function muatMahasiswa() {
  const { status, ok, json } = await panggilApi('api/mahasiswa.php', { headers: getHeaders() });
  if (!ok) { tbodyMhs.textContent = ''; tampilStatus(statusMhs, formatGalat(json, status), 'error'); return false; }
  renderMahasiswa(Array.isArray(json.data) ? json.data : []);
  tampilStatus(statusMhs, `HTTP ${status}: Memuat ${json.data.length} mahasiswa.`, 'ok');
  return true;
}

async function muatKategori() {
  const { status, ok, json } = await panggilApi('api/kategori-wisata.php', { headers: getHeaders() });
  if (!ok) { tbodyKat.textContent = ''; tampilStatus(statusKat, formatGalat(json, status), 'error'); return false; }
  renderKategori(Array.isArray(json.data) ? json.data : []);
  tampilStatus(statusKat, `HTTP ${status}: Memuat ${json.data.length} kategori wisata.`, 'ok');
  return true;
}

btnMuatSemua.addEventListener('click', async () => {
  const ok1 = await muatMahasiswa();
  const ok2 = await muatKategori();
  tampilStatus(statusAuth, (ok1 && ok2) ? 'Berhasil terhubung ke API dengan token yang diberikan.' : 'Gagal memuat salah satu atau kedua endpoint. Periksa token dan server.', (ok1 && ok2) ? 'ok' : 'error');
});

btnBatalMhs.addEventListener('click', resetFormMhs);
btnBatalKat.addEventListener('click', resetFormKat);

formMhs.addEventListener('submit', async (ev) => {
  ev.preventDefault();
  const id = mhsId.value.trim();
  const url = id ? `api/mahasiswa.php?id=${encodeURIComponent(id)}` : 'api/mahasiswa.php';
  const { status, ok, json } = await panggilApi(url, {
    method: id ? 'PUT' : 'POST',
    headers: getHeaders(true),
    body: JSON.stringify({ nama: mhsNama.value, nim: mhsNim.value, email: mhsEmail.value }),
  });
  if (!ok) { tampilStatus(statusMhs, formatGalat(json, status), 'error'); return; }
  tampilStatus(statusMhs, `HTTP ${status}: Data mahasiswa berhasil ${id ? 'diubah' : 'ditambahkan'}.`, 'ok');
  resetFormMhs();
  await muatMahasiswa();
});

formKat.addEventListener('submit', async (ev) => {
  ev.preventDefault();
  const id = katId.value.trim();
  const url = id ? `api/kategori-wisata.php?id=${encodeURIComponent(id)}` : 'api/kategori-wisata.php';
  const { status, ok, json } = await panggilApi(url, {
    method: id ? 'PUT' : 'POST',
    headers: getHeaders(true),
    body: JSON.stringify({ nama_kategori: katNama.value, deskripsi: katDeskripsi.value }),
  });
  if (!ok) { tampilStatus(statusKat, formatGalat(json, status), 'error'); return; }
  tampilStatus(statusKat, `HTTP ${status}: Kategori wisata berhasil ${id ? 'diubah' : 'ditambahkan'}.`, 'ok');
  resetFormKat();
  await muatKategori();
});
