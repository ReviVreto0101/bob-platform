@extends('admin.layouts.master')
@section('content')
    <h1>Tipet e cadrave</h1>

    <!-- Button to show form to create a new Umbrella Type -->
    <a href="{{ route('admin.umbrella_types.create') }}" class="btn btn-primary">Krijo nje tip cadre te re</a>

    <!-- Display success message if any -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Display the list of umbrella types -->
    <div class="row">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($umbrellaTypes as $umbrellaType)
                    <tr>
                        <td>{{ $umbrellaType->name }}</td>
                        <td>
                            @if($umbrellaType->image)
                                <img src="{{ asset('storage/' . $umbrellaType->image) }}" alt="{{ $umbrellaType->name }}" style="width: 100px;">
                            @else
                                No Image
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.umbrella_types.edit', $umbrellaType->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('admin.umbrella_types.destroy', $umbrellaType->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
