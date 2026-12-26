@extends('layouts.promanage')

@section('title', 'Add Task')
@section('heading', 'Tasks')
@section('subtitle', 'Create a new task')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="pm-card">
                <div class="pm-card-header">
                    <i class="fa-solid fa-list-check me-2 text-primary"></i>New Task
                </div>
                <div class="pm-card-body">
                    <form method="POST" action="{{ route('tasks.store') }}">
                        @include('tasks._form', ['task' => null, 'selectedProject' => $selectedProject])

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Create Task
                            </button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-light border">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
