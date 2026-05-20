@extends('layouts.admin.app')
@section('title', 'edit data project')

@section('content')

    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between mb-3 py-3">
                <h2>Edit Data Projects</h2>
                <a href="{{ route('admin.project.index') }}" class="btn btn-primary">Kembali Ke Data Projects</a>
            </div>
        </div>
        @component('components.card', [
            'title' => '',
            'beforeBody' => '',
            'attr' => 'shadow-sm',
        ])

        @include('components.success-message')
        @include('components.error-message', ['is_clossable' => true])
        <form action="{{ route('admin.project.update', $project->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label">Nama Project</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $project->title) }}" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label">Deskripsi Project</label>
                    <textarea class="form-control" id="description" name="description" required>{{ old('description', $project->description) }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="technology" class="form-label">Teknologi</label>
                    <input type="text" list="technology-list" class="form-control" id="technology" name="technology" value="{{ old('technology', $project->technology) }}" required>
                    <datalist id="technology-list">
                        @foreach($technologies as $technology)
                            <option value="{{ $technology }}"></option>
                        @endforeach
                    </datalist>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="active" {{ old('status', $project->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="complete" {{ old('status', $project->status) == 'complete' ? 'selected' : '' }}>Complete</option>
                        <option value="in_progress" {{ old('status', $project->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="image" class="form-label">Image</label>
                    @if($project->image)
                        <div class="mb-2">
                            <img src="{{ $project->imageOrDefault() }}" alt="Current project image" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                    @endif
                    <input type="file" class="form-control" id="image" name="image">
                </div>
                <div class="col-md-12 mb-3">
                    <button type="submit" class="btn btn-success">Update Data</button>
                    <a href="{{ route('admin.project.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>

        @endcomponent
    </div>

@endsection
