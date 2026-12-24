<div class="mb-4">
    <label for="name" class="block mb-1 text-sm font-medium text-gray-700">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $course?->name) }}" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="description" class="block mb-1 text-sm font-medium text-gray-700">Description</label>
    <textarea id="description" name="description" rows="4" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $course?->description) }}</textarea>
    @error('description')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="duration" class="block mb-1 text-sm font-medium text-gray-700">Duration (weeks)</label>
    <input type="number" id="duration" name="duration" min="1" value="{{ old('duration', $course?->duration) }}" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('duration')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="fee" class="block mb-1 text-sm font-medium text-gray-700">Fee</label>
    <input type="number" id="fee" name="fee" step="0.01" min="0" value="{{ old('fee', $course?->fee) }}" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('fee')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="difficulty" class="block mb-1 text-sm font-medium text-gray-700">Difficulty</label>
    <select id="difficulty" name="difficulty" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course?->difficulty) === $level)>{{ $level }}</option>
        @endforeach
    </select>
    @error('difficulty')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
        {{-- hidden input le checkbox uncheck huda 0 pathaunchha --}}
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course?->is_active ?? true)) class="h-4 w-4 rounded border-gray-300 text-blue-600">
        Active
    </label>
    @error('is_active')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
