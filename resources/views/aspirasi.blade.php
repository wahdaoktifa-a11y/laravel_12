<!DOCTYPE html>
<html>
<head>
<title>Aspirasi Mahasiswa</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#f97316,#fb923c);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    width:450px;
    background:white;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

h2{
    text-align:center;
    color:#f97316;
    margin-bottom:15px;
}

input, select, textarea{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
}

textarea{
    resize:none;
}

button{
    width:100%;
    padding:10px;
    margin-top:10px;
    border:none;
    border-radius:8px;
    background:linear-gradient(to right,#f97316,#fb923c);
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.add-btn{
    background:#0f172a;
    margin-top:5px;
}

.link{
    text-align:center;
    margin-top:15px;
}

.link a{
    text-decoration:none;
    color:#f97316;
    font-weight:bold;
}
</style>

<script>
function tambahAspirasi(){
    let container = document.getElementById("aspirasiContainer");

    let input = document.createElement("textarea");
    input.name = "isi[]";
    input.placeholder = "Tulis aspirasi tambahan...";
    input.rows = 3;
    input.style.marginTop = "8px";

    container.appendChild(input);
}
</script>

</head>

<body>

<div class="card">

<h2>Form Aspirasi</h2>

<form action="/aspirasi" method="POST">
@csrf

<!-- Nama bisa anonim -->
<input type="text" name="nama" placeholder="Nama (boleh kosong / isi 'Anonim')">

<!-- Pilihan kategori aspirasi -->
<select name="kategori">
    <option value="akademik">Akademik</option>
    <option value="organisasi">Organisasi</option>
    <option value="fasilitas">Fasilitas Kampus</option>
    <option value="lainnya">Lainnya</option>
</select>

<!-- Aspirasi utama -->
<div id="aspirasiContainer">
    <textarea name="isi[]" rows="3" placeholder="Tulis aspirasi kamu..."></textarea>
</div>

<button type="button" class="add-btn" onclick="tambahAspirasi()">
+ Tambah Aspirasi
</button>

<button type="submit">Kirim Aspirasi</button>

</form>

<div class="link">
<a href="/">⬅ Kembali</a>
</div>

</div>

</body>
</html>