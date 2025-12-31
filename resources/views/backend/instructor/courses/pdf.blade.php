<!DOCTYPE html>
<html>
<head>
    <title>Course Report - {{ auth()->user()->name ?? 'Instructor' }}</title>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #fff;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .header p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .summary {
            display: flex;
            justify-content: space-around;
            margin: 20px 0 30px 0;
            padding: 0 20px;
        }
        
        .summary-item {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            min-width: 120px;
        }
        
        .summary-item h3 {
            font-size: 24px;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .summary-item p {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .content {
            padding: 0 20px;
        }
        
        .table-container {
            margin-top: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        th {
            background: #667eea;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 10px 8px;
            border-bottom: 1px solid #eee;
            font-size: 10px;
            vertical-align: top;
        }
        
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        tr:hover {
            background: #e3f2fd;
        }
        
        .status {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status.published {
            background: #d4edda;
            color: #155724;
        }
        
        .status.draft {
            background: #f8d7da;
            color: #721c24;
        }
        
        .level {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 500;
        }
        
        .level.beginner { background: #d1ecf1; color: #0c5460; }
        .level.intermediate { background: #fff3cd; color: #856404; }
        .level.advanced { background: #f8d7da; color: #721c24; }
        
        .price {
            font-weight: 600;
            color: #28a745;
        }
        
        .discount {
            color: #dc3545;
            font-weight: 600;
        }
        
        .rating {
            color: #ffc107;
            font-weight: 600;
        }
        
        .footer {
            margin-top: 40px;
            padding: 20px;
            text-align: center;
            border-top: 2px solid #eee;
            color: #666;
            font-size: 10px;
        }
        
        .course-title {
            font-weight: 600;
            color: #333;
            max-width: 200px;
            word-wrap: break-word;
        }
        
        @media print {
            .header {
                background: #667eea !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Course Portfolio Report</h1>
        <p>Instructor: {{ auth()->user()->name ?? 'Unknown' }} | Generated: {{ now()->format('F j, Y \a\t g:i A') }}</p>
    </div>
    
    <div class="summary">
        <div class="summary-item">
            <h3>{{ $courses->count() }}</h3>
            <p>Total Courses</p>
        </div>
        <div class="summary-item">
            <h3>{{ $courses->where('is_published', true)->count() }}</h3>
            <p>Published</p>
        </div>
        <div class="summary-item">
            <h3>{{ $courses->sum('enrollments') }}</h3>
            <p>Total Enrollments</p>
        </div>
        <div class="summary-item">
            <h3>${{ number_format($courses->sum('price'), 0) }}</h3>
            <p>Total Value</p>
        </div>
        <div class="summary-item">
            <h3>{{ number_format($courses->avg('rating'), 1) }}</h3>
            <p>Avg Rating</p>
        </div>
    </div>
    
    <div class="content">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px;">#</th>
                        <th style="width: 200px;">Course Title</th>
                        <th style="width: 100px;">Category</th>
                        <th style="width: 70px;">Level</th>
                        <th style="width: 60px;">Duration</th>
                        <th style="width: 60px;">Price</th>
                        <th style="width: 60px;">Discount</th>
                        <th style="width: 60px;">Status</th>
                        <th style="width: 50px;">Views</th>
                        <th style="width: 50px;">Students</th>
                        <th style="width: 50px;">Rating</th>
                        <th style="width: 80px;">Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td class="course-title">{{ $course->title }}</td>
                        <td>{{ $course->category->name ?? 'No Category' }}</td>
                        <td>
                            <span class="level {{ strtolower($course->level) }}">
                                {{ $course->level }}
                            </span>
                        </td>
                        <td>{{ $course->duration ? $course->duration . 'm' : '-' }}</td>
                        <td class="price">
                            @if($course->price == 0)
                                FREE
                            @else
                                ${{ number_format($course->price, 0) }}
                            @endif
                        </td>
                        <td class="discount">
                            @if($course->discount_price)
                                ${{ number_format($course->discount_price, 0) }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <span class="status {{ $course->is_published ? 'published' : 'draft' }}">
                                {{ $course->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td>{{ number_format($course->views) }}</td>
                        <td>{{ number_format($course->enrollments) }}</td>
                        <td class="rating">{{ number_format($course->rating, 1) }}</td>
                        <td>{{ $course->created_at->format('M j, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" style="text-align: center; padding: 40px; color: #666;">
                            No courses found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="footer">
        <p>This report contains {{ $courses->count() }} course(s) | Generated by Resume Builder Platform</p>
        <p>For support, contact: support@resumebuilder.com</p>
    </div>
</body>
</html>