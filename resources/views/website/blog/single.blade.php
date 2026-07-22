@extends('layouts.website')
@section('title' , 'Single Blog')
@section('content')

<section class="page-title bg-2">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block">
          <h1>Blog Destils</h1>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="page-wrapper">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="post post-single">
					<h2 class="post-title">{{ $post->title}}</h2>
					<div class="post-meta">
						<ul>
							 <li>
                                    <i class="ion-calendar"></i>
                                    {{ $post->created_at->format('d, M Y') }}
                                </li>
							
								<li>
									<a href="#">
										<i class="ion-pricetags"></i>
										{{ $post->category->name }}
									</a>
                            	 </li>

						</ul>
					</div>
					{{-- Post Image --}}
                        <div class="post-media post-thumb">
                            <a href="#">
                                @if ($post->gallery && $post->gallery->name)
                                    <img src="{{ asset('images/posts/' . $post->gallery->name) }}" alt="{{ $post->title }}">
                                @endif
                            </a>
                        </div>
					<div class="post-content post-excerpt">
						<p>
                            {{($post->description) }}
                        </p>
					</div>

					<div class="post-comments-form">
						<h3 class="post-sub-heading">Send Your Feedback</h3>
						<form method="post" action="#!" id="form" role="form">
							<div class="row">
								<div class="col-md-6 form-group">
									<!-- Name -->
									<input type="text" name="name" id="name" class=" form-control" placeholder="Name *" maxlength="100" required="">
								</div>
								<div class="col-md-6 form-group">
									<!-- Email -->
									<input type="email" name="email" id="email" class=" form-control" placeholder="Email *" maxlength="100"
									 required="">
								</div>
								<div class="form-group col-md-12">
									<!-- Website -->
									<input type="text" name="website" id="website" class=" form-control" placeholder="Website" maxlength="100">
								</div>
								<!-- Comment -->
								<div class="form-group col-md-12">
									<textarea name="text" id="text" class=" form-control" rows="6" placeholder="Comment" maxlength="400"></textarea>
								</div>
								<!-- Send Button -->
								<div class="form-group col-md-12">
									<button type="submit" class="btn btn-main ">
										Send comment
									</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

@endsection