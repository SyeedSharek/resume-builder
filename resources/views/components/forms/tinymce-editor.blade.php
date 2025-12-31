@props([
    'name' => 'content',
    'id' => 'tinymce-editor',
    'value' => '',
    'placeholder' => 'Enter your content here...',
    'required' => false,
    'rows' => 15
])

<textarea 
    name="{{ $name }}" 
    id="{{ $id }}" 
    class="form-control tinymce-editor" 
    rows="{{ $rows }}"
    placeholder="{{ $placeholder }}"
    {{ $required ? 'required' : '' }}
    {{ $attributes }}
>{{ $value }}</textarea>