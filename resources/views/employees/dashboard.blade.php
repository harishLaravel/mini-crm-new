@extends('layouts.layout')
@section('page-title', 'Employees Dashboard')

@section('content')
    <div class="container mt-4">

        <h2 class="mb-4">Profile Detail</h2>

        <div class="row justify-content-center">
            <div class="col-md-6">

                <!-- Profile Card -->
                <div class="card shadow-sm border-0">

                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">{{ $employee->first_name }} {{ $employee->last_name }}</h4>
                        <small>Employee Profile</small>
                    </div>

                    <div class="card-body">

                        <ul class="list-group list-group-flush">

                            <li class="list-group-item">
                                <strong>First Name:</strong>
                                <span class="float-end">{{ $employee->first_name }}</span>
                            </li>

                            <li class="list-group-item">
                                <strong>Last Name:</strong>
                                <span class="float-end">{{ $employee->last_name }}</span>
                            </li>

                            <li class="list-group-item">
                                <strong>Email:</strong>
                                <span class="float-end">{{ $employee->email }}</span>
                            </li>

                            <li class="list-group-item">
                                <strong>Phone:</strong>
                                <span class="float-end">{{ $employee->phone }}</span>
                            </li>

                            <li class="list-group-item">
                                <strong>Company:</strong>
                                <span class="float-end">
                                    {{ $employee->company->name ?? 'N/A' }}
                                </span>
                            </li>

                            <li class="list-group-item">
                                <strong>Company Website:</strong>
                                <span class="float-end">
                                    <a href="{{ $employee->company->website ?? '#' }}" target="_blank">
                                        {{ $employee->company->website ?? 'N/A' }}
                                    </a>
                                </span>
                            </li>

                        </ul>

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
