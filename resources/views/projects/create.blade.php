@extends('layout')

@section('content')
    <h2>Create Project</h2>

    <form method="POST" action="/projects">
        @csrf

        <label>Name:</label><br>
        <input type="text" name="name"><br><br>

        <label>Description:</label><br>
        <textarea name="description"></textarea><br><br>

        <label>Start Date:</label><br>
        <input type="date" name="start_date"><br><br>

        <label>End Date:</label><br>
        <input type="date" name="end_date"><br><br>

        <button type="submit">Create</button>
    </form>
@endsection