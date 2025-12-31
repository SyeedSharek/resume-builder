<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'talent-Hub - AI Resume Builder, Job Marketplace & LMS')</title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #6f42c1;
            --success-color: #1cc88a;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --light-bg: #f8f9fc;
        }
        
        body {
            background-color: #8a8a8a;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
         html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Content will be inserted here -->
    @yield('content')

    <!-- Bootstrap & jQuery JS CDN -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Enable Bootstrap tooltips
        $(function () {
            $('[data-bs-toggle="tooltip"]').tooltip()
        })
        
        // Sidebar toggle functionality
        function toggleSidebar() {
            $('#sidebar').toggleClass('collapsed');
            $('#content').toggleClass('full-width');
        }
    </script>
    
    @stack('scripts')
</body>
</html>