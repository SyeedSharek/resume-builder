{{-- resources/views/backend/instructor/certificates/create.blade.php --}}
@extends('backend.instructor.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-semibold mb-6">Add New Certificate</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('instructor.certificates.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="user_id" class="block text-gray-700 font-medium mb-2">Student</label>
            <select name="user_id" id="user_id" class="w-full border-gray-300 rounded p-2" required>
                <option value="">Select Student</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" {{ old('user_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-medium mb-2">Certificate Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded p-2" required>
        </div>

        <div class="mb-4">
            <label for="issuing_organization" class="block text-gray-700 font-medium mb-2">Issuing Organization</label>
            <input type="text" name="issuing_organization" id="issuing_organization" value="{{ old('issuing_organization') }}" class="w-full border-gray-300 rounded p-2" required>
        </div>

        <div class="mb-4">
            <label for="issue_date" class="block text-gray-700 font-medium mb-2">Issue Date</label>
            <input type="date" name="issue_date" id="issue_date" value="{{ old('issue_date') }}" class="w-full border-gray-300 rounded p-2" required>
        </div>

        <div class="mb-4">
            <label for="expiration_date" class="block text-gray-700 font-medium mb-2">Expiration Date (optional)</label>
            <input type="date" name="expiration_date" id="expiration_date" value="{{ old('expiration_date') }}" class="w-full border-gray-300 rounded p-2">
        </div>

        <div class="mb-4">
            <label for="credential_id" class="block text-gray-700 font-medium mb-2">Credential ID (optional)</label>
            <input type="text" name="credential_id" id="credential_id" value="{{ old('credential_id') }}" class="w-full border-gray-300 rounded p-2">
        </div>

        <div class="mb-4">
            <label for="credential_url" class="block text-gray-700 font-medium mb-2">Credential URL (optional)</label>
            <input type="url" name="credential_url" id="credential_url" value="{{ old('credential_url') }}" class="w-full border-gray-300 rounded p-2">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-medium mb-2">Description (optional)</label>
            <textarea name="description" id="description" class="w-full border-gray-300 rounded p-2" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="mb-4">
            <label for="order" class="block text-gray-700 font-medium mb-2">Order (default 100)</label>
            <input type="number" name="order" id="order" value="{{ old('order', 100) }}" class="w-full border-gray-300 rounded p-2">
        </div>

        <div class="mb-4">
            <label for="issued_at" class="block text-gray-700 font-medium mb-2">Issued At (optional)</label>
            <input type="datetime-local" name="issued_at" id="issued_at" value="{{ old('issued_at') }}" class="w-full border-gray-300 rounded p-2">
        </div>

        <div class="mb-4">
            <label for="expires_at" class="block text-gray-700 font-medium mb-2">Expires At (optional)</label>
            <input type="datetime-local" name="expires_at" id="expires_at" value="{{ old('expires_at') }}" class="w-full border-gray-300 rounded p-2">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save Certificate
        </button>
    </form>
</div>
@endsection
