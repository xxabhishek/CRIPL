@extends('layouts.structure')

@section('content')
    <div class="container py-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-dark">User List</h4>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" id="datatable">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Sr.No</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Role</th>
                                <th scope="col">Status</th>
                                <th scope="col">Updated Status</th>
                                <th scope="col" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $index => $user)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->roles->pluck('name')->join(', ') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $user->status === 'Active' ? 'success' : 'secondary' }}">
                                            {{ $user->status }}
                                        </span>
                                    </td>
                                    <td>
                                        {{-- Assuming you have a field updated_status or updated_at --}}
                                        @if (isset($user->updated_status))
                                            <span class="badge bg-info">{{ $user->updated_status }}</span>
                                        @elseif(isset($user->updated_at))
                                            <small>{{ $user->updated_at->format('d M Y, H:i') }}</small>
                                        @else
                                            <small class="text-muted">N/A</small>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-link text-dark p-0" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-list fs-5"></i> 
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('users.permissions', $user->id) }}">Permissions</a>
                                                </li>
                                                @can('show-users')
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="{{ route('users.show', $user->id) }}">Show</a>
                                                    </li>
                                                @endcan
                                                @can('edit-users')
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="{{ route('users.edit', $user->id) }}">Edit Status</a>
                                                    </li>
                                                @endcan
                                                @can('delete-users')
                                                    <li>
                                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                                            onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="dropdown-item text-danger">Delete</button>
                                                        </form>
                                                    </li>
                                                @endcan
                                            </ul>
                                        </div>
                                    </td>


                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- DataTable Script --}}
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                dom: 'Bfrtip',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                responsive: true,
                autoWidth: false,
            });
        });
    </script>
@endsection
