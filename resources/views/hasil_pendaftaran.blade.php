<!DOCTYPE html>
<html>
<head>
<title>Hasil Pendaftaran</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#0f172a,#1e3a8a);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.card{
    width:100%;
    max-width:500px;
    background:white;
    border-radius:18px;
    padding:30px;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
}

h2{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:5px;
}

/* STATUS DI BAWAH JUDUL */
.status{
    text-align:center;
    margin-bottom:20px;
    font-size:14px;
    color:#16a34a;
    font-weight:bold;
}

/* DATA */
.data{
    background:#f8fafc;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    border-left:5px solid #1e3a8a;
    transition:0.2s;
}

.data:hover{
    transform:scale(1.02);
}

.label{
    font-weight:bold;
    color:#1e3a8a;
}

.value{
    margin-left:5px;
    color:#111827;
}

/* BUTTON SELESAI */
.btn{
    width:100%;
    padding:12px;
    margin-top:20px;
    border:none;
    border-radius:10px;
    background:linear-gradient(to right,#16a34a,#22c55e);
    color:white;
    font-weight:bold;
    cursor:pointer;
    text-align:center;
    display:block;
    text-decoration:none;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-2px);
    opacity:0.9;
}
</style>

</head>

<body>

<div class="card">

<h2>Data Pendaftaran HMIT</h2>

<!-- STATUS DIPINDAH KE BAWAH JUDUL -->
<div class="status">
    Pendaftaran Berhasil
</div>

<div class="data">
    <span class="label">Nama:</span>
    <span class="value">{{ $data['nama'] }}</span>
</div>

<div class="data">
    <span class="label">NIM:</span>
    <span class="value">{{ $data['nim'] }}</span>
</div>

<div class="data">
    <span class="label">Prodi:</span>
    <span class="value">{{ $data['prodi'] }}</span>
</div>

<div class="data">
    <span class="label">Email:</span>
    <span class="value">{{ $data['email'] }}</span>
</div>

<div class="data">
    <span class="label">Divisi:</span>
    <span class="value">{{ $data['divisi'] }}</span>
</div>

<div class="data">
    <span class="label">Alasan:</span>
    <span class="value">{{ $data['alasan'] }}</span>
</div>

<!-- TOMBOL SELESAI AUTO KEMBALI -->
<a href="/" class="btn">Selesai</a>

</div>

</body>
</html>