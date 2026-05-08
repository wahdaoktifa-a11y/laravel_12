@extends('layouts.app')

@section('content')

<style>

.edit-container{
    width:100%;
    display:flex;
    justify-content:center;
    margin-top:15px;
}

.edit-box{
    width:600px;
}

.edit-card{
    background:white;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 5px 18px rgba(0,0,0,0.08);
}

.edit-header{
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
    color:white;
    text-align:center;
    padding:16px;
    font-size:21px;
    font-weight:600;
}

.edit-body{
    padding:22px;
}

.form-row{
    display:flex;
    gap:15px;
    margin-bottom:16px;
}

.form-group{
    width:100%;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-size:14px;
    font-weight:600;
    color:#374151;
}

.form-control{
    width:100%;
    height:40px;
    border:1px solid #cbd5e1;
    border-radius:7px;
    padding:0 12px;
    font-size:14px;
    outline:none;
}

.form-control:focus{
    border-color:#2563eb;
}

textarea.form-control{
    height:85px;
    padding-top:10px;
    resize:none;
}

.btn-update{
    width:100%;
    height:42px;
    border:none;
    border-radius:7px;
    background:#2563eb;
    color:white;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    margin-top:5px;
}

.btn-update:hover{
    background:#1d4ed8;
}

</style>

<div class="edit-container">

<div class="edit-box">

<div class="edit-card">

<div class="edit-header">
Edit Anggota
</div>

<div class="edit-body">

<form method="POST" action="/anggota/update/{{ $a['id'] }}">

@csrf

<div class="form-row">

<div class="form-group">

<label>
Nama Lengkap
</label>

<input
type="text"
name="nama"
value="{{ $a['nama'] }}"
class="form-control">

</div>

<div class="form-group">

<label>
NIM
</label>

<input
type="text"
name="nim"
value="{{ $a['nim'] }}"
class="form-control">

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
value="{{ $a['angkatan'] }}"
class="form-control">

</div>

<div class="form-group">

<label>
WhatsApp
</label>

<input
type="text"
name="whatsapp"
value="{{ $a['whatsapp'] }}"
class="form-control">

</div>

</div>

<div class="form-group" style="margin-bottom:20px;">

<label>
Alamat
</label>

<textarea
name="alamat"
class="form-control">{{ $a['alamat'] }}</textarea>

</div>

<button type="submit" class="btn-update">
Update Data
</button>

</form>

</div>

</div>

</div>

</div>

@endsection