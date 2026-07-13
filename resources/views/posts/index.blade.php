@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>All Posts</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">+ New Post</a>
    </div>

    @forelse($posts as $post)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">
                    <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                </h5>
                <p class="text-muted small">
                    By {{ $post->user->name ?? 'Unknown' }} |
                    {{ $post->category->name ?? 'Uncategorized' }} |
                    {{ $post->created_at->diffForHumans() }}
                </p>
                <p>{{ $post->excerpt }}</p>
                <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-primary">Read More</a>
                <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('Delete this post?')">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-muted">No posts yet. <a href="{{ route('posts.create') }}">Create one!</a></p>
    @endforelse

    {{ $posts->links() }}
@endsection