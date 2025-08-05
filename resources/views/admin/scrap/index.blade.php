@extends('layouts.structure')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Scrap Weight</title>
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
    .balance-weight {
        font-weight: bold;
        color: #0d6efd;
    }
    .scrap-weight {
        font-weight: bold;
        color: #dc3545;
    }
    .main-table th:nth-child(1), .main-table td:nth-child(1) { width: 8%; }
    .main-table th:nth-child(2), .main-table td:nth-child(2) { width: 12%; }
    .main-table th:nth-child(3), .main-table td:nth-child(3) { width: 15%; }
    .main-table th:nth-child(4), .main-table td:nth-child(4) { width: 15%; }
    .main-table th:nth-child(5), .main-table td:nth-child(5) { width: 15%; }
    .main-table th:nth-child(6), .main-table td:nth-child(6) { width: 15%; }
    .main-table th:nth-child(7), .main-table td:nth-child(7) { width: 20%; }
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
    <h2 class="text-center mb-4">Scrap Weight</h2>

    <div class="card card-outline-info">
        <div class="card-header">
            <h4 class="card-title">Scrap Weight Overview</h4>
        </div>
        <div class="card-body p-4">
            <div class="table-container">
                <table class="table table-bordered table-hover main-table">
                    <thead class="table-light">
                        <tr>
                            <th>Sr. No.</th>
                            <th>Client ID</th>
                            <th>Client Name</th>
                            <th>Total No. of Coils (Client-wise)</th>
                            <th>Total Scrap Weight (TON)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clients as $index => $client)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $client['client_id'] }}</td>
                                <td>{{ $client['client_name'] }}</td>
                                <td>{{ $client['total_coils'] }}</td>
                                <td class="scrap-weight">{{ number_format($client['scrap_weight'], 3) }} TON</td>
                                <td>
                                    <a href="{{ route('scrap.details', ['clientId' => $client['client_id']]) }}"
                                       class="btn btn-primary btn-sm">View Details</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection