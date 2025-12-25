@php
    $sidCategories = App\Models\Category::get();
    $recentBlogs = App\Models\Blog::latest()->take(3)->get();
@endphp
<!-- Start Blog Post Siddebar -->
<div class="col-lg-4 sidebar-widgets">
    <div class="widget-wrap">
        <div class="single-sidebar-widget newsletter-widget">
            <h4 class="single-sidebar-widget__title">Newsletter</h4>
            <form action="{{ route('subscriber.store') }}" method="post">
                <div class="form-group mt-30">
                    <div class="col-autos">
                        @csrf
                        <input type="text" class="form-control" name="email" id="inlineFormInputGroup"
                            placeholder="Enter email" value="{{ old('email') }}" onfocus="this.placeholder = ''"
                            onblur="this.placeholder = 'Enter email'">
                        @error('email')
                            <span class="text-dengers">{{ $message }} </span>
                        @enderror
                    </div>
                </div>
                <button type="submit" class="bbtns d-block mt-20 w-100">Subcribe</button>
            </form>
        </div>
        @if (count($sidCategories) > 0)
            <div class="single-sidebar-widget post-category-widget">
                <h4 class="single-sidebar-widget__title">Catgory</h4>
                <ul class="cat-list mt-20">
                    @foreach ($sidCategories as $category)
                        <li>
                            <a href="{{ route('theme.category', ['id' => $category->id]) }}"
                                class="d-flex justify-content-between">
                                <p>{{ $category->name }}</p>
                                <p>({{ count($category->blogs) }})</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
        @endif
    </div>
    <div class="single-sidebar-widget popular-post-widget">
        <h4 class="single-sidebar-widget__title">Recent Blog</h4>
        <div class="popular-post-list">
            @if (count($recentBlogs) > 0)
                @foreach ($recentBlogs as $blog)
                    <div class="single-post-list">
                        <div class="thumb">
                            <img class="card-img rounded-0" src="{{ asset("storage/blogs/$blog->image") }}"
                                alt="">
                            <ul class="thumb-info">
                                <li><a href="#">{{ $blog->user->name }}</a></li>
                                <li><a href="#">{{ $blog->created_at->format('d m Y') }}</a></li>
                            </ul>
                        </div>
                        <div class="details mt-20">
                            <a href="{{ route('blogs.show',['blog'=>$blog]) }}">
                                <h6>{{ $blog->name }}</h6>
                            </a>
                        </div>
                    </div>
                @endforeach

            @endif

            {{-- <div class="single-post-list">
                <div class="thumb">
                    <img class="card-img rounded-0" src="{{ asset('assets') }}/img/blog/thumb/thumb2.png"
                        alt="">
                    <ul class="thumb-info">
                        <li><a href="#">Adam Colinge</a></li>
                        <li><a href="#">Dec 15</a></li>
                    </ul>
                </div>
                <div class="details mt-20">
                    <a href="blog-single.html">
                        <h6>Tennessee outback steakhouse the
                            worker diagnosed</h6>
                    </a>
                </div>
            </div>
            <div class="single-post-list">
                <div class="thumb">
                    <img class="card-img rounded-0" src="{{ asset('assets') }}/img/blog/thumb/thumb3.png"
                        alt="">
                    <ul class="thumb-info">
                        <li><a href="#">Adam Colinge</a></li>
                        <li><a href="#">Dec 15</a></li>
                    </ul>
                </div>
                <div class="details mt-20">
                    <a href="blog-single.html">
                        <h6>Tennessee outback steakhouse the
                            worker diagnosed</h6>
                    </a>
                </div>
            </div> --}}
        </div>
    </div>
</div>
</div>
<!-- End Blog Post Siddebar -->
