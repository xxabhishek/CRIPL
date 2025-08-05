@extends('layouts.structure')

@section('content')
    <div class="container mt-4">
        <div class="row">

            <!-- Back Button -->
            <div class="col-12 text-end mb-3">
                <a href="{{ route('manufacturer.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left-circle"></i> Back to List
                </a>
            </div>

            <!-- Manufacturer Details Card -->
            <div class="col-md-10 mx-auto">
                <div class="card border-0 shadow rounded-4">
                    <div class="card-header rounded-top-4 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-building-gear me-2"></i>Manufacturer Details</h5>
                    </div>

                    <div class="card-body">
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

                        <div class="row mb-3">
                            <div class="col-md-4"><strong>Name:</strong> {{ $manufacturer->manufacturer_name }}</div>
                            <div class="col-md-4"><strong>Code:</strong> {{ $manufacturer->manufacturer_code }}</div>
                            <div class="col-md-4"><strong>Contact Person:</strong> {{ $manufacturer->contact_person ?? 'N/A' }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4"><strong>Email:</strong> {{ $manufacturer->email ?? 'N/A' }}</div>
                            <div class="col-md-4"><strong>Mobile:</strong> {{ $manufacturer->mobile ?? 'N/A' }}</div>
                            <div class="col-md-4"><strong>Address:</strong> {{ $manufacturer->address ?? 'N/A' }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4"><strong>Created At:</strong> {{ $manufacturer->created_at->format('d-m-Y H:i:s') }}</div>
                            <div class="col-md-4"><strong>Updated At:</strong> {{ $manufacturer->updated_at->format('d-m-Y H:i:s') }}</div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    </div>
@endsection
