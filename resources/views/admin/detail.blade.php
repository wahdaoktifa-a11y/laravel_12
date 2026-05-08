<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Anggota</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f1f5f9;
    min-height:100vh;
}

.navbar-custom{
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
    padding:16px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.logo{
    color:white;
    font-size:22px;
    font-weight:bold;
}

.nav-menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-size:14px;
    font-weight:500;
    transition:0.3s;
}

.nav-menu a:hover{
    opacity:0.8;
}

.detail-container{
    width:100%;
    display:flex;
    justify-content:center;
    margin-top:40px;
}

.detail-box{
    width:550px;
}

.detail-card{
    background:white;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 5px 18px rgba(0,0,0,0.08);
}

.detail-header{
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
    color:white;
    text-align:center;
    padding:16px;
    font-size:21px;
    font-weight:600;
}

.detail-body{
    padding:22px;
}

.detail-table{
    width:100%;
    border-collapse:collapse;
    margin-bottom:22px;
}

.detail-table th{
    width:170px;
    background:#f8fafc;
    color:#374151;
    padding:12px;
    text-align:left;
    border:1px solid #e5e7eb;
    font-size:14px;
}

.detail-table td{
    padding:12px;
    border:1px solid #e5e7eb;
    font-size:14px;
    color:#475569;
}

.btn-kembali{
    display:inline-block;
    padding:10px 18px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:7px;
    font-size:14px;
    font-weight:600;
    transition:0.3s;
}

.btn-kembali:hover{
    background:#1d4ed8;
}

@media(max-width:768px){

    .navbar-custom{
        padding:15px 20px;
        flex-direction:column;
        gap:10px;
    }

    .logo{
        font-size:18px;
    }

    .nav-menu a{
        margin:0 8px;
        font-size:13px;
    }

    .detail-box{
        width:90%;
    }

}

</style>

</head>
<body>

<nav class="navbar-custom">

<div class="logo">
Sistem Informasi Anggota HMIT
</div>

<div class="nav-menu">

<a href="/dashboard/admin">
Dashboard
</a>

<a href="/logout/admin">
Logout
</a>

</div>

</nav>

<div class="detail-container">

<div class="detail-box">

<div class="detail-card">

<div class="detail-header">
Detail Anggota
</div>

<div class="detail-body">

<table class="detail-table">

<tr>
<th>Nama</th>
<td>{{ $a['nama'] }}</td>
</tr>

<tr>
<th>NIM</th>
<td>{{ $a['nim'] }}</td>
</tr>

<tr>
<th>Angkatan</th>
<td>{{ $a['angkatan'] }}</td>
</tr>

<tr>
<th>Alamat</th>
<td>{{ $a['alamat'] }}</td>
</tr>

<tr>
<th>WhatsApp</th>
<td>{{ $a['whatsapp'] }}</td>
</tr>

</table>

<a href="/dashboard/admin" class="btn-kembali">
Kembali
</a>

</div>

</div>

</div>

</div>

</body>
</html>