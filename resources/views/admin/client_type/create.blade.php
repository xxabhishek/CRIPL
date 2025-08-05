@extends('layouts.structure')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header text-dark">
            <h5 class="mb-0">Create Client Type</h5>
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

            <form action="{{ route('client_type.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-6">
                    <label class="form-label" for="name">Client Type Name</label>
                    <span class="text-danger">*</span>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           id="name" name="name" value="{{ old('name') }}" required>
                    @include('admin.partials.form-errors', ['field' => 'name'])
                </div>

                <div class="col-12 text-end mt-4">
                    <button type="submit" class="btn btn-success px-4">Save</button>
                    <a href="{{ route('client_type.index') }}" class="btn btn-danger px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection