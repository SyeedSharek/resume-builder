<form action="{{ route('customer.experience.store') }}" method="POST">
    @csrf

    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="job_title">Job Title</label>
            <input name="job_title" id="job_title" class="form-control" value="{{ old('job_title') }}" required>
        </div>

        <div class="form-group col-md-6">
            <label for="company">Company</label>
            <input name="company" id="company" class="form-control" value="{{ old('company') }}" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-md-3">
            <label for="start_date">Start Date</label>
            <input name="start_date" id="start_date" type="date" class="form-control" value="{{ old('start_date') }}">
        </div>

        <div class="form-group col-md-3">
            <label for="end_date">End Date</label>
            <input name="end_date" id="end_date" type="date" class="form-control" value="{{ old('end_date') }}">
        </div>

        <div class="form-group col-md-2 form-check" style="margin-top:32px;">
            <input type="checkbox" name="is_current" id="is_current" class="form-check-input" value="1" {{ old('is_current') ? 'checked' : '' }}>
            <label class="form-check-label" for="is_current">Current</label>
        </div>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
    </div>

    <button class="btn btn-primary" type="submit">Add Experience</button>
</form>

<hr>

@if(isset($experiences) && $experiences->count())
    <h5>Your Experiences</h5>
    <ul class="list-group">
        @foreach($experiences as $exp)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $exp->job_title }}</strong> at {{ $exp->company }}
                    <div class="text-muted small">
                        {{ $exp->start_date ? $exp->start_date->format('Y-m') : '' }} -
                        {{ $exp->end_date ? $exp->end_date->format('Y-m') : ($exp->is_current ? 'Present' : '') }}
                    </div>
                </div>
                <div>
                    <a href="{{ route('customer.experience.edit', $exp->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form action="{{ route('customer.experience.destroy', $exp->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Remove this experience?')">Delete</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
@endif