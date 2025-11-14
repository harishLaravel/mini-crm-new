@extends('layouts.layout')
@section('page-title', 'Employees')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
        </div>

        <div class="card-body">
            <table id="employeesTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Company</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($employees as $employee)
                        <tr>
                            <td data-id="{{ $employee->id }}">{{ $i++ }}</td>
                            <td>{{ $employee->first_name }}</td>
                            <td>{{ $employee->last_name }}</td>
                            <td>{{ $employee->company->name ?? 'N/A' }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->phone }}</td>
                            <td>
                                <button class="btn btn-sm btn-info viewEmployee" data-id="{{ $employee->id }}">View</button>
                                {{-- <a href="{{ route('employees.edit', $employee->id) }}"
                                    class="btn btn-sm btn-warning editEmployee">Edit</a>
                                <form action="{{ route('employees.destroy', $employee->id) }}" method="POST"
                                    class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form> --}}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- ✅ View Employee Modal -->
    <div class="modal fade" id="viewEmployeeModal" tabindex="-1" aria-labelledby="viewEmployeeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="viewEmployeeModalLabel">Employee Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <ul class="list-group">
                        <li class="list-group-item"><strong>ID:</strong> <span id="view-id"></span></li>
                        <li class="list-group-item"><strong>First Name:</strong> <span id="view-first_name"></span></li>
                        <li class="list-group-item"><strong>Last Name:</strong> <span id="view-last_name"></span></li>
                        <li class="list-group-item"><strong>Company:</strong> <span id="view-company"></span></li>
                        <li class="list-group-item"><strong>Email:</strong> <span id="view-email"></span></li>
                        <li class="list-group-item"><strong>Phone:</strong> <span id="view-phone"></span></li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let table = $('#employeesTable').DataTable();

            $(document).on('click', '.viewEmployee', function(e) {
                e.preventDefault();
                const id = $(this).data('id');

                $.ajax({
                    url: `/employees/${id}`,
                    type: 'GET',
                    success: function(response) {
                        const e = response.data;
                        $('#viewEmployeeModal').modal('show');
                        $('#view-id').text(e.id);
                        $('#view-first_name').text(e.first_name);
                        $('#view-last_name').text(e.last_name);
                        $('#view-company').text(e.company ? e.company.name : 'N/A');
                        $('#view-email').text(e.email);
                        $('#view-phone').text(e.phone);
                    },
                    error: function() {
                        alert('Unable to load employee details.');
                    }
                });
            });
        });
    </script>
@endsection
