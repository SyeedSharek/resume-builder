<form action="{{ route('customer.educations.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="degree">Degree</label>
        <input name="degree" id="degree" class="form-control" value="{{ old('degree') }}" required>
    </div>

    <div class="form-group">
        <label for="institution">Institution</label>
        <input name="institution" id="institution" class="form-control" value="{{ old('institution') }}" required>
    </div>

    <div class="form-group">
        <label for="field_of_study">Field of Study</label>
        <input name="field_of_study" id="field_of_study" class="form-control" value="{{ old('field_of_study') }}">
    </div>

    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="start_date">Start Date</label>
            <input name="start_date" id="start_date" type="date" class="form-control" value="{{ old('start_date') }}">
        </div>

        <div class="form-group col-md-6">
            <label for="end_date">End Date</label>
            <input name="end_date" id="end_date" type="date" class="form-control" value="{{ old('end_date') }}">
        </div>
    </div>

    <button class="btn btn-primary" type="submit">Add Education</button>
</form>

<hr>

@if(isset($educations) && $educations->count())
    <h5>Your Educations</h5>
    <ul class="list-group">
        @foreach($educations as $edu)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $edu->degree }}</strong> - {{ $edu->institution }}
                    <div class="text-muted small">{{ $edu->start_date ? $edu->start_date->format('Y-m') : '' }} - {{ $edu->end_date ? $edu->end_date->format('Y-m') : '' }}</div>
                </div>
                <div>
                    <a href="{{ route('customer.educations.edit', $edu->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form action="{{ route('customer.educations.destroy', $edu->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Remove this education?')">Delete</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
@endif