@extends('layouts.app')
@section('content')
<h2>Prijava</h2>
@include('common.errors')
<form action="{{ route('login') }}" method="POST">
    @csrf
    <label for="email">E-mail:</label>
    <input type="email" name="email" value="{{ old('email') }}"><br>
    <label for="password">Lozinka:</label>
    <input type="password" name="password"><br>
    <input type="submit" value="Prijava">
</form>
<p>
    <a href="{{ route('register') }}">Nemate račun? Stvorite ga.</a>
</p>
@endsection