<x-layout>

    <x-single :blog="$blog" />
    <section class="container">
        <div class="col-md-8 mx-auto">
            <x-card-wrapper>
                @auth
                <x-comment-form :blog="$blog" />
                @else
                <p class="text-center">Please <a href="/login">Login</a> to participate in comment section.</p>
                @endauth
            </x-card-wrapper>



        </div>
    </section>
    @if ($blog->comments()->count())
    <x-comment :comments="$blog->comments()->latest()->paginate(3)" />

    @endif

    <x-blog-you-like :randomBlogs="$randomBlogs" />
</x-layout>