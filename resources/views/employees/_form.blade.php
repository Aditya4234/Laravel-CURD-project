@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Full name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $employee->name ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $employee->email ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $employee->phone ?? '') }}" placeholder="e.g. 9876543210">
    </div>

    <div class="col-md-6">
        <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
        <select class="form-select" id="department_id" name="department_id" required>
            <option value="">Select department…</option>
            @foreach ($departments as $department)
                <option
                    value="{{ $department->id }}"
                    {{ (int) old('department_id', $employee->department_id ?? 0) === $department->id ? 'selected' : '' }}
                >
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label for="designation" class="form-label">Designation <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="designation" name="designation" value="{{ old('designation', $employee->designation ?? '') }}" placeholder="e.g. Senior Developer" required>
    </div>

    <div class="col-md-3">
        <label for="salary" class="form-label">Salary (₹) <span class="text-danger">*</span></label>
        <input type="number" class="form-control" id="salary" name="salary" value="{{ old('salary', $employee->salary ?? '') }}" min="0" step="0.01" required>
    </div>

    <div class="col-md-3">
        <label for="joining_date" class="form-label">Joining date <span class="text-danger">*</span></label>
        <input type="date" class="form-control" id="joining_date" name="joining_date" value="{{ old('joining_date', isset($employee) ? $employee->joining_date->format('Y-m-d') : '') }}" required>
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <textarea class="form-control" id="address" name="address" rows="2" placeholder="Street, city, state, PIN">{{ old('address', $employee->address ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <label for="image" class="form-label">Profile photo</label>
        <input
            type="file"
            class="form-control"
            id="image"
            name="image"
            accept="image/jpeg,image/png,image/webp"
        >
        <div class="form-text">JPG, PNG or WebP up to 2 MB.</div>

        @if (isset($employee) && $employee->hasImage())
            <div class="d-flex align-items-center gap-3 mt-3">
                <span class="pm-avatar" style="width:56px;height:56px;">
                    <img src="{{ $employee->imageUrl() }}" alt="{{ $employee->name }}">
                </span>
                <label class="d-flex align-items-center gap-2 small text-secondary mb-0">
                    <input type="checkbox" name="remove_image" value="1" class="form-check-input mt-0">
                    Remove current photo
                </label>
            </div>
        @endif
    </div>
</div>
