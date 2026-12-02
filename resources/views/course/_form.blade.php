<label for="name">Name</label>
<input type="text" id="name" name="name" value="{{ old('name', $course?->name) }}">

<label for="description">Description</label>
<textarea id="description" name="description">{{ old('description', $course?->description) }}</textarea>

<label for="duration">Duration (weeks)</label>
<input type="number" id="duration" name="duration" min="1" value="{{ old('duration', $course?->duration) }}">

<label for="fee">Fee</label>
<input type="number" id="fee" name="fee" step="0.01" min="0" value="{{ old('fee', $course?->fee) }}">

<label for="difficulty">Difficulty</label>
<select id="difficulty" name="difficulty">
    @foreach(['Easy', 'Medium', 'Hard'] as $level)
        <option value="{{ $level }}" @selected(old('difficulty', $course?->difficulty) === $level)>{{ $level }}</option>
    @endforeach
</select>

<label>
    {{-- hidden input le checkbox uncheck huda 0 pathaunchha --}}
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course?->is_active ?? true))>
    Active
</label>

<br><br>