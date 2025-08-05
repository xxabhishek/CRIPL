@extends('layouts.structure')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Create Scrap Dispatch</title>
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
    .form-container {
        margin-top: 20px;
        padding: 20px;
        background-color: #e9ecef;
        border-radius: 5px;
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
    .dispatch-weight {
        font-weight: bold;
        color: #dc3545;
    }
    .total-dispatch-weight {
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
    @media (max-width: 768px) {
        .scrap-table th, .scrap-table td {
            font-size: 0.8rem;
            padding: 5px;
        }
        .form-container {
            padding: 15px;
        }
    }
    @media print {
        button, .btn, input[type="checkbox"] {
            display: none !important;
        }
        .section-title, .form-container, .table-container {
            background: transparent !important;
            border: none !important;
        }
    }
</style>

<div class="container mt-4 mb-5">
    <h2 class="text-center mb-4">Create Scrap Dispatch for {{ $clientName }}</h2>

    <div class="card card-outline-info">
        <div class="card-header">
            <h4 class="card-title">Scrap Dispatch Details</h4>
        </div>
        <div class="card-body p-4">
            <div class="total-dispatch-weight">
                Total Dispatch Weight: <span id="totalDispatchWeight" class="dispatch-weight">{{ number_format($totalScrapWeight, 3) }} TON</span>
            </div>
            <form id="scrapForm" action="{{ route('scrap.save-dispatch') }}" method="POST">
                @csrf
                <input type="hidden" name="client_id" value="{{ $clientId }}">
                <div class="table-container">
                    <table class="scrap-table table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Scrap ID</th>
                                <th>Coil ID</th>
                                <th>CRR No.</th>
                                <th>Plan ID</th>
                                <th>Type</th>
                                <th>Scrap Weight (TON)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($scraps as $index => $scrap)
                                <tr>
                                    <td>{{ $scrap['scrap_id'] }}</td>
                                    <td>{{ $scrap['coil_id'] }}</td>
                                    <td>{{ $scrap['crr_no'] ?? 'N/A' }}</td>
                                    <td>{{ $scrap['plan_id'] ?? 'N/A' }}</td>
                                    <td>{{ $scrap['process_type'] ?? 'N/A' }}</td>
                                    <td class="dispatch-weight">{{ number_format($scrap['scrap_weight'], 3) }}</td>
                                    <input type="hidden" name="scrap_ids[]" value="{{ $scrap['scrap_id'] }}">
                                    <input type="hidden" name="coil_ids[]" value="{{ $scrap['coil_id'] }}">
                                    <input type="hidden" name="scrap_weights[]" value="{{ $scrap['scrap_weight'] }}">
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">No scrap records selected for dispatch.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="form-container">
                    <div class="mb-3">
                        <label for="vehicle_no" class="form-label">Vehicle No</label>
                        <input type="text" class="form-control" id="vehicle_no" name="vehicle_no" required>
                        @error('vehicle_no') <span class="error-message">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="driver_name" class="form-label">Driver Name</label>
                        <input type="text" class="form-control" id="driver_name" name="driver_name" required>
                        @error('driver_name') <span class="error-message">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="driver_mobile" class="form-label">Driver Mobile</label>
                        <input type="text" class="form-control" id="driver_mobile" name="driver_mobile" required pattern="\d{10}">
                        @error('driver_mobile') <span class="error-message">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="scrap_dispatch_date" class="form-label">Transport Date</label>
                        <input type="date" class="form-control" id="scrap_dispatch_date" name="scrap_dispatch_date" required>
                        @error('scrap_dispatch_date') <span class="error-message">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="destination" class="form-label">Destination</label>
                        <input type="text" class="form-control" id="destination" name="destination" required>
                        @error('destination') <span class="error-message">{{ $message }}</span> @enderror
                    </div>

                    <div class="button-group">
                        <a href="{{ route('scrap.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Dispatch</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#scrapForm').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const formData = form.serialize();

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: formData,
                success: function (response) {
                    if (response.success) {
                        alert('Scrap dispatched successfully!');
                        window.location.href = response.redirect; // Redirect to create page
                    } else {
                        alert('Error: ' + response.error);
                    }
                },
                error: function (xhr) {
                    const errors = xhr.responseJSON?.errors || {};
                    let errorMessage = xhr.responseJSON?.error || 'Failed to save dispatch details.';
                    if (Object.keys(errors).length > 0) {
                        errorMessage = Object.values(errors).flat().join('\n');
                    }
                    alert('Error: ' + errorMessage);
                }
            });
        });
    });
</script>
@endsection