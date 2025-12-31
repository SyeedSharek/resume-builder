@extends('backend.instructor.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-3xl font-bold mb-6 text-gray-800">Certificate Details</h2>

    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8">
        <table class="min-w-full bg-white border">
            <tbody>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">ID</th>
                    <td class="px-4 py-2 text-gray-700">{{ $certificate->id }}</td>
                </tr>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">Student Name</th>
                    <td class="px-4 py-2 text-gray-700">{{ optional($certificate->user)->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">Course Title</th>
                    <td class="px-4 py-2 text-gray-700">{{ optional($certificate->course)->title ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">Certificate Name</th>
                    <td class="px-4 py-2 text-gray-700">{{ $certificate->name }}</td>
                </tr>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">Issuing Organization</th>
                    <td class="px-4 py-2 text-gray-700">{{ $certificate->issuing_organization }}</td>
                </tr>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">Issue Date</th>
                    <td class="px-4 py-2 text-gray-700">{{ $certificate->issue_date }}</td>
                </tr>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">Expiration Date</th>
                    <td class="px-4 py-2 text-gray-700">{{ $certificate->expiration_date ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">Credential ID</th>
                    <td class="px-4 py-2 text-gray-700">{{ $certificate->credential_id ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">Description</th>
                    <td class="px-4 py-2 text-gray-700">{{ $certificate->description ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">Credential URL</th>
                    <td class="px-4 py-2 text-gray-700">
                        @if($certificate->credential_url)
                            <a href="{{ $certificate->credential_url }}" target="_blank" class="text-blue-600 hover:underline">View Credential</a>
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">Issued At</th>
                    <td class="px-4 py-2 text-gray-700">{{ $certificate->issued_at ? $certificate->issued_at->format('d M, Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700">Expires At</th>
                    <td class="px-4 py-2 text-gray-700">{{ $certificate->expires_at ? $certificate->expires_at->format('d M, Y') : 'N/A' }}</td>
                </tr>
            </tbody>
        </table>

        <div class="mt-4">
            <a href="{{ route('instructor.certificates.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back
            </a>
        </div>
    </div>
</div>
@endsection
