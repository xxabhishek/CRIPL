@extends('layouts.structure')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Dispatched Scrap Details - {{ $clientName }} - Classic Roof India Pvt Ltd</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
    .scrap-table {
        width: 100%;
        border-collapse: collapse;
    }
    .scrap-table th, .scrap-table td {
        border: 1px solid #dee2e6;
        padding: 8px;
        text-align: center;
        vertical-align: middle;
    }
    .scrap-table th {
        background-color: #f8f9fa;
    }
    .error-message {
        color: red;
        font-size: 0.9em;
    }
    .scrap-weight {
        font-weight: bold;
        color: #dc3545;
    }
    .total-scrap-weight {
        margin-bottom: 10px;
        font-weight: bold;
        color: #dc3545;
    }
    .button-group {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }
    .scrap-table th:nth-child(1), .scrap-table td:nth-child(1) { width: 15%; }
    .scrap-table th:nth-child(2), .scrap-table td:nth-child(2) { width: 15%; }
    .scrap-table th:nth-child(3), .scrap-table td:nth-child(3) { width: 15%; }
    .scrap-table th:nth-child(4), .scrap-table td:nth-child(4) { width: 10%; }
    .scrap-table th:nth-child(5), .scrap-table td:nth-child(5) { width: 15%; }
    .scrap-table th:nth-child(6), .scrap-table td:nth-child(6) { width: 15%; }
    .scrap-table th:nth-child(7), .scrap-table td:nth-child(7) { width: 15%; }
    @media (max-width: 768px) {
        .scrap-table th, .scrap-table td {
            font-size: 0.8rem;
            padding: 5px;
        }
    }
    @media print {
        button, .btn, input[type="checkbox"] {
            display: none !important;
        }
        .section-title, .table-container {
            background: transparent !important;
            border: none !important;
        }
    }
</style>

<div class="container mt-4 mb-5">
    <h2 class="text-center mb-4">Dispatched Scrap Details for {{ $clientName }}</h2>

    <div class="card card-outline-info">
        <div class="card-header">
            <h4 class="card-title">Dispatched Scrap Details</h4>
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

            <div class="total-scrap-weight">
                Total Scrap Weight: <span class="scrap-weight">{{ number_format($totalScrapWeight, 3) }} TON</span>
            </div>

            <div class="table-container">
                <table class="scrap-table table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Coil ID</th>
                            <th>CRR No.</th>
                            <th>Plan ID</th>
                            <th>Type</th>
                            <th>Scrap Weight (TON)</th>
                            <th>Dispatch Date</th>
                            <th>Vehicle Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($scraps as $index => $scrap)
                            <tr>
                                <td>{{ $scrap['coil_id'] }}</td>
                                <td>{{ $scrap['crr_no'] }}</td>
                                <td>{{ $scrap['plan_id'] }}</td>
                                <td>{{ $scrap['process_type'] }}</td>
                                <td class="scrap-weight">{{ number_format($scrap['scrap_weight'], 3) }} TON</td>
                                <td>{{ $scrap['dispatch_date'] }}</td>
                                <td>{{ $scrap['vehicle_no'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">No dispatched scrap records available for this client.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="button-group">
                <a href="{{ route('scrap.Dispatchindex') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    });
</script>
@endsection