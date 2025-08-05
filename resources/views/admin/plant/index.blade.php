@extends('layouts.structure')

@section('content')
    @include('components.toast')

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header text-dark d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Plants</h5>
                <a href="{{ route('plant.create') }}" class="btn btn-primary">Create Plant</a>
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

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($plants as $plant)
                            <tr>
                                <td>{{ $plant->name ?? 'No Name' }}</td>
                                <td>
                                    <a href="{{ route('plant.edit', $plant->id) }}" class="btn btn-success btn-sm">Edit</a>
                                    <form action="{{ route('plant.destroy', $plant->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">No plants found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
