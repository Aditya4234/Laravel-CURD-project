@extends('layouts.promanage')

@section('title', 'Edit '.$project->name)
@section('heading', 'Projects')
@section('subtitle', 'Update project details')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="pm-card">
                <div class="pm-card-header">
                    <i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Edit: {{ $project->name }}
                </div>
                <div class="pm-card-body">
                    <form method="POST" action="{{ route('projects.update', $project) }}">
                        @csrf
                        @method('PUT')

                        @include('projects._form')

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Save Changes
                            </button>
                            <a href="{{ route('projects.index') }}" class="btn btn-light border">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
