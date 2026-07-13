@extends('layouts.app')

@section('content')
    <article>
        <h1>{{ $post->title }}</h1>
        <p class="text-muted">
            By {{ $post->user->name ?? 'Unknown' }} |
            {{ $post->category->name ?? 'Uncategorized' }} |
            {{ $post->created_at->format('M d, Y') }}
        </p>

        @if($post->image)
            <img src="{{ Storage::url($post->image) }}"
                 class="img-fluid mb-3" alt="{{ $post->title }}">
        @endif

        <div class="mb-4">{!! nl2br(e($post->body)) !!}</div>

        <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
    </article>

    <hr>

    {{-- Comments --}}
    <h4>Comments ({{ $post->comments->count() }})</h4>

    @foreach($post->comments as $comment)
        <div class="card mb-2">
            <div class="card-body">
                <strong>{{ $comment->user->name ?? 'Unknown' }}</strong>
                <span class="text-muted small">{{ $comment->created_at->diffForHumans() }}</span>
                <p class="mb-0 mt-1">{{ $comment->body }}</p>
            </div>
        </div>
    @endforeach

    {{-- Add comment form --}}
    <div class="mt-4">
        <h5>Add a Comment</h5>
        <form action="{{ route('comments.store', $post) }}" method="POST">
            @csrf
            <div class="mb-3">
                <textarea name="body" rows="3" class="form-control"
                          placeholder="Write a comment..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Post Comment</button>
        </form>
    </div>
@endsection