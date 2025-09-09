@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1>Creator Dashboard</h1>
        <p>Welcome, {{ auth()->user()->name }}</p>

        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            class="btn btn-danger">
            Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
@endsection
