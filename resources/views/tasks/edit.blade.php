@extends('layouts.promanage')

@section('title', 'Edit Task')
@section('heading', 'Tasks')
@section('subtitle', 'Update task details')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="pm-card">
                <div class="pm-card-header">
                    <i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Edit: {{ $task->title }}
                </div>
                <div class="pm-card-body">
                    <form method="POST" action="{{ route('tasks.update', $task) }}">
                        @csrf
                        @method('PUT')

                        @include('tasks._form', ['selectedProject' => $task->project_id])

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Save Changes
                            </button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-light border">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
