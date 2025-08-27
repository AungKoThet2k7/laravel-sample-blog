@extends('master')
@section('title', $post->title)
@section('content')

    <section class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card my-4">
                    <div class="card-body">
                        <div class=" d-flex justify-content-between align-items-center">
                            <div class="">
                                <h1>Post Detail</h1>
                            </div>
                            <div class="">
                                <a href="{{ route('post.index') }}" class="btn btn-outline-primary btn-lg">Home</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">{{ $post->title }}</h4>
                            <p class="text-muted mb-0">{{ $post->created_at->format('j M Y | n : i A') }}</p>
                        </div>
                        <p class="text-muted">{{ $post->description }}</p>
                    </div>
                </div>
            </div>
    </section>

@endsection
