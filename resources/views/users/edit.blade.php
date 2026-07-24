@extends('adminlte::page')

@section('title','Edit User')

@section('content_header')
<h1>Edit User</h1>
@stop

@section('content')

<div class="card">

<div class="card-body">

<form
action="{{ route('users.update',$user->id) }}"
method="POST">

@csrf
@method('PUT')

<div class="form-group">

<label>Nama</label>

<input
type="text"
name="name"
class="form-control"
value="{{ $user->name }}"
required>

</div>

<div class="form-group">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="{{ $user->email }}"
required>

</div>

<div class="form-group">

<label>Password Baru</label>

<input
type="password"
name="password"
class="form-control">

<small>Kosongkan jika tidak diubah</small>

</div>

<div class="form-group">

<label>Role</label>

<select
name="role"
class="form-control">

<option
value="Admin"
{{ $user->hasRole('Admin') ? 'selected' : '' }}>

Admin

</option>

<option
value="Guru"
{{ $user->hasRole('Guru') ? 'selected' : '' }}>

Guru

</option>

</select>

</div>

<button class="btn btn-primary">

Update

</button>

<a
href="{{ route('users.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

@stop