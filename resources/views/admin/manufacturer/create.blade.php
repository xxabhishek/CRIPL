@extends('layouts.structure')

@section('content')
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header text-dark">
                <h5 class="mb-0">Create Manufacturer</h5>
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

                <form action="{{ route('manufacturer.store') }}" method="POST" class="row g-3">
                    @csrf



                    {{-- select plants for manufacturer  --}}
                    <div class="col-12">
                        <label class="form-label">Select Plant</label>
                        <span class="text-danger">*</span>
                        <div>
                            @foreach ($plants as $plant)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input @error('plant_id') is-invalid @enderror" type="checkbox"
                                        name="plant_id[]" value="{{ $plant->id }}" id="plant_{{ $plant->id }}"
                                        {{ in_array($plant->id, old('plant_id', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label"
                                        for="plant_{{ $plant->id }}">{{ $plant->name }}</label>
                                </div>
                            @endforeach
                        </div>
                        @include('admin.partials.form-errors', ['field' => 'plant_id'])
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="manufacturer_name">Manufacturer Name</label>
                        <span class="text-danger">*</span>
                        <input type="text" class="form-control @error('manufacturer_name') is-invalid @enderror"
                            id="manufacturer_name" name="manufacturer_name" value="{{ old('manufacturer_name') }}" required>
                        @include('admin.partials.form-errors', ['field' => 'manufacturer_name'])
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="manufacturer_code">Manufacturer Code</label>
                        <span class="text-danger">*</span>
                        <input type="text" class="form-control" id="manufacturer_code"
                            value="{{ $nextManufacturerCode }}" readonly>
                    </div>



                    <div class="col-md-4">
                        <label class="form-label" for="contact_person">Contact Person</label>
                        <input type="text" class="form-control @error('contact_person') is-invalid @enderror"
                            id="contact_person" name="contact_person" value="{{ old('contact_person') }}">
                        @include('admin.partials.form-errors', ['field' => 'contact_person'])
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" value="{{ old('email') }}">
                        @include('admin.partials.form-errors', ['field' => 'email'])
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="mobile">Mobile</label>
                        <input type="text" class="form-control @error('mobile') is-invalid @enderror" id="mobile"
                            name="mobile" value="{{ old('mobile') }}">
                        @include('admin.partials.form-errors', ['field' => 'mobile'])
                    </div>

                    <div class="col-md-12">
                        <label class="form-label" for="address">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="4">{{ old('address') }}</textarea>
                        @include('admin.partials.form-errors', ['field' => 'address'])
                    </div>

                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-success px-4">Save</button>
                        <a href="{{ route('manufacturer.index') }}" class="btn btn-danger px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
