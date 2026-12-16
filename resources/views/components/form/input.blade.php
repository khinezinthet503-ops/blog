@props(['name','type'=>"text",'value'=>'','required'=>true])
<x-form.form-wrapper>
    <x-form.label :name="$name" />
    <input name="{{ $name  }}" type="{{ $type }}" value="{{old($name,$value)}}" class="form-control" id=" {{$name}}"
        placeholder="Enter {{ $name  }}" @if($required) required @endif>
    <x-error name="{{ $name  }}" />

</x-form.form-wrapper>