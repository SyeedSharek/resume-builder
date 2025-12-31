<link rel="stylesheet" href="{{ asset('css/ai-components.css') }}">
<div class="ai-prompt-section mb-3">
    <div class="d-flex align-items-center mb-2">
        <i class="bi bi-robot text-primary me-2" style="font-size: 1.2em;"></i>
        <h6 class="mb-0 text-primary">AI Assistant</h6>
        <button type="button" class="btn btn-sm btn-outline-primary ms-auto" onclick="toggleAIPrompt('{{ $type }}')">
            <i class="bi bi-chevron-down" id="ai-toggle-{{ $type }}"></i>
        </button>
    </div>
    <div class="ai-prompt-content" id="ai-prompt-{{ $type }}" >
        <div class="mb-3">
            <label class="form-label small">Describe what you want to add and let AI help you:</label>
            <textarea class="form-control" id="ai-prompt-input-{{ $type }}" rows="3" cols="5"
                placeholder="{{ $placeholder ?? 'Describe what you want to add and let AI help you' }}"></textarea>
        </div>
        @if(isset($samples))
        <div class="mb-2">
            <small class="text-muted">Quick examples:</small>
            <div class="d-flex flex-wrap gap-1 mt-1">
                @foreach($samples as $sample)
                <button type="button" class="btn btn-outline-info btn-xs" onclick="fillSample('{{ $type }}', '{{ addslashes($sample) }}')">
                    {{ Str::limit($sample, 30) }}
                </button>
                @endforeach
            </div>
        </div>
        @endif
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary btn-sm" onclick="generateAIContent('{{ $type }}')">
                <i class="bi bi-magic"></i> Generate Content
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearAIContent('{{ $type }}')">
                <i class="bi bi-arrow-clockwise"></i> Clear
            </button>
        </div> 
    </div>
</div>