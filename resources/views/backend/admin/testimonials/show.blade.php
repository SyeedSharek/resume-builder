@extends('backend.admin.layouts.app')

@section('content')
    <div class="container">
        <h1>Testimonial Details</h1>

        <div class="card">
            <div class="card-header">
                Testimonial ID: {{ $testimonial->id }}
            </div>
            <div class="card-body">
                <h5 class="card-title">Author: {{ $testimonial->author }}</h5>
                <p class="card-text">Content: {{ $testimonial->content }}</p>
                <p class="card-text">Rating: {{ $testimonial->rating }}</p>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-primary">Back to List</a>
                <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
@endsection