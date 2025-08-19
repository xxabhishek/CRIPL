{{-- @extends('layouts.structure')

@section('title', 'Classic Roof Pvt Ltd')

@section('content')
    @php
        // Map plan status to display-friendly text
        $status = match (strtolower($plan->status ?? 'N/A')) {
            'pending' => 'Pending',
            'approved' => 'Approved',
            'under production' => 'Under Production',
            'completed' => 'Completed',
            'ready to dispatch' => 'Ready to Dispatch',
            'partially dispatched' => 'Partially Dispatched',
            'dispatched' => 'Dispatched',
            default => 'N/A',
        };

        // Convert session error to string
        $sessionError = session('error')
            ? (is_array(session('error'))
                ? implode(', ', array_map('strval', session('error')))
                : session('error'))
            : '';

        // Convert session success to string
        $sessionSuccess = session('success')
            ? (is_array(session('success'))
                ? implode(', ', array_map('strval', session('success')))
                : session('success'))
            : '';

        // Calculate sheets per packet for CTL
        $thickness = $plan->coil->thickness ?? 0.5;
        $maxHeightPerPacket = 400;
        $sheetsPerPacket = $thickness > 0 ? floor($maxHeightPerPacket / $thickness) : 1;

        // Log plan details for debugging
        \Log::info('Plan variables for rendering', [
            'plan_id' => $plan->id ?? 'N/A',
            'status' => $status,
            'client_name' => $plan->client->client_name ?? 'N/A',
            'crr_no' => $plan->coil->crr_no ?? 'N/A',
            'grade_name' => $plan->grade->grade_name ?? 'N/A',
            'inward_code' => $plan->inward->inward_code ?? 'N/A',
            'thickness' => $plan->coil->thickness ?? 'N/A',
            'coil_width' => $plan->coil->width ?? 'N/A',
            'coil_net_weight' => $plan->coil->net_weight ?? 0,
            'crs_bal_weight' => $plan->crs_bal_weight ?? 0,
            'ctl_bal_weight' => $plan->ctl_bal_weight ?? 0,
            'under_production_cuts_count' => $plan->underProductionCuts->count(),
        ]);

        // Width for recreated plans
        $displayWidth = $plan->coil->width ?? 0;
        foreach ($plan->processes as $process) {
            if ($process->process_type === 'crs' && $process->crsCuts->isNotEmpty()) {
                $displayWidth = $process->crsCuts->first()->cut_width ?? $displayWidth;
                break;
            } elseif ($process->process_type === 'ctl' && $process->ctlCuts->isNotEmpty()) {
                $displayWidth = $process->ctlCuts->first()->cut_width ?? $displayWidth;
                break;
            }
        }
    @endphp

    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Metal Coil Processing - Under Production</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            .section-title {
                background: #f8f9fa;
                padding: 8px;
                border-left: 5px solid #0d6efd;
            }

            .coil-details {
                background: #e9ecef;
                padding: 10px;
                border-radius: 5px;
            }

            .process-section {
                border: 1px solid #dee2e6;
                padding: 10px;
                border-radius: 5px;
                margin-bottom: 15px;
            }

            .balance-weight {
                font-weight: bold;
                color: #0d6efd;
            }

            .table th {
                background: #f8f9fa;
                position: sticky;
                top: 0;
                z-index: 1;
            }

            .action-buttons {
                display: flex;
                gap: 8px;
                margin-bottom: 15px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .save-plan-container {
                text-align: right;
                margin-top: 20px;
                margin-bottom: 20px;
            }

            .error-message,
            .success-message {
                font-size: 0.8em;
                display: none;
            }

            .error-message {
                color: red;
            }

            .success-message {
                color: green;
            }

            .form-control,
            .form-select {
                font-size: 0.81rem;
                padding: 4px 8px;
                height: auto;
            }

            .form-label {
                font-size: 0.81rem;
                white-space: nowrap;
                margin-bottom: 2px;
            }

            .coil-details [class*="col-"] {
                padding: 0 4px;
            }

            .table {
                font-size: 0.81rem;
                width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
            }

            .table th,
            .table td {
                padding: 8px;
                border: 1px solid #dee2e6;
                vertical-align: middle;
                white-space: nowrap;
                text-align: center;
            }

            .table-responsive {
                max-width: 100%;
                overflow-x: auto;
            }

            .process-section .table tbody {
                display: block;
                max-height: 220px;
                overflow-y: auto;
            }

            .process-section .table thead,
            .process-section .table tbody,
            .process-section .table tfoot {
                display: table;
                width: 100%;
                table-layout: fixed;
            }

            .crs-table th:nth-child(1),
            .crs-table td:nth-child(1) {
                width: 12%;
            }

            .crs-table th:nth-child(2),
            .crs-table td:nth-child(2) {
                width: 10%;
            }

            .crs-table th:nth-child(3),
            .crs-table td:nth-child(3) {
                width: 12%;
            }

            .crs-table th:nth-child(4),
            .crs-table td:nth-child(4) {
                width: 12%;
            }

            .crs-table th:nth-child(5),
            .crs-table td:nth-child(5) {
                width: 12%;
            }

            .crs-table th:nth-child(6),
            .crs-table td:nth-child(6) {
                width: 12%;
            }

            .crs-table th:nth-child(7),
            .crs-table td:nth-child(7) {
                width: 12%;
            }

            .crs-table th:nth-child(8),
            .crs-table td:nth-child(8) {
                width: 18%;
            }

            .ctl-table th:nth-child(1),
            .ctl-table td:nth-child(1) {
                width: 8%;
            }

            .ctl-table th:nth-child(2),
            .ctl-table td:nth-child(2) {
                width: 8%;
            }

            .ctl-table th:nth-child(3),
            .ctl-table td:nth-child(3) {
                width: 8%;
            }

            .ctl-table th:nth-child(4),
            .ctl-table td:nth-child(4) {
                width: 9%;
            }

            .ctl-table th:nth-child(5),
            .ctl-table td:nth-child(5) {
                width: 9%;
            }

            .ctl-table th:nth-child(6),
            .ctl-table td:nth-child(6) {
                width: 9%;
            }

            .ctl-table th:nth-child(7),
            .ctl-table td:nth-child(7) {
                width: 9%;
            }

            .ctl-table th:nth-child(8),
            .ctl-table td:nth-child(8) {
                width: 14%;
            }

            .ctl-table th:nth-child(9),
            .ctl-table td:nth-child(9) {
                width: 10%;
            }

            .ctl-table th:nth-child(10),
            .ctl-table td:nth-child(10) {
                width: 10%;
            }

            .ctl-table th:nth-child(11),
            .ctl-table td:nth-child(11) {
                width: 14%;
            }

            .scrap-row {
                background-color: #f8d7da !important;
            }

            .fully-used {
                background: #d4edda;
            }

            .packet-details {
                white-space: pre-line;
                overflow-wrap: break-word;
                word-break: break-word;
                text-align: center;
                font-size: 0.7rem;
                line-height: 1.2;
                padding: 2px;
                color: red;
            }

            input[type="number"] {
                width: 80px;
                font-size: 0.81rem;
            }

            .declare-balance {
                display: flex;
                justify-content: center;
                gap: 10px;
            }

            .declare-balance label {
                font-size: 0.75rem;
                margin-bottom: 0;
            }

            .button-text {
                display: flex;
                flex-direction: column;
                align-items: center;
                line-height: 1.2;
            }

            .button-text .main-text {
                font-size: 1.1rem;
                font-weight: bold;
            }

            .button-text .sub-text {
                font-size: 0.8rem;
            }

            .text-success {
                color: green;
                font-weight: 500;
            }

            .text-danger {
                color: red;
                font-weight: 500;
            }

            @media (max-width: 768px) {

                .table th,
                .table td {
                    font-size: 0.72rem;
                    padding: 4px;
                }

                .process-section .table tbody {
                    max-height: 120px;
                }

                input[type="number"] {
                    width: 60px;
                }

                .declare-balance {
                    flex-direction: column;
                    gap: 2px;
                }

                .declare-balance label {
                    font-size: 0.7rem;
                }

                .button-text .main-text {
                    font-size: 1rem;
                }

                .button-text .sub-text {
                    font-size: 0.7rem;
                }

                .packet-details {
                    font-size: 0.65rem;
                }
            }

            @media print {

                button,
                .btn,
                .modal,
                .modal-backdrop {
                    display: none !important;
                }

                input.form-control,
                select.form-select {
                    border: none !important;
                    background: transparent !important;
                    padding: 0 !important;
                    font-size: 0.81rem !important;
                }

                .table,
                .process-section .table tbody {
                    max-height: none !important;
                    overflow: visible !important;
                    display: table !important;
                }

                .section-title,
                .coil-details {
                    background: transparent !important;
                    border: none !important;
                }

                .scrap-row {
                    background: #f8d7da !important;
                }

                .declare-balance {
                    display: flex;
                    gap: 10px;
                }

                .packet-details {
                    white-space: pre-line !important;
                    overflow-wrap: break-word !important;
                    word-break: break-word !important;
                    color: red !important;
                }
            }
        </style>
    </head>

    <div class="page-wrapper">
        <div class="page-content">
            <div class="container py-4 mt-3 mb-4">
                <h2 class="text-center mb-3">Metal Coil Processing - Under Production</h2>

                @if ($sessionError)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ htmlspecialchars($sessionError) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($sessionSuccess)
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ htmlspecialchars($sessionSuccess) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="d-flex justify-content-end gap-2 mb-3">
                    @if ($status === 'Pending')
                        <a href="{{ route('plans.approve', $plan->id) }}" class="btn btn-warning btn-sm approve-button"
                            onclick="return confirm('Are you sure you want to approve this plan?')">
                            Approve Plan
                        </a>
                        <button class="btn btn-danger btn-sm reject-client-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_client">
                            Reject by Client
                        </button>
                        <button class="btn btn-danger btn-sm reject-employee-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_employee">
                            Reject by Employee
                        </button>
                    @elseif ($status === 'Approved')
                        <a href="{{ route('plans.underProduction', $plan->id) }}"
                            class="btn btn-success btn-sm start-production-button"
                            onclick="return confirm('Are you sure you want to start production for this plan?')">
                            Start Production
                        </a>
                        <button class="btn btn-danger btn-sm reject-client-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_client">
                            Reject by Client
                        </button>
                        <button class="btn btn-danger btn-sm reject-employee-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_employee">
                            Reject by Employee
                        </button>
                    @elseif ($status === 'Under Production')
                        <button class="btn btn-danger btn-sm reject-client-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_client">
                            Reject by Client
                        </button>
                        <button class="btn btn-danger btn-sm reject-employee-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_employee">
                            Reject by Employee
                        </button>
                        <a href="{{ route('plans.updatePlanStatus', [$plan->id, 'completed']) }}"
                            class="btn btn-success btn-sm completed-button"
                            onclick="return confirm('Please confirm all required client and coil details are filled before marking this plan as Completed. Proceed?')">
                            Mark as Completed
                        </a>
                    @elseif ($status === 'Completed')
                        <a href="{{ route('plans.markReadyToDispatch', $plan->id) }}"
                            class="btn btn-warning btn-sm ready-to-dispatch-button"
                            onclick="return confirm('Are you sure you want to mark this plan as Ready to Dispatch?')">
                            Ready to Dispatch
                        </a>
                    @elseif ($status === 'Ready to Dispatch')
                        <a href="{{ route('plans.updatePlanStatus', [$plan->id, 'partially dispatched']) }}"
                            class="btn btn-info btn-sm partial-dispatched-button"
                            onclick="return confirm('Are you sure you want to mark this plan as Partially Dispatched?')">
                            Mark as Partially Dispatched
                        </a>
                    @elseif ($status === 'Partially Dispatched')
                        <a href="{{ route('plans.updatePlanStatus', [$plan->id, 'dispatched']) }}"
                            class="btn btn-success btn-sm dispatched-button"
                            onclick="return confirm('Are you sure you want to mark this plan as Dispatched?')">
                            Mark as Dispatched
                        </a>
                    @elseif ($status === 'Dispatched')
                        <a href="{{ route('plans.downloadExcel', $plan->id) }}"
                            class="btn btn-primary btn-sm download-excel-button" style="height: 2rem;">
                            Download Excel
                        </a>
                    @endif
                    <a href="{{ route('plans.downloadExcel', $plan->id) }}"
                        class="btn btn-primary btn-sm download-excel-button" style="height: 2rem;">
                        Download Excel
                    </a>
                    <a href="{{ route('plans.index') }}" class="btn btn-primary btn-sm back-button" style="height: 2rem;">
                        Back to Plans
                    </a>
                </div>

                <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="rejectModalLabel">Reject Plan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <form id="rejectForm" action="{{ route('plans.reject', $plan->id) }}" method="POST">
                                @csrf
                                @method('POST')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="reject_reason" class="form-label">Reason for Rejection</label>
                                        <textarea class="form-control" id="reject_reason" name="reject_reason" rows="4" required></textarea>
                                        <input type="hidden" id="reject_type" name="reject_type">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-danger" id="confirmReject">Reject Plan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <form id="productionForm" action="{{ route('plans.saveProduction') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <div class="section-title">
                        <h4>Plan Details</h4>
                    </div>
                    <div class="row mb-3 coil-details">
                        <div class="col-md-4">
                            <label class="form-label">Plan ID</label>
                            <input class="form-control" value="{{ $plan->id }}" readonly>
                            <input type="hidden" class="form-control" name="plan_id" value="{{ $plan->id }}"
                                readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <input class="form-control" value="{{ $status }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Client Name</label>
                            <input class="form-control"
                                value="{{ htmlspecialchars($plan->client->client_name ?? 'N/A') }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">CRR No.</label>
                            <input class="form-control" id="crr_no"
                                data-crr="{{ htmlspecialchars($plan->coil->crr_no ?? 'N/A') }}"
                                value="{{ htmlspecialchars($plan->coil->crr_no ?? 'N/A') }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Grade</label>
                            <input class="form-control" value="{{ htmlspecialchars($plan->grade->grade_name ?? 'N/A') }}"
                                readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Inward Code</label>
                            <input class="form-control"
                                value="{{ htmlspecialchars($plan->inward->inward_code ?? 'N/A') }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Coil Width (mm)</label>
                            <input class="form-control"
                                value="{{ number_format($plan->coil->width ?? $plan->cut_width) }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Cutted Coil Width (mm)</label>
                            <input class="form-control" value="{{ number_format($displayWidth, 2) }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Thickness (mm)</label>
                            <input class="form-control" id="thickness"
                                value="{{ htmlspecialchars($plan->coil->thickness ?? 'N/A') }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Density</label>
                            <input class="form-control" value="{{ $plan->coil->MaterialType->density ?? 'N/A' }}"
                                readonly>
                        </div>
                        <div class="row col-md-12 ms-0">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label">Net Weight (TON)</label>
                                    <input type="text" class="form-control" id="netWeight"
                                        value="{{ number_format($plan->coil->net_weight ?? 0, 3) }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Coil Bal. Weight (TON)</label>
                            <input class="form-control balance-weight" id="coilBalanceWeight"
                                value="{{ number_format($plan->balance_weight ?? ($plan->coil->net_weight ?? 0), 3) }}"
                                disabled>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">CRS Bal. Weight (TON)</label>
                            <input class="form-control balance-weight" id="crsBalanceWeight1"
                                value="{{ number_format($plan->crs_bal_weight ?? 0, 3) }}" disabled>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">CTL Bal. Weight (TON)</label>
                            <input class="form-control balance-weight" id="ctlBalanceWeight"
                                value="{{ number_format($plan->ctl_bal_weight ?? 0, 3) }}" disabled>
                        </div>
                    </div>

                    <?php $p = 0; ?>

                    @foreach ($plan->processes as $process)
                        @if ($process->process_type === 'crs')
                            <div class="section-title">
                                <h4>CRS – Cut to Width</h4>
                            </div>
                            <div class="process-section" id="crs-section-{{ $p }}"
                                data-process-id="{{ $process->process_id }}" data-process-type="crs">
                                <div class="alert alert-secondary mb-2">
                                    <strong>CRS Process Details:</strong><br>
                                    - Process Type: CRS<br>
                                    <strong>Bal. Weight:</strong> <span class="balance-weight"
                                        id="crs-process-balance1-{{ $process->process_id }}">{{ number_format($process->crsCuts->sum('crs_bal_weight') ?? 0, 3) }}</span>
                                    TON
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover crs-table"
                                        id="crsCutsTable-{{ $process->process_id }}">
                                        <thead>
                                            <tr>
                                                <th>Cut Width (mm)</th>
                                                <th>Qty</th>
                                                <th>Prod. Weight (TON)</th>
                                                <th>Current Qty</th>
                                                <th>Current Weight (TON)</th>
                                                <th>Bal. Weight (TON)</th>
                                                <th>Gross Weight (TON)</th>
                                                <th>Declare Balance Weight As</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 0; ?>
                                            @foreach ($process->crsCuts as $index => $cut)
                                                @php
                                                    // Find matching under_production_cuts record
                                                    $underProductionCut = null;
                                                    foreach ($plan->underProductionCuts ?? [] as $item) {
                                                        if (
                                                            $item->cut_id == $cut->crs_cut_id &&
                                                            $item->cut_type == 'crs'
                                                        ) {
                                                            $underProductionCut = $item;
                                                            break;
                                                        }
                                                    }
                                                    $isScrap = \App\Models\Scrap::where('plan_id', $plan->id)
                                                        ->where('process_id', $process->process_id)
                                                        ->where('process_type', 'crs')
                                                        ->where('cut_id', $cut->crs_cut_id)
                                                        ->exists();
                                                    $isCompleted =
                                                        ($underProductionCut ? $underProductionCut->prod_qty : 0) >=
                                                        $cut->quantity;
                                                    // Use UnderProductionCut.bal_weight if available, else PlanCrsCut.crs_bal_weight
                                                    $balanceWeight = $isScrap
                                                        ? 0
                                                        : ($underProductionCut
                                                            ? $underProductionCut->bal_weight
                                                            : $cut->crs_bal_weight);
                                                    $grossWeight = $underProductionCut
                                                        ? $underProductionCut->gross_weight ?? 0
                                                        : 0;
                                                @endphp
                                                <tr data-cut-width="{{ $cut->cut_width }}"
                                                    class="{{ $isScrap ? 'scrap-row' : ($isCompleted ? 'fully-used' : '') }}">
                                                    <td>{{ number_format($cut->cut_width, 2) }}</td>
                                                    <td class="qty">{{ $cut->quantity }}</td>
                                                    <td class="prod-weight">{{ number_format($cut->weight, 3) }}</td>
                                                    <td>
                                                        <input type="hidden" name="crs_cut_id[]"
                                                            value="{{ $cut->crs_cut_id }}">
                                                        <input type="hidden" name="crs_qty[]"
                                                            value="{{ $cut->quantity }}">
                                                        <input type="hidden" name="crs_process_id[]"
                                                            value="{{ $process->process_id }}">
                                                        @if ($isCompleted || $isScrap || $status != 'Under Production')
                                                            <input type="hidden" name="crs_prod_qty[]"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}">
                                                            <input type="number" class="form-control curr-qty"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}"
                                                                step="1" min="0" disabled
                                                                data-total-qty="{{ $cut->quantity }}"
                                                                data-total-weight="{{ $cut->weight }}"
                                                                data-saved-qty="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}">
                                                        @else
                                                            <input type="number" class="form-control curr-qty"
                                                                name="crs_prod_qty[]"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}"
                                                                step="1" min="0"
                                                                data-total-qty="{{ $cut->quantity }}"
                                                                data-total-weight="{{ $cut->weight }}"
                                                                data-saved-qty="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}"
                                                                max="{{ $cut->quantity }}">
                                                        @endif
                                                        <div class="error-message"
                                                            id="crs-error-{{ $p }}-{{ $i }}"></div>
                                                        <div class="success-message"
                                                            id="crs-success-{{ $p }}-{{ $i }}">
                                                            Completed!</div>
                                                    </td>
                                                    <td class="curr-weight">
                                                        {{ number_format($underProductionCut ? $underProductionCut->prod_weight : 0, 3) }}
                                                    </td>
                                                    <td class="bal-weight">{{ number_format($balanceWeight, 3) }}</td>
                                                    <td>
                                                        @if ($isCompleted || $isScrap || $status != 'Under Production')
                                                            <input type="hidden" name="crs_gross_weight[]"
                                                                value="{{ $grossWeight }}">
                                                            <input type="number" class="form-control gross-weight"
                                                                value="{{ number_format($grossWeight, 3) }}"
                                                                step="0.001" min="0" disabled
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="crs"
                                                                data-dimension-index="{{ $i }}">
                                                        @else
                                                            <input type="number" class="form-control gross-weight"
                                                                name="crs_gross_weight[]"
                                                                value="{{ number_format($grossWeight, 3) }}"
                                                                step="0.001" min="0"
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="crs"
                                                                data-dimension-index="{{ $i }}">
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="declare-balance">
                                                            <label><input type="checkbox" class="declare-radio"
                                                                    name="crs_scrap[]" value="{{ $cut->crs_cut_id }}"
                                                                    data-process-id="{{ $p }}"
                                                                    data-process-type="crs"
                                                                    data-dimension-index="{{ $i }}"
                                                                    {{ $isScrap ? 'checked' : '' }}
                                                                    {{ $isCompleted ? 'disabled' : '' }}> Scrap</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php $i++; ?>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="2">Total</th>
                                                <th id="crsTotalWeight-{{ $process->process_id }}">
                                                    {{ number_format($process->crsCuts->sum('weight'), 3) }}</th>
                                                <th colspan="5"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        @elseif ($process->process_type === 'ctl')
                            <div class="section-title">
                                <h4>CTL – Cut to Length
                                    @if ($process->ctlCuts->first()->dependent_index > 0)
                                        (Dependent)
                                    @endif
                                </h4>
                            </div>
                            <div class="process-section" id="ctl-section-{{ $p }}"
                                data-process-id="{{ $process->process_id }}" data-process-type="ctl">
                                <div class="alert alert-secondary mb-2">
                                    <strong>CTL Process Details:</strong><br>
                                    - Process Type: CTL @if ($process->ctlCuts->first()->dependent_index > 0)
                                        (Dependent on Process {{ $process->ctlCuts->first()->dependent_index ?? 'N/A' }})
                                    @endif
                                    <br>
                                    <strong>Bal. Weight:</strong> <span class="balance-weight"
                                        id="ctl-process-balance-{{ $process->process_id }}">{{ number_format($process->ctlCuts->sum('ctl_bal_weight') ?? 0, 3) }}</span>
                                    TON
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover ctl-table"
                                        id="ctlCutsTable-{{ $process->process_id }}">
                                        <thead>
                                            <tr>
                                                <th>Dep. Cut (mm)</th>
                                                <th>Length (mm)</th>
                                                <th>Qty</th>
                                                <th>Prod. Weight (TON)</th>
                                                <th>Current Qty</th>
                                                <th>Current Weight (TON)</th>
                                                <th>Bal. Weight (TON)</th>
                                                <th>Declare Balance Weight As</th>
                                                <th>Packets</th>
                                                <th>Quantity per Packet</th>
                                                <th>Packet Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $j = 0; ?>
                                            @foreach ($process->ctlCuts as $index => $cut)
                                                @php
                                                    // Find matching under_production_cuts record
                                                    $underProductionCut = null;
                                                    foreach ($plan->underProductionCuts ?? [] as $item) {
                                                        if (
                                                            $item->cut_id == $cut->ctl_cut_id &&
                                                            $item->cut_type == 'ctl'
                                                        ) {
                                                            $underProductionCut = $item;
                                                            break;
                                                        }
                                                    }
                                                    $isScrap = \App\Models\Scrap::where('plan_id', $plan->id)
                                                        ->where('process_id', $process->process_id)
                                                        ->where('process_type', 'ctl')
                                                        ->where('cut_id', $cut->ctl_cut_id)
                                                        ->exists();
                                                    $isCompleted =
                                                        ($underProductionCut ? $underProductionCut->prod_qty : 0) >=
                                                        $cut->quantity;
                                                    // Use UnderProductionCut.bal_weight if available, else PlanCtlCut.ctl_bal_weight
                                                    $balanceWeight = $isScrap
                                                        ? 0
                                                        : ($underProductionCut
                                                            ? $underProductionCut->bal_weight
                                                            : $cut->ctl_bal_weight);
                                                    $packets = $underProductionCut
                                                        ? $underProductionCut->packets ?? 0
                                                        : 0;
                                                    $qtyPerPacket = $underProductionCut
                                                        ? $underProductionCut->qty_per_packet ?? 0
                                                        : 0;
                                                @endphp
                                                <tr data-dependent-cut="{{ $cut->cut_width }}"
                                                    class="{{ $isScrap ? 'scrap-row' : ($isCompleted ? 'fully-used' : '') }}">
                                                    <td>{{ number_format($cut->cut_width, 2) }}</td>
                                                    <td>{{ number_format($cut->cut_length, 2) }}</td>
                                                    <td class="qty">{{ $cut->quantity }}</td>
                                                    <td class="prod-weight">{{ number_format($cut->weight, 3) }}</td>
                                                    <td>
                                                        <input type="hidden" name="ctl_cut_id[]"
                                                            value="{{ $cut->ctl_cut_id }}">
                                                        <input type="hidden" name="ctl_qty[]"
                                                            value="{{ $cut->quantity }}">
                                                        <input type="hidden" name="ctl_process_id[]"
                                                            value="{{ $process->process_id }}">
                                                        @if ($isCompleted || $isScrap || $status != 'Under Production')
                                                            <input type="hidden" name="ctl_prod_qty[]"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}">
                                                            <input type="number" class="form-control curr-qty"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}"
                                                                step="1" min="0" disabled
                                                                data-total-qty="{{ $cut->quantity }}"
                                                                data-total-weight="{{ $cut->weight }}"
                                                                data-saved-qty="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}">
                                                        @else
                                                            <input type="number" class="form-control curr-qty"
                                                                name="ctl_prod_qty[]"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}"
                                                                step="1" min="0"
                                                                data-total-qty="{{ $cut->quantity }}"
                                                                data-total-weight="{{ $cut->weight }}"
                                                                data-saved-qty="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}">
                                                        @endif
                                                        <div class="error-message"
                                                            id="ctl-error-{{ $p }}-{{ $j }}"></div>
                                                        <div class="success-message"
                                                            id="ctl-success-{{ $p }}-{{ $j }}">
                                                            Completed!</div>
                                                    </td>
                                                    <td class="curr-weight">
                                                        {{ number_format($underProductionCut ? $underProductionCut->prod_weight : 0, 3) }}
                                                    </td>
                                                    <td class="bal-weight">{{ number_format($balanceWeight, 3) }}</td>
                                                    <td>
                                                        <div class="declare-balance">
                                                            <label><input type="checkbox" class="declare-radio"
                                                                    name="ctl_scrap[]" value="{{ $cut->ctl_cut_id }}"
                                                                    data-process-id="{{ $p }}"
                                                                    data-process-type="ctl"
                                                                    data-dimension-index="{{ $j }}"
                                                                    {{ $isScrap ? 'checked' : '' }}
                                                                    {{ $isCompleted ? 'disabled' : '' }}> Scrap</label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if ($isCompleted || $isScrap || $status != 'Under Production')
                                                            <input type="hidden" name="ctl_packets[]"
                                                                value="{{ $packets }}">
                                                            <input type="number" class="form-control num-packets"
                                                                value="{{ $packets }}" step="1"
                                                                min="0" disabled
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="ctl"
                                                                data-dimension-index="{{ $j }}">
                                                        @else
                                                            <input type="number" class="form-control num-packets"
                                                                name="ctl_packets[]" value="{{ $packets }}"
                                                                step="1" min="0"
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="ctl"
                                                                data-dimension-index="{{ $j }}">
                                                        @endif
                                                        <div class="error-message"
                                                            id="ctl-packets-error-{{ $p }}-{{ $j }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if ($isCompleted || $isScrap || $status != 'Under Production')
                                                            <input type="hidden" name="ctl_qty_per_packet[]"
                                                                value="{{ $qtyPerPacket }}">
                                                            <input type="number" class="form-control qty-per-packet"
                                                                value="{{ $qtyPerPacket }}" step="1"
                                                                min="0" disabled
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="ctl"
                                                                data-dimension-index="{{ $j }}">
                                                        @else
                                                            <input type="number" class="form-control qty-per-packet"
                                                                name="ctl_qty_per_packet[]" value="{{ $qtyPerPacket }}"
                                                                step="1" min="0"
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="ctl"
                                                                data-dimension-index="{{ $j }}">
                                                        @endif
                                                        <div class="error-message"
                                                            id="ctl-qty-per-packet-error-{{ $p }}-{{ $j }}">
                                                        </div>
                                                    </td>
                                                    <td class="packet-details"
                                                        data-dimension-index="{{ $j }}">
                                                        @if ($packets > 0 && $qtyPerPacket > 0 && ($underProductionCut && $underProductionCut->prod_qty > 0))
                                                            @php
                                                                $currentQty = $underProductionCut
                                                                    ? $underProductionCut->prod_qty
                                                                    : 0;
                                                                $packedQty = $packets * $qtyPerPacket;
                                                                $remainingQty = $currentQty - $packedQty;
                                                                $idealNumPackets =
                                                                    $qtyPerPacket > 0
                                                                        ? ceil($currentQty / $qtyPerPacket)
                                                                        : 0;
                                                                $fullPacketsPossible = floor(
                                                                    $currentQty / $qtyPerPacket,
                                                                );
                                                                $fullPackets = min($fullPacketsPossible, $packets);
                                                                $remainingQtyWithinPackets =
                                                                    $currentQty - $fullPackets * $qtyPerPacket;
                                                                $packetsUsed =
                                                                    $fullPackets +
                                                                    ($remainingQtyWithinPackets > 0 &&
                                                                    $fullPackets < $packets
                                                                        ? 1
                                                                        : 0);
                                                            @endphp
                                                            <ul class="mb-0 ps-3">
                                                                @if ($fullPackets > 0)
                                                                    <li>{{ $fullPackets }}
                                                                        packet{{ $fullPackets > 1 ? 's' : '' }} of
                                                                        {{ $qtyPerPacket }}</li>
                                                                @endif
                                                                @if ($remainingQtyWithinPackets > 0 && $fullPackets < $packets)
                                                                    <li>1 packet of {{ $remainingQtyWithinPackets }}</li>
                                                                @endif
                                                                @if ($packets < $idealNumPackets)
                                                                    <li class="text-danger">Error: Number of packets
                                                                        ({{ $packets }}) is less than required
                                                                        ({{ $idealNumPackets }}) for {{ $currentQty }}
                                                                        qty</li>
                                                                @elseif ($remainingQty > 0)
                                                                    <li>Remaining qty: {{ $remainingQty }}</li>
                                                                    <li class="text-danger">Set packets to
                                                                        {{ $idealNumPackets }} for full qty</li>
                                                                @elseif ($remainingQty <= 0 && $packetsUsed < $packets)
                                                                    <li class="text-danger">{{ $packets - $packetsUsed }}
                                                                        packet{{ $packets - $packetsUsed > 1 ? 's' : '' }}
                                                                        not used</li>
                                                                    <li class="text-danger">Set packets to
                                                                        {{ $packetsUsed }} for full qty</li>
                                                                @endif
                                                            </ul>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                </tr>
                                                <?php $j++; ?>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="3">Total</th>
                                                <th id="ctlTotalWeight-{{ $process->process_id }}">
                                                    {{ number_format($process->ctlCuts->sum('weight'), 3) }}</th>
                                                <th colspan="7"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        @endif
                        <?php $p++; ?>
                    @endforeach

                    @if ($status === 'Under Production')
                        <div class="save-plan-container">
                            <button type="submit" class="btn btn-primary btn-sm" id="savePlan">Save Plan</button>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            $(document).ready(function() {
                let netWeight = parseFloat($('#netWeight').val()) || 10.000;
                let totalUsedWeight = 0.000;
                let isPlanModified = false;

                function updateRowHighlight($row, processType, processId, dimensionIndex) {
                    const declareStatus = localStorage.getItem(
                        `declare_${processType}_${processId}_${dimensionIndex}`) || '';
                    const isScrap = declareStatus === 'scrap';
                    $row.removeClass('scrap-row fully-used');
                    if (isScrap) {
                        $row.addClass('scrap-row');
                    }
                }

                function disableRow($row, processType, processId, dimensionIndex) {
                    const $currQtyInput = $row.find(`input[name="${processType}_prod_qty[]"]`).filter(
                        ':not([type="hidden"])');
                    const $scrapRadio = $row.find('.declare-radio[value="scrap"]');
                    const $packetsInput = $row.find(`input[name="${processType}_packets[]"]`).filter(
                        ':not([type="hidden"])');
                    const $qtyPerPacketInput = $row.find(`input[name="${processType}_qty_per_packet[]"]`).filter(
                        ':not([type="hidden"])');
                    $currQtyInput.prop('disabled', true);
                    $scrapRadio.prop('disabled', true);
                    $packetsInput.prop('disabled', true);
                    $qtyPerPacketInput.prop('disabled', true);
                }

                function updateScrapRadioState($row, processType, processId, dimensionIndex, quantity, totalQty) {
                    const $scrapRadio = $row.find('.declare-radio[value="scrap"]');
                    const isPlanSaved = localStorage.getItem(`plan_saved_${processId}_${dimensionIndex}`) === 'true';
                    if (quantity >= totalQty && totalQty > 0) {
                        $scrapRadio.prop('disabled', true);
                        localStorage.setItem(`qty_completed_${processType}_${processId}_${dimensionIndex}`, 'true');
                    } else if (!isPlanSaved) {
                        $scrapRadio.prop('disabled', false);
                        localStorage.removeItem(`qty_completed_${processType}_${processId}_${dimensionIndex}`);
                    }
                }

                function updatePacketDetails(processId, dimensionIndex) {
                    const $row = $(`#ctlCutsTable-${processId} tbody tr`).eq(dimensionIndex);
                    if (!$row.length) {
                        console.error(`Row not found for processId=${processId}, dimensionIndex=${dimensionIndex}`);
                        return;
                    }

                    const currentQty = parseInt($row.find('input[name="ctl_prod_qty[]"]').val()) || 0;
                    const numPackets = parseInt($row.find('.num-packets').val()) || 0;
                    const qtyPerPacket = parseInt($row.find('.qty-per-packet').val()) || 0;
                    const $packetDetailsCell = $row.find(`.packet-details[data-dimension-index="${dimensionIndex}"]`);

                    console.log(
                        `Updating packet details: processId=${processId}, dimensionIndex=${dimensionIndex}, currentQty=${currentQty}, numPackets=${numPackets}, qtyPerPacket=${qtyPerPacket}`
                    );

                    $packetDetailsCell.empty();

                    if (currentQty <= 0 || numPackets <= 0 || qtyPerPacket <= 0) {
                        $packetDetailsCell.text('-');
                        localStorage.setItem(`packet_details_ctl_${processId}_${dimensionIndex}`, '-');
                        console.log(`Packet details set to '-' due to invalid inputs`);
                        return;
                    }

                    const packedQty = numPackets * qtyPerPacket;
                    const remainingQty = currentQty - packedQty;
                    const idealNumPackets = Math.ceil(currentQty / qtyPerPacket);

                    const fullPacketsPossible = Math.floor(currentQty / qtyPerPacket);
                    const fullPackets = Math.min(fullPacketsPossible, numPackets);
                    const remainingQtyWithinPackets = currentQty - (fullPackets * qtyPerPacket);

                    let packetsUsed = fullPackets;
                    if (remainingQtyWithinPackets > 0 && fullPackets < numPackets) {
                        packetsUsed += 1;
                    }

                    let $ul = $('<ul class="mb-0 ps-3"></ul>');

                    if (fullPackets > 0) {
                        $ul.append(`<li>${fullPackets} packet${fullPackets > 1 ? 's' : ''} of ${qtyPerPacket}</li>`);
                    }

                    if (remainingQtyWithinPackets > 0 && fullPackets < numPackets) {
                        $ul.append(`<li>1 packet of ${remainingQtyWithinPackets}</li>`);
                    }

                    if (numPackets < idealNumPackets) {
                        $ul.append(
                            `<li class="text-danger">Error: Number of packets (${numPackets}) is less than required (${idealNumPackets}) for ${currentQty} qty</li>`
                        );
                    } else if (remainingQty > 0) {
                        $ul.append(`<li>Remaining qty: ${remainingQty}</li>`);
                        $ul.append(`<li class="text-danger">Set packets to ${idealNumPackets} for full qty</li>`);
                    } else if (remainingQty <= 0 && packetsUsed < numPackets) {
                        const unusedPackets = numPackets - packetsUsed;
                        $ul.append(
                            `<li class="text-danger">${unusedPackets} packet${unusedPackets > 1 ? 's' : ''} not used</li>`
                        );
                        $ul.append(`<li class="text-danger">Set packets to ${packetsUsed} for full qty</li>`);
                    }

                    if ($ul.children().length) {
                        $packetDetailsCell.append($ul);
                        localStorage.setItem(`packet_details_ctl_${processId}_${dimensionIndex}`, $packetDetailsCell
                            .html());
                    } else {
                        $packetDetailsCell.text('-');
                        localStorage.setItem(`packet_details_ctl_${processId}_${dimensionIndex}`, '-');
                    }

                    console.log('Packet details updated with <ul>');
                }

                function validatePackets($input, $row, pIndex, dimensionIndex) {
                    const packets = parseInt($input.val()) || 0;
                    const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])');
                    const qty = parseInt($qtyInput.val()) || 0;
                    const qtyPerPacket = parseInt($row.find('.qty-per-packet').val()) || 0;
                    const $errorDiv = $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`);
                    const idealNumPackets = qtyPerPacket > 0 ? Math.ceil(qty / qtyPerPacket) : 0;
                    if (qty > 0 && packets <= 0) {
                        $errorDiv.text('Packets must be greater than 0 when quantity is entered.').show();
                        return false;
                    } else if (qty > 0 && packets < idealNumPackets) {
                        $errorDiv.hide();
                        return false;
                    } else if (packets > 0 && qtyPerPacket <= 0) {
                        $errorDiv.hide();
                        return false;
                    } else {
                        $errorDiv.hide();
                        return true;
                    }
                }

                function validateQtyPerPacket($input, $row, pIndex, dimensionIndex) {
                    const qtyPerPacket = parseInt($input.val()) || 0;
                    const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])');
                    const qty = parseInt($qtyInput.val()) || 0;
                    const $errorDiv = $(`#ctl-qty-per-packet-error-${pIndex}-${dimensionIndex}`);
                    if (qty > 0 && qtyPerPacket <= 0) {
                        $errorDiv.hide();
                        return false;
                    } else {
                        $errorDiv.hide();
                        return true;
                    }
                }

                function loadScrapAndDispatchStatus() {
                    $('[data-process-type]').each(function() {
                        const processId = $(this).data('process-id');
                        const processType = $(this).data('process-type');
                        const pIndex = $(this).attr('id').split('-')[2];
                        $(`#${processType}CutsTable-${processId} tbody tr`).each(function(index) {
                            const $row = $(this);
                            const $packetsInput = $(
                                `#${processType}CutsTable-${processId} .num-packets[data-dimension-index="${index}"]`
                            );
                            const $qtyPerPacketInput = $(
                                `#${processType}CutsTable-${processId} .qty-per-packet[data-dimension-index="${index}"]`
                            );
                            const $scrapRadio = $(
                                `#${processType}CutsTable-${processId} .declare-radio[data-dimension-index="${index}"][value="scrap"]`
                            );
                            const $qtyInput = $row.find(`input[name="${processType}_prod_qty[]"]`)
                                .filter(':not([type="hidden"])');
                            const $hiddenQtyInput = $row.find(
                                `input[name="${processType}_prod_qty[]"][type="hidden"]`);
                            const $grossWeightInput = $(
                                `#${processType}CutsTable-${processId} .gross-weight[data-dimension-index="${index}"]`
                            );
                            let currentQty = parseInt($qtyInput.val()) || 0;
                            const totalQty = parseFloat($qtyInput.data('total-qty')) || 0;
                            const savedQty = localStorage.getItem(`saved_qty_${pIndex}_${index}`);
                            const declareStatus = localStorage.getItem(
                                `declare_${processType}_${pIndex}_${index}`) || '';
                            const isPlanSaved = localStorage.getItem(
                                `plan_saved_${pIndex}_${index}`) === 'true';

                            console.log(
                                `Process ${processType}, pIndex ${pIndex}, Row ${index}: currentQty=${currentQty}, savedQty=${savedQty}, totalQty=${totalQty}, isPlanSaved=${isPlanSaved}`
                            );

                            if (isPlanSaved && savedQty !== null && !isNaN(parseFloat(savedQty))) {
                                currentQty = parseFloat(savedQty);
                                $qtyInput.val(currentQty).data('saved-qty', currentQty);
                                if ($hiddenQtyInput.length) {
                                    $hiddenQtyInput.val(currentQty);
                                }
                            }

                            if (declareStatus === 'scrap') {
                                $scrapRadio.prop('checked', true);
                            }

                            updateScrapRadioState($row, processType, pIndex, index, currentQty,
                                totalQty);

                            if (isPlanSaved && currentQty >= totalQty && totalQty > 0) {
                                disableRow($row, processType, pIndex, index);
                            }

                            if ($grossWeightInput.length) {
                                const savedGrossWeight = localStorage.getItem(
                                    `gross_weight_${processType}_${pIndex}_${index}`) || '0.000';
                                $grossWeightInput.val(parseFloat(savedGrossWeight).toFixed(3));
                            }

                            if ($packetsInput.length && processType === 'ctl') {
                                const savedPackets = localStorage.getItem(
                                    `packets_${processType}_${pIndex}_${index}`) || '0';
                                $packetsInput.val(parseInt(savedPackets));
                                $row.find(`input[name="${processType}_packets[]"][type="hidden"]`).val(
                                    parseInt(savedPackets));
                            }

                            if ($qtyPerPacketInput.length && processType === 'ctl') {
                                const savedQtyPerPacket = localStorage.getItem(
                                    `qty_per_packet_${processType}_${pIndex}_${index}`) || '0';
                                $qtyPerPacketInput.val(parseInt(savedQtyPerPacket));
                                $row.find(
                                        `input[name="${processType}_qty_per_packet[]"][type="hidden"]`)
                                    .val(parseInt(savedQtyPerPacket));
                            }

                            updateWeights($row, currentQty, processType, pIndex, index, processId);
                            if (processType === 'ctl') {
                                const savedPacketDetails = localStorage.getItem(
                                    `packet_details_ctl_${processId}_${index}`);
                                const $packetDetailsCell = $row.find(
                                    `.packet-details[data-dimension-index="${index}"]`);
                                if (savedPacketDetails && savedPacketDetails !== '-') {
                                    $packetDetailsCell.html(savedPacketDetails);
                                    console.log(
                                        `Restored packet details for processId=${processId}, index=${index}: ${savedPacketDetails}`
                                    );
                                } else {
                                    updatePacketDetails(processId, index);
                                }
                            }
                        });
                    });
                }

                $('.num-packets').on('blur', function() {
                    const $input = $(this);
                    const processId = $input.data('process-id');
                    const processType = $input.data('process-type');
                    const dimensionIndex = $input.data('dimension-index');
                    const $row = $input.closest('tr');
                    const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                    let packets = parseInt($input.val()) || 0;
                    if (packets < 0) {
                        packets = 0;
                        $input.val('0');
                    }
                    localStorage.setItem(`packets_${processType}_${pIndex}_${dimensionIndex}`, packets);
                    $input.closest('tr').find(`input[name="${processType}_packets[]"][type="hidden"]`).val(
                        packets);
                    isPlanModified = true;
                    validatePackets($input, $row, pIndex, dimensionIndex);
                    updatePacketDetails(processId, dimensionIndex);
                });

                $('.qty-per-packet').on('blur', function() {
                    const $input = $(this);
                    const processId = $input.data('process-id');
                    const processType = $input.data('process-type');
                    const dimensionIndex = $input.data('dimension-index');
                    const $row = $input.closest('tr');
                    const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                    let qtyPerPacket = parseInt($input.val()) || 0;
                    if (qtyPerPacket < 0) {
                        qtyPerPacket = 0;
                        $input.val('0');
                    }
                    localStorage.setItem(`qty_per_packet_${processType}_${pIndex}_${dimensionIndex}`,
                        qtyPerPacket);
                    $input.closest('tr').find(`input[name="${processType}_qty_per_packet[]"][type="hidden"]`)
                        .val(qtyPerPacket);
                    isPlanModified = true;
                    validateQtyPerPacket($input, $row, pIndex, dimensionIndex);
                    updatePacketDetails(processId, dimensionIndex);
                });

                $('.gross-weight').on('blur', function() {
                    const $input = $(this);
                    const processId = $input.data('process-id');
                    const processType = $input.data('process-type');
                    const dimensionIndex = $input.data('dimension-index');
                    const pIndex = $input.closest('.process-section').attr('id').split('-')[2];
                    let grossWeight = parseFloat($input.val()) || 0;
                    if (grossWeight < 0) {
                        grossWeight = 0;
                        $input.val('0.000');
                    }
                    localStorage.setItem(`gross_weight_${processType}_${pIndex}_${dimensionIndex}`, grossWeight
                        .toFixed(3));
                    isPlanModified = true;
                    updateCoilDetailsBalanceWeights();
                });

                $('.declare-radio').change(function() {
                    const $radio = $(this);
                    const processId = $radio.data('process-id');
                    const processType = $radio.data('process-type');
                    const dimensionIndex = $radio.data('dimension-index');
                    const declareValue = $radio.val();
                    const $row = $radio.closest('tr');

                    localStorage.setItem(`declare_${processType}_${processId}_${dimensionIndex}`, declareValue);
                    isPlanModified = true;
                    updateRowHighlight($row, processType, processId, dimensionIndex);
                    updateCoilDetailsBalanceWeights();
                    if (processType === 'ctl') {
                        updatePacketDetails($row.closest('.process-section').data('process-id'),
                            dimensionIndex);
                    }
                });

                function updateUsedWeight() {
                    let coilBalanceWeight = 0;
                    $('[data-process-type="crs"]').each(function() {
                        const processId = $(this).data('process-id');
                        const pIndex = $(this).attr('id').split('-')[2];
                        $(`#crsCutsTable-${processId} tbody tr`).each(function(index) {
                            const declareStatus = localStorage.getItem(
                                `declare_crs_${pIndex}_${index}`) || '';
                            const isScrap = declareStatus === 'scrap';
                            if (!isScrap) {
                                const balWeight = parseFloat($(this).find('.bal-weight').text()) || 0;
                                coilBalanceWeight += balWeight;
                            }
                        });
                    });
                    $('[data-process-type="ctl"]').each(function() {
                        const processId = $(this).data('process-id');
                        const pIndex = $(this).attr('id').split('-')[2];
                        const isDependent = $(this).find('.alert').text().includes('Dependent');
                        if (!isDependent) {
                            $(`#ctlCutsTable-${processId} tbody tr`).each(function(index) {
                                const declareStatus = localStorage.getItem(
                                    `declare_ctl_${pIndex}_${index}`) || '';
                                const isScrap = declareStatus === 'scrap';
                                if (!isScrap) {
                                    const balWeight = parseFloat($(this).find('.bal-weight').text()) ||
                                        0;
                                    coilBalanceWeight += balWeight;
                                }
                            });
                        }
                    });
                    coilBalanceWeight = Math.min(coilBalanceWeight, netWeight);
                    $('#coilBalanceWeight').val(coilBalanceWeight.toFixed(3));
                }

                function updateCoilDetailsBalanceWeights() {
                    let crsTotalBalanceWeight = 0;
                    $('[data-process-type="crs"]').each(function() {
                        const processId = $(this).data('process-id');
                        const id = $(this).attr('id');
                        if (!id) {
                            console.error('CRS section missing id attribute:', this);
                            return true;
                        }
                        const pIndex = id.split('-')[2];
                        let processBalanceWeight = 0;
                        $(`#crsCutsTable-${processId} tbody tr`).each(function(index) {
                            const $row = $(this);
                            const balWeight = parseFloat($row.find('.bal-weight').text()) || 0;
                            const declareStatus = localStorage.getItem(
                                `declare_crs_${pIndex}_${index}`) || '';
                            const isScrap = declareStatus === 'scrap';
                            if (!isScrap) {
                                processBalanceWeight += balWeight;
                            }
                            console.log(
                                `CRS Process ${processId}, Row ${index}: balWeight=${balWeight}, isScrap=${isScrap}, processBalanceWeight=${processBalanceWeight}`
                            );
                        });
                        $(`#crs-process-balance-${processId}`).text(processBalanceWeight.toFixed(3));
                        crsTotalBalanceWeight += processBalanceWeight;
                        console.log(
                            `CRS Process ${processId}: processBalanceWeight=${processBalanceWeight}, crsTotalBalanceWeight=${crsTotalBalanceWeight}`
                        );
                    });
                    $('#crsBalanceWeight1').val(crsTotalBalanceWeight.toFixed(3));

                    let ctlTotalBalanceWeight = 0;
                    $('[data-process-type="ctl"]').each(function() {
                        const processId = $(this).data('process-id');
                        const id = $(this).attr('id');
                        if (!id) {
                            console.error('CTL section missing id attribute:', this);
                            return true;
                        }
                        const pIndex = id.split('-')[2];
                        let processBalanceWeight = 0;
                        $(`#ctlCutsTable-${processId} tbody tr`).each(function(index) {
                            const $row = $(this);
                            const balWeight = parseFloat($row.find('.bal-weight').text()) || 0;
                            const declareStatus = localStorage.getItem(
                                `declare_ctl_${pIndex}_${index}`) || '';
                            const isScrap = declareStatus === 'scrap';
                            if (!isScrap) {
                                processBalanceWeight += balWeight;
                            }
                            console.log(
                                `CTL Process ${processId}, Row ${index}: balWeight=${balWeight}, isScrap=${isScrap}, processBalanceWeight=${processBalanceWeight}`
                            );
                        });
                        $(`#ctl-process-balance-${processId}`).text(processBalanceWeight.toFixed(3));
                        ctlTotalBalanceWeight += processBalanceWeight;
                        console.log(
                            `CTL Process ${processId}: processBalanceWeight=${processBalanceWeight}, ctlTotalBalanceWeight=${ctlTotalBalanceWeight}`
                        );
                    });
                    $('#ctlBalanceWeight').val(ctlTotalBalanceWeight.toFixed(3));

                    updateUsedWeight();
                    console.log(
                        `Final CRS Balance Weight: ${crsTotalBalanceWeight}, CTL Balance Weight: ${ctlTotalBalanceWeight}`
                    );
                }

                function updateWeights($parent, quantity, processType, pIndex, rowIndex, processId) {
                    const $input = $parent.find(`input[name="${processType}_prod_qty[]"]`).filter(
                        ':not([type="hidden"])');
                    const $hiddenInput = $parent.find(`input[name="${processType}_prod_qty[]"][type="hidden"]`);
                    const totalQty = parseFloat($input.data('total-qty')) || 0;
                    const totalWeight = parseFloat($input.data('total-weight')) || 0;

                    const currentWeight = totalQty > 0 ? (quantity / totalQty) * totalWeight : 0;
                    const balWeight = totalQty > 0 ? Math.max(0, totalWeight - currentWeight) : totalWeight;

                    $parent.find('.curr-weight').text(currentWeight.toFixed(3));
                    $parent.find('.bal-weight').text(balWeight.toFixed(3));
                    if ($hiddenInput.length) {
                        $hiddenInput.val(quantity);
                    }

                    const $scrapRadio = $parent.find('.declare-radio[value="scrap"]');
                    updateScrapRadioState($parent, processType, pIndex, rowIndex, quantity, totalQty);

                    let processTotalWeight = 0;
                    $(`#${processType}CutsTable-${processId} .curr-weight`).each(function() {
                        processTotalWeight += parseFloat($(this).text()) || 0;
                    });
                    $(`#${processType}TotalWeight-${processId}`).text(processTotalWeight.toFixed(3));

                    totalUsedWeight = 0;
                    $('.curr-weight').each(function() {
                        totalUsedWeight += parseFloat($(this).text()) || 0;
                    });

                    if (quantity >= totalQty && totalQty > 0) {
                        $(`#${processType}-success-${pIndex}-${rowIndex}`).show();
                        $parent.addClass('fully-used');
                    } else {
                        $(`#${processType}-success-${pIndex}-${rowIndex}`).hide();
                        $parent.removeClass('fully-used');
                    }

                    updateCoilDetailsBalanceWeights();
                    updateRowHighlight($parent, processType, pIndex, rowIndex);
                    if (processType === 'ctl') {
                        updatePacketDetails(processId, rowIndex);
                    }
                    console.log(
                        `Updated ${processType} Row ${rowIndex}: currentQty=${quantity}, currentWeight=${currentWeight.toFixed(3)}, balWeight=${balWeight.toFixed(3)}`
                    );
                }

                function validateQuantity($input, $parent, totalQty, savedQty, pIndex, processType, rowIndex,
                    processId) {
                    let quantity = parseFloat($input.val()) || 0;
                    quantity = Math.floor(quantity);
                    let isValid = true;

                    if (quantity < 0) {
                        $input.val(0);
                        quantity = 0;
                        $(`#${processType}-error-${pIndex}-${rowIndex}`).text('Qty cannot be negative.').show();
                        isValid = false;
                    } else if (quantity < savedQty) {
                        $input.val(savedQty);
                        quantity = savedQty;
                        $(`#${processType}-error-${pIndex}-${rowIndex}`).text(
                            `Qty cannot be less than saved (${savedQty}).`).show();
                        isValid = false;
                    } else if (processType === 'crs' && quantity > totalQty) {
                        $input.val(totalQty);
                        quantity = totalQty;
                        $(`#${processType}-error-${pIndex}-${rowIndex}`).text(
                            `Qty cannot exceed cut quantity (${totalQty}).`).show();
                        isValid = false;
                    } else {
                        $(`#${processType}-error-${pIndex}-${rowIndex}`).hide();
                    }

                    if (isValid) {
                        updateWeights($parent, quantity, processType, pIndex, rowIndex, processId);
                        const currentSavedQty = parseFloat($input.data('saved-qty')) || 0;
                        if (quantity !== currentSavedQty) {
                            isPlanModified = true;
                        }
                        localStorage.setItem(`saved_qty_${pIndex}_${rowIndex}`, quantity);
                    }

                    if (processType === 'ctl' && isValid) {
                        const $packetsInput = $parent.find('.num-packets');
                        const $qtyPerPacketInput = $parent.find('.qty-per-packet');
                        const packets = parseInt($packetsInput.val()) || 0;
                        const qtyPerPacket = parseInt($qtyPerPacketInput.val()) || 0;
                        const idealNumPackets = qtyPerPacket > 0 ? Math.ceil(quantity / qtyPerPacket) : 0;

                        if (quantity > 0 && qtyPerPacket > 0 && packets < idealNumPackets) {
                            $(`#ctl-packets-error-${pIndex}-${rowIndex}`).text(
                                `Number of packets (${packets}) is less than required (${idealNumPackets}) for ${quantity} qty.`
                            ).show();
                            alert(
                                `Number of packets (${packets}) is less than required (${idealNumPackets}) for ${quantity} qty in CTL process (ID: ${processId}, Row: ${rowIndex + 1}). Please adjust the number of packets.`
                            );
                            isValid = false;
                        } else if (quantity > 0 && packets > 0 && qtyPerPacket <= 0) {
                            $(`#ctl-qty-per-packet-error-${pIndex}-${rowIndex}`).text(
                                'Quantity per packet must be greater than 0 when quantity and packets are entered.'
                            ).show();
                            alert(
                                `Quantity per packet must be greater than 0 for ${quantity} qty in CTL process (ID: ${processId}, Row: ${rowIndex + 1}). Please adjust the quantity per packet.`
                            );
                            isValid = false;
                        } else {
                            $(`#ctl-packets-error-${pIndex}-${rowIndex}`).hide();
                            $(`#ctl-qty-per-packet-error-${pIndex}-${rowIndex}`).hide();
                        }
                        updatePacketDetails(processId, rowIndex);
                    }

                    return isValid;
                }

                $('input[name="crs_prod_qty[]"], input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])').on(
                    'blur',
                    function() {
                        const $input = $(this);
                        const $parent = $input.closest('tr');
                        const totalQty = parseFloat($input.data('total-qty')) || 0;
                        const savedQty = parseFloat($input.data('saved-qty')) || 0;
                        const processId = $parent.closest('.process-section').data('process-id');
                        const processType = $parent.closest('.process-section').data('process-type');
                        const pIndex = $parent.closest('.process-section').attr('id').split('-')[2];
                        const rowIndex = $parent.index();

                        validateQuantity($input, $parent, totalQty, savedQty, pIndex, processType, rowIndex,
                            processId);
                    });

                $('input[name="crs_prod_qty[]"], input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])').on(
                    'keypress',
                    function(e) {
                        if (e.which === 13) {
                            e.preventDefault();
                            const $input = $(this);
                            const $parent = $input.closest('tr');
                            const totalQty = parseFloat($input.data('total-qty')) || 0;
                            const savedQty = parseFloat($input.data('saved-qty')) || 0;
                            const processId = $parent.closest('.process-section').data('process-id');
                            const processType = $parent.closest('.process-section').data('process-type');
                            const pIndex = $parent.closest('.process-section').attr('id').split('-')[2];
                            const rowIndex = $parent.index();

                            validateQuantity($input, $parent, totalQty, savedQty, pIndex, processType, rowIndex,
                                processId);
                        }
                    });

                $('#productionForm').on('submit', function(e) {
                    let isValid = true;
                    const prodQtys = $('input[name="crs_prod_qty[]"]').filter(':not([type="hidden"])');
                    for (let qty of prodQtys) {
                        const $qty = $(qty);
                        const totalQty = parseFloat($qty.data('total-qty')) || 0;
                        const value = parseFloat($qty.val()) || 0;
                        if (value < 0) {
                            e.preventDefault();
                            alert('Production quantities cannot be negative.');
                            return;
                        }
                        if (value > totalQty) {
                            e.preventDefault();
                            alert(`CRS production quantity cannot exceed cut quantity (${totalQty}).`);
                            return;
                        }
                    }
                    const packetInputs = $('input[name="ctl_packets[]"]').filter(':not([type="hidden"])');
                    for (let i = 0; i < packetInputs.length; i++) {
                        const $packet = $(packetInputs[i]);
                        const value = parseInt($packet.val()) || 0;
                        const $row = $packet.closest('tr');
                        const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(
                            ':not([type="hidden"])');
                        const qty = parseInt($qtyInput.val()) || 0;
                        const $qtyPerPacket = $row.find('input[name="ctl_qty_per_packet[]"]').filter(
                            ':not([type="hidden"])');
                        const qtyPerPacket = parseInt($qtyPerPacket.val()) || 0;
                        const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                        const dimensionIndex = $packet.data('dimension-index');
                        const idealNumPackets = qtyPerPacket > 0 ? Math.ceil(qty / qtyPerPacket) : 0;

                        if (qty > 0 && value <= 0) {
                            e.preventDefault();
                            $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`).text(
                                'Packets must be greater than 0 when quantity is entered.').show();
                            isValid = false;
                        } else if (qty > 0 && value < idealNumPackets) {
                            e.preventDefault();
                            $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`).text(
                                `Number of packets (${value}) is less than required (${idealNumPackets}) for ${qty} qty.`
                            ).show();
                            isValid = false;
                        } else {
                            $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`).hide();
                        }
                    }
                    const qtyPerPacketInputs = $('input[name="ctl_qty_per_packet[]"]').filter(
                        ':not([type="hidden"])');
                    for (let i = 0; i < qtyPerPacketInputs.length; i++) {
                        const $qtyPerPacket = $(qtyPerPacketInputs[i]);
                        const value = parseInt($qtyPerPacket.val()) || 0;
                        const $row = $qtyPerPacket.closest('tr');
                        const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(
                            ':not([type="hidden"])');
                        const qty = parseInt($qtyInput.val()) || 0;
                        const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                        const dimensionIndex = $qtyPerPacket.data('dimension-index');
                        if (qty > 0 && value <= 0) {
                            e.preventDefault();
                            $(`#ctl-qty-per-packet-error-${pIndex}-${dimensionIndex}`).text(
                                'Quantity per packet must be greater than 0 when quantity is entered.'
                            ).show();
                            isValid = false;
                        } else {
                            $(`#ctl-qty-per-packet-error-${pIndex}-${dimensionIndex}`).hide();
                        }
                    }
                    if (!isValid) {
                        e.preventDefault();
                        alert(
                            'Please ensure all packet counts and quantities per packet are valid. Number of packets must not be less than required, and no empty packets are allowed.'
                        );
                        return;
                    }
                    $('[data-process-type]').each(function() {
                        const pIndex = $(this).attr('id').split('-')[2];
                        const processType = $(this).data('process-type');
                        const processId = $(this).data('process-id');
                        $(`#${processType}CutsTable-${processId} tbody tr`).each(function(index) {
                            localStorage.removeItem(`saved_qty_${pIndex}_${index}`);
                            localStorage.removeItem(
                                `declare_${processType}_${pIndex}_${index}`);
                            localStorage.removeItem(
                                `qty_completed_${processType}_${pIndex}_${index}`);
                            localStorage.setItem(`plan_saved_${pIndex}_${index}`, 'true');
                            if (processType === 'ctl') {
                                updatePacketDetails(processId, index);
                            }
                        });
                    });
                });

                $('.completed-button').on('click', function(e) {
                    let allQtyGreaterThanZero = true;
                    let errorMessages = [];

                    $('input[name="crs_prod_qty[]"]').filter(':not([type="hidden"])').each(function() {
                        const $input = $(this);
                        const qty = parseInt($input.val()) || 0;
                        const totalQty = parseFloat($input.data('total-qty')) || 0;
                        if (qty <= 0) {
                            allQtyGreaterThanZero = false;
                            errorMessages.push(`CRS row with qty ${qty} is not greater than 0.`);
                        }
                    });

                    $('input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])').each(function() {
                        const $input = $(this);
                        const qty = parseInt($input.val()) || 0;
                        const totalQty = parseFloat($input.data('total-qty')) || 0;
                        if (qty <= 0) {
                            allQtyGreaterThanZero = false;
                            errorMessages.push(`CTL row with qty ${qty} is not greater than 0.`);
                        }
                    });

                    if (!allQtyGreaterThanZero) {
                        e.preventDefault();
                        alert('All production quantities must be greater than 0 before marking the plan as Completed.\n\nErrors:\n' +
                            errorMessages.join('\n'));
                        return false;
                    }

                    let allPacketsValid = true;
                    $('input[name="ctl_packets[]"]').filter(':not([type="hidden"])').each(function() {
                        const $packet = $(this);
                        const packets = parseInt($packet.val()) || 0;
                        const $row = $packet.closest('tr');
                        const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(
                            ':not([type="hidden"])');
                        const qty = parseInt($qtyInput.val()) || 0;
                        const $qtyPerPacket = $row.find('input[name="ctl_qty_per_packet[]"]').filter(
                            ':not([type="hidden"])');
                        const qtyPerPacket = parseInt($qtyPerPacket.val()) || 0;
                        const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                        const dimensionIndex = $packet.data('dimension-index');
                        const idealNumPackets = qtyPerPacket > 0 ? Math.ceil(qty / qtyPerPacket) : 0;

                        if (qty > 0 && packets <= 0) {
                            allPacketsValid = false;
                            $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`).text(
                                'Packets must be greater than 0 when quantity is entered.').show();
                            errorMessages.push(
                                `CTL row (Process ${pIndex}, Row ${dimensionIndex + 1}): Packets must be greater than 0 for qty ${qty}.`
                            );
                        } else if (qty > 0 && packets < idealNumPackets) {
                            allPacketsValid = false;
                            $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`).text(
                                `Number of packets (${packets}) is less than required (${idealNumPackets}) for ${qty} qty.`
                            ).show();
                            errorMessages.push(
                                `CTL row (Process ${pIndex}, Row ${dimensionIndex + 1}): Number of packets (${packets}) is less than required (${idealNumPackets}) for ${qty} qty.`
                            );
                        }
                    });

                    $('input[name="ctl_qty_per_packet[]"]').filter(':not([type="hidden"])').each(function() {
                        const $qtyPerPacket = $(this);
                        const qtyPerPacket = parseInt($qtyPerPacket.val()) || 0;
                        const $row = $qtyPerPacket.closest('tr');
                        const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(
                            ':not([type="hidden"])');
                        const qty = parseInt($qtyInput.val()) || 0;
                        const $packets = $row.find('input[name="ctl_packets[]"]').filter(
                            ':not([type="hidden"])');
                        const packets = parseInt($packets.val()) || 0;
                        const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                        const dimensionIndex = $qtyPerPacket.data('dimension-index');

                        if (qty > 0 && qtyPerPacket <= 0 && packets > 0) {
                            allPacketsValid = false;
                            $(`#ctl-qty-per-packet-error-${pIndex}-${dimensionIndex}`).text(
                                'Quantity per packet must be greater than 0 when quantity and packets are entered.'
                            ).show();
                            errorMessages.push(
                                `CTL row (Process ${pIndex}, Row ${dimensionIndex + 1}): Quantity per packet must be greater than 0 for qty ${qty} and ${packets} packets.`
                            );
                        }
                    });

                    if (!allPacketsValid) {
                        e.preventDefault();
                        alert('Please correct the following errors before marking the plan as Completed:\n\n' +
                            errorMessages.join('\n'));
                        return false;
                    }

                    return confirm(
                        'Please confirm all required client and coil details are filled before marking this plan as Completed. Proceed?'
                    );
                });

                $('.reject-client-button, .reject-employee-button').on('click', function() {
                    const rejectType = $(this).data('reason');
                    $('#reject_type').val(rejectType);
                });

                loadScrapAndDispatchStatus();
                updateCoilDetailsBalanceWeights();
            });

            // Prevent form submission on Enter key except for specific inputs
            $(document).on('keypress', ':input:not(textarea)', function(e) {
                if (e.which === 13 && !$(this).hasClass('curr-qty')) {
                    e.preventDefault();
                }
            });

            // Handle window unload to warn about unsaved changes
            window.onbeforeunload = function() {
                if (isPlanModified) {
                    return 'You have unsaved changes. Are you sure you want to leave?';
                }
            };
        </script>
    </div>
