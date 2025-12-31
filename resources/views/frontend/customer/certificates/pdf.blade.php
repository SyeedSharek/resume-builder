<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $certificate->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .certificate { border: 5px solid #333; padding: 50px; text-align: center; }
        h1 { font-size: 36px; }
        p { font-size: 18px; }
    </style>
</head>
<body>
    <div class="certificate">
        <h1>{{ $certificate->name }}</h1>
        <p>Issued By: {{ $certificate->issuing_organization }}</p>
        <p>Course: {{ $certificate->course->name ?? '-' }}</p>
        <p>Issue Date: {{ $certificate->issue_date }}</p>
        <p>Credential ID: {{ $certificate->credential_id }}</p>
        <p>Description: {{ $certificate->description }}</p>
    </div>
</body>
</html>
