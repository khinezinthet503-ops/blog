<x-admin-layout>
    <div class="text-center mt-2">
        <h3>Create Blog Form</h3>
    </div>

    <x-card-wrapper>
        <form enctype="multipart/form-data" action="/admin/blogs/create" method="POST">

            @csrf
            <x-form.input name="title" />
            <x-form.input name="slug" />
            <x-form.input name="intro" />
            <x-form.textarea name="body" />
            <x-form.input name="thumbnail" type="file" :required="false" />

            <x-form.form-wrapper>

                <x-form.label name="category" />
                <select name="category_id" class="form-select" id="category_id" aria-label="Default select example">
                    <option selected>Select Categories</option>
                    @foreach ($categories as $category )
                    <option value="{{ $category->id }}">{{$category->title}}</option>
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