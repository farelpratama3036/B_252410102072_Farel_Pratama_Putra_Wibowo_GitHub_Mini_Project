@extends('layouts.app')

@section('content')
<h2>Daftar</h2>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <label>Nama</label>
    <input type="text" name="name" value="{{ old('name') }}" required>

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required>

    <label>Password (minimal 8 karakter)</label>
    <input type="password" name="password" required>

    <label>Ulangi password</label>
    <input type="password" name="password_confirmation" required>

    <label>Daftar sebagai</label>
    <select name="role">
        <option value="client">Klien (memasang proyek)</option>
        <option value="developer">Developer (menawar proyek)</option>
    </select>

    @foreach ($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach

    <button type="submit">Daftar</button>
</form>
@endsection