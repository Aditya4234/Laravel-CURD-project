@csrf

<div class="row g-3">
    <div class="col-md-8">
        <label for="name" class="form-label">Project name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $project->name ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
        <select class="form-select" id="status" name="status" required>
            @foreach ($statuses as $status)
                <option
                    value="{{ $status->value }}"
                    {{ old('status', $project->status->value ?? $status->value) === $status->value ? 'selected' : '' }}
                >
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Scope, goals, notes…">{{ old('description', $project->description ?? '') }}</textarea>
    </div>

    <div class="col-md-6">
        <label for="start_date" class="form-label">Start date <span class="text-danger">*</span></label>
        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date', isset($project) ? $project->start_date->format('Y-m-d') : '') }}" required>
    </div>

    <div class="col-md-6">
        <label for="deadline" class="form-label">Deadline <span class="text-danger">*</span></label>
        <input type="date" class="form-control" id="deadline" name="deadline" value="{{ old('deadline', isset($project) ? $project->deadline->format('Y-m-d') : '') }}" required>
    </div>

    <div class="col-12">
        <label class="form-label">Assign employees</label>
        @php($selectedEmployees = collect(old('employees', isset($project) ? $project->employees->pluck('id')->all() : [])))
        @if ($employees->isEmpty())
            <div class="form-text">No employees available yet — add employees first.</div>
        @else
            <div class="row g-2">
                @foreach ($employees as $employee)
                    <div class="col-md-6 col-xl-4">
                        <div class="border rounded p-2 d-flex align-items-center gap-2">
                            <input
                                type="checkbox"
                                class="form-check-input mt-0"
                                name="employees[]"
                                value="{{ $employee->id }}"
                                id="employee-{{ $employee->id }}"
                                {{ $selectedEmployees->contains($employee->id) ? 'checked' : '' }}
                            >
                            <label for="employee-{{ $employee->id }}" class="small mb-0 text-truncate">
                                {{ $employee->name }}
                                <span class="text-secondary">· {{ $employee->designation }}</span>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
