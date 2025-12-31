@extends('frontend.layout.app')

@section('title', 'Certificate Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            @include('frontend.layout.sidebar')
        </div>
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4>Certificate Details</h4>
                </div>
                <div class="card-body">
                    <p>Certificate ID: {{ $id }}</p>
                    <p>Certificate details will be loaded here...</p>
                    <a href="{{ route('customer.certificates.download', $id) }}" class="btn btn-primary">Download Certificate</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection