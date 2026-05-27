@extends('layouts.admin.app')
@section('title', 'data projects')

@section('style')
    <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
@endsection

@section('content')


    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between mb-3 py-3">
                <h2>Data Projects</h2>
                <header class="justify-content-end">
                    <a href="{{ route('admin.project.create') }}"class="btn btn-primary">Tambah Project</a>
                    <a href="{{ route('admin.project.exports.pdf') }}"class="btn btn-warning" target="_blank"> <i class="bi bi-download"></i>  Export PDF</a>
                </header>
            </div>
        </div>
        @component('components.card', [
            'title' => '',
            'beforeBody' => '',
            'attr' => 'shadow-sm',
        ])
            @include('components.success-message')
            @include('components.error-message', ['is_clossable' => true])
            <table class="table table-striped table-bordered py-3" id="projectTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Technology</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <img src="{{ $project->imageOrDefault() }}" alt="{{ $project->title }}" class="img-thumbnail"
                                    style="max-width: 150px">
                            </td>
                            <td>{{ $project->title }}</td>
                            <td>
                                <ul>
                                    @foreach (Str::of($project->technology)->explode(',') as $stack)
                                        <li>{{ Str::of($stack)->title() }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>{{ $project->description }}</td>
                            <td>
                                <span class="badge {{ $project->statusBadge() }}">{{ $project->statusText() }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.project.edit', $project->id) }}"
                                    class="btn btn-warning btn-sm ml-2 my-2">Edit</a>
                                <form action="{{ route('admin.project.destroy', $project->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this project?')">Delete</button>

                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endcomponent
    </div>

    @section('script')
        <script src="{{ asset('js/datatables.min.js') }}"></script>
        <script>
            $(document).ready(function() {
                $('#projectTable').DataTable();
            });
        </script>
    @endsection

@endsection
