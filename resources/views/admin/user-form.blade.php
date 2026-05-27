@extends('layouts.app')

@section('content')
<section class="page-header">
    <small>Admin / User</small>
    <h1 class="page-title">Edit Data User</h1>
    <p class="subtitle">Perbarui informasi akun user yang terdaftar di sistem.</p>
</section>

<section class="form-card" style="max-width:640px; margin-top:2rem;">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <label for="name">Nama Lengkap</label>
        <input id="name" class="input" type="text" name="name" value="{{ old('name', $user->name) }}" required>

        <label for="email" style="margin-top:1rem;">Email</label>
        <input id="email" class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required>

        <label for="phone" style="margin-top:1rem;">Telepon</label>
        <input id="phone" class="input" type="text" name="phone" value="{{ old('phone', $user->phone) }}">

        <label for="password" style="margin-top:1rem;">Password (kosongkan jika tidak ganti)</label>
        <input id="password" class="input" type="password" name="password">

        <label for="password_confirmation" style="margin-top:1rem;">Konfirmasi Password</label>
        <input id="password_confirmation" class="input" type="password" name="password_confirmation">

        <button class="button" type="submit" style="margin-top:1rem;">Perbarui User</button>
    </form>
</section>
@endsection
