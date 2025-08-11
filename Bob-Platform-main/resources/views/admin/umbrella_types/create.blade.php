@extends('admin.layouts.master')
@section('content')
<h1>Krijo Tipin e Cadres</h1>

<div class="row"></div>
    <form action="{{ route('admin.umbrella_types.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label for="name">Emri:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div>
            <label for="image">Imazhi:</label>
            <input type="file" id="image" name="image" required>
        </div>
        <button class="btn btn-primary" type="submit">Krijo</button>
    </form>
</div>
@endsection
