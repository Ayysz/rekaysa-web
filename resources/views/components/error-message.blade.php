@if (session('error') || $errors->any() )
    <div class="alert alert-danger {{ $is_clossable ? 'alert-dismissible fade show' : '' }} role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li class="mb-0">{{ $error }}</li>
            @endforeach
        </ul>
        @if ($is_clossable)
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        @endif
    </div>
@endif
