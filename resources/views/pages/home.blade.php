@extends('layouts.app')
@section('title', 'halaman home bre')
@section('content')
    <div class="mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h1 class="display-4 mb-4">Halo, saya mer</h1>
                <img src="{{ asset('img/cat-spoon.jpg') }}" alt="gambar kucing nyeleneh" class="rounded-circle mb-4" width="220" height="250">
                <p>Saya seorang developer dan mahasiswa universitas pamulang</p>
                <hr class="my-4">
                <p>Selamat datang di halaman profile saya</p>
            </div>
        </div>
        <div class="row mt-4 text-center">
            <div class="col-md-4">
                @component('components.card', ['title' => 'pengalaman', 'attr' => '', 'beforeBody' => ''])
                        Saya memiliki pengalaman dalam mengembangkan aplikasi laravel dan vue
                @endcomponent
            </div>
            <div class="col-md-4">
                @component('components.card', ['title' => 'Project', 'attr' => '', 'beforeBody' => ''])
                    10+ Project Selesai dengan baik
                @endcomponent
            </div>
            <div class="col-md-4">
                @component('components.card', ['title' => 'Client', 'attr' => '', 'beforeBody' => ''])
                    10 Client Selesai
                @endcomponent
            </div>
        </div>
    </div>
@endsection
