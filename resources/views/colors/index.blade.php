@extends('layouts.app')

@section('content')     
    <div class="page-container">
        <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold mb-0">Colors</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-bottom border-light">
                        <h4 class="header-title">Manage Colors</h4>
                        <div>
                            <a href="{{ route('colors.create') }}" class="btn btn-success bg-gradient">
                                <i class="ti ti-plus me-1"></i> Add Color
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-nowrap mb-0 align-middle">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th class="ps-3" style="width: 60px;">No</th>
                                    <th>Color Name</th>
                                    <th>Color Preview</th>
                                    <th>Status</th>
                                    <th class="text-center" style="width: 125px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($colors as $row)
                                    <tr>
                                        <td class="ps-3">{{ $loop->iteration }}</td>
                                        <td class="fw-medium">{{ $row->name }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="rounded-circle d-inline-block border" style="width: 20px; height: 20px; background-color: {{ $row->color_code ?? '#ffffff' }};"></span>
                                                <code>{{ $row->color_code ?? 'N/A' }}</code>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($row->active)
                                                <span class="badge bg-success-subtle text-success fs-12">Active</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger fs-12">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="pe-3">
                                            <div class="hstack gap-1 justify-content-center">
                                                <a href="{{ route('colors.edit', $row->id) }}" class="btn btn-soft-primary btn-icon btn-sm rounded-circle" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="ti ti-edit fs-16"></i>
                                                </a>
                                                <form action="{{ route('colors.destroy', $row->id) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុប Color នេះមែនទេ?');" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-soft-danger btn-icon btn-sm rounded-circle" data-bs-toggle="tooltip" title="Delete">
                                                        <i class="ti ti-trash fs-16"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            មិនទាន់មានទិន្នន័យ Color នៅឡើយទេ!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($colors, 'hasPages') && $colors->hasPages())
                        <div class="card-footer">
                            <div class="d-flex justify-content-end">
                                {{ $colors->links() }}
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection