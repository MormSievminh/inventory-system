@extends('layouts.app')

@section('content')
    <!-- Start Content-->
    <div class="page-container">
        <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold mb-0">Edit Role</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-bottom border-light">
                        <h4 class="header-title">Edit Role Details</h4>
                        <div>
                            <a href="{{ route('roles.index') }}" class="btn btn-secondary bg-gradient">
                                <i class="ti ti-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Form Update 指向 roles.update -->
                        <form action="{{ route('roles.update', $role->id) }}" method="post">
                            @csrf
                            @method('PUT') <!-- ត្រូវតែមាន PUT method សម្រាប់ Update -->

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" cols="30" rows="2">{{ old('description', $role->description) }}</textarea>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <input type="hidden" name="active" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="active" id="active" value="1" {{ old('active', $role->active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active">
                                            Active
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <button class="btn btn-primary" type="submit">Update Role</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div> <!-- container -->
@endsection