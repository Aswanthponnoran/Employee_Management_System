{{-- Shared fields for create and edit. Expects $employee and $departments. --}}
@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $employee->name) }}"
               class="form-control @error('name') is-invalid @enderror" maxlength="100" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}"
               class="form-control @error('email') is-invalid @enderror" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}"
               class="form-control @error('phone') is-invalid @enderror" placeholder="+91 98765 43210" required>
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="date_of_birth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
        <input type="date" id="date_of_birth" name="date_of_birth"
               value="{{ old('date_of_birth', $employee->date_of_birth?->format('Y-m-d')) }}"
               max="{{ now()->subYears(18)->format('Y-m-d') }}"
               class="form-control @error('date_of_birth') is-invalid @enderror" required>
        @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label d-block">Gender <span class="text-danger">*</span></label>
        @foreach (\App\Models\Employee::GENDERS as $value => $label)
            <div class="form-check form-check-inline">
                <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" name="gender"
                       id="gender_{{ $value }}" value="{{ $value }}" @checked(old('gender', $employee->gender) === $value)>
                <label class="form-check-label" for="gender_{{ $value }}">{{ $label }}</label>
            </div>
        @endforeach
        @error('gender') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
        <select id="department_id" name="department_id" class="form-select @error('department_id') is-invalid @enderror" required>
            <option value="">— Select department —</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected((string) old('department_id', $employee->department_id) === (string) $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($departments->isEmpty())
            <div class="form-text text-danger">No departments exist yet. <a href="{{ route('departments.create') }}">Create one first</a>.</div>
        @endif
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
        <textarea id="address" name="address" rows="3" maxlength="500"
                  class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $employee->address) }}</textarea>
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8">
        <label for="photo" class="form-label">Profile Photo</label>
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
               class="form-control @error('photo') is-invalid @enderror">
        <div class="form-text">JPG, PNG or WEBP, up to 2 MB.</div>
        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror

        @if ($employee->photo_url)
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1">
                <label class="form-check-label" for="remove_photo">Remove current photo</label>
            </div>
        @endif
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <img id="photoPreview" src="{{ $employee->photo_url }}" alt="Photo preview"
             class="rounded border {{ $employee->photo_url ? '' : 'd-none' }}" style="width: 96px; height: 96px; object-fit: cover;">
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('photo').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const img = document.getElementById('photoPreview');
        if (file) {
            img.src = URL.createObjectURL(file);
            img.classList.remove('d-none');
        }
    });
</script>
@endpush
