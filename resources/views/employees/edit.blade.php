@extends('layouts.promanage')

@section('title', 'Edit '.$employee->name)
@section('heading', 'Employees')
@section('subtitle', 'Update employee record')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="pm-card">
                <div class="pm-card-header">
                    <i class="fa-solid fa-user-pen me-2 text-primary"></i>Edit: {{ $employee->name }}
                </div>
                <div class="pm-card-body">
                    <form method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @include('employees._form')

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Save Changes
                            </button>
                            <a href="{{ route('employees.index') }}" class="btn btn-light border">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
