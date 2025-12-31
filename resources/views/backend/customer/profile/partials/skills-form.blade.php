<form action="{{ route('customer.skill.store') }}" method="POST" class="form-inline mb-3">
    @csrf

    <div class="form-group mr-2">
        <label for="name" class="sr-only">Skill</label>
        <input name="name" id="name" class="form-control" placeholder="Skill name" value="{{ old('name') }}" required>
    </div>

    <div class="form-group mr-2">
        <label for="level" class="sr-only">Level</label>
        <select name="level" id="level" class="form-control">
            <option value="">Level (optional)</option>
            <option value="beginner">Beginner</option>
            <option value="intermediate">Intermediate</option>
            <option value="advanced">Advanced</option>
            <option value="expert">Expert</option>
        </select>
    </div>

    <button class="btn btn-primary" type="submit">Add Skill</button>
</form>

<hr>

@if(isset($skills) && $skills->count())
    <h5>Your Skills</h5>
    <ul class="list-group">
        @foreach($skills as $skill)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $skill->name }}</strong>
                    @if($skill->pivot && $skill->pivot->level)
                        <span class="text-muted small"> — {{ $skill->pivot->level }}</span>
                    @endif
                </div>
                <div>
                    <form action="{{ route('customer.skill.destroy', $skill->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Remove this skill?')">Remove</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
@endif