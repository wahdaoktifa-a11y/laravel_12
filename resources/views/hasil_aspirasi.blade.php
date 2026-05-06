<!DOCTYPE html>
<html>
<head>
<title>Hasil Aspirasi</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#f97316,#fb923c);
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    padding:20px;
}

.card{
    width:100%;
    max-width:480px;
    background:white;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

h2{
    text-align:center;
    color:#f97316;
    margin-bottom:5px;
}

/* STATUS SUCCESS */
.status{
    text-align:center;
    color:#16a34a;
    font-weight:bold;
    margin-bottom:20px;
    font-size:14px;
}

.box{
    background:#fff7ed;
    padding:12px;
    margin:10px 0;
    border-left:5px solid #f97316;
    border-radius:8px;
    transition:0.2s;
}

.box:hover{
    transform:scale(1.02);
}

.label{
    font-weight:bold;
    color:#f97316;
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    border:none;
    border-radius:8px;
    background:linear-gradient(to right,#f97316,#fb923c);
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    opacity:0.9;
    transform:translateY(-2px);
}
</style>

</head>

<body>

<div class="card">

<h2>Hasil Aspirasi</h2>

<!-- STATUS BERHASIL -->
<div class="status">
    Aspirasi Berhasil Dikirim
</div>

<div class="box">
    <span class="label">Nama:</span> {{ $data['nama'] }}
</div>

<div class="box">
    <span class="label">Kategori:</span> {{ $data['kategori'] }}
</div>

<div class="box">
    <span class="label">Aspirasi:</span><br>

    @foreach($data['isi'] as $isi)
        - {{ $isi }} <br>
    @endforeach

</div>

<a href="/">
    <button>Kembali</button>
</a>

</div>

</body>
</html>