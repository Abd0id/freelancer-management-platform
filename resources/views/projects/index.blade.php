@extends('layout')

@section('content')
    <h2>Projects</h2>

    <a href="/projects/create">Create Project</a>

    <table border="1">
        <tr>
            <th>Name</th>
            <th>Status</th>
            <th>Manager</th>
            <th>Actions</th>
        </tr>

        @foreach($projects as $project)
        <tr>
            <td>{{ $project->name }}</td>
            <td>{{ $project->status }}</td>
            <td>{{ $project->manager->name ?? 'N/A' }}</td>
            <td>
                <form action="/projects/{{ $project->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection