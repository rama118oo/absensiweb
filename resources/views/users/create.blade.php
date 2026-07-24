@extends('adminlte::page')

@section('title','Tambah User')

@section('content_header')
<h1>Tambah User</h1>
@stop

@section('content')

<div class="card">

<div class="card-body">

<form action="{{ route('users.store') }}" method="POST">

@csrf

<div class="form-group">

<label>Nama</label>

<input type="text"
       name="name"
       class="form-control"
       required>

</div>

<div class="form-group">

<label>Email</label>

<input type="email"
       name="email"
       class="form-control"
       required>

</div>

<div class="form-group">

<label>Password</label>

<input type="password"
       name="password"
       class="form-control"
       required>

</div>

<div class="form-group">

<label>Role</label>

<select
    name="role"
    class="form-control">

    <option value="Admin">
        Admin
    </option>

    <option value="Guru">
        Guru
    </option>

</select>

</div>

<button class="btn btn-primary">

Simpan

</button>

<a href="{{ route('users.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

@stop