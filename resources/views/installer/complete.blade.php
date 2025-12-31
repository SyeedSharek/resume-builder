<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Complete</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Installation Complete!</h4>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <svg width="64" height="64" fill="currentColor" class="text-success" viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.061L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                            </svg>
                        </div>
                        <h5>Your application has been successfully installed!</h5>
                        <p class="text-muted">The database has been set up, migrations have been run, and your admin account has been created.</p>
                        
                        <div class="alert alert-info">
                            <strong>Important:</strong> For security reasons, please delete the installer files or restrict access to them.
                        </div>

                        <div class="d-grid gap-2">
                            <a href="/login" class="btn btn-primary btn-lg">Go to Login Page</a>
                            <a href="/" class="btn btn-outline-secondary">Visit Homepage</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>