@if (session('notify'))
    @foreach (session('notify') as $notify)
        <div class="alert alert-{{ $notify[0] }}">
            {{ $notify[1] }}
        </div>
    @endforeach
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
