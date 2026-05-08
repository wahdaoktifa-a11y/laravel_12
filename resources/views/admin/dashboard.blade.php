<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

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

/* NAVBAR */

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

.container{
    width:90%;
    margin:35px auto;
}

.alert{
    padding:14px;
    border-radius:8px;
    margin-bottom:20px;
    font-size:14px;
}

.alert-success{
    background:#dcfce7;
    color:#166534;
}

.card-custom{
    background:white;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
}

.header-flex{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 22px;
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
}

.title-dashboard{
    color:white;
    font-size:22px;
    font-weight:600;
}

.btn-tambah{
    background:white;
    color:#2563eb;
    text-decoration:none;
    padding:10px 18px;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    transition:0.3s;
}

.btn-tambah:hover{
    background:#eff6ff;
}

.card-body{
    padding:22px;
}

.table-wrapper{
    overflow-x:auto;
}

.table{
    width:100%;
    border-collapse:collapse;
}

.table thead{
    background:#2563eb;
    color:white;
}

.table th{
    padding:14px;
    font-size:14px;
    text-align:center;
}

.table td{
    padding:14px;
    border-bottom:1px solid #e5e7eb;
    text-align:center;
    font-size:14px;
}

.table tr:hover{
    background:#f8fafc;
}

.btn-action{
    display:inline-block;
    padding:8px 12px;
    border-radius:7px;
    color:white;
    text-decoration:none;
    font-size:13px;
    margin:2px;
    transition:0.3s;
}

.btn-detail{
    background:#06b6d4;
}

.btn-edit{
    background:#f59e0b;
}

.btn-delete{
    background:#ef4444;
}

.btn-action:hover{
    opacity:0.85;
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

    .header-flex{
        flex-direction:column;
        gap:12px;
        text-align:center;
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

<!-- CONTAINER -->

<div class="container">

@if(session('success'))

<div class="alert alert-success">
{{ session('success') }}
</div>

@endif

<div class="card-custom">

<div class="header-flex">

<div class="title-dashboard">
Daftar Anggota HMIT
</div>

<a href="/anggota/tambah" class="btn-tambah">
+ Tambah Anggota
</a>

</div>

<div class="card-body">

<div class="table-wrapper">

<table class="table">

<thead>

<tr>

<th>No</th>
<th>Nama</th>
<th>NIM</th>
<th>Angkatan</th>
<th>No WhatsApp</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

@forelse($anggota as $key => $a)

<tr>

<td>{{ $key + 1 }}</td>

<td>{{ $a['nama'] }}</td>

<td>{{ $a['nim'] }}</td>

<td>{{ $a['angkatan'] }}</td>

<td>{{ $a['whatsapp'] }}</td>

<td>

<a
href="/anggota/detail/{{ $a['id'] }}"
class="btn-action btn-detail">
Detail
</a>

<a
href="/anggota/edit/{{ $a['id'] }}"
class="btn-action btn-edit">
Edit
</a>

<a
href="/anggota/hapus/{{ $a['id'] }}"
class="btn-action btn-delete"
onclick="return confirm('Yakin ingin menghapus data ini?')">
Hapus
</a>

</td>

</tr>

@empty

<tr>

<td colspan="6">
Data anggota masih kosong
</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>
</html>