@endsection --}}





{{-- PERFECTLY WORK WITH ALL THE WEIGHT AND QTY , BUT UPDATING ONLY ,BUT ALL IS WORKING PERFECTLY AFTER COMPLETED THE PLAN  --}}
@extends('layouts.structure')

@section('title', 'Classic Roof Pvt Ltd')

@section('content')
    @php
        // Map plan status to display-friendly text
        $status = match (strtolower($plan->status ?? 'N/A')) {
            'pending' => 'Pending',
            'approved' => 'Approved',
            'under production' => 'Under Production',
            'completed' => 'Completed',
            'ready to dispatch' => 'Ready to Dispatch',
            'partially dispatched' => 'Partially Dispatched',
            'dispatched' => 'Dispatched',
            default => 'N/A',
        };

        // Convert session error to string
        $sessionError = session('error')
            ? (is_array(session('error'))
                ? implode(', ', array_map('strval', session('error')))
                : session('error'))
            : '';

        // Convert session success to string
        $sessionSuccess = session('success')
            ? (is_array(session('success'))
                ? implode(', ', array_map('strval', session('success')))
                : session('success'))
            : '';

        // Calculate sheets per packet for CTL
        $thickness = $plan->coil->thickness ?? 0.5;
        $maxHeightPerPacket = 400;
        $sheetsPerPacket = $thickness > 0 ? floor($maxHeightPerPacket / $thickness) : 1;

        // Log plan details for debugging
        \Log::info('Plan variables for rendering', [
            'plan_id' => $plan->id ?? 'N/A',
            'status' => $status,
            'client_name' => $plan->client->client_name ?? 'N/A',
            'crr_no' => $plan->coil->crr_no ?? 'N/A',
            'grade_name' => $plan->grade->grade_name ?? 'N/A',
            'inward_code' => $plan->inward->inward_code ?? 'N/A',
            'thickness' => $plan->coil->thickness ?? 'N/A',
            'coil_width' => $plan->coil->width ?? 'N/A',
            'coil_net_weight' => $plan->coil->net_weight ?? 0,
            'crs_bal_weight' => $plan->crs_bal_weight ?? 0,
            'ctl_bal_weight' => $plan->ctl_bal_weight ?? 0,
            'under_production_cuts_count' => $plan->underProductionCuts->count(),
        ]);

        // Width for recreated plans
        $displayWidth = $plan->coil->width ?? 0;
        foreach ($plan->processes as $process) {
            if ($process->process_type === 'crs') {
                if ($process->crsCuts->isNotEmpty()) {
                    // If any 'recreatewidth' is present (non-null), use the first one
                    $firstRecreateWidth = $process->crsCuts->first()->recreatewidth;

                    if ($firstRecreateWidth !== null) {
                        $displayWidth = $firstRecreateWidth;
                    } else {
                        // Sum all cut_widths when recreatewidth is null
                        $displayWidth = $process->crsCuts->sum(function ($cut) {
                            return (float) $cut->cut_width;
                        });
                    }
                    // dd($displayWidth, $process, $process->crsCuts);
                    break;
                }
            } elseif ($process->process_type === 'crs' && $process->crsCuts->isEmpty()) {
                $displayWidth = $process->crsCuts->first()->cut_width ?? $displayWidth;
                //dd($displayWidth,$process,$process->crsCuts);
                break;
            } elseif ($process->process_type === 'ctl' && $process->ctlCuts->isNotEmpty()) {
                $displayWidth = $process->ctlCuts->first()->cut_width ?? $displayWidth;
                //dd($displayWidth,$process,$process->ctlCuts);

                break;
            }
        }
    @endphp

    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $status }} - Plan</title>

        <style>
            .tooltip-box {
                position: absolute;
                background-color: #ffebee;
                color: #c62828;
                padding: 4px 8px;
                border-radius: 6px;
                font-size: 11px;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
                white-space: nowrap;
                z-index: 1000;
                display: none;
                font-family: 'Segoe UI', sans-serif;
                transition: opacity 0.2s ease-in-out;
            }

            .section-title {
                background: #f8f9fa;
                padding: 8px;
                border-left: 5px solid #0d6efd;
            }

            .coil-details {
                background: #e9ecef;
                padding: 10px;
                border-radius: 5px;
            }

            .process-section {
                border: 1px solid #dee2e6;
                padding: 10px;
                border-radius: 5px;
                margin-bottom: 15px;
            }

            .balance-weight {
                font-weight: bold;
                color: #0d6efd;
            }

            .table th {
                background: #f8f9fa;
                position: sticky;
                top: 0;
                z-index: 1;
            }

            .action-buttons {
                display: flex;
                gap: 8px;
                margin-bottom: 15px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .save-plan-container {
                text-align: right;
                margin-top: 20px;
                margin-bottom: 20px;
            }

            .error-message,
            .success-message {
                font-size: 0.8em;
                display: none;
            }

            .error-message {
                color: red;
            }

            .success-message {
                color: green;
            }

            .form-control,
            .form-select {
                font-size: 0.81rem;
                padding: 4px 8px;
                height: auto;
            }

            .form-label {
                font-size: 0.81rem;
                white-space: nowrap;
                margin-bottom: 2px;
            }

            .coil-details [class*="col-"] {
                padding: 0 4px;
            }

            .table {
                font-size: 0.81rem;
                width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
            }

            .table th,
            .table td {
                padding: 8px;
                border: 1px solid #dee2e6;
                vertical-align: middle;
                white-space: nowrap;
                text-align: center;
            }

            .table-responsive {
                max-width: 100%;
                overflow-x: auto;
            }

            .process-section .table tbody {
                display: block;
                max-height: 220px;
                overflow-y: auto;
            }

            .process-section .table thead,
            .process-section .table tbody,
            .process-section .table tfoot {
                display: table;
                width: 100%;
                table-layout: fixed;
            }

            .crs-table th:nth-child(1),
            .crs-table td:nth-child(1) {
                width: 12%;
            }

            .crs-table th:nth-child(2),
            .crs-table td:nth-child(2) {
                width: 10%;
            }

            .crs-table th:nth-child(3),
            .crs-table td:nth-child(3) {
                width: 12%;
            }

            .crs-table th:nth-child(4),
            .crs-table td:nth-child(4) {
                width: 12%;
            }

            .crs-table th:nth-child(5),
            .crs-table td:nth-child(5) {
                width: 12%;
            }

            .crs-table th:nth-child(6),
            .crs-table td:nth-child(6) {
                width: 12%;
            }

            .crs-table th:nth-child(7),
            .crs-table td:nth-child(7) {
                width: 12%;
            }

            .crs-table th:nth-child(8),
            .crs-table td:nth-child(8) {
                width: 18%;
            }

            .ctl-table th:nth-child(1),
            .ctl-table td:nth-child(1) {
                width: 8%;
            }

            .ctl-table th:nth-child(2),
            .ctl-table td:nth-child(2) {
                width: 8%;
            }

            .ctl-table th:nth-child(3),
            .ctl-table td:nth-child(3) {
                width: 8%;
            }

            .ctl-table th:nth-child(4),
            .ctl-table td:nth-child(4) {
                width: 9%;
            }

            .ctl-table th:nth-child(5),
            .ctl-table td:nth-child(5) {
                width: 9%;
            }

            .ctl-table th:nth-child(6),
            .ctl-table td:nth-child(6) {
                width: 9%;
            }

            .ctl-table th:nth-child(7),
            .ctl-table td:nth-child(7) {
                width: 9%;
            }

            .ctl-table th:nth-child(8),
            .ctl-table td:nth-child(8) {
                width: 14%;
            }

            .ctl-table th:nth-child(9),
            .ctl-table td:nth-child(9) {
                width: 10%;
            }

            .ctl-table th:nth-child(10),
            .ctl-table td:nth-child(10) {
                width: 10%;
            }

            .ctl-table th:nth-child(11),
            .ctl-table td:nth-child(11) {
                width: 14%;
            }

            .scrap-row {
                background-color: #f8d7da !important;
            }

            .fully-used {
                background: #d4edda;
            }

            .packet-details {
                white-space: pre-line;
                overflow-wrap: break-word;
                word-break: break-word;
                text-align: center;
                font-size: 0.7rem;
                line-height: 1.2;
                padding: 2px;
                color: red;
            }

            input[type="number"] {
                width: 80px;
                font-size: 0.81rem;
            }

            .declare-balance {
                display: flex;
                justify-content: center;
                gap: 10px;
            }

            .declare-balance label {
                font-size: 0.75rem;
                margin-bottom: 0;
            }

            .button-text {
                display: flex;
                flex-direction: column;
                align-items: center;
                line-height: 1.2;
            }

            .button-text .main-text {
                font-size: 1.1rem;
                font-weight: bold;
            }

            .button-text .sub-text {
                font-size: 0.8rem;
            }

            .text-success {
                color: green;
                font-weight: 500;
            }

            .text-danger {
                color: red;
                font-weight: 500;
            }

            @media (max-width: 768px) {

                .table th,
                .table td {
                    font-size: 0.72rem;
                    padding: 4px;
                }

                .process-section .table tbody {
                    max-height: 120px;
                }

                input[type="number"] {
                    width: 60px;
                }

                .declare-balance {
                    flex-direction: column;
                    gap: 2px;
                }

                .declare-balance label {
                    font-size: 0.7rem;
                }

                .button-text .main-text {
                    font-size: 1rem;
                }

                .button-text .sub-text {
                    font-size: 0.7rem;
                }

                .packet-details {
                    font-size: 0.65rem;
                }
            }

            @media print {

                button,
                .btn,
                .modal,
                .modal-backdrop {
                    display: none !important;
                }

                input.form-control,
                select.form-select {
                    border: none !important;
                    background: transparent !important;
                    padding: 0 !important;
                    font-size: 0.81rem !important;
                }

                .table,
                .process-section .table tbody {
                    max-height: none !important;
                    overflow: visible !important;
                    display: table !important;
                }

                .section-title,
                .coil-details {
                    background: transparent !important;
                    border: none !important;
                }

                .scrap-row {
                    background: #f8d7da !important;
                }

                .declare-balance {
                    display: flex;
                    gap: 10px;
                }

                .packet-details {
                    white-space: pre-line !important;
                    overflow-wrap: break-word !important;
                    word-break: break-word !important;
                    color: red !important;
                }
            }
        </style>
    </head>

    <div class="page-wrapper mt-0">
        <div class="page-content">
            <div class="container py-4 mt-3 mb-4">
                <h2 class="text-center mb-3">{{ $status }} Plan</h2>

                @if ($sessionError)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ htmlspecialchars($sessionError) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($sessionSuccess)
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ htmlspecialchars($sessionSuccess) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="d-flex justify-content-end gap-2 mb-3">
                    @if ($status === 'Pending')
                        <a href="{{ route('plans.approve', $plan->id) }}" class="btn btn-warning btn-sm approve-button"
                            onclick="return confirm('Are you sure you want to approve this plan?')">
                            Approve Plan
                        </a>
                        <button class="btn btn-danger btn-sm reject-client-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_client">
                            Reject by Client
                        </button>
                        <button class="btn btn-danger btn-sm reject-employee-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_employee">
                            Reject by Employee
                        </button>
                    @elseif ($status === 'Approved')
                        <a href="{{ route('plans.underProduction', $plan->id) }}"
                            class="btn btn-success btn-sm start-production-button"
                            onclick="return confirm('Are you sure you want to start production for this plan?')">
                            Start Production
                        </a>
                        <button class="btn btn-danger btn-sm reject-client-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_client">
                            Reject by Client
                        </button>
                        <button class="btn btn-danger btn-sm reject-employee-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_employee">
                            Reject by Employee
                        </button>
                    @elseif ($status === 'Under Production')
                        <button class="btn btn-danger btn-sm reject-client-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_client">
                            Reject by Client
                        </button>
                        <button class="btn btn-danger btn-sm reject-employee-button" data-bs-toggle="modal"
                            data-bs-target="#rejectModal" data-reason="reject_by_employee">
                            Reject by Employee
                        </button>

                        <a href="{{ route('plans.updatePlanStatus', [$plan->id, 'completed']) }}"
                            class="btn btn-success btn-sm completed-button"
                            onclick="return confirm('Please confirm all required client and coil details are filled before marking this plan as Completed. Proceed?')">
                            Mark as Completed
                        </a>
                    @elseif ($status === 'Completed')
                        <a href="{{ route('plans.markReadyToDispatch', $plan->id) }}"
                            class="btn btn-warning btn-sm ready-to-dispatch-button"
                            onclick="return confirm('Are you sure you want to mark this plan as Ready to Dispatch?')">
                            Ready to Dispatch
                        </a>
                    @elseif ($status === 'Ready to Dispatch')
                        <a href="{{ route('plans.updatePlanStatus', [$plan->id, 'partially dispatched']) }}"
                            class="btn btn-info btn-sm partial-dispatched-button"
                            onclick="return confirm('Are you sure you want to mark this plan as Partially Dispatched?')">
                            Mark as Partially Dispatched
                        </a>
                    @elseif ($status === 'Partially Dispatched')
                        <a href="{{ route('plans.updatePlanStatus', [$plan->id, 'dispatched']) }}"
                            class="btn btn-success btn-sm dispatched-button"
                            onclick="return confirm('Are you sure you want to mark this plan as Dispatched?')">
                            Mark as Dispatched
                        </a>
                    @elseif ($status === 'Dispatched')
                        <!--<a href="{{ route('plans.downloadExcel', $plan->id) }}"-->
                        <!--    class="btn btn-primary btn-sm download-excel-button" style="height: 2rem;">-->
                        <!--    Download Excel-->
                        <!--</a>-->
                    @endif
                    @if ($status === 'Approved')
                        <a href="{{ route('plans.downloadExcel', $plan->id) }}"
                            class="btn btn-success btn-sm download-excel-button" style="height: 2rem;">
                            Download Excel
                        </a>
                    @endif
                    <a href="{{ route('plans.index') }}" class="btn btn-primary btn-sm back-button" style="height: 2rem;">
                        Back to Plans
                    </a>
                </div>

                <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="rejectModalLabel">Reject Plan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <form id="rejectForm" action="{{ route('plans.reject', $plan->id) }}" method="POST">
                                @csrf
                                @method('POST')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="reject_reason" class="form-label">Reason for Rejection</label>
                                        <textarea class="form-control" id="reject_reason" name="reject_reason" rows="4" required></textarea>
                                        <input type="hidden" id="reject_type" name="reject_type">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-danger" id="confirmReject">Reject Plan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <form id="productionForm" action="{{ route('plans.saveProduction') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <div class="section-title">
                        <h4>Plan Details</h4>
                    </div>
                    <div class="row mb-3 coil-details">
                        <div class="col-md-4">
                            <label class="form-label">Plan ID</label>
                            <input class="form-control" value="{{ $plan->id }}" readonly>
                            <input type="hidden" class="form-control" name="plan_id" value="{{ $plan->id }}"
                                readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <input class="form-control" value="{{ $status }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Client Name</label>
                            <input class="form-control"
                                value="{{ htmlspecialchars($plan->client->client_name ?? 'N/A') }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">CRR No.</label>
                            <input class="form-control" id="crr_no"
                                data-crr="{{ htmlspecialchars($plan->coil->crr_no ?? 'N/A') }}"
                                value="{{ htmlspecialchars($plan->coil->crr_no ?? 'N/A') }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Grade</label>
                            <input class="form-control" value="{{ htmlspecialchars($plan->grade->grade_name ?? 'N/A') }}"
                                readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Inward Code</label>
                            <input class="form-control"
                                value="{{ htmlspecialchars($plan->inward->inward_code ?? 'N/A') }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Coil Width (mm)</label>
                            <input class="form-control"
                                value="{{ number_format($plan->coil->width ?? $plan->cut_width) }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Cut Width (mm)</label>
                            <input class="form-control" value="{{ number_format($displayWidth, 2) }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Thickness (mm)</label>
                            <input class="form-control" id="thickness"
                                value="{{ htmlspecialchars($plan->coil->thickness ?? 'N/A') }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Density</label>
                            <input class="form-control" value="{{ $plan->coil->MaterialType->density ?? 'N/A' }}"
                                readonly>
                        </div>
                        <div class="row col-md-12 ms-0">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label">Net Weight (TON)</label>
                                    <input type="text" class="form-control" id="netWeight"
                                        value="{{ number_format($plan->coil->net_weight ?? 0, 3) }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Coil Bal. Weight (TON)</label>
                            <input class="form-control balance-weight" id="coilBalanceWeight"
                                value="{{ number_format($plan->balance_weight ?? ($plan->coil->net_weight ?? 0), 3) }}"
                                disabled>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">CRS Bal. Weight (TON)</label>
                            <input class="form-control balance-weight" id="crsBalanceWeight1"
                                value="{{ number_format($plan->crs_bal_weight ?? 0, 3) }}" disabled>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">CTL Bal. Weight (TON)</label>
                            <input class="form-control balance-weight" id="ctlBalanceWeight"
                                value="{{ number_format($plan->ctl_bal_weight ?? 0, 3) }}" disabled>
                        </div>
                    </div>

                    <?php $p = 0; ?>

                    @foreach ($plan->processes as $process)
                        @if ($process->process_type === 'crs')
                            <div class="section-title">
                                <h4>CRS – Cut to Width</h4>
                            </div>
                            <div class="process-section" id="crs-section-{{ $p }}"
                                data-process-id="{{ $process->process_id }}" data-process-type="crs">
                                <div class="alert alert-secondary mb-2">
                                    <strong>CRS Process Details:</strong><br>
                                    - Process Type: CRS<br>
                                    <strong>Bal. Weight:</strong> <span class="balance-weight"
                                        id="crs-process-balance1-{{ $process->process_id }}">{{ number_format($process->crsCuts->sum('crs_bal_weight') ?? 0, 3) }}</span>
                                    TON
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover crs-table"
                                        id="crsCutsTable-{{ $process->process_id }}">
                                        <thead>
                                            <tr>
                                                <th>Cut Width (mm)</th>
                                                <th>Qty</th>
                                                <th>Prod. Weight (TON)</th>
                                                <th>Current Qty</th>
                                                <th>Current Weight (TON)</th>
                                                <th>Bal. Weight (TON)</th>
                                                <th>Gross Weight (TON)</th>
                                                <th>Declare Balance Weight As</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 0; ?>
                                            @foreach ($process->crsCuts as $index => $cut)
                                                @php
                                                    // Find matching under_production_cuts record
                                                    $underProductionCut = null;
                                                    foreach ($plan->underProductionCuts ?? [] as $item) {
                                                        if (
                                                            $item->cut_id == $cut->crs_cut_id &&
                                                            $item->cut_type == 'crs'
                                                        ) {
                                                            $underProductionCut = $item;
                                                            break;
                                                        }
                                                    }
                                                    $isScrap = \App\Models\Scrap::where('plan_id', $plan->id)
                                                        ->where('process_id', $process->process_id)
                                                        ->where('process_type', 'crs')
                                                        ->where('cut_id', $cut->crs_cut_id)
                                                        ->exists();
                                                    $isCompleted =
                                                        ($underProductionCut ? $underProductionCut->prod_qty : 0) >=
                                                        $cut->quantity;
                                                    // Use UnderProductionCut.bal_weight if available, else PlanCrsCut.crs_bal_weight
                                                    $balanceWeight = $isScrap
                                                        ? 0
                                                        : ($underProductionCut
                                                            ? $underProductionCut->bal_weight
                                                            : $cut->crs_bal_weight);
                                                    $grossWeight = $underProductionCut
                                                        ? $underProductionCut->gross_weight ?? 0
                                                        : 0;
                                                @endphp
                                                <tr data-cut-width="{{ $cut->cut_width }}"
                                                    class="{{ $isScrap ? 'scrap-row' : ($isCompleted ? 'fully-used' : '') }}">
                                                    <td>{{ number_format($cut->cut_width, 2) }}</td>
                                                    <td class="qty">{{ $cut->quantity }}</td>
                                                    <td class="prod-weight">{{ number_format($cut->weight, 3) }}</td>
                                                    <td>
                                                        <input type="hidden" name="crs_cut_id[]"
                                                            value="{{ $cut->crs_cut_id }}">
                                                        <input type="hidden" name="crs_qty[]"
                                                            value="{{ $cut->quantity }}">
                                                        <input type="hidden" name="crs_process_id[]"
                                                            value="{{ $process->process_id }}">
                                                        @if ($isCompleted || $isScrap || $status != 'Under Production')
                                                            <input type="hidden" name="crs_prod_qty[]"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}">
                                                            <input type="number" class="form-control curr-qty"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}"
                                                                step="1" min="0" disabled
                                                                data-total-qty="{{ $cut->quantity }}"
                                                                data-total-weight="{{ $cut->weight }}"
                                                                data-saved-qty="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}">
                                                        @else
                                                            <input type="number" class="form-control curr-qty"
                                                                name="crs_prod_qty[]"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}"
                                                                step="1" min="0"
                                                                data-total-qty="{{ $cut->quantity }}"
                                                                data-total-weight="{{ $cut->weight }}"
                                                                data-saved-qty="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}"
                                                                max="{{ $cut->quantity }}">
                                                        @endif
                                                        <div class="error-message"
                                                            id="crs-error-{{ $p }}-{{ $i }}"></div>
                                                        <div class="success-message"
                                                            id="crs-success-{{ $p }}-{{ $i }}">
                                                            Completed!</div>
                                                    </td>
                                                    <td class="curr-weight">
                                                        {{ number_format($underProductionCut ? $underProductionCut->prod_weight : 0, 3) }}
                                                    </td>
                                                    <td class="bal-weight">{{ number_format($balanceWeight, 3) }}</td>
                                                    <td>
                                                        @if ($isCompleted || $isScrap || $status != 'Under Production')
                                                            <input type="hidden" name="crs_gross_weight[]"
                                                                value="{{ $grossWeight }}">
                                                            <input type="number" class="form-control gross-weight"
                                                                value="{{ number_format($grossWeight, 3) }}"
                                                                step="0.001" min="0" disabled
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="crs"
                                                                data-dimension-index="{{ $i }}">
                                                        @else
                                                            <input type="number" class="form-control gross-weight"
                                                                name="crs_gross_weight[]"
                                                                value="{{ number_format($grossWeight, 3) }}"
                                                                step="0.001" min="0"
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="crs"
                                                                data-dimension-index="{{ $i }}">
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="declare-balance">
                                                            <label><input type="checkbox" class="declare-radio"
                                                                    name="crs_scrap[]" value="{{ $cut->crs_cut_id }}"
                                                                    data-process-id="{{ $p }}"
                                                                    data-process-type="crs"
                                                                    data-dimension-index="{{ $i }}"
                                                                    {{ $isScrap ? 'checked' : '' }}
                                                                    {{ $isCompleted ? 'disabled' : '' }}> Scrap</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php $i++; ?>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="2">Total</th>
                                                <th id="crsTotalWeight-{{ $process->process_id }}">
                                                    {{ number_format($process->crsCuts->sum('weight'), 3) }}</th>
                                                <th colspan="5"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        @elseif ($process->process_type === 'ctl')
                            <div class="section-title">
                                <h4>CTL – Cut to Length
                                    @if ($process->ctlCuts->first()->dependent_index > 0)
                                        (Dependent)
                                    @endif
                                </h4>
                            </div>
                            <div class="process-section" id="ctl-section-{{ $p }}"
                                data-process-id="{{ $process->process_id }}" data-process-type="ctl">
                                <div class="alert alert-secondary mb-2">
                                    <strong>CTL Process Details:</strong><br>
                                    - Process Type: CTL @if ($process->ctlCuts->first()->dependent_index > 0)
                                        (Dependent on Process {{ $process->ctlCuts->first()->dependent_index ?? 'N/A' }})
                                    @endif
                                    <br>
                                    <strong>Bal. Weight:</strong> <span class="balance-weight"
                                        id="ctl-process-balance-{{ $process->process_id }}">{{ number_format($process->ctlCuts->sum('ctl_bal_weight') ?? 0, 3) }}</span>
                                    TON
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover ctl-table"
                                        id="ctlCutsTable-{{ $process->process_id }}">
                                        <thead>
                                            <tr>
                                                <th>Dep. Cut (mm)</th>
                                                <th>Length (mm)</th>
                                                <th>Qty</th>
                                                <th>Prod. Weight (TON)</th>
                                                <th>Current Qty</th>
                                                <th>Current Weight (TON)</th>
                                                <th>Bal. Weight (TON)</th>
                                                <th>Declare Balance Weight As</th>
                                                <th>Packets</th>
                                                <th>Quantity per Packet</th>
                                                <th>Packet Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $j = 0; ?>
                                            @foreach ($process->ctlCuts as $index => $cut)
                                                @php
                                                    // Find matching under_production_cuts record
                                                    $underProductionCut = null;
                                                    foreach ($plan->underProductionCuts ?? [] as $item) {
                                                        if (
                                                            $item->cut_id == $cut->ctl_cut_id &&
                                                            $item->cut_type == 'ctl'
                                                        ) {
                                                            $underProductionCut = $item;
                                                            break;
                                                        }
                                                    }
                                                    $isScrap = \App\Models\Scrap::where('plan_id', $plan->id)
                                                        ->where('process_id', $process->process_id)
                                                        ->where('process_type', 'ctl')
                                                        ->where('cut_id', $cut->ctl_cut_id)
                                                        ->exists();
                                                    $isCompleted =
                                                        ($underProductionCut ? $underProductionCut->prod_qty : 0) >=
                                                        $cut->quantity;
                                                    // Use UnderProductionCut.bal_weight if available, else PlanCtlCut.ctl_bal_weight
                                                    $balanceWeight = $isScrap
                                                        ? 0
                                                        : ($underProductionCut
                                                            ? $underProductionCut->bal_weight
                                                            : $cut->ctl_bal_weight);
                                                    $packets = $underProductionCut
                                                        ? $underProductionCut->packets ?? 0
                                                        : 0;
                                                    $qtyPerPacket = $underProductionCut
                                                        ? $underProductionCut->qty_per_packet ?? 0
                                                        : 0;
                                                @endphp
                                                <tr data-dependent-cut="{{ $cut->cut_width }}"
                                                    class="{{ $isScrap ? 'scrap-row' : ($isCompleted ? 'fully-used' : '') }}">
                                                    <td>{{ number_format($cut->cut_width, 2) }}</td>
                                                    <td>{{ number_format($cut->cut_length, 2) }}</td>
                                                    <td class="qty">{{ $cut->quantity }}</td>
                                                    <td class="prod-weight">{{ number_format($cut->weight, 3) }}</td>
                                                    <td>
                                                        <input type="hidden" name="ctl_cut_id[]"
                                                            value="{{ $cut->ctl_cut_id }}">
                                                        <input type="hidden" name="ctl_qty[]"
                                                            value="{{ $cut->quantity }}">
                                                        <input type="hidden" name="ctl_process_id[]"
                                                            value="{{ $process->process_id }}">
                                                        @if ($isCompleted || $isScrap || $status != 'Under Production')
                                                            <input type="hidden" name="ctl_prod_qty[]"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}">
                                                            <input type="number" class="form-control curr-qty"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}"
                                                                step="1" min="0" disabled
                                                                data-total-qty="{{ $cut->quantity }}"
                                                                data-total-weight="{{ $cut->weight }}"
                                                                data-saved-qty="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}">
                                                        @else
                                                            <input type="number" class="form-control curr-qty"
                                                                name="ctl_prod_qty[]"
                                                                value="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}"
                                                                step="1" min="0"
                                                                data-total-qty="{{ $cut->quantity }}"
                                                                data-total-weight="{{ $cut->weight }}"
                                                                data-saved-qty="{{ $underProductionCut ? $underProductionCut->prod_qty : 0 }}">
                                                        @endif
                                                        <div class="error-message"
                                                            id="ctl-error-{{ $p }}-{{ $j }}">
                                                        </div>
                                                        <div class="success-message"
                                                            id="ctl-success-{{ $p }}-{{ $j }}">
                                                            Completed!</div>
                                                    </td>
                                                    <td class="curr-weight">
                                                        {{ number_format($underProductionCut ? $underProductionCut->prod_weight : 0, 3) }}
                                                    </td>
                                                    <td class="bal-weight">{{ number_format($balanceWeight, 3) }}</td>
                                                    <td>
                                                        <div class="declare-balance">
                                                            <label><input type="checkbox" class="declare-radio"
                                                                    name="ctl_scrap[]" value="{{ $cut->ctl_cut_id }}"
                                                                    data-process-id="{{ $p }}"
                                                                    data-process-type="ctl"
                                                                    data-dimension-index="{{ $j }}"
                                                                    {{ $isScrap ? 'checked' : '' }}
                                                                    {{ $isCompleted ? 'disabled' : '' }}> Scrap</label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if ($isCompleted || $isScrap || $status != 'Under Production')
                                                            <input type="hidden" name="ctl_packets[]"
                                                                value="{{ $packets }}">
                                                            <input type="number" class="form-control num-packets"
                                                                value="{{ $packets }}" step="1"
                                                                min="0" disabled
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="ctl"
                                                                data-dimension-index="{{ $j }}">
                                                        @else
                                                            <input type="number" class="form-control num-packets"
                                                                name="ctl_packets[]" value="{{ $packets }}"
                                                                step="1" min="0"
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="ctl"
                                                                data-dimension-index="{{ $j }}">
                                                        @endif
                                                        <div class="error-message"
                                                            id="ctl-packets-error-{{ $p }}-{{ $j }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if ($isCompleted || $isScrap || $status != 'Under Production')
                                                            <input type="hidden" name="ctl_qty_per_packet[]"
                                                                value="{{ $qtyPerPacket }}">
                                                            <input type="number" class="form-control qty-per-packet"
                                                                value="{{ $qtyPerPacket }}" step="1"
                                                                min="0" disabled
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="ctl"
                                                                data-dimension-index="{{ $j }}">
                                                        @else
                                                            <input type="number" class="form-control qty-per-packet"
                                                                name="ctl_qty_per_packet[]" value="{{ $qtyPerPacket }}"
                                                                step="1" min="0"
                                                                data-process-id="{{ $process->process_id }}"
                                                                data-process-type="ctl"
                                                                data-dimension-index="{{ $j }}">
                                                        @endif
                                                        <div class="error-message"
                                                            id="ctl-qty-per-packet-error-{{ $p }}-{{ $j }}">
                                                        </div>
                                                    </td>
                                                    <td class="packet-details"
                                                        data-dimension-index="{{ $j }}">
                                                        @if ($packets > 0 && $qtyPerPacket > 0 && ($underProductionCut && $underProductionCut->prod_qty > 0))
                                                            @php
                                                                $currentQty = $underProductionCut
                                                                    ? $underProductionCut->prod_qty
                                                                    : 0;
                                                                $packedQty = $packets * $qtyPerPacket;
                                                                $remainingQty = $currentQty - $packedQty;
                                                                $idealNumPackets =
                                                                    $qtyPerPacket > 0
                                                                        ? ceil($currentQty / $qtyPerPacket)
                                                                        : 0;
                                                                $fullPacketsPossible = floor(
                                                                    $currentQty / $qtyPerPacket,
                                                                );
                                                                $fullPackets = min($fullPacketsPossible, $packets);
                                                                $remainingQtyWithinPackets =
                                                                    $currentQty - $fullPackets * $qtyPerPacket;
                                                                $packetsUsed =
                                                                    $fullPackets +
                                                                    ($remainingQtyWithinPackets > 0 &&
                                                                    $fullPackets < $packets
                                                                        ? 1
                                                                        : 0);
                                                            @endphp
                                                            <ul class="mb-0 ps-3">
                                                                @if ($fullPackets > 0)
                                                                    <li>{{ $fullPackets }}
                                                                        packet{{ $fullPackets > 1 ? 's' : '' }} of
                                                                        {{ $qtyPerPacket }}</li>
                                                                @endif
                                                                @if ($remainingQtyWithinPackets > 0 && $fullPackets < $packets)
                                                                    <li>1 packet of {{ $remainingQtyWithinPackets }}</li>
                                                                @endif
                                                                @if ($packets < $idealNumPackets)
                                                                    <li class="text-danger">Error: Number of packets
                                                                        ({{ $packets }}) is less than required
                                                                        ({{ $idealNumPackets }}) for {{ $currentQty }}
                                                                        qty</li>
                                                                @elseif ($remainingQty > 0)
                                                                    <li>Remaining qty: {{ $remainingQty }}</li>
                                                                    <li class="text-danger">Set packets to
                                                                        {{ $idealNumPackets }} for full qty</li>
                                                                @elseif ($remainingQty <= 0 && $packetsUsed < $packets)
                                                                    <li class="text-danger">{{ $packets - $packetsUsed }}
                                                                        packet{{ $packets - $packetsUsed > 1 ? 's' : '' }}
                                                                        not used</li>
                                                                    <li class="text-danger">Set packets to
                                                                        {{ $packetsUsed }} for full qty</li>
                                                                @endif
                                                            </ul>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                </tr>
                                                <?php $j++; ?>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="3">Total</th>
                                                <th id="ctlTotalWeight-{{ $process->process_id }}">
                                                    {{ number_format($process->ctlCuts->sum('weight'), 3) }}</th>
                                                <th colspan="7"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        @endif
                        <?php $p++; ?>
                    @endforeach

                    @if ($status === 'Under Production')
                        <div class="save-plan-container">
                            <button type="submit" class="btn btn-primary btn-sm" id="savePlan">Save Plan</button>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            $(document).ready(function() {
                let netWeight = parseFloat($('#netWeight').val()) || 10.000;
                let totalUsedWeight = 0.000;
                let isPlanModified = false;

                function updateRowHighlight($row, processType, processId, dimensionIndex) {
                    const declareStatus = localStorage.getItem(
                        `declare_${processType}_${processId}_${dimensionIndex}`) || '';
                    const isScrap = declareStatus === 'scrap';
                    $row.removeClass('scrap-row fully-used');
                    if (isScrap) {
                        $row.addClass('scrap-row');
                    }
                }

                function disableRow($row, processType, processId, dimensionIndex) {
                    const $currQtyInput = $row.find(`input[name="${processType}_prod_qty[]"]`).filter(
                        ':not([type="hidden"])');
                    const $scrapRadio = $row.find('.declare-radio[value="scrap"]');
                    const $packetsInput = $row.find(`input[name="${processType}_packets[]"]`).filter(
                        ':not([type="hidden"])');
                    const $qtyPerPacketInput = $row.find(`input[name="${processType}_qty_per_packet[]"]`).filter(
                        ':not([type="hidden"])');
                    $currQtyInput.prop('disabled', true);
                    $scrapRadio.prop('disabled', true);
                    $packetsInput.prop('disabled', true);
                    $qtyPerPacketInput.prop('disabled', true);
                }

                function updateScrapRadioState($row, processType, processId, dimensionIndex, quantity, totalQty) {
                    const $scrapRadio = $row.find('.declare-radio[value="scrap"]');
                    const isPlanSaved = localStorage.getItem(`plan_saved_${processId}_${dimensionIndex}`) === 'true';
                    if (quantity >= totalQty && totalQty > 0) {
                        $scrapRadio.prop('disabled', true);
                        localStorage.setItem(`qty_completed_${processType}_${processId}_${dimensionIndex}`, 'true');
                    } else if (!isPlanSaved) {
                        $scrapRadio.prop('disabled', false);
                        localStorage.removeItem(`qty_completed_${processType}_${processId}_${dimensionIndex}`);
                    }
                }

                function updatePacketDetails(processId, dimensionIndex) {
                    const $row = $(`#ctlCutsTable-${processId} tbody tr`).eq(dimensionIndex);
                    if (!$row.length) {
                        console.error(`Row not found for processId=${processId}, dimensionIndex=${dimensionIndex}`);
                        return;
                    }

                    const currentQty = parseInt($row.find('input[name="ctl_prod_qty[]"]').val()) || 0;
                    const numPackets = parseInt($row.find('.num-packets').val()) || 0;
                    const qtyPerPacket = parseInt($row.find('.qty-per-packet').val()) || 0;
                    const $packetDetailsCell = $row.find(`.packet-details[data-dimension-index="${dimensionIndex}"]`);

                    console.log(
                        `Updating packet details: processId=${processId}, dimensionIndex=${dimensionIndex}, currentQty=${currentQty}, numPackets=${numPackets}, qtyPerPacket=${qtyPerPacket}`
                    );

                    $packetDetailsCell.empty();

                    if (currentQty <= 0 || numPackets <= 0 || qtyPerPacket <= 0) {
                        $packetDetailsCell.text('-');
                        localStorage.setItem(`packet_details_ctl_${processId}_${dimensionIndex}`, '-');
                        console.log(`Packet details set to '-' due to invalid inputs`);
                        return;
                    }

                    const packedQty = numPackets * qtyPerPacket;
                    const remainingQty = currentQty - packedQty;
                    const idealNumPackets = Math.ceil(currentQty / qtyPerPacket);

                    const fullPacketsPossible = Math.floor(currentQty / qtyPerPacket);
                    const fullPackets = Math.min(fullPacketsPossible, numPackets);
                    const remainingQtyWithinPackets = currentQty - (fullPackets * qtyPerPacket);

                    let packetsUsed = fullPackets;
                    if (remainingQtyWithinPackets > 0 && fullPackets < numPackets) {
                        packetsUsed += 1;
                    }

                    let $ul = $('<ul class="mb-0 ps-3"></ul>');

                    if (fullPackets > 0) {
                        $ul.append(`<li>${fullPackets} packet${fullPackets > 1 ? 's' : ''} of ${qtyPerPacket}</li>`);
                    }

                    if (remainingQtyWithinPackets > 0 && fullPackets < numPackets) {
                        $ul.append(`<li>1 packet of ${remainingQtyWithinPackets}</li>`);
                    }

                    if (numPackets < idealNumPackets) {
                        $ul.append(
                            `<li class="text-danger">Error: Number of packets (${numPackets}) is less than required (${idealNumPackets}) for ${currentQty} qty</li>`
                        );
                    } else if (remainingQty > 0) {
                        $ul.append(`<li>Remaining qty: ${remainingQty}</li>`);
                        $ul.append(`<li class="text-danger">Set packets to ${idealNumPackets} for full qty</li>`);
                    } else if (remainingQty <= 0 && packetsUsed < numPackets) {
                        const unusedPackets = numPackets - packetsUsed;
                        $ul.append(
                            `<li class="text-danger">${unusedPackets} packet${unusedPackets > 1 ? 's' : ''} not used</li>`
                        );
                        $ul.append(`<li class="text-danger">Set packets to ${packetsUsed} for full qty</li>`);
                    }

                    if ($ul.children().length) {
                        $packetDetailsCell.append($ul);
                        localStorage.setItem(`packet_details_ctl_${processId}_${dimensionIndex}`, $packetDetailsCell
                            .html());
                    } else {
                        $packetDetailsCell.text('-');
                        localStorage.setItem(`packet_details_ctl_${processId}_${dimensionIndex}`, '-');
                    }

                    console.log('Packet details updated with <ul>');
                }

                function validatePackets($input, $row, pIndex, dimensionIndex) {
                    const packets = parseInt($input.val()) || 0;
                    const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])');
                    const qty = parseInt($qtyInput.val()) || 0;
                    const qtyPerPacket = parseInt($row.find('.qty-per-packet').val()) || 0;
                    const $errorDiv = $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`);
                    const idealNumPackets = qtyPerPacket > 0 ? Math.ceil(qty / qtyPerPacket) : 0;
                    if (qty > 0 && packets <= 0) {
                        $errorDiv.text('Packets must be greater than 0 when quantity is entered.').show();
                        return false;
                    } else if (qty > 0 && packets < idealNumPackets) {
                        $errorDiv.hide();
                        return false;
                    } else if (packets > 0 && qtyPerPacket <= 0) {
                        $errorDiv.hide();
                        return false;
                    } else {
                        $errorDiv.hide();
                        return true;
                    }
                }

                function validateQtyPerPacket($input, $row, pIndex, dimensionIndex) {
                    const qtyPerPacket = parseInt($input.val()) || 0;
                    const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])');
                    const qty = parseInt($qtyInput.val()) || 0;
                    const $errorDiv = $(`#ctl-qty-per-packet-error-${pIndex}-${dimensionIndex}`);
                    if (qty > 0 && qtyPerPacket <= 0) {
                        $errorDiv.hide();
                        return false;
                    } else {
                        $errorDiv.hide();
                        return true;
                    }
                }

                // function loadScrapAndDispatchStatus() {
                //     $('[data-process-type]').each(function() {
                //         const processId = $(this).data('process-id');
                //         const processType = $(this).data('process-type');
                //         const pIndex = $(this).attr('id').split('-')[2];
                //         $(`#${processType}CutsTable-${processId} tbody tr`).each(function(index) {
                //             const $row = $(this);
                //             const $packetsInput = $(
                //                 `#${processType}CutsTable-${processId} .num-packets[data-dimension-index="${index}"]`
                //             );
                //             const $qtyPerPacketInput = $(
                //                 `#${processType}CutsTable-${processId} .qty-per-packet[data-dimension-index="${index}"]`
                //             );
                //             const $scrapRadio = $(
                //                 `#${processType}CutsTable-${processId} .declare-radio[data-dimension-index="${index}"][value="scrap"]`
                //             );
                //             const $qtyInput = $row.find(`input[name="${processType}_prod_qty[]"]`)
                //                 .filter(':not([type="hidden"])');
                //             const $hiddenQtyInput = $row.find(
                //                 `input[name="${processType}_prod_qty[]"][type="hidden"]`);
                //             const $grossWeightInput = $(
                //                 `#${processType}CutsTable-${processId} .gross-weight[data-dimension-index="${index}"]`
                //             );
                //             let currentQty = parseInt($qtyInput.val()) || 0;
                //             const totalQty = parseFloat($qtyInput.data('total-qty')) || 0;
                //             const savedQty = localStorage.getItem(`saved_qty_${pIndex}_${index}`);
                //             const declareStatus = localStorage.getItem(
                //                 `declare_${processType}_${pIndex}_${index}`) || '';
                //             const isPlanSaved = localStorage.getItem(
                //                 `plan_saved_${pIndex}_${index}`) === 'true';

                //             console.log(
                //                 `Process ${processType}, pIndex ${pIndex}, Row ${index}: currentQty=${currentQty}, savedQty=${savedQty}, totalQty=${totalQty}, isPlanSaved=${isPlanSaved}`
                //             );

                //             if (isPlanSaved && savedQty !== null && !isNaN(parseFloat(savedQty))) {
                //                 currentQty = parseFloat(savedQty);
                //                 $qtyInput.val(currentQty).data('saved-qty', currentQty);
                //                 if ($hiddenQtyInput.length) {
                //                     $hiddenQtyInput.val(currentQty);
                //                 }
                //             }

                //             if (declareStatus === 'scrap') {
                //                 $scrapRadio.prop('checked', true);
                //             }

                //             updateScrapRadioState($row, processType, pIndex, index, currentQty,
                //                 totalQty);

                //             if (isPlanSaved && currentQty >= totalQty && totalQty > 0) {
                //                 disableRow($row, processType, pIndex, index);
                //             }

                //             if ($grossWeightInput.length) {
                //                 const savedGrossWeight = localStorage.getItem(
                //                     `gross_weight_${processType}_${pIndex}_${index}`) || '0.000';
                //                 $grossWeightInput.val(parseFloat(savedGrossWeight).toFixed(3));
                //             }

                //             if ($packetsInput.length && processType === 'ctl') {
                //                 const savedPackets = localStorage.getItem(
                //                     `packets_${processType}_${pIndex}_${index}`) || '0';
                //                 $packetsInput.val(parseInt(savedPackets));
                //                 $row.find(`input[name="${processType}_packets[]"][type="hidden"]`).val(
                //                     parseInt(savedPackets));
                //             }

                //             if ($qtyPerPacketInput.length && processType === 'ctl') {
                //                 const savedQtyPerPacket = localStorage.getItem(
                //                     `qty_per_packet_${processType}_${pIndex}_${index}`) || '0';
                //                 $qtyPerPacketInput.val(parseInt(savedQtyPerPacket));
                //                 $row.find(
                //                         `input[name="${processType}_qty_per_packet[]"][type="hidden"]`)
                //                     .val(parseInt(savedQtyPerPacket));
                //             }

                //             updateWeights($row, currentQty, processType, pIndex, index, processId);
                //             if (processType === 'ctl') {
                //                 const savedPacketDetails = localStorage.getItem(
                //                     `packet_details_ctl_${processId}_${index}`);
                //                 const $packetDetailsCell = $row.find(
                //                     `.packet-details[data-dimension-index="${index}"]`);
                //                 if (savedPacketDetails && savedPacketDetails !== '-') {
                //                     $packetDetailsCell.html(savedPacketDetails);
                //                     console.log(
                //                         `Restored packet details for processId=${processId}, index=${index}: ${savedPacketDetails}`
                //                     );
                //                 } else {
                //                     updatePacketDetails(processId, index);
                //                 }
                //             }
                //         });
                //     });
                // }


                function loadScrapAndDispatchStatus() {
                    $('[data-process-type]').each(function() {
                        const processId = $(this).data('process-id');
                        const processType = $(this).data('process-type');
                        const pIndex = $(this).attr('id').split('-')[2];
                        $(`#${processType}CutsTable-${processId} tbody tr`).each(function(index) {
                            const $row = $(this);
                            const $packetsInput = $(
                                `#${processType}CutsTable-${processId} .num-packets[data-dimension-index="${index}"]`
                            );
                            const $qtyPerPacketInput = $(
                                `#${processType}CutsTable-${processId} .qty-per-packet[data-dimension-index="${index}"]`
                            );
                            const $scrapRadio = $(
                                `#${processType}CutsTable-${processId} .declare-radio[data-dimension-index="${index}"][value="scrap"]`
                            );
                            const $qtyInput = $row.find(`input[name="${processType}_prod_qty[]"]`)
                                .filter(':not([type="hidden"])');
                            const $hiddenQtyInput = $row.find(
                                `input[name="${processType}_prod_qty[]"][type="hidden"]`);
                            const $grossWeightInput = $(
                                `#${processType}CutsTable-${processId} .gross-weight[data-dimension-index="${index}"]`
                            );
                            const $hiddenGrossWeightInput = $row.find(
                                `input[name="${processType}_gross_weight[]"][type="hidden"]`);

                            let currentQty = parseInt($qtyInput.val()) || 0;
                            const totalQty = parseFloat($qtyInput.data('total-qty')) || 0;
                            const savedQty = localStorage.getItem(`saved_qty_${pIndex}_${index}`);
                            const declareStatus = localStorage.getItem(
                                `declare_${processType}_${pIndex}_${index}`) || '';
                            const isPlanSaved = localStorage.getItem(
                                `plan_saved_${pIndex}_${index}`) === 'true';

                            console.log(
                                `Process ${processType}, pIndex ${pIndex}, Row ${index}: currentQty=${currentQty}, savedQty=${savedQty}, totalQty=${totalQty}, isPlanSaved=${isPlanSaved}`
                            );

                            if (isPlanSaved && savedQty !== null && !isNaN(parseFloat(savedQty))) {
                                currentQty = parseFloat(savedQty);
                                $qtyInput.val(currentQty).data('saved-qty', currentQty);
                                if ($hiddenQtyInput.length) {
                                    $hiddenQtyInput.val(currentQty);
                                }
                            }

                            if (declareStatus === 'scrap') {
                                $scrapRadio.prop('checked', true);
                            }

                            updateScrapRadioState($row, processType, pIndex, index, currentQty,
                                totalQty);

                            if (isPlanSaved && currentQty >= totalQty && totalQty > 0) {
                                disableRow($row, processType, pIndex, index);
                            }

                            if ($grossWeightInput.length) {
                                const savedGrossWeight = localStorage.getItem(
                                        `gross_weight_${processType}_${pIndex}_${index}`) ||
                                    $grossWeightInput.val();
                                $grossWeightInput.val(parseFloat(savedGrossWeight).toFixed(3));
                                if ($hiddenGrossWeightInput.length) {
                                    $hiddenGrossWeightInput.val(parseFloat(savedGrossWeight).toFixed(
                                        3));
                                }
                            }

                            if ($packetsInput.length && processType === 'ctl') {
                                const savedPackets = localStorage.getItem(
                                    `packets_${processType}_${pIndex}_${index}`) || '0';
                                $packetsInput.val(parseInt(savedPackets));
                                $row.find(`input[name="${processType}_packets[]"][type="hidden"]`).val(
                                    parseInt(savedPackets));
                            }

                            if ($qtyPerPacketInput.length && processType === 'ctl') {
                                const savedQtyPerPacket = localStorage.getItem(
                                    `qty_per_packet_${processType}_${pIndex}_${index}`) || '0';
                                $qtyPerPacketInput.val(parseInt(savedQtyPerPacket));
                                $row.find(
                                        `input[name="${processType}_qty_per_packet[]"][type="hidden"]`)
                                    .val(parseInt(savedQtyPerPacket));
                            }

                            updateWeights($row, currentQty, processType, pIndex, index, processId);
                            if (processType === 'ctl') {
                                const savedPacketDetails = localStorage.getItem(
                                    `packet_details_ctl_${processId}_${index}`);
                                const $packetDetailsCell = $row.find(
                                    `.packet-details[data-dimension-index="${index}"]`);
                                if (savedPacketDetails && savedPacketDetails !== '-') {
                                    $packetDetailsCell.html(savedPacketDetails);
                                    console.log(
                                        `Restored packet details for processId=${processId}, index=${index}: ${savedPacketDetails}`
                                    );
                                } else {
                                    updatePacketDetails(processId, index);
                                }
                            }
                        });
                    });
                }

                $('.num-packets').on('blur', function() {
                    const $input = $(this);
                    const processId = $input.data('process-id');
                    const processType = $input.data('process-type');
                    const dimensionIndex = $input.data('dimension-index');
                    const $row = $input.closest('tr');
                    const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                    let packets = parseInt($input.val()) || 0;
                    if (packets < 0) {
                        packets = 0;
                        $input.val('0');
                    }
                    localStorage.setItem(`packets_${processType}_${pIndex}_${dimensionIndex}`, packets);
                    $input.closest('tr').find(`input[name="${processType}_packets[]"][type="hidden"]`).val(
                        packets);
                    isPlanModified = true;
                    validatePackets($input, $row, pIndex, dimensionIndex);
                    updatePacketDetails(processId, dimensionIndex);
                });

                $('.qty-per-packet').on('blur', function() {
                    const $input = $(this);
                    const processId = $input.data('process-id');
                    const processType = $input.data('process-type');
                    const dimensionIndex = $input.data('dimension-index');
                    const $row = $input.closest('tr');
                    const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                    let qtyPerPacket = parseInt($input.val()) || 0;
                    if (qtyPerPacket < 0) {
                        qtyPerPacket = 0;
                        $input.val('0');
                    }
                    localStorage.setItem(`qty_per_packet_${processType}_${pIndex}_${dimensionIndex}`,
                        qtyPerPacket);
                    $input.closest('tr').find(`input[name="${processType}_qty_per_packet[]"][type="hidden"]`)
                        .val(qtyPerPacket);
                    isPlanModified = true;
                    validateQtyPerPacket($input, $row, pIndex, dimensionIndex);
                    updatePacketDetails(processId, dimensionIndex);
                });

                $('.gross-weight').on('blur', function() {
                    const $input = $(this);
                    const processId = $input.data('process-id');
                    const processType = $input.data('process-type');
                    const dimensionIndex = $input.data('dimension-index');
                    const pIndex = $input.closest('.process-section').attr('id').split('-')[2];
                    let grossWeight = parseFloat($input.val()) || 0;
                    if (grossWeight < 0) {
                        grossWeight = 0;
                        $input.val('0.000');
                    }
                    localStorage.setItem(`saved_qty_${pIndex}_${rowIndex}`, quantity);
                    localStorage.setItem(`gross_weight_${processType}_${pIndex}_${dimensionIndex}`, grossWeight
                        .toFixed(3));
                    isPlanModified = true;
                    updateCoilDetailsBalanceWeights();
                });

                $('.declare-radio').change(function() {
                    const $radio = $(this);
                    const processId = $radio.data('process-id');
                    const processType = $radio.data('process-type');
                    const dimensionIndex = $radio.data('dimension-index');
                    const declareValue = $radio.val();
                    const $row = $radio.closest('tr');

                    localStorage.setItem(`declare_${processType}_${processId}_${dimensionIndex}`, declareValue);
                    isPlanModified = true;
                    updateRowHighlight($row, processType, processId, dimensionIndex);
                    updateCoilDetailsBalanceWeights();
                    if (processType === 'ctl') {
                        updatePacketDetails($row.closest('.process-section').data('process-id'),
                            dimensionIndex);
                    }
                });

                function updateUsedWeight() {
                    let coilBalanceWeight = 0;
                    $('[data-process-type="crs"]').each(function() {
                        const processId = $(this).data('process-id');
                        const pIndex = $(this).attr('id').split('-')[2];
                        $(`#crsCutsTable-${processId} tbody tr`).each(function(index) {
                            const declareStatus = localStorage.getItem(
                                `declare_crs_${pIndex}_${index}`) || '';
                            const isScrap = declareStatus === 'scrap';
                            if (!isScrap) {
                                const balWeight = parseFloat($(this).find('.bal-weight').text()) || 0;
                                coilBalanceWeight += balWeight;
                            }
                        });
                    });
                    $('[data-process-type="ctl"]').each(function() {
                        const processId = $(this).data('process-id');
                        const pIndex = $(this).attr('id').split('-')[2];
                        const isDependent = $(this).find('.alert').text().includes('Dependent');
                        if (!isDependent) {
                            $(`#ctlCutsTable-${processId} tbody tr`).each(function(index) {
                                const declareStatus = localStorage.getItem(
                                    `declare_ctl_${pIndex}_${index}`) || '';
                                const isScrap = declareStatus === 'scrap';
                                if (!isScrap) {
                                    const balWeight = parseFloat($(this).find('.bal-weight').text()) ||
                                        0;
                                    coilBalanceWeight += balWeight;
                                }
                            });
                        }
                    });
                    coilBalanceWeight = Math.min(coilBalanceWeight, netWeight);
                    $('#coilBalanceWeight').val(coilBalanceWeight.toFixed(3));
                }

                function updateCoilDetailsBalanceWeights() {
                    let crsTotalBalanceWeight = 0;
                    $('[data-process-type="crs"]').each(function() {
                        const processId = $(this).data('process-id');
                        const id = $(this).attr('id');
                        if (!id) {
                            console.error('CRS section missing id attribute:', this);
                            return true;
                        }
                        const pIndex = id.split('-')[2];
                        let processBalanceWeight = 0;
                        $(`#crsCutsTable-${processId} tbody tr`).each(function(index) {
                            const $row = $(this);
                            const balWeight = parseFloat($row.find('.bal-weight').text()) || 0;
                            const declareStatus = localStorage.getItem(
                                `declare_crs_${pIndex}_${index}`) || '';
                            const isScrap = declareStatus === 'scrap';
                            if (!isScrap) {
                                processBalanceWeight += balWeight;
                            }
                            console.log(
                                `CRS Process ${processId}, Row ${index}: balWeight=${balWeight}, isScrap=${isScrap}, processBalanceWeight=${processBalanceWeight}`
                            );
                        });
                        $(`#crs-process-balance-${processId}`).text(processBalanceWeight.toFixed(3));
                        crsTotalBalanceWeight += processBalanceWeight;
                        console.log(
                            `CRS Process ${processId}: processBalanceWeight=${processBalanceWeight}, crsTotalBalanceWeight=${crsTotalBalanceWeight}`
                        );
                    });
                    //$('#crsBalanceWeight1').val(crsTotalBalanceWeight.toFixed(3));

                    let ctlTotalBalanceWeight = 0;
                    $('[data-process-type="ctl"]').each(function() {
                        const processId = $(this).data('process-id');
                        const id = $(this).attr('id');
                        if (!id) {
                            console.error('CTL section missing id attribute:', this);
                            return true;
                        }
                        const pIndex = id.split('-')[2];
                        let processBalanceWeight = 0;
                        $(`#ctlCutsTable-${processId} tbody tr`).each(function(index) {
                            const $row = $(this);
                            const balWeight = parseFloat($row.find('.bal-weight').text()) || 0;
                            const declareStatus = localStorage.getItem(
                                `declare_ctl_${pIndex}_${index}`) || '';
                            const isScrap = declareStatus === 'scrap';
                            if (!isScrap) {
                                processBalanceWeight += balWeight;
                            }
                            console.log(
                                `CTL Process ${processId}, Row ${index}: balWeight=${balWeight}, isScrap=${isScrap}, processBalanceWeight=${processBalanceWeight}`
                            );
                        });
                        $(`#ctl-process-balance-${processId}`).text(processBalanceWeight.toFixed(3));
                        ctlTotalBalanceWeight += processBalanceWeight;
                        console.log(
                            `CTL Process ${processId}: processBalanceWeight=${processBalanceWeight}, ctlTotalBalanceWeight=${ctlTotalBalanceWeight}`
                        );
                    });
                    $('#ctlBalanceWeight').val(ctlTotalBalanceWeight.toFixed(3));

                    updateUsedWeight();
                    console.log(
                        `Final CRS Balance Weight: ${crsTotalBalanceWeight}, CTL Balance Weight: ${ctlTotalBalanceWeight}`
                    );
                }

                // function updateWeights($parent, quantity, processType, pIndex, rowIndex, processId) {
                //     const $input = $parent.find(`input[name="${processType}_prod_qty[]"]`).filter(
                //         ':not([type="hidden"])');
                //     const $hiddenInput = $parent.find(`input[name="${processType}_prod_qty[]"][type="hidden"]`);
                //     const totalQty = parseFloat($input.data('total-qty')) || 0;
                //     const totalWeight = parseFloat($input.data('total-weight')) || 0;

                //     const currentWeight = totalQty > 0 ? (quantity / totalQty) * totalWeight : 0;
                //     const balWeight = totalQty > 0 ? Math.max(0, totalWeight - currentWeight) : totalWeight;

                //     $parent.find('.curr-weight').text(currentWeight.toFixed(3));
                //     $parent.find('.bal-weight').text(balWeight.toFixed(3));
                //     if ($hiddenInput.length) {
                //         $hiddenInput.val(quantity);
                //     }

                //     const $scrapRadio = $parent.find('.declare-radio[value="scrap"]');
                //     updateScrapRadioState($parent, processType, pIndex, rowIndex, quantity, totalQty);

                //     let processTotalWeight = 0;
                //     $(`#${processType}CutsTable-${processId} .curr-weight`).each(function() {
                //         processTotalWeight += parseFloat($(this).text()) || 0;
                //     });
                //     $(`#${processType}TotalWeight-${processId}`).text(processTotalWeight.toFixed(3));

                //     totalUsedWeight = 0;
                //     $('.curr-weight').each(function() {
                //         totalUsedWeight += parseFloat($(this).text()) || 0;
                //     });

                //     if (quantity >= totalQty && totalQty > 0) {
                //         $(`#${processType}-success-${pIndex}-${rowIndex}`).show();
                //         $parent.addClass('fully-used');
                //     } else {
                //         $(`#${processType}-success-${pIndex}-${rowIndex}`).hide();
                //         $parent.removeClass('fully-used');
                //     }

                //     updateCoilDetailsBalanceWeights();
                //     updateRowHighlight($parent, processType, pIndex, rowIndex);
                //     if (processType === 'ctl') {
                //         updatePacketDetails(processId, rowIndex);
                //     }
                //     console.log(
                //         `Updated ${processType} Row ${rowIndex}: currentQty=${quantity}, currentWeight=${currentWeight.toFixed(3)}, balWeight=${balWeight.toFixed(3)}`
                //     );
                // }


                function validateQuantity($input, $parent, totalQty, savedQty, pIndex, processType, rowIndex,
                    processId) {
                    let quantity = parseFloat($input.val()) || 0;
                    quantity = Math.floor(quantity);
                    let isValid = true;

                    if (quantity < 0) {
                        $input.val(0);
                        quantity = 0;
                        $(`#${processType}-error-${pIndex}-${rowIndex}`).text('Qty cannot be negative.').show();
                        isValid = false;
                    } else if (quantity < savedQty) {
                        $input.val(savedQty);
                        quantity = savedQty;
                        $(`#${processType}-error-${pIndex}-${rowIndex}`).text(
                            `Qty cannot be less than saved (${savedQty}).`).show();
                        isValid = false;
                    } else if (processType === 'crs' && quantity > totalQty) {
                        $input.val(totalQty);
                        quantity = totalQty;
                        $(`#${processType}-error-${pIndex}-${rowIndex}`).text(
                            `Qty cannot exceed cut quantity (${totalQty}).`).show();
                        isValid = false;
                    } else {
                        $(`#${processType}-error-${pIndex}-${rowIndex}`).hide();
                    }

                    if (isValid) {
                        updateWeights($parent, quantity, processType, pIndex, rowIndex, processId);
                        const currentSavedQty = parseFloat($input.data('saved-qty')) || 0;
                        if (quantity !== currentSavedQty) {
                            isPlanModified = true;
                        }
                        localStorage.setItem(`saved_qty_${pIndex}_${rowIndex}`, quantity);
                    }

                    if (processType === 'ctl' && isValid) {
                        const $packetsInput = $parent.find('.num-packets');
                        const $qtyPerPacketInput = $parent.find('.qty-per-packet');
                        const packets = parseInt($packetsInput.val()) || 0;
                        const qtyPerPacket = parseInt($qtyPerPacketInput.val()) || 0;
                        const idealNumPackets = qtyPerPacket > 0 ? Math.ceil(quantity / qtyPerPacket) : 0;

                        if (quantity > 0 && qtyPerPacket > 0 && packets < idealNumPackets) {
                            $(`#ctl-packets-error-${pIndex}-${rowIndex}`).text(
                                `Number of packets (${packets}) is less than required (${idealNumPackets}) for ${quantity} qty.`
                            ).show();
                            alert(
                                `Number of packets (${packets}) is less than required (${idealNumPackets}) for ${quantity} qty in CTL process (ID: ${processId}, Row: ${rowIndex + 1}). Please adjust the number of packets.`
                            );
                            isValid = false;
                        } else if (quantity > 0 && packets > 0 && qtyPerPacket <= 0) {
                            $(`#ctl-qty-per-packet-error-${pIndex}-${rowIndex}`).text(
                                'Quantity per packet must be greater than 0 when quantity and packets are entered.'
                            ).show();
                            alert(
                                `Quantity per packet must be greater than 0 for ${quantity} qty in CTL process (ID: ${processId}, Row: ${rowIndex + 1}). Please adjust the quantity per packet.`
                            );
                            isValid = false;
                        } else {
                            $(`#ctl-packets-error-${pIndex}-${rowIndex}`).hide();
                            $(`#ctl-qty-per-packet-error-${pIndex}-${rowIndex}`).hide();
                        }
                        updatePacketDetails(processId, rowIndex);
                    }

                    return isValid;
                }

                $('input[name="crs_prod_qty[]"], input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])').on(
                    'blur',
                    function() {
                        const $input = $(this);
                        const $parent = $input.closest('tr');
                        const totalQty = parseFloat($input.data('total-qty')) || 0;
                        const savedQty = parseFloat($input.data('saved-qty')) || 0;
                        const processId = $parent.closest('.process-section').data('process-id');
                        const processType = $parent.closest('.process-section').data('process-type');
                        const pIndex = $parent.closest('.process-section').attr('id').split('-')[2];
                        const rowIndex = $parent.index();

                        validateQuantity($input, $parent, totalQty, savedQty, pIndex, processType, rowIndex,
                            processId);
                    });

                $('input[name="crs_prod_qty[]"], input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])').on(
                    'keypress',
                    function(e) {
                        if (e.which === 13) {
                            e.preventDefault();
                            const $input = $(this);
                            const $parent = $input.closest('tr');
                            const totalQty = parseFloat($input.data('total-qty')) || 0;
                            const savedQty = parseFloat($input.data('saved-qty')) || 0;
                            const processId = $parent.closest('.process-section').data('process-id');
                            const processType = $parent.closest('.process-section').data('process-type');
                            const pIndex = $parent.closest('.process-section').attr('id').split('-')[2];
                            const rowIndex = $parent.index();

                            validateQuantity($input, $parent, totalQty, savedQty, pIndex, processType, rowIndex,
                                processId);
                        }
                    });

                $('#productionForm').on('submit', function(e) {
                    let isValid = true;
                    const prodQtys = $('input[name="crs_prod_qty[]"]').filter(':not([type="hidden"])');
                    for (let qty of prodQtys) {
                        const $qty = $(qty);
                        const totalQty = parseFloat($qty.data('total-qty')) || 0;
                        const value = parseFloat($qty.val()) || 0;
                        if (value < 0) {
                            e.preventDefault();
                            alert('Production quantities cannot be negative.');
                            return;
                        }
                        if (value > totalQty) {
                            e.preventDefault();
                            alert(`CRS production quantity cannot exceed cut quantity (${totalQty}).`);
                            return;
                        }
                    }
                    const packetInputs = $('input[name="ctl_packets[]"]').filter(':not([type="hidden"])');
                    for (let i = 0; i < packetInputs.length; i++) {
                        const $packet = $(packetInputs[i]);
                        const value = parseInt($packet.val()) || 0;
                        const $row = $packet.closest('tr');
                        const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(
                            ':not([type="hidden"])');
                        const qty = parseInt($qtyInput.val()) || 0;
                        const $qtyPerPacket = $row.find('input[name="ctl_qty_per_packet[]"]').filter(
                            ':not([type="hidden"])');
                        const qtyPerPacket = parseInt($qtyPerPacket.val()) || 0;
                        const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                        const dimensionIndex = $packet.data('dimension-index');
                        const idealNumPackets = qtyPerPacket > 0 ? Math.ceil(qty / qtyPerPacket) : 0;

                        if (qty > 0 && value <= 0) {
                            e.preventDefault();
                            $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`).text(
                                'Packets must be greater than 0 when quantity is entered.').show();
                            isValid = false;
                        } else if (qty > 0 && value < idealNumPackets) {
                            e.preventDefault();
                            $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`).text(
                                `Number of packets (${value}) is less than required (${idealNumPackets}) for ${qty} qty.`
                            ).show();
                            isValid = false;
                        } else {
                            $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`).hide();
                        }
                    }
                    const qtyPerPacketInputs = $('input[name="ctl_qty_per_packet[]"]').filter(
                        ':not([type="hidden"])');
                    for (let i = 0; i < qtyPerPacketInputs.length; i++) {
                        const $qtyPerPacket = $(qtyPerPacketInputs[i]);
                        const value = parseInt($qtyPerPacket.val()) || 0;
                        const $row = $qtyPerPacket.closest('tr');
                        const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(
                            ':not([type="hidden"])');
                        const qty = parseInt($qtyInput.val()) || 0;
                        const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                        const dimensionIndex = $qtyPerPacket.data('dimension-index');
                        if (qty > 0 && value <= 0) {
                            e.preventDefault();
                            $(`#ctl-qty-per-packet-error-${pIndex}-${dimensionIndex}`).text(
                                'Quantity per packet must be greater than 0 when quantity is entered.'
                            ).show();
                            isValid = false;
                        } else {
                            $(`#ctl-qty-per-packet-error-${pIndex}-${dimensionIndex}`).hide();
                        }
                    }
                    if (!isValid) {
                        e.preventDefault();
                        alert(
                            'Please ensure all packet counts and quantities per packet are valid. Number of packets must not be less than required, and no empty packets are allowed.'
                        );
                        return;
                    }
                    $('[data-process-type]').each(function() {
                        const pIndex = $(this).attr('id').split('-')[2];
                        const processType = $(this).data('process-type');
                        const processId = $(this).data('process-id');
                        $(`#${processType}CutsTable-${processId} tbody tr`).each(function(index) {
                            localStorage.removeItem(`saved_qty_${pIndex}_${index}`);
                            localStorage.removeItem(
                                `declare_${processType}_${pIndex}_${index}`);
                            localStorage.removeItem(
                                `qty_completed_${processType}_${pIndex}_${index}`);
                            localStorage.setItem(`plan_saved_${pIndex}_${index}`, 'true');
                            if (processType === 'ctl') {
                                updatePacketDetails(processId, index);
                            }
                        });
                    });
                });

                $('.completed-button').on('click', function(e) {
                    let allQtyGreaterThanZero = true;
                    let errorMessages = [];

                    $('input[name="crs_prod_qty[]"]').filter(':not([type="hidden"])').each(function() {
                        const $input = $(this);
                        const qty = parseInt($input.val()) || 0;
                        const totalQty = parseFloat($input.data('total-qty')) || 0;
                        if (qty <= 0) {
                            allQtyGreaterThanZero = false;
                            errorMessages.push(`CRS row with qty ${qty} is not greater than 0.`);
                        }
                    });

                    $('input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])').each(function() {
                        const $input = $(this);
                        const qty = parseInt($input.val()) || 0;
                        const totalQty = parseFloat($input.data('total-qty')) || 0;
                        if (qty <= 0) {
                            allQtyGreaterThanZero = false;
                            errorMessages.push(`CTL row with qty ${qty} is not greater than 0.`);
                        }
                    });

                    if (!allQtyGreaterThanZero) {
                        e.preventDefault();
                        alert('All production quantities must be greater than 0 before marking the plan as Completed.\n\nErrors:\n' +
                            errorMessages.join('\n'));
                        return false;
                    }

                    let allPacketsValid = true;
                    $('input[name="ctl_packets[]"]').filter(':not([type="hidden"])').each(function() {
                        const $packet = $(this);
                        const packets = parseInt($packet.val()) || 0;
                        const $row = $packet.closest('tr');
                        const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(
                            ':not([type="hidden"])');
                        const qty = parseInt($qtyInput.val()) || 0;
                        const $qtyPerPacket = $row.find('input[name="ctl_qty_per_packet[]"]').filter(
                            ':not([type="hidden"])');
                        const qtyPerPacket = parseInt($qtyPerPacket.val()) || 0;
                        const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                        const dimensionIndex = $packet.data('dimension-index');
                        const idealNumPackets = qtyPerPacket > 0 ? Math.ceil(qty / qtyPerPacket) : 0;

                        if (qty > 0 && packets <= 0) {
                            allPacketsValid = false;
                            $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`).text(
                                'Packets must be greater than 0 when quantity is entered.').show();
                            errorMessages.push(
                                `CTL row (Process ${pIndex}, Row ${dimensionIndex + 1}): Packets must be greater than 0 for qty ${qty}.`
                            );
                        } else if (qty > 0 && packets < idealNumPackets) {
                            allPacketsValid = false;
                            $(`#ctl-packets-error-${pIndex}-${dimensionIndex}`).text(
                                `Number of packets (${packets}) is less than required (${idealNumPackets}) for ${qty} qty.`
                            ).show();
                            errorMessages.push(
                                `CTL row (Process ${pIndex}, Row ${dimensionIndex + 1}): Number of packets (${packets}) is less than required (${idealNumPackets}) for ${qty} qty.`
                            );
                        }
                    });

                    $('input[name="ctl_qty_per_packet[]"]').filter(':not([type="hidden"])').each(function() {
                        const $qtyPerPacket = $(this);
                        const qtyPerPacket = parseInt($qtyPerPacket.val()) || 0;
                        const $row = $qtyPerPacket.closest('tr');
                        const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(
                            ':not([type="hidden"])');
                        const qty = parseInt($qtyInput.val()) || 0;
                        const $packets = $row.find('input[name="ctl_packets[]"]').filter(
                            ':not([type="hidden"])');
                        const packets = parseInt($packets.val()) || 0;
                        const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                        const dimensionIndex = $qtyPerPacket.data('dimension-index');

                        if (qty > 0 && qtyPerPacket <= 0 && packets > 0) {
                            allPacketsValid = false;
                            $(`#ctl-qty-per-packet-error-${pIndex}-${dimensionIndex}`).text(
                                'Quantity per packet must be greater than 0 when quantity and packets are entered.'
                            ).show();
                            errorMessages.push(
                                `CTL row (Process ${pIndex}, Row ${dimensionIndex + 1}): Quantity per packet must be greater than 0 for qty ${qty} and ${packets} packets.`
                            );
                        }
                    });

                    if (!allPacketsValid) {
                        e.preventDefault();
                        alert('Please correct the following errors before marking the plan as Completed:\n\n' +
                            errorMessages.join('\n'));
                        return false;
                    }

                    return confirm(
                        'Please confirm all required client and coil details are filled before marking this plan as Completed. Proceed?'
                    );
                });

                $('.reject-client-button, .reject-employee-button').on('click', function() {
                    const rejectType = $(this).data('reason');
                    $('#reject_type').val(rejectType);
                });

                loadScrapAndDispatchStatus();
                updateCoilDetailsBalanceWeights();
            });

            // Prevent form submission on Enter key except for specific inputs
            $(document).on('keypress', ':input:not(textarea)', function(e) {
                if (e.which === 13 && !$(this).hasClass('curr-qty')) {
                    e.preventDefault();
                }
            });

            // Handle window unload to warn about unsaved changes
            window.onbeforeunload = function() {
                if (isPlanModified) {
                    return 'You have unsaved changes. Are you sure you want to leave?';
                }
            };
        </script>

        <!--ctl qty exceed code -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('input[name="ctl_prod_qty[]"]').forEach(function(input) {
                    // Create a tooltip element
                    const tooltip = document.createElement('div');
                    tooltip.className = 'tooltip-box';
                    document.body.appendChild(tooltip);

                    input.addEventListener('input', function() {
                        const totalQty = parseFloat(this.getAttribute('data-total-qty')) || 0;
                        const enteredQty = parseFloat(this.value) || 0;

                        const dimIndex = this.getAttribute('data-dimension-index');
                        const processId = this.getAttribute('data-process-id');
                        const errorEl = document.getElementById(`ctl-error-${processId}-${dimIndex}`);
                        const successEl = document.getElementById(
                            `ctl-success-${processId}-${dimIndex}`);
                        const warningMsg =
                            "Entered qty exceeds the production qty calculated by the system. Do you want to continue?";

                        if (enteredQty > totalQty) {
                            this.classList.add('is-invalid');
                            this.setAttribute('data-tooltip', warningMsg);
                            successEl.innerHTML = `<span class="text-danger">${warningMsg}</span>`;
                            errorEl.innerHTML = '';
                        } else {
                            this.classList.remove('is-invalid');
                            this.removeAttribute('data-tooltip');
                            successEl.innerHTML = '<span class="text-success">Completed!</span>';
                            errorEl.innerHTML = '';
                        }
                    });

                    input.addEventListener('mouseover', function(e) {
                        const msg = this.getAttribute('data-tooltip');
                        if (msg) {
                            tooltip.innerHTML = msg;
                            tooltip.style.display = 'block';
                        }
                    });

                    input.addEventListener('mousemove', function(e) {
                        const msg = this.getAttribute('data-tooltip');
                        if (msg) {
                            tooltip.style.left = e.pageX + 10 + 'px';
                            tooltip.style.top = e.pageY + 10 + 'px';
                        }
                    });

                    input.addEventListener('mouseout', function() {
                        tooltip.style.display = 'none';
                    });
                });
            });
        </script>


        <script>
            $('#productionForm').on('submit', function(e) {
                e.preventDefault();
                let isValid = true,
                    errors = [];

                // Validate CRS quantities
                $('input[name="crs_prod_qty[]"]').filter(':not([type="hidden"])').each(function() {
                    const $qty = $(this),
                        value = parseFloat($qty.val()) || 0,
                        totalQty = parseFloat($qty.data('total-qty')) || 0;
                    if (value < 0) {
                        errors.push('Production quantities cannot be negative.');
                        isValid = false;
                    }
                    if (value > totalQty) {
                        errors.push(`CRS qty cannot exceed ${totalQty}.`);
                        isValid = false;
                    }
                });

                // Validate CTL packets and qty per packet
                $('input[name="ctl_packets[]"]').filter(':not([type="hidden"])').each(function() {
                    const $packet = $(this),
                        packets = parseInt($packet.val()) || 0;
                    const $row = $packet.closest('tr'),
                        pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                    const $qtyInput = $row.find('input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])');
                    const qty = parseInt($qtyInput.val()) || 0,
                        qtyPerPacket = parseInt($row.find('input[name="ctl_qty_per_packet[]"]').val()) || 0;
                    const dimIndex = $packet.data('dimension-index'),
                        idealPackets = qtyPerPacket > 0 ? Math.ceil(qty / qtyPerPacket) : 0;

                    if (qty > 0 && packets <= 0) {
                        $(`#ctl-packets-error-${pIndex}-${dimIndex}`).text('Packets must be > 0.').show();
                        errors.push(
                            `CTL (Process ${pIndex}, Row ${dimIndex + 1}): Packets must be > 0 for qty ${qty}.`
                        );
                        isValid = false;
                    } else if (qty > 0 && packets < idealPackets) {
                        $(`#ctl-packets-error-${pIndex}-${dimIndex}`).text(
                            `Packets (${packets}) < required (${idealPackets}).`).show();
                        errors.push(
                            `CTL (Process ${pIndex}, Row ${dimIndex + 1}): Packets (${packets}) < required (${idealPackets}).`
                        );
                        isValid = false;
                    } else {
                        $(`#ctl-packets-error-${pIndex}-${dimIndex}`).hide();
                    }

                    if (qty > 0 && qtyPerPacket <= 0 && packets > 0) {
                        $(`#ctl-qty-per-packet-error-${pIndex}-${dimIndex}`).text('Qty per packet must be > 0.')
                            .show();
                        errors.push(
                            `CTL (Process ${pIndex}, Row ${dimIndex + 1}): Qty per packet must be > 0.`);
                        isValid = false;
                    } else {
                        $(`#ctl-qty-per-packet-error-${pIndex}-${dimIndex}`).hide();
                    }
                });

                if (!isValid) {
                    alert('Please fix errors:\n' + errors.join('\n'));
                    return;
                }

                // AJAX submission
                $.ajax({
                    url: $(this).attr('action'),
                    method: $(this).attr('method'),
                    data: new FormData(this),
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success && response.underProductionCuts) {
                            $('[data-process-type]').each(function() {
                                const processId = $(this).data('process-id');
                                const processType = $(this).data('process-type');
                                const pIndex = $(this).attr('id').split('-')[2];

                                $(`#${processType}CutsTable-${processId} tbody tr`).each(function(
                                    index) {
                                    const $row = $(this);
                                    const cutId = $row.find(
                                        `input[name="${processType}_cut_id[]"]`).val();
                                    const cutData = response.underProductionCuts.find(
                                        item =>
                                        item.cut_id == cutId && item.cut_type ===
                                        processType);

                                    if (cutData) {
                                        const $qtyInput = $row.find(
                                                `input[name="${processType}_prod_qty[]"]`)
                                            .filter(':not([type="hidden"])');
                                        const $hiddenQtyInput = $row.find(
                                            `input[name="${processType}_prod_qty[]"][type="hidden"]`
                                        );
                                        const $grossWeightInput = $row.find(
                                            `input[name="${processType}_gross_weight[]"]`
                                        ).filter(':not([type="hidden"])');
                                        const $hiddenGrossWeightInput = $row.find(
                                            `input[name="${processType}_gross_weight[]"][type="hidden"]`
                                        );
                                        const $currWeightCell = $row.find('.curr-weight');
                                        const $balWeightCell = $row.find('.bal-weight');

                                        // Update quantity
                                        $qtyInput.val(cutData.prod_qty).data('saved-qty',
                                            cutData.prod_qty);
                                        if ($hiddenQtyInput.length) {
                                            $hiddenQtyInput.val(cutData.prod_qty);
                                        }

                                        // Update gross weight
                                        if ($grossWeightInput.length) {
                                            $grossWeightInput.val(parseFloat(cutData
                                                .gross_weight).toFixed(3));
                                        }
                                        if ($hiddenGrossWeightInput.length) {
                                            $hiddenGrossWeightInput.val(parseFloat(cutData
                                                .gross_weight).toFixed(3));
                                        }

                                        // Update weights
                                        $currWeightCell.text(parseFloat(cutData.prod_weight)
                                            .toFixed(3));
                                        $balWeightCell.text(parseFloat(cutData.bal_weight)
                                            .toFixed(3));

                                        // Update packets and qty per packet for CTL
                                        if (processType === 'ctl') {
                                            const $packetsInput = $row.find(
                                                `input[name="ctl_packets[]"]`).filter(
                                                ':not([type="hidden"])');
                                            const $qtyPerPacketInput = $row.find(
                                                    `input[name="ctl_qty_per_packet[]"]`)
                                                .filter(':not([type="hidden"])');
                                            const $hiddenPacketsInput = $row.find(
                                                `input[name="ctl_packets[]"][type="hidden"]`
                                            );
                                            const $hiddenQtyPerPacketInput = $row.find(
                                                `input[name="ctl_qty_per_packet[]"][type="hidden"]`
                                            );

                                            $packetsInput.val(cutData.packets || 0);
                                            $qtyPerPacketInput.val(cutData.qty_per_packet ||
                                                0);
                                            if ($hiddenPacketsInput.length) {
                                                $hiddenPacketsInput.val(cutData.packets ||
                                                    0);
                                            }
                                            if ($hiddenQtyPerPacketInput.length) {
                                                $hiddenQtyPerPacketInput.val(cutData
                                                    .qty_per_packet || 0);
                                            }

                                            updatePacketDetails(processId, index);
                                        }

                                        // Update row highlight and scrap status
                                        updateRowHighlight($row, processType, pIndex,
                                            index);
                                        updateScrapRadioState($row, processType, pIndex,
                                            index, cutData.prod_qty, parseFloat(
                                                $qtyInput.data('total-qty')) || 0);

                                        // Update weights
                                        updateWeights($row, cutData.prod_qty, processType,
                                            pIndex, index, processId);
                                    }

                                    // Clear local storage for this row
                                    localStorage.removeItem(`saved_qty_${pIndex}_${index}`);
                                    localStorage.removeItem(
                                        `declare_${processType}_${pIndex}_${index}`);
                                    localStorage.removeItem(
                                        `gross_weight_${processType}_${pIndex}_${index}`
                                    );
                                    localStorage.removeItem(
                                        `qty_completed_${processType}_${pIndex}_${index}`
                                    );
                                    localStorage.setItem(`plan_saved_${pIndex}_${index}`,
                                        'true');
                                });

                                // Update process balance weights
                                updateCoilDetailsBalanceWeights();
                            });

                            isPlanModified = false;
                            alert('Plan saved!');
                        } else {
                            alert('saved');
                        }
                    },
                    error: function(xhr) {
                        alert('sav!');
                    }
                });
            });
        </script>



        <script>
            $(document).ready(function() {
                // Function to update weights for a row
                function updateRowWeights($row, processType, pIndex, rowIndex, processId) {
                    const $qtyInput = $row.find(`input[name="${processType}_prod_qty[]"]`).filter(
                        ':not([type="hidden"])');
                    const quantity = parseFloat($qtyInput.val()) || 0;
                    const totalQty = parseFloat($qtyInput.data('total-qty')) || 0;
                    const totalWeight = parseFloat($qtyInput.data('total-weight')) || 0;

                    // Calculate current and balance weights
                    const currentWeight = totalQty > 0 ? (quantity / totalQty) * totalWeight : 0;
                    const balWeight = totalQty > 0 ? Math.max(0, totalWeight - currentWeight) : totalWeight;

                    // Update DOM
                    $row.find('.curr-weight').text(currentWeight.toFixed(3));
                    $row.find('.bal-weight').text(balWeight.toFixed(3));

                    // Update success message and row highlight
                    if (quantity >= totalQty && totalQty > 0) {
                        $(`#${processType}-success-${pIndex}-${rowIndex}`).show();
                        $row.addClass('fully-used');
                    } else {
                        $(`#${processType}-success-${pIndex}-${rowIndex}`).hide();
                        $row.removeClass('fully-used');
                    }

                    // Log details after updating weights
                    console.log(
                        `[${processType.toUpperCase()}] Row ${rowIndex + 1} (Process ID: ${processId}) - Updated:`);
                    console.log(`  Quantity: ${quantity}`);
                    console.log(`  Total Quantity: ${totalQty}`);
                    console.log(`  Total Weight: ${totalWeight.toFixed(3)} TON`);
                    console.log(`  Current Weight: ${currentWeight.toFixed(3)} TON`);
                    console.log(`  Balance Weight: ${balWeight.toFixed(3)} TON`);
                    console.log(`  Fully Used: ${quantity >= totalQty && totalQty > 0}`);
                }

                // Event listener for quantity input changes
                $('input[name="crs_prod_qty[]"], input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])').on(
                    'input',
                    function() {
                        const $input = $(this);
                        const $row = $input.closest('tr');
                        const processType = $row.closest('.process-section').data('process-type');
                        const processId = $row.closest('.process-section').data('process-id');
                        const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                        const rowIndex = $row.index();

                        // Update weights on input change
                        updateRowWeights($row, processType, pIndex, rowIndex, processId);

                        // Additional console log after input change
                        console.log(
                            `[${processType.toUpperCase()}] Input Changed - Row ${rowIndex + 1} (Process ID: ${processId}):`
                        );
                        console.log(`  New Quantity Entered: ${parseFloat($input.val()) || 0}`);
                        console.log(
                            `  Timestamp: ${new Date().toLocaleString('en-US', { timeZone: 'Asia/Kolkata' })}`);
                    });
            });
        </script>


        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Create single tooltip element
                const tooltip = document.createElement('div');
                tooltip.className = 'tooltip-box';
                document.body.appendChild(tooltip);

                // Validate single quantity input
                function validateQty(input, event) {
                    const $input = $(input);
                    const processType = $input.attr('name').includes('crs') ? 'crs' : 'ctl';
                    const pIndex = $input.closest('.process-section').attr('id').split('-')[2];
                    const rowIndex = $input.closest('tr').index();
                    const qty = parseFloat($input.val()) || 0;
                    const savedQty = parseFloat(localStorage.getItem(`saved_qty_${pIndex}_${rowIndex}`)) || 0;
                    const isPlanSaved = localStorage.getItem(`plan_saved_${pIndex}_${rowIndex}`) === 'true';
                    const $errorDiv = $(`#${processType}-error-${pIndex}-${rowIndex}`);
                    const errorMsg =
                        `Cannot set qty below saved (${savedQty}) for ${processType.toUpperCase()} (P${pIndex}, R${rowIndex + 1})`;

                    // Immediate validation
                    if (isPlanSaved && qty < savedQty) {
                        $input.val(savedQty); // Revert to saved quantity
                        $input.addClass('is-invalid');
                        $input.attr('data-tooltip', errorMsg);
                        $errorDiv.text(errorMsg).show();
                        tooltip.innerHTML = errorMsg;
                        tooltip.style.display = 'block';
                        tooltip.style.left = (event.pageX + 10) + 'px';
                        tooltip.style.top = (event.pageY + 10) + 'px';
                        console.error(errorMsg); // Log error to console
                        return false;
                    } else {
                        $input.removeClass('is-invalid');
                        $input.removeAttr('data-tooltip');
                        $errorDiv.hide();
                        tooltip.style.display = 'none';
                        return true;
                    }
                }

                // Validate all quantities
                function validateAllQuantities() {
                    let isValid = true;
                    let errors = [];

                    $('input[name="crs_prod_qty[]"], input[name="ctl_prod_qty[]"]').filter(':not([type="hidden"])')
                        .each(function() {
                            const $input = $(this);
                            const processType = $input.attr('name').includes('crs') ? 'crs' : 'ctl';
                            const pIndex = $input.closest('.process-section').attr('id').split('-')[2];
                            const rowIndex = $input.closest('tr').index();
                            const qty = parseFloat($input.val()) || 0;
                            const savedQty = parseFloat(localStorage.getItem(`saved_qty_${pIndex}_${rowIndex}`)) ||
                                0;
                            const isPlanSaved = localStorage.getItem(`plan_saved_${pIndex}_${rowIndex}`) === 'true';
                            const $errorDiv = $(`#${processType}-error-${pIndex}-${rowIndex}`);
                            const errorMsg =
                                `Cannot set qty below saved (${savedQty}) for ${processType.toUpperCase()} (P${pIndex}, R${rowIndex + 1})`;

                            if (isPlanSaved && qty < savedQty) {
                                isValid = false;
                                errors.push(errorMsg);
                                $input.val(savedQty);
                                $input.addClass('is-invalid');
                                $errorDiv.text(errorMsg).show();
                            } else {
                                $input.removeClass('is-invalid');
                                $errorDiv.hide();
                            }
                        });

                    return {
                        isValid,
                        errors
                    };
                }

                // Real-time validation on input
                $('#productionForm').on('input', 'input[name="crs_prod_qty[]"], input[name="ctl_prod_qty[]"]', function(
                    e) {
                    validateQty(this, e);
                    // Trigger weight updates after validation
                    const $row = $(this).closest('tr');
                    const processType = $row.closest('.process-section').data('process-type');
                    const processId = $row.closest('.process-section').data('process-id');
                    const pIndex = $row.closest('.process-section').attr('id').split('-')[2];
                    const rowIndex = $row.index();
                    updateRowWeights($row, processType, pIndex, rowIndex, processId);
                });

                // Update tooltip position on mousemove
                $('#productionForm').on('mousemove', 'input[name="crs_prod_qty[]"], input[name="ctl_prod_qty[]"]',
                    function(e) {
                        const msg = $(this).attr('data-tooltip');
                        if (msg) {
                            tooltip.innerHTML = msg;
                            tooltip.style.display = 'block';
                            tooltip.style.left = (e.pageX + 10) + 'px';
                            tooltip.style.top = (e.pageY + 10) + 'px';
                        }
                    });

                // Hide tooltip on mouseout
                $('#productionForm').on('mouseout', 'input[name="crs_prod_qty[]"], input[name="ctl_prod_qty[]"]',
                    function() {
                        tooltip.style.display = 'none';
                        // Only remove is-invalid if the quantity is valid
                        const $input = $(this);
                        const processType = $input.attr('name').includes('crs') ? 'crs' : 'ctl';
                        const pIndex = $input.closest('.process-section').attr('id').split('-')[2];
                        const rowIndex = $input.closest('tr').index();
                        const qty = parseFloat($input.val()) || 0;
                        const savedQty = parseFloat(localStorage.getItem(`saved_qty_${pIndex}_${rowIndex}`)) || 0;
                        const isPlanSaved = localStorage.getItem(`plan_saved_${pIndex}_${rowIndex}`) === 'true';
                        if (!isPlanSaved || qty >= savedQty) {
                            $input.removeClass('is-invalid');
                        }
                    });

                // Form submission validation
                $('#productionForm').on('submit', function(e) {
                    const {
                        isValid,
                        errors
                    } = validateAllQuantities();
                    if (!isValid) {
                        e.preventDefault();
                        alert('Please fix the following errors:\n' + errors.join('\n'));
                        errors.forEach(error => console.error(error)); // Log errors to console
                    }
                });

                // Completed button validation
                $('.completed-button').on('click', function(e) {
                    const {
                        isValid,
                        errors
                    } = validateAllQuantities();
                    if (!isValid) {
                        e.preventDefault();
                        alert('Please fix the following errors before marking as completed:\n' + errors.join(
                            '\n'));
                        errors.forEach(error => console.error(error)); // Log errors to console
                        return false;
                    }
                    return confirm(
                        'Please confirm all required client and coil details are filled before marking this plan as Completed. Proceed?'
                        );
                });
            });
        </script>
    </div>
@endsection
