@csrf
<div class="mb-3">
    <label for="name" class="form-label">Department name <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name" value="{{ old('name', $department->name) }}" maxlength="100"
           class="form-control @error('name') is-invalid @enderror" required autofocus>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="3" maxlength="500"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $department->description) }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
