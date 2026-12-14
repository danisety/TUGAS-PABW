const ALAMAT = "api/mahasiswa.php";
const form = document.querySelector("#form");
const isi = document.querySelector("#isi");
const status = document.querySelector("#status");
const kolomToken = document.querySelector("#token");

// Token disimpan sementara di sessionStorage
function bacaToken() {
    try {
        return sessionStorage.getItem("token") ?? "";
    } catch {
        return "";
    }
}
function simpanToken(token) {
    try {
        sessionStorage.setItem("token", token);
    } catch {

    }
}

// Satu fungsi untuk semua permintaan ke API
async function panggil(url, opsi = {}) {
    const headers = {
        ...opsi.headers,
        Authorization: `Bearer ${bacaToken()}`,
    };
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
function tombol(label, aksi) {
    const b = document.createElement("button");
    b.textContent = label;
    b.addEventListener("click", aksi);
    return b;
}

// READ: GET
async function muat() {
    const { data } = await panggil(ALAMAT);
    isi.replaceChildren(...data.map((m) => {
        const tr = document.createElement("tr");
        const aksi = document.createElement("td");
        aksi.append(tombol("Edit", () => edit(m)), " ", tombol("Hapus", () => hapus(m)));
        tr.append(sel(m.nama), sel(m.nim), sel(m.email), aksi);
        return tr;
    }));
}

// CREATE (POST) dan UPDATE (PUT)
form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const { id, ...data } = Object.fromEntries(new FormData(form));
    try {
        await panggil(id ? `${ALAMAT}?id=${id}` : ALAMAT, {
            method: id ? "PUT" : "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data),
        });
        form.reset();
        form.elements.namedItem("id").value = "";
        status.textContent = "Data tersimpan";
        await muat();
    } catch (galat) {
        status.textContent = `Gagal: ${galat.message}`;
    }
});

function edit(m) {
    for (const k of ["id", "nama", "nim", "email"]) {
        form.elements.namedItem(k).value = m[k];
    }
    status.textContent = `Mengubah data ${m.nama}`;
}

// DELETE
async function hapus(m) {
    if (!confirm(`Hapus ${m.nama}?`)) return;
    try {
        await panggil(`${ALAMAT}?id=${m.id}`, { method: "DELETE" });
        status.textContent = "Data dihapus";
        await muat();
    } catch (galat) {
        status.textContent = `Gagal: ${galat.message}`;
    }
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