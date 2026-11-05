@props(['comments'])
<section class="container">
    <div class="col-md-8 mx-auto">

        <h5 class="text-secondary mt-3">Comments({{ $comments->count() }})</h5>
        @foreach ($comments as $comment )
        <x-singleComment :comment="$comment" />

        @endforeach
        <div class="m-3">{{ $comments->links()}}</div>


    </div>

</section>