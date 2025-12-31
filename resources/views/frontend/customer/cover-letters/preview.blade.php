@if(isset($error))
<div class="p-4 text-center">
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle me-2"></i>
        {{ $error }}
    </div>
    <a href="{{ route('customer.cover-letters.index') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left me-1"></i>Back to Cover Letters
    </a>
</div>
@elseif(isset($coverLetter) && $coverLetter)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $coverLetter->title ?? 'Cover Letter' }} - Preview</title>
    <style>
        body { 
            font-family: {{ $template->font_family ?? "'Times New Roman', serif" }}; 
            line-height: 1.6; 
            color: #333; 
            margin: 0; 
            padding: 20px; 
            background-color: #f8f9fa; 
        }
        .cover-letter-container { 
            max-width: 800px; 
            margin: 0 auto; 
            background: white; 
            padding: 40px; 
            border: 1px solid #eee; 
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            @if($template && $template->styles)
                {!! $template->styles !!}
            @endif
        }
        .cover-letter-header h2 { color: #2c3e50; margin-bottom: 10px; }
        .cover-letter-info { color: #7f8c8d; margin-bottom: 20px; }
        .cover-letter-content { white-space: pre-wrap; margin-bottom: 20px; }
        .cover-letter-footer { border-top: 1px solid #eee; padding-top: 15px; color: #7f8c8d; font-size: 0.9em; }
        .template-info { background: #e3f2fd; padding: 10px; margin-bottom: 20px; border-radius: 4px; font-size: 0.9em; }
        .actions { text-align: center; margin-top: 20px; }
        .btn { padding: 8px 16px; margin: 0 5px; text-decoration: none; border-radius: 4px; display: inline-block; }
        .btn-primary { background: #007bff; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
    </style>
</head>
<body>
    @if($template)
        <div class="template-info">
            <strong>Template:</strong> {{ $template->name }}
            @if($template->description)
                <br><small>{{ $template->description }}</small>
            @endif
        </div>
    @endif

    <div class="cover-letter-container">
        @if($template && $template->content_template)
            {!! str_replace(
                ['{{title}}', '{{company_name}}', '{{position}}', '{{content}}'],
                [$coverLetter->title, $coverLetter->company_name, $coverLetter->position, $coverLetter->content],
                $template->content_template
            ) !!}
        @else
            <div class="cover-letter-header">
                <h2>{{ $coverLetter->title ?: 'Untitled Cover Letter' }}</h2>
                <div class="cover-letter-info">
                    <strong>Company:</strong> {{ $coverLetter->company_name ?: 'N/A' }}<br>
                    <strong>Position:</strong> {{ $coverLetter->position ?: 'N/A' }}<br>
                    <strong>Status:</strong> 
                    <span style="padding: 2px 8px; border-radius: 3px; font-size: 0.8em; 
                        background: {{ $coverLetter->status === 'sent' ? '#d4edda' : ($coverLetter->status === 'draft' ? '#fff3cd' : '#e2e3e5') }};
                        color: {{ $coverLetter->status === 'sent' ? '#155724' : ($coverLetter->status === 'draft' ? '#856404' : '#383d41') }}">
                        {{ ucfirst($coverLetter->status ?? 'draft') }}
                    </span>
                </div>
            </div>
            <div class="cover-letter-content">{!! nl2br(e($coverLetter->content)) !!}</div>
        @endif
        
        <div class="cover-letter-footer">
            <div>Created: {{ $coverLetter->created_at ? $coverLetter->created_at->format('M d, Y') : 'N/A' }}</div>
            <div>Last updated: {{ $coverLetter->updated_at ? $coverLetter->updated_at->format('M d, Y') : 'N/A' }}</div>
        </div>
    </div>

    <div class="actions">
        <a href="{{ route('customer.cover-letters.edit', $coverLetter->id) }}" class="btn btn-primary">Edit Cover Letter</a>
        <a href="{{ route('customer.cover-letters.index') }}" class="btn btn-secondary">Back to List</a>
        <a href="{{ route('customer.cover-letters.download', $coverLetter->id) }}" class="btn btn-secondary">Download PDF</a>
    </div>
</body>
</html>
@else
<div class="p-4 text-center">
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Cover letter not found or you do not have permission to view it.
    </div>
    <a href="{{ route('customer.cover-letters.index') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left me-1"></i>Back to Cover Letters
    </a>
</div>
@endif
