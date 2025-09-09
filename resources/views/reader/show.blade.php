@extends('layouts.app')
@section('title', $post->title)
@section('content')
    <h1>{{ $post->title }}</h1>
    <p><strong>Category:</strong> {{ $post->category->name ?? '-' }}</p>
    <p>{{ $post->body }}</p>
    <a href="{{ route('reader.posts.index') }}" class="btn btn-secondary">Back to Posts</a>
@endsection
