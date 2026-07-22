@extends('layouts.website')

@section('content')

<section class="page-title bg-2">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block">
                    <h1>The Ultimate Blog Site</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="page-wrapper">
    <div class="container">
        <div class="row">

            {{-- Posts --}}
            <div class="col-lg-8">

                @forelse ($posts as $post)

                    <div class="post">

                        {{-- Post Image --}}
                        <div class="post-media post-thumb">
                            <a href="#">
                                @if ($post->gallery && $post->gallery->name)
                                    <img src="{{ asset('images/posts/' . $post->gallery->name) }}" alt="{{ $post->title }}" style="width: 100%: height:70%">
                                @endif
                            </a>
                        </div>

                        {{-- Post Title --}}
                        <h3 class="post-title">
                            <a href="#">
                                {{ $post->title }}
                            </a>
                        </h3>

                        {{-- Post Meta --}}
                        <div class="post-meta">
                            <ul>

                                <li>
                                    <i class="ion-calendar"></i>
                                    {{ $post->created_at->format('d, M Y') }}
                                </li>

                                <li>
                                    <i class="ion-chatbubble"></i>
                                    3 Comments
                                </li>

                                <li>
                                    @if ($post->category)
                                        <a href="#">
                                            <i class="ion-pricetags"></i>
                                            {{ $post->category->name }}
                                        </a>
                                    @endif
                                </li>

                            </ul>
                        </div>

                        {{-- Post Description --}}
                        <div class="post-content">

                            <p>
                                {{ Str::limit($post->description, 150) }}
                            </p>

                            <a href="{{ route('post.show', $post) }}" class="btn btn-main">
                                Continue Reading
                            </a>

                        </div>

                    </div>

                @empty

                    <div class="text-center text-danger mt-5">
                        <h1 class="mb-3">
                            No posts found.
                        </h1    class="mb-3">
                    </div>

                @endforelse

                @if ($posts->hasPages())
                    <div class="mt-4">
                        {{ $posts->links() }}
                    </div>
                @endif

            </div>


            {{-- Sidebar --}}
            <div class="col-lg-4">

                <div class="pl-0 pl-xl-4">

                    <aside class="sidebar pt-5 pt-lg-0 mt-5 mt-lg-0">

                        {{-- Widget Latest Posts --}}
                        {{-- Widget Latest Posts --}}
						<div class="widget widget-latest-post">

							<h4 class="widget-title">
								Latest Posts
							</h4>

							@foreach ($latestPosts as $latestPost)

								<div class="media">

									<a class="pull-left" href="{{ route('post.show', $latestPost) }}">

										@if ($latestPost->gallery && $latestPost->gallery->name)

											<img class="media-object"
												src="{{ asset('images/posts/' . $latestPost->gallery->name) }}"
												alt="{{ $latestPost->title }}">

										@endif

									</a>

									<div class="media-body">

										<h4 class="media-heading">

											<a href="{{ route('post.show', $latestPost) }}">
												{{ $latestPost->title }}
											</a>

										</h4>

										<p>
											{{ Str::limit($latestPost->description, 80) }}
										</p>

									</div>

								</div>

							@endforeach

						</div>


                        {{-- Widget Category --}}
                        {{-- Widget Category --}}
						<div class="widget widget-category">

							<h4 class="widget-title">
								Categories
							</h4>

							<ul class="widget-category-list">

								@foreach ($categories as $category)

									<li>
										<a href="#">
											{{ $category->name }}
										</a>
									</li>

								@endforeach

							</ul>

						</div>

                    </aside>

                </div>

            </div>

        </div>
    </div>
</div>

@endsection