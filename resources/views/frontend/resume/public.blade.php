<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($resume->first_name ?? '') . ' ' . ($resume->last_name ?? '') . ' - Resume | talent-Hub')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .resume-container { max-width: 800px; margin: 2rem auto; }
        .resume-paper { background: white; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        @media print {
            body { background: white; }
            .no-print { display: none; }
            .resume-container { margin: 0; max-width: none; }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="resume-container">
            <!-- Header Actions -->
            <div class="no-print mb-3 text-center">
                <button onclick="window.print()" class="btn btn-primary me-2">
                    <i class="fas fa-print me-1"></i>Print Resume
                </button>
                <button onclick="downloadPDF()" class="btn btn-success">
                    <i class="fas fa-download me-1"></i>Download PDF
                </button>
            </div>

            <!-- Resume Content -->
            <div class="resume-paper p-4">
                @include('frontend.customer.resume.templates.' . ($resume->template->slug ?? 'modern'), ['resume' => $resume])
            </div>

            <!-- Footer -->
            <div class="no-print text-center mt-3">
                <p class="text-muted small">
                    This resume was created using our Resume Builder. 
                    <a href="{{ route('frontend.index') }}">Create your own resume</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function downloadPDF() {
            window.print();
        }
    </script>
</body>
</html>