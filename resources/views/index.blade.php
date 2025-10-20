@extends('master')
@section('title', 'Sample Blog Home')
@section('content')

    <section class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card my-4">
                    <div class="card-body">
                        <div class=" d-flex justify-content-between align-items-center">
                            <div class="">
                                <h1>Sample Blog</h1>
                                <p class="text-muted">What is on your mind?</p>
                            </div>
                            <div class="">
                                <a href="{{ route('post.create') }}" class="btn btn-outline-primary btn-lg">Create Post</a>
                            </div>
                        </div>
                    </div>
                </div>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @foreach ($posts as $post)
                    <div class="card mb-4">
                        <div class="card-body">
                            <h4>{{ $post->title }}</h4>
                            <p class="text-muted">{{ Str::words($post->description, 50, ' ... ') }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="text-muted mb-0">{{ $post->created_at->format('j M Y | n : i A') }}</p>

                                <div class="d-flex gap-2">
                                    <form action="{{ route('post.destroy', $post->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">Delete</button>
                                    </form>
                                    <a href="{{ route('post.edit', $post->id) }}" class="btn btn-outline-info">Edit</a>
                                    <a href="{{ route('post.show', $post->id) }}" class="btn btn-outline-primary">See
                                        more</a>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="">
                    {{ $posts->links() }}
                </div>
            </div>
    </section>

@endsection
