<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sistem Informasi Anggota HMIT</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#edf2f7;
    min-height:100vh;
}

.navbar-custom{
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
    padding:18px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.logo{
    color:white;
    font-size:24px;
    font-weight:bold;
}

.nav-menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-size:15px;
    transition:0.3s;
}

.nav-menu a:hover{
    color:#dbeafe;
}

.container{
    width:90%;
    margin:auto;
    padding:40px 0;
}

.card-custom{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.card-header-custom{
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
    color:white;
    text-align:center;
    padding:18px;
    font-size:24px;
    font-weight:bold;
}

.card-body{
    padding:20px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
}

.form-control{
    width:100%;
    height:42px;
    border:1px solid #d1d5db;
    border-radius:8px;
    padding:0 12px;
    outline:none;
    font-size:14px;
}

.form-control:focus{
    border-color:#2563eb;
}

textarea.form-control{
    height:120px;
    padding-top:15px;
}

.btn-custom{
    width:100%;
    height:50px;
    border:none;
    border-radius:12px;
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.btn-custom:hover{
    background:linear-gradient(90deg,#1d4ed8,#1e40af);
}

.table{
    width:100%;
    border-collapse:collapse;
}

.table thead{
    background:#2563eb;
    color:white;
}

.table th,
.table td{
    padding:15px;
    border:1px solid #ddd;
    text-align:center;
}

.table tr:hover{
    background:#f8fafc;
}

.alert{
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

.alert-success{
    background:#dcfce7;
    color:#166534;
}

.alert-danger{
    background:#fee2e2;
    color:#991b1b;
}

.btn-action{
    padding:8px 14px;
    border-radius:8px;
    color:white;
    text-decoration:none;
    font-size:14px;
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
label{
    font-size:14px;
    font-weight:600;
    margin-bottom:6px;
    display:block;
}

.btn-custom{
    height:42px;
    font-size:14px;
    border-radius:8px;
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
        font-size:14px;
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

<a href="/login/admin">
Login Admin
</a>

<a href="/login/mahasiswa">
Login Mahasiswa
</a>

</div>

</nav>

<div class="container">

@yield('content')

</div>

</body>
</html>