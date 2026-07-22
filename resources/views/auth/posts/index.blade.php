@extends('layouts.auth')

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
@endsection

@section('content')
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">Posts</h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Posts</a></li>
                  <li class="breadcrumb-item active" aria-current="page">All Posts</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">

                    @if(count($posts) > 0)

                    <h4 class="card-title">Posts</h4>
                    </p>
                    <div class="table-responsive">
                      <table id="posts-table" class="table table-striped">
                        <thead>
                          <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($posts as $post)
                          <tr>
                            <td class="py-1">
                                <img src="{{ asset('images/posts/' . ($post->gallery?->name ?? $post->gallery?->image ?? '')) }}" style="width:70px; height:70px" alt="image"/>
                            </td>
                            <td>{{ $post->title }}</td>
                            <td>{{ Str::limit($post->description, 15) }}</td>
                            <td>{{ $post->category->name }}</td>
                            <td>{{ $post->is_published == 1 ? 'Published' : 'Draft' }}</td>
                            <td>
                                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-info btn-sm"><i class="mdi mdi-eye"></i></a>

                                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-primary btn-sm"><i class="mdi mdi-pencil"></i></a>

                               <form action="{{ route('auth.posts.delete', $post->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this post?')">

                                    <i class="mdi mdi-delete"></i>
                                </button>
                            </form>
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                      @else
                      <h3 class="text-center text-danger">No posts found.</h3>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
@endsection

@section('script')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new DataTable('#posts-table');
        });
    </script>

@endsection