@extends('layouts.app')
@section('title', 'halaman index project')
@section('content')
    
<div class="row mt-4 text-center">
    @forelse($projects as $k => $v)
        <div class="col-md-4">
            @component('components.card', ['attr' => "h-100", 'beforeBody' => ''])
                @slot('title')
                    <img src="{{ asset("img/$v->image") }}" alt="/image dari project {{$v->title}}"  class="card-img-top" style="height: 200px; object-fit: cover;"/>
                @endslot
                <h5 class="card-title"> {{$v->title}} </h5>
                <p class="card-muted"> {{$v->teknologi}} </p>
                <p class="card-muted"> {{Str::limit($v->description, 14)}} </p>
                <a href="{{ route('project.show', $v->id) }}" class="btn btn-warning"> Lihat detail </a>
            @endcomponent
        </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">Belum ada data projects</div>
    </div>
    @endforelse
    <div class="d-flex justify-content-center mt-4">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
    
</div>

@endsection
