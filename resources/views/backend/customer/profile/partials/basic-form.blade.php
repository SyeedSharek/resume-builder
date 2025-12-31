<form action="{{ route('customer.profile.update', 1) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="phone">Phone</label>
        <input name="phone" id="phone" class="form-control" value="{{ old('phone', $profile->phone ?? '') }}">
    </div>

    <div class="form-group">
        <label for="bio">Bio</label>
        <textarea name="bio" id="bio" class="form-control">{{ old('bio', $profile->bio ?? '') }}</textarea>
    </div>

    <div class="form-group">
        <label for="linkedin_url">LinkedIn</label>
        <input name="linkedin_url" id="linkedin_url" class="form-control" value="{{ old('linkedin_url', $profile->linkedin_url ?? '') }}">
    </div>

    <div class="form-group">
        <label for="website">Website</label>
        <input name="website" id="website" class="form-control" value="{{ old('website', $profile->website ?? '') }}">
    </div>

    <div class="form-group">
        <label for="photo">Photo</label>
        <input type="file" name="photo" id="photo" class="form-control-file">
    </div>

    <div class="form-group form-check">
        <input type="checkbox" name="is_public" id="is_public" value="1" class="form-check-input" {{ (old('is_public', $profile->is_public ?? false)) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_public">Make profile public</label>
    </div>

    <button class="btn btn-primary" type="submit">Save</button>
</form>