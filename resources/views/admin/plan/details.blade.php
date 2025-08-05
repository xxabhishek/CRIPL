@extends('layouts.structure')

@section('content')

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Plan - Details</title>
        {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
        <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
        <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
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
                background: #ffffff;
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

            .crs-dimension {
                color: #28a745;
            }

            .ctl-dimension {
                color: #17a2b8;
            }

            .text-bold {
                font-weight: bold;
            }

            .badge-weight {
                font-size: 0.75rem;
                padding: 0.35em 0.65em;
                border-radius: 0.5rem;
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

            #detailsTable th:first-child,
            #detailsTable td:first-child {
                text-align: center;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <h2 class="text-center mb-4">Plan - SUMMARY Details</h2>
            <div class="section-title">
                <h4 class="mb-0" id="detailsTitle">Cut-wise Details for {{ request()->query('crrNo', 'N/A') }}
                    ({{ request()->query('clientName', 'N/A') }})</h4>
            </div>
            <div class="card">
                <div class="card-body">
                    @if (empty($details))
                        <div class="alert alert-info" role="alert">
                            No details available for this CRR No.
                        </div>
                    @else
                    <a href="{{ route('plans.summaryExcel') }}" class="btn btn-success dt-button">Download Summary Excel</a>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm" id="detailsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>CRR No.</th>
                                        <th>Coil Width (mm)</th>
                                        <th>Cut Width (mm)</th>
                                        <th>Coil Weight (TON)</th>
                                        <th>Balance Coil Weight (TON)</th>
                                        <th>Dimension (mm)</th>
                                        <th>Scrap Weight (TON)</th>
                                        <th>Dispatched Weight (TON)</th>
                                        <th>CRS FG Weight (TON)</th>
                                        <th>CRS Balance Weight (TON)</th>
                                        <th>CTL FG Weight (TON)</th>
                                        <th>CTL Balance Weight (TON)</th>
                                    </tr>
                                </thead>
                                <tbody id="detailsBody">
                                    @php $srNo = 1; @endphp
                                    @foreach ($details as $item)
                                        @php
                                            $dimClass = $item['process'] === 'crs' ? 'crs-dimension' : 'ctl-dimension';
                                            $crsBalanceClass =
                                                $item['crsBal'] > 0 ? 'clickable-balance' : 'non-clickable-balance';
                                            $ctlBalanceClass =
                                                $item['ctlBal'] > 0 ? 'clickable-balance' : 'non-clickable-balance';
                                            $crsBalanceOptions =
                                                $item['process'] === 'crs' && $item['crsBal'] > 0
                                                    ? '<div class="balance-options">
                                                  <div class="option" data-action="create">Create New Plan</div>
                                                  <div class="option" data-action="scrap">Scrap</div>
                                                  <div class="option" data-action="dispatch">Dispatch</div>
                                               </div>'
                                                    : '';
                                            $ctlBalanceOptions =
                                                $item['process'] === 'ctl' && $item['ctlBal'] > 0
                                                    ? '<div class="balance-options">
                                                  <div class="option" data-action="scrap">Scrap</div>
                                               </div>'
                                                    : '';
                                        @endphp
                                        <tr>
                                            <td class="text-center">{{ $srNo++ }}</td>
                                            <td>{{ $item['crrNo'] }}</td>
                                            <td>{{ $item['coilWidth'] }}</td>
                                            <td>{{ $item['cutWidth'] }}</td>
                                            <td>
                                                <div class="weight-box">
                                                    <div>{{ number_format($item['coilWeight'], 3) }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="weight-box">
                                                    <div class="balance-weight">
                                                        <span
                                                            class="non-clickable-balance">{{ number_format($item['balanceCoilWeight'], 3) }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="{{ $dimClass }}">{{ $item['dim'] }}</td>
                                            <td>
                                                <div class="weight-box">
                                                    <div><span
                                                            class="text-bold">{{ number_format($item['scrap'], 3) }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="weight-box">
                                                    <div><span
                                                            class="badge-weight text-bold">{{ number_format($item['disp'], 3) }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="weight-box">
                                                    <div class="finished-goods">{{ number_format($item['crsFg'], 3) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="weight-box">
                                                    <div class="balance-weight">
                                                        <span class="{{ $crsBalanceClass }}"
                                                            data-process="{{ $item['process'] }}"
                                                            data-client-id="{{ $item['clientId'] }}"
                                                            data-plan-id="{{ $item['planId'] }}"
                                                            data-process-id="{{ $item['processId'] }}"
                                                            data-cut-id="{{ $item['cutId'] }}"
                                                            data-coil-id="{{ $item['coilId'] }}"
                                                            data-balance-weight="{{ number_format($item['crsBal'], 3) }}">
                                                            {{ number_format($item['crsBal'], 3) }}
                                                        </span>
                                                        {!! $crsBalanceOptions !!}
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="weight-box">
                                                    <div class="finished-goods">{{ number_format($item['ctlFg'], 3) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="weight-box">
                                                    <div class="balance-weight">
                                                        <span class="{{ $ctlBalanceClass }}"
                                                            data-process="{{ $item['process'] }}"
                                                            data-client-id="{{ $item['clientId'] }}"
                                                            data-plan-id="{{ $item['planId'] }}"
                                                            data-process-id="{{ $item['processId'] }}"
                                                            data-cut-id="{{ $item['cutId'] }}"
                                                            data-coil-id="{{ $item['coilId'] }}"
                                                            data-balance-weight="{{ number_format($item['ctlBal'], 3) }}">
                                                            {{ number_format($item['ctlBal'], 3) }}
                                                        </span>
                                                        {!! $ctlBalanceOptions !!}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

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
                const crrNo = "{{ request()->query('crrNo', '') }}";
                const clientName = "{{ request()->query('clientName', 'Unknown Client') }}";

                if (!crrNo) {
                    $('#detailsBody').html(
                        '<tr><td colspan="14">Error: No CRR No found in query parameters. Please open this page via the summary table.</td></tr>'
                    );
                    console.error('No CRR No found in query parameters. URL:', window.location.href);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No CRR No provided. Please access this page from the summary table.',
                    });
                    return;
                }

                document.title = `Plan - Details for ${crrNo} (${clientName})`;
                $('#detailsTitle').text(`Cut-wise Details for ${crrNo} (${clientName})`);
                console.log(`Loading details for CRR No: ${crrNo}, Client: ${clientName}`);

                $('#detailsTable').DataTable({
                    responsive: true,
                    pageLength: 10,
                    order: [
                        [0, 'asc']
                    ],
                    language: {
                        emptyTable: "No plans available",
                        search: "Search:",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        paginate: {
                            previous: "Prev",
                            next: "Next"
                        }
                    },
                    dom: 'frtip',
                    buttons: [{
                            extend: 'copy',
                            text: 'Copy',
                            className: 'dt-button'
                        },
                        {
                            extend: 'excel',
                            text: 'Download summary Excel',
                            className: 'dt-button'
                        }
                    ]
                });

                $(document).on('click', '.clickable-balance', function(e) {
                    e.stopPropagation();
                    const $options = $(this).next('.balance-options');
                    $('.balance-options').not($options).hide();
                    $options.toggle();
                });

                $(document).on('click', '.balance-options .option', function(e) {
                    e.stopPropagation();
                    const $option = $(this);
                    const action = $option.data('action');
                    const $balance = $option.closest('.balance-weight').find('.clickable-balance');
                    const process = $balance.data('process');
                    const clientId = parseInt($balance.data('client-id')) || 0;
                    const planId = parseInt($balance.data('plan-id')) || 0;
                    const processId = parseInt($balance.data('process-id')) || 0;
                    const cutId = parseInt($balance.data('cut-id')) || 0;
                    const coilId = parseInt($balance.data('coil-id')) || 0;
                    const balanceWeight = parseFloat($balance.data('balance-weight')) || 0;

                    if (action === 'create' && process === 'crs') {
                        if (!planId || !process || !balanceWeight || !processId || !cutId || !coilId) {
                            Swal.fire('Error!', 'Missing required data for creating a new plan.', 'error');
                            return;
                        }
                        const $row = $balance.closest('tr');
                        const clientName = $row.find('td').eq(1).text().trim() || 'N/A';
                        const crrNo = $row.find('td').eq(2).text().trim() || 'N/A';
                        const coilWidth = parseFloat($row.find('td').eq(3).text().trim()) || 0;
                        const cutWidth = parseFloat($row.find('td').eq(4).text().trim()) || 0;
                        const coilWeight = parseFloat($row.find('td').eq(5).text().trim()) || 0;
                        const balanceCoilWeight = parseFloat($row.find('td').eq(6).text().trim()) || 0;
                        const dimensionText = $row.find('td').eq(7).text().trim() || 'N/A';
                        const scrapWeight = parseFloat($row.find('td').eq(8).text().trim()) || 0;
                        const dispatchedWeight = parseFloat($row.find('td').eq(9).text().trim()) || 0;
                        const crsFgWeight = process === 'crs' ? parseFloat($row.find('td').eq(10).text()
                        .trim()) || 0 : '-';
                        const crsBalanceWeight = process === 'crs' ? parseFloat($row.find('td').eq(11).text()
                            .trim()) || 0 : '-';
                        const ctlFgWeight = process === 'ctl' ? parseFloat($row.find('td').eq(12).text()
                        .trim()) || 0 : '-';
                        const ctlBalanceWeight = process === 'ctl' ? parseFloat($row.find('td').eq(13).text()
                            .trim()) || 0 : '-';

                        let dimensionDetails = {};
                        if (process === 'crs') {
                            const [cutWidthDim, quantity] = dimensionText.split(' x ').map(val => parseFloat(val
                                .trim()) || 0);
                            dimensionDetails = {
                                cut_width: cutWidthDim,
                                quantity: quantity
                            };
                        } else if (process === 'ctl') {
                            const [cutWidthDim, cutLength] = dimensionText.split(' x ').map(val => parseFloat(
                                val.trim()) || 0);
                            dimensionDetails = {
                                cut_width: cutWidthDim,
                                cut_length: cutLength
                            };
                        }

                        const alertMessage = `
                        <div style="text-align: left; font-size: 0.9rem;">
                            <strong>Recreating New Plan</strong><br><br>
                            <strong>Process:</strong> ${process.toUpperCase()}<br>
                            <strong>Client Name:</strong> ${clientName}<br>
                            <strong>CRR No.:</strong> ${crrNo}<br>
                            <strong>Coil Width (mm):</strong> ${coilWidth.toFixed(2) || 'N/A'}<br>
                            <strong>Cut Width (mm):</strong> ${cutWidth.toFixed(2) || 'N/A'}<br>
                            <strong>Coil Weight (TON):</strong> ${coilWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Balance Coil Weight (TON):</strong> ${balanceCoilWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Dimension (mm):</strong> ${dimensionText}<br>
                            <strong>Scrap Weight (TON):</strong> ${scrapWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Dispatched Weight (TON):</strong> ${dispatchedWeight.toFixed(3) || 'N/A'}<br>
                            ${process === 'crs' ? `
                                        <strong>CRS FG Weight (TON):</strong> ${typeof crsFgWeight === 'number' ? crsFgWeight.toFixed(3) : crsFgWeight}<br>
                                        <strong>CRS Balance Weight (TON):</strong> ${crsBalanceWeight.toFixed(3) || 'N/A'}<br>
                                    ` : `
                                        <strong>CTL FG Weight (TON):</strong> ${typeof ctlFgWeight === 'number' ? ctlFgWeight.toFixed(3) : ctlFgWeight}<br>
                                        <strong>CTL Balance Weight (TON):</strong> ${ctlBalanceWeight.toFixed(3) || 'N/A'}<br>
                                    `}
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
                                    '&cut_id=' + encodeURIComponent(cutId) +
                                    '&balance_weight=' + encodeURIComponent(balanceWeight) +
                                    '&coil_id=' + encodeURIComponent(coilId) +
                                    '&coil_width=' + encodeURIComponent(coilWidth) +
                                    '&client_id=' + encodeURIComponent(
                                        `CL${String(clientId).padStart(5, '0')}`) +
                                    '&crr_no=' + encodeURIComponent(crrNo) +
                                    (process === 'crs' ?
                                        '&quantity=' + encodeURIComponent(dimensionDetails.quantity) :
                                        '&cut_length=' + encodeURIComponent(dimensionDetails.cut_length)
                                        ) +
                                    '&cut_width=' + encodeURIComponent(dimensionDetails.cut_width);
                                console.log('Redirect URL:', url);
                                window.location.href = url;
                            }
                        });
                    } else if (action === 'scrap') {
                        if (balanceWeight <= 0) {
                            Swal.fire('Error!', 'Cannot scrap zero or negative weight.', 'error');
                            return;
                        }
                        if (!planId || !processId || !cutId || !coilId) {
                            Swal.fire('Error!', 'Missing required IDs for scraping.', 'error');
                            return;
                        }
                        const $row = $balance.closest('tr');
                        const clientName = $row.find('td').eq(1).text().trim() || 'N/A';
                        const crrNo = $row.find('td').eq(2).text().trim() || 'N/A';
                        const coilWidth = parseFloat($row.find('td').eq(3).text().trim()) || 0;
                        const cutWidth = parseFloat($row.find('td').eq(4).text().trim()) || 0;
                        const coilWeight = parseFloat($row.find('td').eq(5).text().trim()) || 0;
                        const balanceCoilWeight = parseFloat($row.find('td').eq(6).text().trim()) || 0;
                        const dimensionText = $row.find('td').eq(7).text().trim() || 'N/A';
                        const scrapWeight = parseFloat($row.find('td').eq(8).text().trim()) || 0;
                        const dispatchedWeight = parseFloat($row.find('td').eq(9).text().trim()) || 0;
                        const crsFgWeight = process === 'crs' ? parseFloat($row.find('td').eq(10).text()
                        .trim()) || 0 : '-';
                        const crsBalanceWeight = process === 'crs' ? parseFloat($row.find('td').eq(11).text()
                            .trim()) || 0 : '-';
                        const ctlFgWeight = process === 'ctl' ? parseFloat($row.find('td').eq(12).text()
                        .trim()) || 0 : '-';
                        const ctlBalanceWeight = process === 'ctl' ? parseFloat($row.find('td').eq(13).text()
                            .trim()) || 0 : '-';

                        const alertMessage = `
                        <div style="text-align: left; font-size: 0.9rem;">
                            <strong>Confirm Scrap Action</strong><br><br>
                            <strong>Process:</strong> ${process.toUpperCase()}<br>
                            <strong>Client Name:</strong> ${clientName}<br>
                            <strong>CRR No.:</strong> ${crrNo}<br>
                            <strong>Coil Width (mm):</strong> ${coilWidth.toFixed(2) || 'N/A'}<br>
                            <strong>Cut Width (mm):</strong> ${cutWidth.toFixed(2) || 'N/A'}<br>
                            <strong>Coil Weight (TON):</strong> ${coilWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Balance Coil Weight (TON):</strong> ${balanceCoilWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Dimension (mm):</strong> ${dimensionText}<br>
                            <strong>Scrap Weight (TON):</strong> ${scrapWeight.toFixed(3) || 'N/A'}<br>
                            <strong>Dispatched Weight (TON):</strong> ${dispatchedWeight.toFixed(3) || 'N/A'}<br>
                            ${process === 'crs' ? `
                                        <strong>CRS FG Weight (TON):</strong> ${typeof crsFgWeight === 'number' ? crsFgWeight.toFixed(3) : crsFgWeight}<br>
                                        <strong>CRS Balance Weight (TON):</strong> ${crsBalanceWeight.toFixed(3) || 'N/A'}<br>
                                    ` : `
                                        <strong>CTL FG Weight (TON):</strong> ${typeof ctlFgWeight === 'number' ? ctlFgWeight.toFixed(3) : ctlFgWeight}<br>
                                        <strong>CTL Balance Weight (TON):</strong> ${ctlBalanceWeight.toFixed(3) || 'N/A'}<br>
                                    `}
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
                                        cut_id: cutId,
                                        process: process,
                                        client_id: `CL${String(clientId).padStart(5, '0')}`,
                                        weight: balanceWeight
                                    },
                                    success: function(response) {
                                        Swal.fire('Scrapped!', response.message ||
                                            'Scrap successful.', 'success').then(() => {
                                            window.location.reload();
                                        });
                                    },
                                    error: function(xhr) {
                                        let errorMessage = 'Failed to mark as scrap: ';
                                        if (xhr.responseJSON?.errors) {
                                            errorMessage += Object.values(xhr.responseJSON
                                                .errors).join('; ');
                                        } else {
                                            errorMessage += xhr.responseJSON?.message ||
                                                'Unknown error';
                                        }
                                        Swal.fire('Error!', errorMessage, 'error');
                                    }
                                });
                            }
                        });
                    } else if (action === 'dispatch' && process === 'crs') {
                        if (!planId || !clientId || !cutId || !coilId || !balanceWeight) {
                            Swal.fire('Error!', 'Missing required data for dispatch.', 'error');
                            return;
                        }
                        const url = '{{ route('plans.readyToDispatch', ':planId') }}'
                            .replace(':planId', encodeURIComponent(planId)) +
                            '?process=' + encodeURIComponent(process) +
                            '&client_id=' + encodeURIComponent(`CL${String(clientId).padStart(5, '0')}`) +
                            '&cut_id=' + encodeURIComponent(cutId) +
                            '&balance_weight=' + encodeURIComponent(balanceWeight) +
                            '&coil_id=' + encodeURIComponent(coilId);
                        console.log('Redirect URL:', url);
                        window.location.href = url;
                    }
                    $option.closest('.balance-options').hide();
                });

                $(document).on('click', function(e) {
                    if (!$(e.target).closest('.balance-options').length && !$(e.target).hasClass(
                            'clickable-balance')) {
                        $('.balance-options').hide();
                    }
                });
            });
        </script>
    </body>

    </html>


@endsection
