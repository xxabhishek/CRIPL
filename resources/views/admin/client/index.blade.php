@extends('layouts.structure')

@section('content')

    <div class="container my-4">
        <div class="card mb-5">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title">Client List</h4>
                    <a href="{{ route('client.create') }}" class="btn btn-primary">Create New Client</a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Client Code</th>
                                <th>Company Name</th>
                                <th>Plants</th>
                                <th>Contact Person</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($clients as $index => $client)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $client->client_code }}</td>
                                    <td>{{ $client->client_name }}</td>
                                    <td>
                                        @if ($client->plants && $client->plants->isNotEmpty())
                                            <ul>
                                                @foreach ($client->plants as $plant)
                                                    <li>{{ $plant->name }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ $client->contact_person ?? 'N/A' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('client.show', $client->client_id) }}"
                                            class="btn btn-sm btn-info me-2 text-white" title="View Client">
                                            View
                                        </a>
                                        <a href="{{ route('client.edit', $client->client_id) }}"
                                            class="btn btn-sm btn-success me-2" title="Edit Client">
                                            Edit
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger delete-btn"
                                            data-id="{{ $client->client_id }}" title="Delete Client">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No Clients Found</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Include DataTables CSS and JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            const table = $('#datatable').DataTable({
                responsive: true,
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                order: [
                    [0, 'asc']
                ], // Default sort by ID
                columnDefs: [{
                        orderable: false,
                        targets: 5
                    }, // Disable sorting for Actions column
                    {
                        searchable: false,
                        targets: 5
                    } // Disable search for Actions column
                ]
            });

            // Add column filtering
            $('#datatable tfoot th').each(function(index) {
                const $input = $(this).find('input');
                if ($input.length) {
                    $input.on('keyup change', function() {
                        table.column(index).search(this.value).draw();
                    });
                }
            });

            // Delete confirmation
            $('.delete-btn').on('click', function() {
                let clientId = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route('client.destroy', ':id') }}'.replace(':id',
                                clientId),
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function(response) {
                                Swal.fire('Deleted!', 'The client has been deleted.',
                                        'success')
                                    .then(() => location.reload());
                            },
                            error: function(xhr) {
                                Swal.fire('Error!', 'Something went wrong: ' + xhr
                                    .responseText, 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>

@endsection
