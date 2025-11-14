@extends('layouts.layout')

@section('page-title', 'Employees')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Employees</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#employeeModal" data-mode="add">
                + Add Employee
            </button>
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
                                <a href="{{ route('employees.edit', $employee->id) }}"
                                    class="btn btn-sm btn-warning editEmployee">Edit</a>
                                <form action="{{ route('employees.destroy', $employee->id) }}" method="POST"
                                    class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- ✅ Add/Edit Employee Modal -->
    <div class="modal fade" id="employeeModal" tabindex="-1" aria-labelledby="employeeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="employeeForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="employee_id" name="employee_id">
                    <div class="modal-header">
                        <h5 class="modal-title" id="employeeModalLabel">Add New Employee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label>First Name</label>
                            <input type="text" name="first_name" class="form-control" placeholder="Enter first name">
                            <span class="text-danger error-text first_name_error"></span>
                        </div>

                        <div class="mb-3">
                            <label>Last Name</label>
                            <input type="text" name="last_name" class="form-control" placeholder="Enter last name">
                            <span class="text-danger error-text last_name_error"></span>
                        </div>

                        <div class="mb-3">
                            <label>Company</label>
                            <select name="company_id" class="form-select">
                                <option value="">-- Select Company --</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                            <span class="text-danger error-text company_id_error"></span>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email">
                            <span class="text-danger error-text email_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter password">
                            <span class="text-danger error-text password_error"></span>
                        </div>

                        <div class="mb-3">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Confirm password">
                            <span class="text-danger error-text password_confirmation_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="number" name="phone" class="form-control" placeholder="Enter phone number">
                            <span class="text-danger error-text phone_error"></span>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary add-employee">Save Employee</button>
                    </div>
                </form>
            </div>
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

            // Reset modal when adding new employee
            $('#employeeModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const mode = button.data('mode');
                const form = $('#employeeForm');

                if (mode === 'add') {
                    $('#employeeModalLabel').text('Add New Employee');
                    form[0].reset();
                    $('#employee_id').val('');
                    $('.error-text').text('');
                    $('.add-employee').text('Save Employee');

                    $('input[name="password"]').closest('.mb-3').show();
                    $('input[name="password_confirmation"]').closest('.mb-3').show();
                }
            });

            // Edit Employee
            $(document).on('click', '.editEmployee', function(e) {
                e.preventDefault();
                const id = $(this).closest('tr').find('td:first').data('id');

                if (!id) return alert('Employee ID not found');

                $.ajax({
                    url: `/employees/${id}/edit`,
                    type: 'GET',
                    success: function(response) {
                        const emp = response.data;
                        var employeeModal = new bootstrap.Modal(document.getElementById(
                            'employeeModal'));
                        employeeModal.show();

                        $('#employeeModalLabel').text('Edit Employee');
                        $('#employee_id').val(emp.id);
                        $('input[name="first_name"]').val(emp.first_name);
                        $('input[name="last_name"]').val(emp.last_name);
                        $('select[name="company_id"]').val(emp.company_id);
                        $('input[name="email"]').val(emp.email);
                        $('input[name="phone"]').val(emp.phone);
                        $('.add-employee').text('Update Employee');

                        // Hide password fields if not changing
                        $('input[name="password"]').val('');
                        $('input[name="password_confirmation"]').val('');

                    },
                    error: function() {
                        alert('Unable to fetch employee details.');
                    }
                });
            });

            // View Employee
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

            // Save / Update Employee
            $('#employeeForm').on('submit', function(e) {
                e.preventDefault();
                $('.error-text').text('');

                const id = $('#employee_id').val();
                const formData = new FormData(this);
                let url = id ? `/employees/${id}` : "{{ route('employees.store') }}";
                let method = 'POST';
                if (id) formData.append('_method', 'PUT');

                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            const emp = response.data;

                            // Prepare actions HTML
                            const actionHtml = `
            <button class="btn btn-sm btn-info viewEmployee" data-id="${emp.id}">View</button>
            <a href="/employees/${emp.id}/edit" class="btn btn-sm btn-warning editEmployee">Edit</a>
            <form action="/employees/${emp.id}" method="POST" class="d-inline delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
        `;

                            if (id) {
                                // Update existing row
                                const row = table.row($(`#employeesTable td[data-id="${id}"]`)
                                    .closest('tr'));
                                if (row.node()) {
                                    const serialNumber = row.index() + 1;

                                    row.data([
                                        serialNumber, // first column temporarily
                                        emp.first_name,
                                        emp.last_name,
                                        emp.company ? emp.company.name : 'N/A',
                                        emp.email,
                                        emp.phone,
                                        actionHtml
                                    ]).draw(false);

                                    // Set data-id on first <td> after drawing
                                    $(row.node()).find('td:first').attr('data-id', emp.id);
                                }
                            } else {
                                // Add new row
                                const serialNumber = table.rows().count() + 1;
                                const rowNode = table.row.add([
                                    serialNumber, // first column temporarily
                                    emp.first_name,
                                    emp.last_name,
                                    emp.company ? emp.company.name : 'N/A',
                                    emp.email,
                                    emp.phone,
                                    actionHtml
                                ]).draw(false).node();

                                // Set data-id on first <td>
                                $(rowNode).find('td:first').attr('data-id', emp.id);
                            }

                            var modalEl = document.getElementById('employeeModal');
                            var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap
                                .Modal(modalEl);
                            modal.hide();

                            // Reset form
                            $('#employeeForm')[0].reset();
                            $('#employee_id').val('');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('.' + key + '_error').text(value[0]);
                            });
                        } else {
                            alert('Something went wrong!');
                        }
                    }
                });
            });

            // Delete Employee
            $(document).on('submit', '.delete-form', function(e) {
                e.preventDefault();
                if (!confirm('Are you sure you want to delete this employee?')) return;

                const form = $(this);
                const url = form.attr('action');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success) {
                            table.row(form.closest('tr')).remove().draw();
                            $('body').append(`
                        <div class="alert alert-success alert-dismissible fade show position-fixed bottom-0 end-0 m-4" role="alert">
                            ${response.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `);
                        }
                    },
                    error: function() {
                        alert('Failed to delete employee.');
                    }
                });
            });
        });
    </script>
@endsection
