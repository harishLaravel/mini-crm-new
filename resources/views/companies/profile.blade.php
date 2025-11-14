@extends('layouts.layout')
@section('page-title', 'Profile')

@section('content')
    <div class="container mt-4">


        <div class="row justify-content-center">
            <div class="col-md-6">

                <!-- Profile Card -->
                <div class="card shadow-sm border-0">

                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">{{ $company->name }}</h4>
                        <small>Company Profile</small>
                    </div>

                    <div class="card-body">

                        <ul class="list-group list-group-flush">

                            <li class="list-group-item">
                                <strong>Company Name:</strong>
                                <span class="float-end">{{ $company->name }}</span>
                            </li>

                            <li class="list-group-item">
                                <strong>Email:</strong>
                                <span class="float-end">{{ $company->email }}</span>
                            </li>

                            <li class="list-group-item">
                                <strong>Website:</strong>
                                <span class="float-end">
                                    <a href="{{ $company->website }}" target="_blank">
                                        {{ $company->website }}
                                    </a>
                                </span>
                            </li>

                            <li class="list-group-item">
                                <strong>Logo:</strong>
                                <span class="float-end">
                                    @php
                                        $logoPath = json_decode($company->logo, true);
                                    @endphp

                                    @if ($logoPath)
                                        <img src="{{ asset($logoPath) }}" width="50">
                                    @endif
                                </span>
                            </li>
                        </ul>

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
