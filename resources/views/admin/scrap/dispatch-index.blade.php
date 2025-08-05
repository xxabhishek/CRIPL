@extends('layouts.structure')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Dispatched Coil Scrap - Classic Roof India Pvt Ltd</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
<style>
    .section-title {
        background-color: #f8f9fa;
        padding: 10px;
        margin-top: 20px;
        border-left: 5px solid #0d6efd;
    }
    .table-container {
        margin-top: 20px;
        overflow-x: auto;
    }
    .table {
        table-layout: fixed;
        width: 100%;
        border-collapse: collapse;
    }
    .table th, .table td {
        word-wrap: break-word;
        text-align: center;
        vertical-align: middle;
        border: 1px solid #dee2e6;
        padding: 8px;
    }
    .scrap-weight {
        font-weight: bold;
        color: #dc3545;
    }
    .main-table th:nth-child(1), .main-table td:nth-child(1) { width: 8%; }
    .main-table th:nth-child(2), .main-table td:nth-child(2) { width: 10%; }
    .main-table th:nth-child(3), .main-table td:nth-child(3) { width: 15%; }
    .main-table th:nth-child(4), .main-table td:nth-child(4) { width: 10%; }
    .main-table th:nth-child(5), .main-table td:nth-child(5) { width: 15%; }
    .main-table th:nth-child(6), .main-table td:nth-child(6) { width: 12%; }
    .main-table th:nth-child(7), .main-table td:nth-child(7) { width: 15%; }
    .main-table th:nth-child(8), .main-table td:nth-child(8) { width: 15%; }
    @media (max-width: 768px) {
        .table th, .table td {
            font-size: 0.8rem;
            padding: 5px;
        }
        .scrap-weight {
            font-size: 0.8rem;
        }
    }
    @media print {
        button, .btn {
            display: none !important;
        }
        .section-title {
            background-color: transparent !important;
            border: none !important;
        }
        .table-container {
            overflow-x: visible !important;
        }
    }
</style>

<div class="container mt-4 mb-5">
    <h2 class="text-center mb-4">Dispatched Coil Scrap</h2>

    <div class="card card-outline-info">
        <div class="card-header">
            <h4 class="card-title">Dispatched Coil Scrap Overview</h4>
        </div>
        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($clients->isEmpty())
                <div class="alert alert-info">
                    No dispatched scrap records found.
                </div>
            @else
                <div class="table-container">
                    <table class="table table-bordered table-hover main-table" id="dispatchedScrapTable">
                        <thead class="table-light">
                            <tr>
                                <th>Sr. No.</th>
                                <th>Client ID</th>
                                <th>Client Name</th>
                                <th>Total Coils</th>
                                <th>Scrap Weight (TON)</th>
                               
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clients as $index => $scrap)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $scrap['client_id'] }}</td>
                                    <td>{{ $scrap['client_name'] }}</td>
                                     <td>{{ $scrap['total_coils'] }}</td>
                                    <td class="scrap-weight">{{ number_format($scrap['scrap_weight'], 3) }} TON</td>
                                    
                                    <td>
                                        <a href="{{ route('scrap.dispatched.details', ['clientId' => $scrap['client_id']]) }}"
                                           class="btn btn-primary btn-sm">View Details</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                   
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script>
    $(document).ready(function() {
        $('#dispatchedScrapTable').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'print'],
            responsive: true,
            pageLength: 10,
            order: [[0, 'asc']],
            paging: false,
            info: false,
            searching: true
        });
    });
</script>
@endsection
