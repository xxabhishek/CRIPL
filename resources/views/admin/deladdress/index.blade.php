@extends('layouts.structure')

@section('title', 'Delivery Addresses List')

@section('content')
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header text-dark">
                <h5 class="mb-0">Delivery Addresses List</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <a href="{{ route('client.addresses.create') }}" class="btn btn-primary">Add New Addresses</a>
                </div>
                @if ($clients->isEmpty() || $clients->every(fn($client) => empty($client->delivery_address)))
                    <p class="text-muted">No clients with delivery addresses found.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Client Name</th>
                                    <th>Client Code</th>
                                    <th>Delivery Addresses</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clients as $client)
                                    @if (!empty($client->delivery_address))
                                        <tr>
                                            <td>{{ $client->client_name }}</td>
                                            <td>{{ $client->client_code }}</td>
                                            <td>
                                                <ul class="list-unstyled mb-0">
                                                    @foreach ($client->delivery_address as $address)
                                                        <li>{{ $address }}</li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td>
                                                <a href="{{ route('client.addresses.create', ['edit_client_id' => $client->client_id]) }}"
                                                    class="btn btn-primary btn-sm">Edit</a>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
