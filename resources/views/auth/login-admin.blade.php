<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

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

.login-container{
    width:100%;
    display:flex;
    justify-content:center;
    align-items:center;
    margin-top:50px;
}

.login-box{
    width:420px;
}

.login-card{
    background:white;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
}

.login-header{
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
    color:white;
    text-align:center;
    padding:18px;
    font-size:22px;
    font-weight:600;
}

.login-body{
    padding:28px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-size:15px;
    font-weight:600;
    color:#374151;
}

.form-control{
    width:100%;
    height:46px;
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

.btn-login{
    width:100%;
    height:46px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:white;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    margin-top:5px;
}

.btn-login:hover{
    background:#1d4ed8;
}

.alert{
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
    font-size:14px;
}

.alert-danger{
    background:#fee2e2;
    color:#991b1b;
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

    .login-box{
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

<a href="/login/admin">
Login Admin
</a>

<a href="/login/mahasiswa">
Login Mahasiswa
</a>

</div>

</nav>

<div class="login-container">

<div class="login-box">

<div class="login-card">

<div class="login-header">
Login Admin
</div>

<div class="login-body">

@if(session('error'))

<div class="alert alert-danger">
{{ session('error') }}
</div>

@endif

<form method="POST" autocomplete="off">

@csrf

<div class="form-group">

<label>
Username
</label>

<input
type="text"
name="username"
class="form-control"
placeholder="Masukkan username"
autocomplete="off">

</div>

<div class="form-group">

<label>
Password
</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Masukkan password"
autocomplete="new-password">

</div>

<button type="submit" class="btn-login">
Login
</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>