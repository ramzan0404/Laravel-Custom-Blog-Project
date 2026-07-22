@extends('layouts.auth')

@section('styles') <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endsection

@section('content')

<div class="main-panel">
    <div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">Edit Post</h3>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('posts.index') }}">Posts</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Edit Post
                </li>
            </ol>
        </nav>
    </div>

    <div class="row">

        <div class="col-md-12 grid-margin stretch-card">

            <div class="card">

                <div class="card-body">

                    <h4 class="card-title">Edit Post</h4>

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('posts.update', $post->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        {{-- Title --}}
                        <div class="form-group">

                            <label for="title">
                                Post Title
                            </label>

                            <input type="text"
                                   name="title"
                                   id="title"
                                   class="form-control"
                                   placeholder="Enter post title"
                                   value="{{ old('title', $post->title) }}">

                        </div>


                        {{-- Description --}}
                        <div class="form-group">

                            <label for="description">
                                Description
                            </label>

                            <textarea name="description"
                                      id="description"
                                      rows="8"
                                      class="form-control"
                                      placeholder="Enter post description">{{ old('description', $post->description) }}</textarea>

                        </div>


                        {{-- Category --}}
                        <div class="form-group">

                            <label for="category_id">
                                Category
                            </label>

                            <select name="category_id"
                                    id="category_id"
                                    class="form-control">

                                <option value="">
                                    Select Category
                                </option>

                                @foreach ($categories as $category)

                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>

                                        {{ $category->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- Status --}}
                        <div class="form-group">

                            <label for="is_published">
                                Status
                            </label>

                            <select name="is_published"
                                    id="is_published"
                                    class="form-control">

                                <option value="1"
                                    {{ old('is_published', $post->is_published) == 1 ? 'selected' : '' }}>

                                    Published

                                </option>

                                <option value="0"
                                    {{ old('is_published', $post->is_published) == 0 ? 'selected' : '' }}>

                                    Draft

                                </option>

                            </select>

                        </div>


                        {{-- Current Image --}}
                        <div class="form-group">

                            <label>
                                Current Image
                            </label>

                            <br>

                            @if ($post->gallery && ($post->gallery->name || $post->gallery->image))

                                <img src="{{ asset('images/posts/' . ($post->gallery->name ?? $post->gallery->image)) }}"
                                     alt="Post Image"
                                     style="width: 150px; height: 100px; object-fit: cover; border-radius: 5px;">

                            @else

                                <p class="text-danger">
                                    No image available
                                </p>

                            @endif

                        </div>


                        {{-- New Image --}}
                        <div class="form-group">

                            <label for="image">
                                Change Image
                            </label>

                            <input type="file"
                                   name="image"
                                   id="image"
                                   class="form-control">

                            <small class="text-muted">
                                Leave empty if you do not want to change the current image.
                            </small>

                        </div>


                        {{-- Buttons --}}
                        <button type="submit"
                                class="btn btn-primary mr-2">

                            Update Post

                        </button>

                        <a href="{{ route('posts.index') }}"
                           class="btn btn-light">

                            Cancel

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@section('script')

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

@endsection
