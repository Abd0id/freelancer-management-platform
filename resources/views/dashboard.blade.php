@extends('layout')

@section('content')
    <h2>Dashboard</h2>

    {{-- <p>Welcome {{ auth()->user()->name }}</p> --}}

    <ul>
        <li><a href="/projects">Manage Projects</a></li>
        <li><a href="/users">Manage Users</a></li>
        <li><a href="/payments">View Payments</a></li>
    </ul>
@endsection