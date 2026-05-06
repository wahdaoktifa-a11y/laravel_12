<!DOCTYPE html>
<html>
<head>
<title>Pendaftaran HMIT</title>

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
    max-width:450px;
    background:white;
    border-radius:18px;
    padding:35px;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#1e3a8a;
    font-size:22px;
}

input, select, textarea{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #e5e7eb;
    border-radius:10px;
    outline:none;
    font-size:14px;
    transition:0.3s;
    background:white;
}

input:focus, select:focus, textarea:focus{
    border-color:#1e3a8a;
    box-shadow:0 0 6px rgba(30,58,138,0.25);
}

textarea{
    resize:none;
}

select{
    cursor:pointer;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:linear-gradient(to right,#1e3a8a,#3b82f6);
    color:white;
    font-weight:bold;
    cursor:pointer;
    margin-top:10px;
    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
    opacity:0.9;
}

.link{
    text-align:center;
    margin-top:18px;
}

.link a{
    text-decoration:none;
    color:#1e3a8a;
    font-weight:bold;
}
</style>

</head>

<body>

<div class="card">

<h2>Form Pendaftaran HMIT</h2>

<form action="/daftar" method="POST">
@csrf

<!-- Nama -->
<input type="text" name="nama" placeholder="Nama Lengkap">

<!-- NIM -->
<input type="text" name="nim" placeholder="NIM">

<!-- Prodi -->
<input type="text" name="prodi" placeholder="Program Studi">

<!-- Angkatan (dropdown) -->
<select name="angkatan">
    <option value="">-- Pilih Angkatan --</option>
    <option value="2023">2023</option>
    <option value="2024">2024</option>
    <option value="2025">2025</option>
</select>

<!-- Email -->
<input type="email" name="email" placeholder="Email">

<!-- Divisi (dropdown dengan panah) -->
<select name="divisi">
    <option value="">-- Pilih Divisi --</option>
    <option value="Kesra">Kesra</option>
    <option value="Media">Media</option>
    <option value="PWTI">PWTI</option>
    <option value="Sosmas">Sosmas</option>
    <option value="PSDM">PSDM</option>
</select>

<!-- Alasan -->
<textarea name="alasan" rows="4" placeholder="Alasan bergabung..."></textarea>

<button type="submit">Daftar Sekarang</button>

</form>

<div class="link">
<a href="/aspirasi">Isi Aspirasi</a>
</div>

</div>

</body>
</html>