@props(['name','value'=>""])
<x-form.form-wrapper>


    <x-form.label :name="$name" />
    <textarea name="{{ $name }}" class="form-control body" id="{{ $name }}" rows="5"
        placeholder="Enter text">{!!old($name,$value) !!}</textarea>
    <x-error name="{{$name}}" />

</x-form.form-wrapper>