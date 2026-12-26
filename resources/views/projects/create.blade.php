@extends('layouts.promanage')

@section('title', 'Add Project')
@section('heading', 'Projects')
@section('subtitle', 'Create a new project')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="pm-card">
                <div class="pm-card-header">
                    <i class="fa-solid fa-diagram-project me-2 text-primary"></i>New Project
                </div>
                <div class="pm-card-body">
                    <form method="POST" action="{{ route('projects.store') }}">
                        @include('projects._form')

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Create Project
                            </button>
                            <a href="{{ route('projects.index') }}" class="btn btn-light border">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
