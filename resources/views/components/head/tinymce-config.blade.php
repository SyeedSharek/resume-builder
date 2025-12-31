<script>
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.querySelector('{{ $selector ?? "textarea.tinymce-editor" }}');
    if (textarea) {
        // Set minimum height
        textarea.style.height = '{{ $height ?? 350 }}px';
        textarea.style.minHeight = '{{ $height ?? 350 }}px';
        
        @if($onKeyup ?? false)
        textarea.addEventListener('keyup', function() {
            {{ $onKeyup }};
        });
        @endif
    }
});
</script>