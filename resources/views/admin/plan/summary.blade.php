@extends('layouts.structure')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Plan - Summary Table</title>
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- DataTables Buttons CSS -->
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        .container {
            margin: 2rem auto;
            max-width: 1400px;
        }
        .section-title {
            background: #f8f9fa;
            padding: 10px 15px;
            border-left: 5px solid #0d6efd;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .table {
            border-collapse: collapse;
            width: 100%;
        }
        .table th,
        .table td {
            padding: 0.75rem;
            text-align: left;
            vertical-align: middle;
            border: 1px solid #dee2e6;
            font-size: 0.85rem;
        }
        .table th {
            background-color: #e9ecef;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
        }
        .weight-box {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 5px;
            background: #e9ecef;
            border-radius: 4px;
        }
        .weight-box div {
            font-size: 0.75rem;
            padding: 3px 6px;
            border-radius: 3px;
        }
        .weight-box .finished-goods {
            background: #d4edda;
        }
        .weight-box .balance-weight {
            background: #f8d7da;
            position: relative;
        }
        .clickable-balance {
            cursor: pointer;
            text-decoration: underline;
            color: #212529;
        }
        .clickable-balance:hover {
            color: #0d6efd;
        }
        .non-clickable-balance {
            cursor: default;
            text-decoration: none;
            color: #212529;
        }
        .clickable-finished {
            cursor: pointer;
            text-decoration: underline;
            color: #212529;
        }
        .clickable-finished:hover {
            color: #0d6efd;
        }
        .balance-options {
            display: none;
            flex-direction: column;
            gap: 2px;
            margin-top: 5px;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            z-index: 10;
            position: absolute;
            min-width: 120px;
        }
        .balance-options .option {
            font-size: 0.7rem;
            padding: 4px 8px;
            cursor: pointer;
            border-radius: 2px;
        }
        .balance-options .option:hover {
            background: #f8f9fa;
        }
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_length {
            margin-bottom: 1rem;
        }
        .dataTables_paginate .paginate_button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            margin: 0 2px;
            padding: 0;
            font-size: 0.85rem;
            line-height: 1;
            border-radius: 50%;
            border: 1px solid #dee2e6;
            background-color: #fff;
            color: #007bff;
            text-decoration: none;
            transition: background-color 0.2s, color 0.2s;
        }
        .dataTables_paginate .paginate_button:hover {
            background-color: #007bff;
            color: #fff;
            border-color: #007bff;
        }
        .dataTables_paginate .paginate_button.current {
            background-color: #007bff;
            color: #fff;
            border-color: #007bff;
            font-weight: 600;
        }
        .dataTables_paginate .paginate_button.disabled {
            color: #6c757d;
            border-color: #dee2e6;
            background-color: #f8f9fa;
            cursor: not-allowed;
        }
        .dataTables_paginate .ellipsis {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            margin: 0 2px;
            font-size: 0.85rem;
            color: #6c757d;
        }
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 1rem;
            text-align: center;
        }
        .dt-buttons {
            margin-bottom: 1rem;
        }
        .dt-button {
            padding: 0.25rem 0.75rem;
            font-size: 0.85rem;
            border-radius: 0.2rem;
            margin-right: 0.5rem;
            background-color: #007bff;
            color: white;
            border: none;
        }
        .dt-button:hover {
            background-color: #0056b3;
            color: white;
        }
        .text-bold {
            font-weight: bold;
        }
        .badge-weight {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
            border-radius: 0.5rem;
        }
        .clickable-details {
            cursor: pointer;
            text-decoration: underline;
            color: #212529;
        }
        .clickable-details:hover {
            color: #0d6efd;
        }
        @media (max-width: 768px) {
            .weight-box div {
                font-size: 0.65rem;
                padding: 2px 4px;
            }
            .balance-options .option {
                font-size: 0.65rem;
                padding: 3px 6px;
            }
            .table th,
            .table td {
                font-size: 0.8rem;
            }
            .badge-weight {
                font-size: 0.65rem;
                padding: 0.3em 0.5em;
            }
        }
        @media print {
            .section-title {
                background: transparent !important;
                border: none !important;
            }
            .balance-options,
            .dataTables_filter,
            .dataTables_length,
            .dt-buttons,
            .dataTables_paginate {
                display: none !important;
            }
            .badge-weight {
                border: 1px solid #000;
            }
        }
        #summaryTable th:first-child,
        #summaryTable td:first-child {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-4">Plan - Summary Table</h2>
        <div class="section-title">
            <h4 class="mb-0">Summary Table (CRR No. Wise)</h4>
        </div>
        <div class="card">
            <div class="card-body">
                @if ($plans->isEmpty())
                    <div class="alert alert-info" role="alert">
                        No plans available.
                    </div>
                @else
                    <a href="{{ route('plans.summaryExcel') }}" class="btn btn-success dt-button">Download Summary Excel</a>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm" id="summaryTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Client Name</th>
                                    <th>CRR No.</th>
                                    <th>Net Weight (TON)</th>
                                    <th>FG Weight (TON)</th>
                                    <th>Balance Weight (TON)</th>
                                    <th>Declared Scrap Weight (TON)</th>
                                    <th>Dispatched Scrap Weight (TON)</th>
                                    <th>Dispatched FG Weight (TON)</th>
                                    <th>View Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $srNo = 1; @endphp
                                @foreach ($plans as $plan)
                                    @php
                                        $balanceWeight = $plan->weight_balance;
                                        $isBalanceClickable = floatval(str_replace(',', '', $balanceWeight)) > 0;
                                        // Convert weights to float for calculation
                                        $fgWeight = floatval(str_replace(',', '', $plan->fg_weight));
                                        $dispatchedFgWeight = floatval(str_replace(',', '', $plan->dispatched_weight));
                                        // Calculate remaining FG weight
                                        $remainingFgWeight = max(0, $fgWeight - $dispatchedFgWeight);
                                        $remainingFgWeightFormatted = number_format($remainingFgWeight, 3);
                                    @endphp
                                    <tr data-crr-no="{{ $plan->coil->crr_no ?? 'N/A' }}">
                                        <td class="text-center">{{ $srNo++ }}</td>
                                        <td>{{ $plan->client->client_name ?? 'N/A' }}</td>
                                        <td>{{ $plan->coil->crr_no ?? 'N/A' }}</td>
                                        <td>{{ $plan->coil->net_weight ? number_format($plan->coil->net_weight, 3) : '0.000' }}</td>

                                        <td>
                                            <div class="weight-box">
                                                <div class="finished-goods">
                                                    <span data-process="combined" data-client-id="{{ $plan->client->client_id ?? '' }}" data-plan-id="{{ $plan->id }}">
                                                        {{ $remainingFgWeightFormatted }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="weight-box">
                                                <div class="balance-weight">
                                                    <span class="non-clickable-balance"
                                                          data-process="combined"
                                                          data-client-id="{{ $plan->client->client_id ?? '' }}"
                                                          data-plan-id="{{ $plan->id }}"
                                                          data-coil-id="{{ $plan->coil->coil_id ?? '' }}"
                                                          data-balance-weight="{{ $balanceWeight }}">
                                                        {{ $balanceWeight }}
                                                    </span>
                                                    @if ($isBalanceClickable)
                                                        <div class="balance-options">
                                                            <div class="option" data-action="create">Create New Plan</div>
                                                            <div class="option" data-action="scrap">Scrap</div>
                                                            <div class="option" data-action="dispatch">Dispatch</div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="weight-box">
                                                <div>
                                                    <span class="text-bold">{{ $plan->declared_scrap_weight }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="weight-box">
                                                <div>
                                                    <span class="badge-weight text-bold">{{ $plan->dispatched_scrap_weight }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $plan->dispatched_weight }}</td>
                                        <td><span class="clickable-details" data-crr-no="{{ $plan->coil->crr_no ?? 'N/A' }}" data-client-name="{{ $plan->client->client_name ?? 'N/A' }}">View Details</span></td>
                                    </tr>
                                @endforeach
                                @if ($plans->isEmpty())
                                    <tr>
                                        <td colspan="9" class="text-center">No plans available.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- JavaScript Dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTables
            const table = $('#summaryTable').DataTable({
                responsive: true,
                pageLength: 10,
                order: [[0, 'asc']],
                language: {
                    emptyTable: "No plans available",
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: { previous: "Prev", next: "Next" }
                },
                dom: 'Bfrtip',
                buttons: [
                    { extend: 'copy', text: 'Copy', className: 'dt-button' },
                    { extend: 'excel', text: 'Excel', className: 'dt-button' },
                    { extend: 'pdf', text: 'PDF', className: 'dt-button' }
                ]
            });

            // Handle clickable details with event delegation
            $(document).on('click', '.clickable-details', function(e) {
                e.preventDefault();
                const $this = $(this);
                const crrNo = $this.data('crr-no');
                const clientName = $this.data('client-name');

                // Debug: Log click event
                console.log('Clicked View Details - CRR No:', crrNo, 'Client Name:', clientName);

                // Validate data
                if (!crrNo || !clientName || crrNo === 'N/A' || clientName === 'N/A') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Invalid CRR No. or Client Name. Please ensure valid data is provided.',
                    });
                    return;
                }

                try {
                    const baseUrl = "{{ route('plans.details') }}";
                    if (!baseUrl) {
                        throw new Error('Details route is not defined');
                    }
                    const url = `${baseUrl}?crrNo=${encodeURIComponent(crrNo)}&clientName=${encodeURIComponent(clientName)}`;
                    console.log('Opening URL:', url);
                    window.open(url, '_blank');
                } catch (error) {
                    console.error('Error opening details:', error.message);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to open details page: ' + error.message,
                    });
                }
            });

            // Toggle balance options
            $(document).on('click', '.clickable-balance', function(e) {
                e.stopPropagation();
                const $options = $(this).siblings('.balance-options');
                $('.balance-options').not($options).hide();
                $options.toggle();
            });

            // Handle balance option clicks
            $(document).on('click', '.balance-options .option', function(e) {
                e.stopPropagation();
                const $option = $(this);
                const action = $option.data('action');
                const $balance = $option.closest('.balance-weight').find('.clickable-balance');
                const process = $balance.data('process');
                const clientId = parseInt($balance.data('client-id')) || 0;
                const planId = parseInt($balance.data('plan-id')) || 0;
                const coilId = parseInt($balance.data('coil-id')) || 0;
                const balanceWeight = parseFloat($balance.data('balance-weight').replace(',', '')) || 0;

                if (action === 'create') {
                    if (!planId || !balanceWeight) {
                        Swal.fire('Error!', 'Missing required data for creating a new plan.', 'error');
                        return;
                    }
                    const $row = $balance.closest('tr');
                    const clientName = $row.find('td').eq(1).text().trim() || 'N/A';
                    const crrNo = $row.data('crr-no') || 'N/A';
                    const fgWeight = parseFloat($row.find('td').eq(3).text().trim().replace(',', '')) || 0;
                    const balanceCoilWeight = parseFloat($row.find('td').eq(4).text().trim().replace(',', '')) || 0;
                    const declaredScrapWeight = parseFloat($row.find('td').eq(5).text().trim().replace(',', '')) || 0;
                    const dispatchedScrapWeight = parseFloat($row.find('td').eq(6).text().trim().replace(',', '')) || 0;
                    const dispatchedFgWeight = parseFloat($row.find('td').eq(7).text().trim().replace(',', '')) || 0;

                    const alertMessage = `
                        <div style="text-align: left; font-size: 0.9rem;">
                            <strong>Recreating New Plan</strong><br><br>
                            <strong>Client Name:</strong> ${clientName}<br>
                            <strong>CRR No.:</strong> ${crrNo}<br>
                            <strong>FG Weight (TON):</strong> ${fgWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Balance Weight (TON):</strong> ${balanceCoilWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Declared Scrap Weight (TON):</strong> ${declaredScrapWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Dispatched Scrap Weight (TON):</strong> ${dispatchedScrapWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Dispatched FG Weight (TON):</strong> ${dispatchedFgWeight.toFixed(3) || 'N/A'}<br>
                        </div>
                    `;

                    Swal.fire({
                        title: 'Confirm New Plan Creation',
                        html: alertMessage,
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Proceed',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const url = '{{ route('plans.recreate', ':planId') }}'
                                .replace(':planId', encodeURIComponent(planId)) +
                                '?process=' + encodeURIComponent(process) +
                                '&balance_weight=' + encodeURIComponent(balanceWeight) +
                                '&coil_id=' + encodeURIComponent(coilId) +
                                '&client_id=' + encodeURIComponent(`CL${String(clientId).padStart(5, '0')}`) +
                                '&crr_no=' + encodeURIComponent(crrNo);
                            console.log('Redirect URL:', url);
                            window.location.href = url;
                        }
                    });
                } else if (action === 'scrap') {
                    if (balanceWeight <= 0) {
                        Swal.fire('Error!', 'Cannot scrap zero or negative weight.', 'error');
                        return;
                    }
                    if (!planId || !coilId) {
                        Swal.fire('Error!', 'Missing required data (Plan ID or Coil ID).', 'error');
                        return;
                    }

                    const $row = $balance.closest('tr');
                    const clientName = $row.find('td').eq(1).text().trim() || 'N/A';
                    const crrNo = $row.data('crr-no') || 'N/A';
                    const fgWeight = parseFloat($row.find('td').eq(3).text().trim().replace(',', '')) || 0;
                    const balanceCoilWeight = parseFloat($row.find('td').eq(4).text().trim().replace(',', '')) || 0;
                    const declaredScrapWeight = parseFloat($row.find('td').eq(5).text().trim().replace(',', '')) || 0;
                    const dispatchedScrapWeight = parseFloat($row.find('td').eq(6).text().trim().replace(',', '')) || 0;
                    const dispatchedFgWeight = parseFloat($row.find('td').eq(7).text().trim().replace(',', '')) || 0;

                    const alertMessage = `
                        <div style="text-align: left; font-size: 0.9rem;">
                            <strong>Confirm Scrap Action</strong><br><br>
                            <strong>Client Name:</strong> ${clientName}<br>
                            <strong>CRR No.:</strong> ${crrNo}<br>
                            <strong>FG Weight (TON):</strong> ${fgWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Balance Weight (TON):</strong> ${balanceCoilWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Declared Scrap Weight (TON):</strong> ${declaredScrapWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Dispatched Scrap Weight (TON):</strong> ${dispatchedScrapWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Dispatched FG Weight (TON):</strong> ${dispatchedFgWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Weight to Scrap (TON):</strong> ${balanceWeight.toFixed(3)}<br>
                        </div>
                    `;

                    Swal.fire({
                        title: 'Confirm Scrap',
                        html: alertMessage,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, scrap it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route('plans.scrap') }}',
                                method: 'POST',
                                data: {
                                    _token: $('meta[name="csrf-token"]').attr('content'),
                                    plan_id: planId,
                                    process: process,
                                    client_id: `CL${String(clientId).padStart(5, '0')}`,
                                    weight: balanceWeight
                                },
                                success: function(response) {
                                    Swal.fire('Scrapped!', response.message || 'Scrap successful.', 'success').then(() => {
                                        location.reload();
                                    });
                                },
                                error: function(xhr) {
                                    let errorMessage = 'Failed to mark as scrap: ';
                                    if (xhr.responseJSON?.errors) {
                                        errorMessage += Object.values(xhr.responseJSON.errors).join('; ');
                                    } else {
                                        errorMessage += xhr.responseJSON?.message || 'Unknown error';
                                    }
                                    Swal.fire('Error!', errorMessage, 'error');
                                }
                            });
                        }
                    });
                } else if (action === 'dispatch') {
                    if (!planId || !clientId || !coilId || !balanceWeight) {
                        Swal.fire('Error!', 'Missing required data for dispatch.', 'error');
                        return;
                    }
                    const url = '{{ route('plans.readyToDispatch', ':planId') }}'
                        .replace(':planId', encodeURIComponent(planId)) +
                        '?process=' + encodeURIComponent(process) +
                        '&client_id=' + encodeURIComponent(`CL${String(clientId).padStart(5, '0')}`) +
                        '&balance_weight=' + encodeURIComponent(balanceWeight) +
                        '&coil_id=' + encodeURIComponent(coilId);
                    window.location.href = url;
                }
                $option.closest('.balance-options').hide();
            });

            // Hide balance options when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.balance-options').length && !$(e.target).hasClass('clickable-balance')) {
                    $('.balance-options').hide();
                }
            });
        });
    </script>
</body>
</html>
@endsection
