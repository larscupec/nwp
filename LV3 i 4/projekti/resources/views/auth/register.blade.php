@extends('layouts.app')
@section('content')
<h2>Registrirajte se</h2>
@include('common.errors')
<form action="{{ route('register') }}" method="POST">
    @csrf
    <label for="name">Ime:</label>
    <input type="text" name="name"><br>
    <label for="email">E-mail:</label>
    <input type="email" name="email"><br>
    <label for="password">Lozinka:</label>
    <input type="password" name="password"><br>
    <input type="submit" value="Stvori račun">
</form>
<p>
    <a href="{{ route('login') }}">Imate račun? Prijavite se.</a>
</p>
@endsection