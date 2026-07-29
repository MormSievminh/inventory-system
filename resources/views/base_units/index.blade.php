@extends('layouts.app')

@section('content')     
    <div class="page-container">
        <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold mb-0">Base Units</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-bottom border-light">
                        <h4 class="header-title">Manage Base Units</h4>
                        <div>
                            <a href="{{ route('base_units.create') }}" class="btn btn-success bg-gradient">
                                <i class="ti ti-plus me-1"></i> Add Base Unit
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-nowrap mb-0 align-middle">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th class="ps-3" style="width: 60px;">No</th>
                                    <th>Unit</th> <!-- បន្ថែម Column សម្រាប់ Unit -->
                                    <th>Base Unit</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th class="text-center" style="width: 125px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($baseUnits as $row)
                                    <tr>
                                        <td class="ps-3">{{ $loop->iteration }}</td>
                                        <!-- បង្ហាញឈ្មោះ Unit ដែលបានស្វែងរកតាម Relationship -->
                                        <td class="fw-medium text-primary">{{ $row->unit->name ?? 'N/A' }}</td>
                                        <td class="fw-medium">{{ $row->name }}</td>
                                        <td>{{ $row->description ?? 'N/A' }}</td>
                                        <td>
                                            @if ($row->active)
                                                <span class="badge bg-success-subtle text-success fs-12">Active</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger fs-12">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="pe-3">
                                            <div class="hstack gap-1 justify-content-center">
                                                <!-- កែប្រែទៅជា base_units.edit -->
                                                <a href="{{ route('base_units.edit', $row->id) }}" class="btn btn-soft-primary btn-icon btn-sm rounded-circle" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="ti ti-edit fs-16"></i>
                                                </a>
                                                <!-- កែប្រែទៅជា base_units.destroy -->
                                                <form action="{{ route('base_units.destroy', $row->id) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុប Base Unit នេះមែនទេ?');" class="d-inline">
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
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            មិនទាន់មានទិន្នន័យ Base Unit នៅឡើយទេ!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($baseUnits, 'hasPages') && $baseUnits->hasPages())
                        <div class="card-footer">
                            <div class="d-flex justify-content-end">
                                {{ $baseUnits->links() }}
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection