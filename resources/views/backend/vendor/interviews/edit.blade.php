@extends('backend.vendor.layouts.app')

@section('title', 'Edit Interview')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Interview</h5>
                    <a href="{{ route('vendor.interviews.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('vendor.interviews.update', $interview->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="scheduled_at" class="form-label">Interview Date & Time</label>
                                    <input type="datetime-local" class="form-control" id="scheduled_at" name="scheduled_at" 
                                           value="{{ $interview->scheduled_at ? $interview->scheduled_at->format('Y-m-d\TH:i') : '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="scheduled" {{ $interview->status == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        <option value="completed" {{ $interview->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ $interview->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="4">{{ $interview->notes }}</textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check me-1"></i>Update Interview
                            </button>
                            <a href="{{ route('vendor.interviews.show', $interview->id) }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection