<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate of Completion</title>
    <style>
        @media print {
            body { margin: 0; padding: 20px; background: white !important; }
            .no-print { display: none; }
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .certificate {
            background: white;
            padding: 60px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            border-bottom: 3px solid #667eea;
            padding-bottom: 30px;
            margin-bottom: 40px;
        }
        .title {
            font-size: 48px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }
        .subtitle {
            font-size: 24px;
            color: #666;
            margin-bottom: 30px;
        }
        .student-name {
            font-size: 36px;
            font-weight: bold;
            color: #333;
            margin: 30px 0;
            text-decoration: underline;
        }
        .course-title {
            font-size: 28px;
            color: #667eea;
            font-weight: bold;
            margin: 20px 0;
        }
        .completion-text {
            font-size: 18px;
            color: #666;
            margin: 20px 0;
            line-height: 1.6;
        }
        .certificate-number {
            font-size: 14px;
            color: #999;
            margin-top: 40px;
        }
        .date {
            font-size: 16px;
            color: #333;
            margin-top: 30px;
        }
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 2px solid #333;
            margin-bottom: 10px;
        }
        .signature-label {
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer;">Print Certificate</button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #666; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">Close</button>
    </div>
    <div class="certificate">
        <div class="header">
            <div class="title">CERTIFICATE</div>
            <div class="subtitle">OF COMPLETION</div>
        </div>

        <div class="completion-text">
            This is to certify that
        </div>

        <div class="student-name">
            {{ $certificate->user->name ?? 'N/A' }}
        </div>

        <div class="completion-text">
            has successfully completed the course
        </div>

        <div class="course-title">
            {{ $certificate->course->title ?? 'N/A' }}
        </div>

        <div class="completion-text">
            and has demonstrated proficiency in the subject matter covered in this course.
        </div>

        <div class="date">
            Date of Completion: {{ $certificate->issued_at ? $certificate->issued_at->format('F d, Y') : 'Pending' }}
        </div>

        <div class="certificate-number">
            Certificate Number: {{ $certificate->certificate_number ?? 'N/A' }}
        </div>

        <table style="width: 100%; margin-top: 50px;">
            <tr>
                <td style="text-align: center; width: 50%;">
                    <div style="border-top: 2px solid #333; width: 200px; margin: 0 auto 10px;"></div>
                    <div style="font-size: 14px; color: #666;">Instructor Signature</div>
                </td>
                <td style="text-align: center; width: 50%;">
                    <div style="border-top: 2px solid #333; width: 200px; margin: 0 auto 10px;"></div>
                    <div style="font-size: 14px; color: #666;">Date</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>