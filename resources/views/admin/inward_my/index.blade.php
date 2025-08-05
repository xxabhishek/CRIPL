@extends('layouts.structure')

@section('content')
    <style>
        .container {
            margin-top: 80px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .btn-create {
            margin-bottom: 20px;
        }
    </style>

    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mt-2 mb-0">Inward List</h5>
            </div>
            <div class="card-body">
                <!-- Success Alert -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Create Button -->
                <a href="{{ route('inward.create') }}" class="btn btn-success btn-create">Create New Inward</a>

                <!-- Inward Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Inward Code</th>
                                <th>Plant</th>
                                <th>Client</th>
                                <th>Manufacturer</th>
                                <th>Inward Date</th>
                                <th>GRN No.</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inwards as $index => $inward)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $inward->inward_code }}</td>
                                    <td>{{ $inward->plant->name ?? 'N/A' }}</td>
                                    <td>{{ $inward->client->client_name ?? 'N/A' }}</td>
                                    <td>{{ $inward->manufacturer->manufacturer_name ?? 'N/A' }}</td>
                                    <td>{{ $inward->inward_date }}</td>
                                    <td>{{ $inward->grn_no }}</td>
                                    <td>
                                        <a href="{{ route('inward.show', $inward->inward_id) }}" class="btn btn-sm btn-info">View</a>
                                        <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No inwards found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery and Bootstrap JS (assumed to be included in layout) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
