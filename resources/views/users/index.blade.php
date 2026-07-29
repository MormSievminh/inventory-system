@extends('layouts.app')

@section('content')     
    <div class="page-container">
        <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold mb-0">Users</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-bottom border-light">
                        <h4 class="header-title">Manage Users</h4>
                        <div>
                            <a href="{{ route('users.create') }}" class="btn btn-success bg-gradient">
                                <i class="ti ti-plus me-1"></i> Add User
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-nowrap mb-0 align-middle">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th class="ps-3" style="width: 60px;">No</th>
                                    <th>Profile</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th class="text-center" style="width: 125px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $row)
                                    <tr>
                                        <td class="ps-3">{{ $loop->iteration }}</td>
                                        <td>
                                            @if ($row->image)
                                                <img src="{{ asset('storage/' . $row->image) }}" alt="user-avatar" class="rounded-circle avatar-sm img-thumbnail" style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="avatar-sm rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                                    {{ strtoupper(substr($row->name, 0, 1)) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="fw-medium">{{ $row->name }}</td>
                                        <td>{{ $row->email }}</td>
                                        <td>{{ $row->phone ?? 'N/A' }}</td>
                                        <td>
                                            @if($row->role)
                                                <span class="badge bg-info-subtle text-info fs-12">{{ $row->role->name }}</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary fs-12">N/A</span>
                                            @endif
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
                                                <a href="{{ route('users.edit', $row->id) }}" class="btn btn-soft-primary btn-icon btn-sm rounded-circle" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="ti ti-edit fs-16"></i>
                                                </a>
                                                <form action="{{ route('users.destroy', $row->id) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុប User នេះមែនទេ?');" class="d-inline">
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
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            មិនទាន់មានទិន្នន័យ User នៅឡើយទេ!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($users, 'hasPages') && $users->hasPages())
                        <div class="card-footer">
                            <div class="d-flex justify-content-end">
                                {{ $users->links() }}
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection