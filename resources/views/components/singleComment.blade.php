@props(["comment"])
<x-card-wrapper>

    <div class="d-flex justify-center ">
        <img src="{{$comment->author->avator}}" class="rounded-circle" width="50" height="50" alt="">
        <div class="ms-3">
            <h6>{{$comment->author->name}}</h6>
            <p class="text-secondary">{{$comment->created_at->diffForHumans()}}</p>
        </div>
    </div>
    <div>
        <p>{{$comment->body}}</p>
    </div>
</x-card-wrapper>