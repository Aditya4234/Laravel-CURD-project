@extends('layouts.promanage')

@section('title', 'Add Employee')
@section('heading', 'Employees')
@section('subtitle', 'Create a new employee record')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="pm-card">
                <div class="pm-card-header">
                    <i class="fa-solid fa-user-plus me-2 text-primary"></i>New Employee
                </div>
                <div class="pm-card-body">
                    <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data">
                        @include('employees._form')

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Create Employee
                            </button>
                            <a href="{{ route('employees.index') }}" class="btn btn-light border">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
