@extends('layouts.app')
@section('title', "project detail $project->id")
@section('content')
    
<div class="row mt-4 justify-content-center">
    <div class="col-md-8 mt-4">
        @component('components.card', ['attr' => "shadow-sm", 'title' => $project->title])
            @slot('beforeBody')
                <img src="{{ asset("img/$project->image") }}" alt="/image dari project {{$project->title}}"  class="card-img-top" style="height: 200px; object-fit: cover;"/>
            @endslot
            <div class="mb-4">
                <h5>Deskripsi Proejct</h5>
                <p> {{$project->description}} </p>
            </div>
            <div class="row">

               	<div class="col-md-6">
                   	<div class="mb-4">
                        <h5>Teknologi yang digunakan</h5>
                        <ul>
                            @foreach(Str::of($project->technology)->explode(',') as $stack)
                                <li>{{ $stack }}</li>
                            @endforeach
                        </ul>
                    </div>
               	</div>
                
                <div class="col md-6">
                    <div class="mb-4">
                        <h5>Status Project</h5>
                        <p class='bg-{{ $project->enum[$project->status] ?? 'secondary' }}'> {{ Str::headline($project->status) }}</p>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href=" {{ route('project.all') }} " class="btn btn-primary w-100">Kemabali</a>
                </div>
            </div>
            
        @endcomponent
    </div>
</div>

@endsection
