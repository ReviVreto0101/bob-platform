@extends('admin.layouts.master')
@section('content')
<h1>Modifiko Tipin e Cadres</h1>

<form action="{{ route('admin.umbrella_types.update', $umbrellaType->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div>
        <label for="name">Emri:</label>
        <input type="text" id="name" name="name" value="{{ $umbrellaType->name }}" required>
    </div>
    <div>
        <label for="image">Imazhi:</label>
        <input type="file" id="image" name="image">
        @if($umbrellaType->image)
            <img src="{{ asset('images/' . $umbrellaType->image) }}" alt="{{ $umbrellaType->name }}" width="100">
        @endif
    </div>
    <button class="btn btn-primary" type="submit">Modifiko</button>
</form>
@endsection
