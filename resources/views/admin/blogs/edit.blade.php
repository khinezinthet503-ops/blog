<x-admin-layout>
    <div class="text-center mt-2">
        <h3>Edit Blog Form</h3>
    </div>

    <x-card-wrapper>
        <form enctype="multipart/form-data" action="/admin/blogs/{{ $blog->id }}/update" method="POST">
            @method('patch')

            @csrf
            <x-form.input name="title" value="{{$blog->title}}" />
            <x-form.input name="slug" value="{{$blog->slug}}" />
            <x-form.input name="intro" value="{{ $blog->intro }}" />
            <x-form.textarea name="body" value="{{$blog->body}}" />
            <x-form.input name="thumbnail" type="file" :required="false" />
            <img src="{{$blog->thumbnail}}" width="200" height="100" alt="">

            <x-form.form-wrapper>

                <x-form.label name="category" />
                <select name="category_id" class="form-select" id="category_id" aria-label="Default select example">
                    @foreach ($categories as $category )
                    <option{{ $category->id===old('category_id',$blog->category->id)?"selected":"" }}
                        value="{{ $category->id }}">
                        {{$category->title}}
                        </option>
                        @endforeach
                </select>
                <x-error name="category_id" />

            </x-form.form-wrapper>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>

        </form>
    </x-card-wrapper>

</x-admin-layout>