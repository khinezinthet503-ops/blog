@props(['blog'])


<div class=" mb-3">

    <form action="/blogs/{{$blog->slug}}/comments" method="POST">
        @csrf
        <textarea required name="body" id="" cols="10" rows="5" class="form-control border border-0"
            placeholder="say something....."></textarea>

        <div class="d-flex justify-content-end ">
            <button type="submit" class="btn btn-primary mt-3">Submit</button>
        </div>
    </form>

    <x-error name="body" />
</div>