@extends('layouts.app')

@section('content')
    <div class="page-container">
        <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold mb-0">Edit Color</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-bottom border-light">
                        <h4 class="header-title">Edit Color Details</h4>
                        <div>
                            <a href="{{ route('colors.index') }}" class="btn btn-secondary bg-gradient">
                                <i class="ti ti-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('colors.update', $color->id) }}" method="post">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Color Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $color->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Color Code (HEX)</label>
                                    <div class="input-group">
                                        <input type="color" class="form-control form-control-color" id="colorPicker" value="{{ old('color_code', $color->color_code ?? '#000000') }}">
                                        <input type="text" name="color_code" id="colorText" 
                                               class="form-control @error('color_code') is-invalid @enderror" 
                                               value="{{ old('color_code', $color->color_code ?? '#000000') }}">
                                    </div>
                                    @error('color_code')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <input type="hidden" name="active" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="active" id="active" value="1" {{ old('active', $color->active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active">Active</label>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <button class="btn btn-primary" type="submit">Update Color</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('colorPicker').addEventListener('input', function() {
            document.getElementById('colorText').value = this.value;
        });
        document.getElementById('colorText').addEventListener('input', function() {
            document.getElementById('colorPicker').value = this.value;
        });
    </script>
@endsection