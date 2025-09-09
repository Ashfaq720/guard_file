@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h2>Welcome, {{ auth()->user()->name }} (Reader)</h2>

        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            class="btn btn-danger">
            Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>

        <hr>

        <h3>Posts List</h3>
        <ul>
            @foreach ($posts ?? [] as $post)
                <li>{{ is_object($post) && isset($post->title) ? $post->title : 'Post Title' }}</li>
            @endforeach
        </ul>
    </div>
@endsection
