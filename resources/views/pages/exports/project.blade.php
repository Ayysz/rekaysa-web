<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Projects</title>
</head>
<body>
    <h1 align="center">Data Laporan Projects</h1>
    <table border="1" width="100%" cellspacing="0" cellpadding="10px">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Project</th>
                <th>Deskripsi</th>
                <th>Gambar</th>
                <th>Technology</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($projects as $project)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $project->title }} Project id ke[ {{ $project->id }} ]</td>
                    <td>{{ $project->description }}</td>
                    <td>
                        <img src="{{ public_path($project->image) }}" alt="{{ $project->title }}" style="max-width: 150px;"/>
                    </td>
                    <td>
                        <ul>
                            @foreach (Str::of($project->technology)->explode(',') as $stack)
                                <li>{{ Str::of($stack)->title() }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>{{ $project->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada data</td>
                </tr>
            @endforelse

        </tbody>
    </table>
</body>
</html>
