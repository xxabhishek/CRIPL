@extends('layouts.structure')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header text-dark d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Line Details</h5>
            <a href="{{ route('line.index') }}" class="btn btn-primary">Back to Lines</a>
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

            <div class="row">
                <div class="col-md-6">
                    <p><strong>Name:</strong> {{ $line->name }}</p>
                    <p><strong>Client:</strong> {{ $line->client->client_name ?? 'N/A' }}</p>
                    <p><strong>Plant:</strong> {{ $line->plant->name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Created At:</strong> {{ $line->created_at->format('d-m-Y H:i:s') }}</p>
                    <p><strong>Updated At:</strong> {{ $line->updated_at->format('d-m-Y H:i:s') }}</p>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('line.edit', $line->id) }}" class="btn btn-primary">Edit</a>
                <button type="button" class="btn btn-danger delete-btn" data-id="{{ $line->id }}" title="Delete Line">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('.delete-btn').on('click', function() {
        let lineId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("line.destroy", ":id") }}'.replace(':id', lineId),
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'DELETE'
                    },
                    success: function(response) {
                        Swal.fire('Deleted!', 'The line has been deleted.', 'success')
                            .then(() => window.location.href = '{{ route("line.index") }}');
                    },
                    error: function(xhr) {
                        Swal.fire('Error!', 'Something went wrong: ' + xhr.responseText, 'error');
                    }
                });
            }
        });
    });
});
</script>
@endsection