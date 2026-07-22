@extends('layouts.auth')
@section('content')
<div class="main-panel w-100">
    <div class="content-wrapper w-100">
            <div class="page-header">
              <h3 class="page-title"> Posts </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href={{ route('posts.index') }}>Posts</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Create Post</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Create Post</h4>
                    <!-- /resources/views/post/create.blade.php -->

                    <h1>Create Post</h1>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                <!-- Create Post Form -->
                    <form method="POST" action="{{ route('posts.store') }}" class="forms-sample" enctype="multipart/form-data">
                        @csrf
                      <div class="form-group">
                        <label for="exampleInputName1">Title</label>
                        <input type="text" name="title" class="form-control" id="exampleInputName1" placeholder="Name" value="{{ old('title') }}" required>
                      </div>
                      <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="form-control" required>
                        <option disable selected>Chose an Option</option>
                        @if (count($categories)>0)
                        @foreach ($categories as $category)
                        <option @selected(old('category')==$category->id) value="{{$category->id}}">{{$category->name}}</option>
                        @endforeach
                        @endif
                        </select>
                      </div>
                      <div class="form-group">
                        <label>Publish Status</label>
                        <select name="is_publish" class="form-control" required>
                        <option disable selected>Chose an Option</option>
                        <option @selected(old('is_publish')==1) value="1">Published</option>
                        <option @selected(old('is_publish')==0) value="0">Draft</option>
                        </select>
                      </div>
                     
                      <div class="form-group">
                        <label>File upload</label>
                        <input type="file" name="file" class="form-control" required>
                      </div>

                        <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control"  rows="10" required>{{ old('description') }}</textarea>
                      </div>
                      <div class="mt-3">
    <button type="submit" class="btn" style="background-color: #a46efa; color: #fff;">
        Submit
    </button>
</div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
@endsection