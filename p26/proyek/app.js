// Halaman klien proyek: menampilkan daftar materi dari API lewat fetch
const ALAMAT = "api/materi.php";
const isi = document.querySelector("#isi");
const status = document.querySelector("#status");
const kolomToken = document.querySelector("#token");

function bacaToken() {
  try { return sessionStorage.getItem("token") ?? ""; } catch { return ""; }
}
function simpanToken(token) {
  try { sessionStorage.setItem("token", token); } catch { /* tidak tersedia */ }
}

async function panggil(url, opsi = {}) {
  const headers = { ...opsi.headers, Authorization: `Bearer ${bacaToken()}` };
  const respons = await fetch(url, { ...opsi, headers });
  const hasil = await respons.json();
  if (!respons.ok) {
    const rinci = Object.values(hasil.rinci ?? {}).join(", ");
    throw new Error(rinci || hasil.error);
  }
  return hasil;
}

function sel(teks) {
  const td = document.createElement("td");
  td.textContent = teks; 
  return td;
}

async function muat() {
  const { data } = await panggil(ALAMAT);
  isi.replaceChildren(...data.map((m) => {
    const tr = document.createElement("tr");
    tr.append(sel(m.id_materi), sel(m.urutan), sel(m.judul), sel(m.kategori));
    return tr;
  }));
}

function mulai() {
  muat()
    .then(() => { status.textContent = "Data dimuat"; })
    .catch((galat) => { status.textContent = `Gagal memuat: ${galat.message}`; });
}

document.querySelector("#pakai").addEventListener("click", () => {
  simpanToken(kolomToken.value.trim());
  kolomToken.value = "";
  mulai();
});

mulai();
