@extends('layouts.promanage')

@section('title', 'Add Department')
@section('heading', 'Departments')
@section('subtitle', 'Create a new department')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="pm-card">
                <div class="pm-card-header">
                    <i class="fa-solid fa-building me-2 text-primary"></i>New Department
                </div>
                <div class="pm-card-body">
                    <form method="POST" action="{{ route('departments.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="e.g. Engineering"
                            >
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">Description</label>
                            <textarea
                                class="form-control"
                                id="description"
                                name="description"
                                rows="4"
                                placeholder="What does this department do?"
                            >{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Create Department
                            </button>
                            <a href="{{ route('departments.index') }}" class="btn btn-light border">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
