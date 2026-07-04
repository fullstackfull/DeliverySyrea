<!-- ===== Blogs Section (New Design) ===== -->
<section class="section" id="blogs">
    <div class="container">
        
         <!-- Section Head -->
        <div class="section-head blog-head">
            <div>
                <span class="eyebrow">
                    <span class="lang-ar">{{ __('levels.from_the_blog') }}</span>
                    <span class="lang-en">{{ __('levels.from_the_blog') }}</span>
                </span>
                <h2 class="lang-ar">{{ __('levels.blogs') }}</h2>
                <h2 class="lang-en">{{ __('levels.blogs') }}</h2>
                <p class="lang-ar">{{ __('levels.blogs_description') }}</p>
                <p class="lang-en">{{ __('levels.blogs_description') }}</p>
            </div>
            <a class="btn btn-ghost" href="{{ route('get.blogs') }}">
                <span class="lang-ar">{{ __('levels.view_all_posts') }}</span>
                <span class="lang-en">{{ __('levels.view_all_posts') }}</span>
            </a>
        </div>

        <!-- Blog Grid -->
        <div class="blog-grid">
            @foreach ($blogs as $blog)
                <a class="blog-card" href="{{ route('blog.details', $blog->id) }}">
                    
                    <!-- Cover Image with Category Badge -->
                    <div class="blog-cover" style="background-image: url('{{ $blog->image }}'); background-size: cover; background-position: center;">
                        <span class="cat">
                            <span class="lang-ar">{{ __('levels.article') }}</span>
                            <span class="lang-en">{{ __('levels.article') }}</span>
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="blog-body">
                        <!-- Date -->
                        <time datetime="{{ $blog->created_at->format('Y-m-d') }}">
                            {{ $blog->created_at->format('M d, Y') }}
                        </time>
                        
                        <!-- Title -->
                        <h3>{{ $blog->title }}</h3>

                        <!-- Meta Info (Author & Views - Preserved from original) -->
                        <div class="blog-meta" style="display: flex; gap: 16px; font-size: 0.8rem; color: var(--muted); margin-top: 12px;">
                            <span><i class="fa fa-user" style="margin-inline-end: 4px;"></i> {{ $blog->user->name }}</span>
                            <span><i class="fa fa-eye" style="margin-inline-end: 4px;"></i> {{ $blog->views }}</span>
                        </div>

                        <!-- Read More Link -->
                        <span class="read">
                            <span class="lang-ar">{{ __('levels.read_more') }} →</span>
                            <span class="lang-en">{{ __('levels.read_more') }} →</span>
                        </span>
                    </div>

                </a>
            @endforeach
        </div>

    </div>
</section>

<!-- ===== Blogs CSS (Matching HTML Reference) ===== -->
<style>
    .blog-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        flex-wrap: wrap;
        max-width: none;
        margin-bottom: 46px;
    }

    .blog-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .blog-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: var(--radius);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform .2s, box-shadow .2s;
        text-decoration: none;
        color: inherit;
    }

    .blog-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 40px -22px rgba(25, 21, 18, .25);
    }

    .blog-cover {
        height: 165px;
        display: flex;
        align-items: flex-end;
        padding: 18px;
        position: relative;
        overflow: hidden;
    }

    /* Dark gradient overlay to make the badge pop */
    .blog-cover::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(25, 21, 18, 0.7) 0%, rgba(42, 36, 31, 0.4) 100%);
        z-index: 0;
    }

    .blog-cover .cat {
        background: var(--orange);
        color: #fff;
        font-size: .7rem;
        font-weight: 600;
        font-family: 'Alexandria', sans-serif;
        padding: 5px 13px;
        border-radius: 999px;
        position: relative;
        z-index: 1;
    }

    .blog-body {
        padding: 22px 22px 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .blog-body time {
        font-size: .76rem;
        color: var(--muted);
        margin-bottom: 8px;
        display: block;
    }

    .blog-body h3 {
        font-size: .99rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: var(--ink);
        line-height: 1.4;
    }

    .blog-body .read {
        margin-top: auto; /* Pushes the link to the bottom */
        padding-top: 16px;
        font-family: 'Alexandria', sans-serif;
        font-weight: 600;
        font-size: .84rem;
        color: var(--orange-deep);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: gap .2s, color .2s;
    }

    .blog-card:hover .read {
        gap: 10px;
        color: var(--orange);
    }

    /* ===== Responsive ===== */
    @media (max-width: 960px) {
        .blog-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .blog-head {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .blog-grid {
            grid-template-columns: 1fr;
        }
    }
</style>