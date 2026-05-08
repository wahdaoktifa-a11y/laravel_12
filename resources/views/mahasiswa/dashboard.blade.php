@extends('layouts.app')

@section('content')

<style>

.dashboard-container{
    width:100%;
    display:flex;
    justify-content:center;
    margin-top:20px;
}

.dashboard-box{
    width:600px;
}

.dashboard-card{
    background:white;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
}

.dashboard-header{
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
    color:white;
    text-align:center;
    padding:18px;
    font-size:22px;
    font-weight:600;
}

.dashboard-body{
    padding:28px;
    text-align:center;
}

.dashboard-title{
    font-size:26px;
    font-weight:700;
    color:#1e293b;
    margin-bottom:8px;
}

.dashboard-subtitle{
    font-size:14px;
    color:#64748b;
    margin-bottom:24px;
}

.detail-table{
    width:100%;
    border-collapse:collapse;
    margin-bottom:22px;
}

.detail-table th{
    width:180px;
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
    text-align:left;
}

.btn-logout{
    display:inline-block;
    padding:10px 20px;
    background:#ef4444;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    transition:0.3s;
}

.btn-logout:hover{
    background:#dc2626;
}

.alert{
    width:600px;
    margin:0 auto 20px;
    padding:12px;
    border-radius:8px;
    font-size:14px;
}

.alert-success{
    background:#dcfce7;
    color:#166534;
}

</style>

@if(session('success'))

<div class="alert alert-success">
{{ session('success') }}
</div>

@endif

<div class="dashboard-container">

<div class="dashboard-box">

<div class="dashboard-card">

<div class="dashboard-header">
Dashboard Mahasiswa
</div>

<div class="dashboard-body">

<h2 class="dashboard-title">
Selamat Datang, {{ $data['nama'] }}
</h2>

<p class="dashboard-subtitle">
Anda berhasil login menggunakan teknik Cookie
</p>

<table class="detail-table">

<tr>
<th>NIM</th>
<td>{{ $data['nim'] }}</td>
</tr>

<tr>
<th>Angkatan</th>
<td>{{ $data['angkatan'] }}</td>
</tr>

<tr>
<th>Alamat</th>
<td>{{ $data['alamat'] }}</td>
</tr>

<tr>
<th>WhatsApp</th>
<td>{{ $data['whatsapp'] }}</td>
</tr>

</table>

<a href="/logout/mahasiswa" class="btn-logout">
Logout
</a>

</div>

</div>

</div>

</div>

@endsection