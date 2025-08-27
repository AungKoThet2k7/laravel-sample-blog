@extends('master')
@section('title', 'Sample Blog Edit')
@section('content')

    <section class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card my-4">
                    <div class="card-body">
                        <div class=" d-flex justify-content-between align-items-center">
                            <div class="">
                                <h1>Edit Post</h1>
                            </div>
                            <div class="">
                                <a href="{{ route('post.index') }}" class="btn btn-outline-primary btn-lg">Home</a>
                            </div>
                        </div>
                        <form action="{{ route('post.update', $post->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label" for="title">Title</label>
                                <input class="form-control form-control-lg" type="text" name="title" value="{{ $post->title }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="description">Description</label>
                                <textarea rows="7" class="form-control form-control-lg" type="text" name="description">{{ $post->description }}</textarea>
                            </div>
                            <div class="text-end">
                                <button class="btn btn-outline-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    </section>

@endsection
