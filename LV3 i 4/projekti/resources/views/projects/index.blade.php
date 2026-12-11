@extends('layouts.app')
@section('content')
<h2>Dodaj novi projekt</h2>
<!-- Prikaz pogreški -->
@include('common.errors')
<form action="{{ route('projects.store') }}" method="POST">
    @csrf
    <label for="name"><strong>Naziv:</strong></label>
    <input name="name" value="{{ old('name') }}"/><br>
    <label for="description"><strong>Opis:</strong></label><br>
    <textarea name="description" cols="35" rows="4">{{ old('description') }}</textarea><br>
    <label for="price"><strong>Cijena: $</strong></label>
    <input type="number" name="price" value="{{ old('price') }}"/><br>
    <label for="completed_tasks"><strong>Obavljeni poslovi:</strong></label><br>
    <textarea name="completed_tasks" cols="35" rows="4">{{ old('completed_tasks') }}</textarea><br>
    <label for="start_date"><strong>Datum početka:</strong></label>
    <input type="date" name="start_date" value="{{ old('start_date') }}"/><br>
    <label for="end_date"><strong>Datum završetka:</strong></label>
    <input type="date" name="end_date" value="{{ old('end_date') }}"/><br>
    <input type="submit" value="Dodaj projekt">
</form>
<!-- Trenutni zadaci -->
@if (count($projects) > 0)
<h2>Vaši projekti</h2>
<table>
    <thead>
        <th>Naziv</th>
        <th>Voditelj</th>
        <th>Opis</th>
        <th>Cijena</th>
    </thead>
    <tbody>
        @foreach ($projects as $project)
        <tr>
            <td><a href="{{ route('projects.show', $project) }}">{{ $project->name }}</a></td>
            <td>{{ $project->user->name }}</td>
            <td>{{ $project->description }}</td>
            <td>${{ $project->price }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>Trenutno nema projekata</p>
@endif
@endsection
