<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>API Test - Bioskop</title>
<style>
body { font-family: Arial, sans-serif; padding: 20px; }
input, select, button, textarea { display: block; margin-top: 10px; padding: 8px; width: 100%; max-width: 400px; }
textarea { height: 150px; }
.container { margin-bottom: 30px; padding: 15px; border: 1px solid #ccc; border-radius: 5px; }
</style>
</head>
<body>

<h1>Test API Bioskop System</h1>

<!-- Login -->
<div class="container">
<h3>Login</h3>
<input type="email" id="loginEmail" placeholder="Email" value="user@example.com">
<input type="password" id="loginPassword" placeholder="Password" value="password123">
<button onclick="login()">Login</button>
</div>

<!-- Film Dropdown -->
<div class="container">
<h3>Pilih Film</h3>
<select id="filmSelect" onchange="loadJadwal()">
    <option value="">Memuat film...</option>
</select>
</div>

<!-- Jadwal Dropdown -->
<div class="container">
<h3>Pilih Jadwal Tayang</h3>
<select id="jadwalSelect" onchange="loadKursi()">
    <option value="">Pilih film dulu...</option>
</select>
</div>

<!-- Kursi Dropdown (Multiple) -->
<div class="container">
<h3>Pilih Kursi</h3>
<select id="kursiSelect" multiple style="height: 150px;">
    <option value="">Pilih jadwal dulu...</option>
</select>
</div>

<!-- Create Transaction -->
<div class="container">
<h3>Buat Transaksi</h3>
<button onclick="createTransaction()">Submit Transaksi</button>
</div>

<!-- Output -->
<div class="container">
<h3>Result</h3>
<textarea id="outputResult" placeholder="Result will appear here..."></textarea>
</div>

<script>
const API_BASE = "http://127.0.0.1:8000/api";
let token = "";

// Load film saat start
window.onload = async () => { loadFilms() };

async function login() {
    const res = await fetch(`${API_BASE}/login`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
        email: document.getElementById("loginEmail").value,
        password: document.getElementById("loginPassword").value,
    }),
    });

    const data = await res.json();
    if (data.token) {
    token = data.token;
    alert("Login berhasil!");
    } else {
    alert("Login gagal!\n" + JSON.stringify(data));
    }
}

async function loadFilms() {
    const res = await fetch(`${API_BASE}/film`);
    const data = await res.json();
    const select = document.getElementById("filmSelect");
    select.innerHTML = `<option value="">-- Pilih Film --</option>`;
    data.data.forEach(f => {
    select.innerHTML += `<option value="${f.id_film}">${f.judul_film}</option>`;
    });
}

async function loadJadwal() {
    const filmId = document.getElementById("filmSelect").value;
    const res = await fetch(`${API_BASE}/jadwal`);
    const data = await res.json();
    const select = document.getElementById("jadwalSelect");
    select.innerHTML = `<option value="">-- Pilih Jadwal --</option>`;
    data.data
    .filter(j => j.id_film == filmId)
    .forEach(j => {
        select.innerHTML += `<option value="${j.id_jadwal}">${j.tanggal_tayang} | ${j.jam_mulai}-${j.jam_selesai}</option>`;
    });
}

async function loadKursi() {
    const jadwalId = document.getElementById("jadwalSelect").value;
    if (!jadwalId) return;

    const res = await fetch(`${API_BASE}/kursi`);
    const data = await res.json();
    const select = document.getElementById("kursiSelect");
    select.innerHTML = "";

    // Filter kursi berdasarkan jadwal.studio
    const kursiData = data.data.filter(k => k.id_studio == jadwalId); // Example match

    kursiData.forEach(k => {
    select.innerHTML += `<option value="${k.id_kursi}">${k.kode_kursi} - ${k.status}</option>`;
    });
}

async function createTransaction() {
    const jadwalId = parseInt(document.getElementById("jadwalSelect").value);
    const kursiIds = [...document.getElementById("kursiSelect").selectedOptions].map(o => parseInt(o.value));

    const res = await fetch(`${API_BASE}/user/transaksi`, {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
        "Authorization": `Bearer ${token}`,
    },
    body: JSON.stringify({ id_jadwal: jadwalId, kursi: kursiIds }),
    });

    const data = await res.json();
    document.getElementById("outputResult").value = JSON.stringify(data, null, 2);
}
</script>
</body>
</html>
