<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Anggota HMIT</title>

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
    width:100%;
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

.nav-menu{
    display:flex;
    align-items:center;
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

.form-container{
    width:100%;
    display:flex;
    justify-content:center;
    margin-top:40px;
}

.form-box{
    width:650px;
}

.form-card{
    background:white;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 6px 22px rgba(0,0,0,0.08);
}

.form-header{
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
    color:white;
    text-align:center;
    padding:18px;
    font-size:22px;
    font-weight:600;
}

.form-body{
    padding:28px;
}

.form-row{
    display:flex;
    gap:18px;
    margin-bottom:18px;
}

.form-group{
    width:100%;
}

.form-group label{
    display:block;
    margin-bottom:7px;
    font-size:14px;
    font-weight:600;
    color:#374151;
}

.form-control{
    width:100%;
    height:44px;
    border:1px solid #cbd5e1;
    border-radius:8px;
    padding:0 14px;
    font-size:14px;
    outline:none;
    transition:0.2s;
}

.form-control:focus{
    border-color:#2563eb;
}

textarea.form-control{
    height:95px;
    padding-top:12px;
    resize:none;
}

.btn-save{
    width:100%;
    height:46px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:white;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    margin-top:8px;
}

.btn-save:hover{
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
        text-align:center;
    }

    .nav-menu a{
        margin:0 8px;
        font-size:13px;
    }

    .form-box{
        width:92%;
    }

    .form-row{
        flex-direction:column;
        gap:15px;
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

<div class="form-container">

<div class="form-box">

<div class="form-card">

<div class="form-header">
Tambah Anggota
</div>

<div class="form-body">

<form method="POST">

@csrf

<div class="form-row">

<div class="form-group">

<label>
Nama Lengkap
</label>

<input
type="text"
name="nama"
class="form-control"
placeholder="Masukkan nama">

</div>

<div class="form-group">

<label>
NIM
</label>

<input
type="text"
name="nim"
class="form-control"
placeholder="Masukkan NIM">

</div>

</div>

<div class="form-row">

<div class="form-group">

<label>
Angkatan
</label>

<input
type="text"
name="angkatan"
class="form-control"
placeholder="Masukkan angkatan">

</div>

<div class="form-group">

<label>
WhatsApp
</label>

<input
type="text"
name="whatsapp"
class="form-control"
placeholder="Masukkan nomor WA">

</div>

</div>

<div class="form-group" style="margin-bottom:22px;">

<label>
Alamat
</label>

<textarea
name="alamat"
class="form-control"
placeholder="Masukkan alamat"></textarea>

</div>

<button type="submit" class="btn-save">
Simpan Data
</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>