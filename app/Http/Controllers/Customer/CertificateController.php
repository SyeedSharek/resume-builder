<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $search = $request->get('search');
        $sort = $request->get('sort', 'latest');

        $query = Certificate::with(['course'])
            ->where('user_id', $user->id);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('course', function ($cq) use ($search) {
                        $cq->where('title', 'like', "%{$search}%");
                    });
            });
        }

        $courses = Certificate::with('course')->where('user_id', $user->id)->get();

        switch ($sort) {
            case 'oldest':
                $query->orderBy('issued_at', 'asc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            default:
                $query->orderBy('issued_at', 'desc');
        }

        $certificates = $query->paginate(12);

        $totalCertificates = Certificate::where('user_id', $user->id)->count();
        $recentCertificates = Certificate::where('user_id', $user->id)
            ->where('issued_at', '>=', now()->subDays(30))
            ->count();
        $expiringSoon = Certificate::where('user_id', $user->id)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now()->addDays(30))
            ->count();

        return view('frontend.customer.certificates.index', compact(
            'certificates',
            'totalCertificates',
            'recentCertificates',
            'expiringSoon',
            'courses',
        ));
    }

    public function show($id)
    {
        $user = Auth::user();
        $certificate = Certificate::with(['course'])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('frontend.customer.certificates.show', compact('certificate', 'id'));
    }

    public function search(Request $request)
    {
        $user = Auth::user();
        $query = $request->get('q', '');

        $certificates = Certificate::with(['course'])
            ->where('user_id', $user->id)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhereHas('course', function ($cq) use ($query) {
                        $cq->where('title', 'like', "%{$query}%");
                    });
            })
            ->limit(10)
            ->get()
            ->map(function ($cert) {
                return [
                    'id' => $cert->id,
                    'title' => $cert->title,
                    'course_title' => $cert->course->title ?? 'N/A',
                    'issued_date' => $cert->issued_at->format('M d, Y'),
                    'certificate_number' => $cert->certificate_number
                ];
            });

        return response()->json($certificates);
    }

    public function export(Request $request)
    {
        $user = Auth::user();

        $certificates = Certificate::with(['course'])
            ->where('user_id', $user->id)
            ->orderBy('issued_at', 'desc')
            ->get();

        $data = $certificates->map(function ($cert) {
            return [
                'Certificate Title' => $cert->title,
                'Course Title' => $cert->course->title ?? 'N/A',
                'Certificate Number' => $cert->certificate_number,
                'Issued Date' => $cert->issued_at->format('Y-m-d'),
                'Expires Date' => $cert->expires_at ? $cert->expires_at->format('Y-m-d') : 'Never'
            ];
        });

        return response()->json([
            'data' => $data,
            'filename' => 'certificates_' . date('Y-m-d') . '.json'
        ]);
    }



    public function download($id)
    {
        $user = Auth::user();

        $certificate = Certificate::with('course')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Load a view and generate PDF
        $pdf = Pdf::loadView('frontend.customer.certificates.pdf', compact('certificate'));

        // Auto download PDF with certificate name
        return $pdf->download($certificate->name . '.pdf');
    }
}
