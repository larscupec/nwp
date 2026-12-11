@if ($errors->any())
<div style="color: red;">
    <p><strong>Dogodila se nekakva pogreška!</strong></p>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if (session('success'))
<div style="color: green;">
    <p>{{ session('success') }}</p>
</div>
@endif