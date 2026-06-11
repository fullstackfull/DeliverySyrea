<section class="py-5 bg-light">
    <div class="container">

        <h3 class="text-center mb-5 fw-bold">
            <span class="section-title">{{ __('levels.blogs') }}</span>
        </h3>

        <div class="row g-4">

            @foreach ($blogs as $blog)
                <div class="col-lg-4 col-md-6">

                    <div class="card blog-card h-100 border-0 shadow-sm">

                        <a href="{{ route('blog.details',$blog->id) }}">
                            <img src="{{ $blog->image }}"
                                 class="card-img-top blog-img">
                        </a>

                        <div class="card-body">
                            <h5 class="fw-bold">
                                {{ $blog->title }}
                            </h5>
                        </div>

                        <div class="card-footer bg-white border-0 small text-muted d-flex justify-content-between">
                            <span><i class="fa fa-user me-1"></i> {{ $blog->user->name }}</span>
                            <span><i class="fa fa-eye me-1"></i> {{ $blog->views }}</span>
                        </div>

                    </div>

                </div>
            @endforeach

        </div>
    </div>
</section>

<style>
.blog-card {
    border-radius: 14px;
    overflow: hidden;
    transition: 0.3s;
}

.blog-card:hover {
    transform: translateY(-6px);
}

.blog-img {
    height: 220px;
    object-fit: cover;
}
    </style>