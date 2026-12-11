@extends('layouts.app')
@section('content')
<p>
    <a href="{{ route('projects.index') }}">Natrag</a>
</p>
<h2>{{ $project->name }}</h2>
<h3>Detalji</h3>
    @include('common.errors')
    <form action="{{ route('projects.update', $project) }}" method="post">
        @csrf
        @if($project->user_id === auth()->id())
        <label for="name"><strong>Naziv:</strong></label>
        <input name="name" value="{{ $project->name }}"/><br>
        <label for="description"><strong>Opis:</strong></label><br>
        <textarea name="description" cols="35" rows="4">{{ $project->description }}</textarea><br>
        <label for="price"><strong>Cijena: $</strong></label>
        <input type="number" name="price" value="{{ $project->price }}"/><br>
        <label for="completed_tasks"><strong>Obavljeni poslovi:</strong></label><br>
        <textarea name="completed_tasks" cols="35" rows="4">{{ $project->completed_tasks }}</textarea><br>
        <label for="start_date"><strong>Datum početka:</strong></label>
        <input type="date" name="start_date" value="{{ $project->start_date?->format('Y-m-d') }}"/><br>
        <label for="end_date"><strong>Datum završetka:</strong></label>
        <input type="date" name="end_date" value="{{ $project->end_date?->format('Y-m-d') }}"/><br>
        @else
        <label for="completed_tasks"><strong>Obavljeni poslovi:</strong></label><br>
        <textarea name="completed_tasks" cols="35" rows="4">{{ $project->completed_tasks }}</textarea><br>
        @endif
        <input type="submit" value="Spremi izmjene">
    </form>
<h3>Članovi projekta</h3>
<table>
    <thead>
        <th>Ime i prezime</th>
        <th>E-mail</th>
        <th>Akcija</th>
    </thead>
    <tbody>
        @foreach($project->members as $member)
        <tr>
            <td>{{ $member->name }}</td>
            <td>{{ $member->email }}</td>
            <td>
                @if($project->user_id === auth()->id() && $member->id !== $project->user_id)
                <form method="POST" action="{{ route('projects.members.remove', [$project, $member]) }}">
                    @csrf
                    @method('DELETE')
                    <input type="submit" value="Ukloni">
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<p>
    @if($project->user_id === auth()->id())
    <form method="POST" action="{{ route('projects.members.add', $project) }}">
        @csrf
        <label for="user_id">Odaberi korisnika</label>
        <select name="user_id" id="user_id" class="form-control">
            @foreach(\App\Models\User::whereNotIn('id', $project->members->pluck('id'))->get() as $user)
            <option value="{{ $user->id }}">
                {{ $user->name }} ({{ $user->email }})
            </option>
            @endforeach
        </select>
        <button type="submit">
            Dodaj člana
        </button>
    </form>
    @endif
</p>
@if($project->user_id === auth()->id())
<form action="{{ route('projects.destroy', $project) }}" method="POST">
    @csrf @method('DELETE')
    <button type="submit">Izbriši projekt</button>
</form>
@endif
@endsection