@extends('layouts.admin.app')
@section('title', 'tambah data project')

@section('content')

    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between mb-3 py-3">
                <h2>Tambah Data Projects</h2>
            </div>
        </div>
        @component('components.card', [
            'title' => '',
            'beforeBody' => '',
            'attr' => 'shadow-sm',
        ])

        @include('components.success-message')
        @include('components.error-message', ['is_clossable' => true])
        <!-- Added enctype to support file uploads -->
        <form action="{{ route('admin.project.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label">Nama Project</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label">Deskripsi Project</label>
                    <textarea class="form-control" id="description" name="description" required></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="technology" class="form-label">Teknologi</label>
                    <input type="text" list="technology-list" class="form-control" id="technology" name="technology" required>
                    <datalist id="technology-list">
                        @foreach($technologies as $technology)
                            <option value="{{ $technology }}"></option>
                        @endforeach
                    </datalist>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="active">Active</option>
                        <option value="complete">Complete</option>
                        <option value="in_progress">In Progress</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" class="form-control" id="image" name="image" required>
                </div>
                <div class="col-md-12 mb-3">
                    <button type="submit" class="btn btn-success">Tambah Data</button>
                    <a href="{{ route('admin.project.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>

        @endcomponent
    </div>


@endsection
