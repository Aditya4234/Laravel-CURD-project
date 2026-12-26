@csrf

<div class="row g-3">
    <div class="col-md-8">
        <label for="project_id" class="form-label">Project <span class="text-danger">*</span></label>
        <select class="form-select" id="project_id" name="project_id" required>
            <option value="">Select project…</option>
            @foreach ($projects as $project)
                <option
                    value="{{ $project->id }}"
                    {{ (int) old('project_id', $selectedProject ?? 0) === $project->id ? 'selected' : '' }}
                >
                    {{ $project->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label for="employee_id" class="form-label">Assign to</label>
        <select class="form-select" id="employee_id" name="employee_id">
            <option value="">Unassigned</option>
            @foreach ($employees as $employee)
                <option
                    value="{{ $employee->id }}"
                    {{ (int) old('employee_id', $task->employee_id ?? 0) === $employee->id ? 'selected' : '' }}
                >
                    {{ $employee->name }} — {{ $employee->designation }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12">
        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $task->title ?? '') }}" required placeholder="What needs to be done?">
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Details, acceptance criteria, notes…">{{ old('description', $task->description ?? '') }}</textarea>
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
        <select class="form-select" id="status" name="status" required>
            @foreach ($statuses as $status)
                <option
                    value="{{ $status->value }}"
                    {{ old('status', $task->status->value ?? $status->value) === $status->value ? 'selected' : '' }}
                >
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
        <select class="form-select" id="priority" name="priority" required>
            @foreach ($priorities as $priority)
                <option
                    value="{{ $priority->value }}"
                    {{ old('priority', $task->priority->value ?? $priority->value) === $priority->value ? 'selected' : '' }}
                >
                    {{ $priority->label() }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label for="due_date" class="form-label">Due date</label>
        <input type="date" class="form-control" id="due_date" name="due_date" value="{{ old('due_date', isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">
    </div>
</div>
