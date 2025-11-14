@extends('layouts.layout')

@section('page-title', 'Companies')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Companies</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#companyModal" data-mode="add">
                + Add Company
            </button>

        </div>

        <div class="card-body">
            <table id="companiesTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Website</th>
                        <th>Logo</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($companies as $company)
                        <tr>

                            <td data-id="{{ $company->id }}">{{ $i++ }}</td>
                            <td>{{ $company->name }}</td>
                            <td>{{ $company->email }}</td>
                            <td>{{ $company->website }}</td>
                            <td>
                                @php
                                    $logoPath = json_decode($company->logo, true);
                                @endphp

                                @if ($logoPath)
                                    <img src="{{ asset($logoPath) }}" width="50">
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info viewCompany" data-id="{{ $company->id }}">View</button>
                                <a href="{{ route('companies.edit', $company->id) }}"
                                    class="btn btn-sm btn-warning editCompany">Edit</a>
                                <form action="{{ route('companies.destroy', $company->id) }}" method="POST"
                                    class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- ✅ Bootstrap Modal for Add Company -->
    <div class="modal fade" id="companyModal" tabindex="-1" aria-labelledby="companyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="companyForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="company_id" name="company_id">
                    <div class="modal-header">
                        <h5 class="modal-title" id="companyModalLabel">Add New Company</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Company Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter company name">
                            <span class="text-danger error-text name_error"></span>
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
                            <label>Logo</label>

                            <div id="logo-preview" class="mb-2" style="display: none;">
                                <img src="" alt="Company Logo" id="logo-image" width="80"
                                    class="border rounded">
                                <p id="logo-filename" class="mt-1 text-muted small"></p>
                            </div>

                            <input type="file" name="logo" class="form-control" accept=".jpg,.png">
                            <span class="text-danger error-text logo_error"></span>
                        </div>


                        <div class="mb-3">
                            <label>Website</label>
                            <input type="text" name="website" class="form-control" placeholder="https://example.com">
                            <span class="text-danger error-text website_error"></span>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="add-company btn btn-primary">Save Company</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ✅ View Company Modal -->
    <div class="modal fade" id="viewCompanyModal" tabindex="-1" aria-labelledby="viewCompanyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="viewCompanyModalLabel">Company Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img id="view-logo" src="" width="100" class="border rounded mb-2" alt="Logo">
                        <p id="view-logo-name" class="small text-muted"></p>
                    </div>
                    <ul class="list-group">
                        <li class="list-group-item"><strong>ID:</strong> <span id="view-id"></span></li>
                        <li class="list-group-item"><strong>Name:</strong> <span id="view-name"></span></li>
                        <li class="list-group-item"><strong>Email:</strong> <span id="view-email"></span></li>
                        <li class="list-group-item"><strong>Website:</strong>
                            <a href="#" id="view-website" target="_blank"></a>
                        </li>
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
            let table = $('#companiesTable').DataTable();

            $('#companyModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const mode = button.data('mode');
                const modal = $(this);
                const form = $('#companyForm');

                if (mode === 'add') {
                    modal.find('.modal-title').text('Add New Company');
                    form[0].reset();
                    $('#company_id').val('');
                    $('.error-text').text('');
                    $('#logo-preview').hide();
                    $('.add-company').text('Save Company');

                    $('input[name="password"]').closest('.mb-3').show();
                    $('input[name="password_confirmation"]').closest('.mb-3').show();
                }
            });

            $(document).on('click', '.viewCompany', function(e) {
                e.preventDefault();
                const id = $(this).data('id');

                $.ajax({
                    url: `/companies/${id}`, 
                    type: 'GET',
                    success: function(response) {
                        const c = response.data;

                        $('#view-id').text(c.id);
                        $('#view-name').text(c.name);
                        $('#view-email').text(c.email);
                        $('#view-website').attr('href', c.website).text(c.website);

                        if (c.logo) {
                            let logoPath;
                            try {
                                logoPath = JSON.parse(c.logo);
                            } catch {
                                logoPath = c.logo;
                            }
                            $('#view-logo').attr('src', '/' + logoPath);
                            $('#view-logo-name').text(logoPath.split('/').pop());
                        } else {
                            $('#view-logo').attr('src', '');
                            $('#view-logo-name').text('');
                        }

                        $('#viewCompanyModal').modal('show');
                    },
                    error: function() {
                        alert('Unable to fetch company details.');
                    }
                });
            });

            $(document).on('click', '.editCompany', function(e) {
                e.preventDefault();
                const id = $(this).closest('tr').find('td:first').data('id');
                console.log(id);

                $.ajax({
                    url: `/companies/${id}/edit`,
                    type: 'GET',
                    success: function(response) {
                        const company = response.data;

                        $('#companyModal').modal('show');
                        $('#companyModalLabel').text('Edit Company');
                        $('#company_id').val(company.id);
                        $('input[name="name"]').val(company.name);
                        $('input[name="email"]').val(company.email);
                        $('input[name="website"]').val(company.website);
                        $('.error-text').text('');
                        $('.add-company').text('Update Company');

                        // Password fields optional on edit
                        $('input[name="password"]').val('');
                        $('input[name="password_confirmation"]').val('');
                        $('input[name="password"]').closest('.mb-3').show();
                        $('input[name="password_confirmation"]').closest('.mb-3').show();

                        // Show logo preview if exists
                        if (company.logo) {
                            let logoPath;
                            try {
                                logoPath = JSON.parse(company.logo);
                            } catch {
                                logoPath = company.logo;
                            }

                            $('#logo-preview').show();
                            $('#logo-image').attr('src', '/' + logoPath);
                            $('#logo-filename').text(logoPath.split('/').pop());
                        } else {
                            $('#logo-preview').hide();
                        }
                    },
                    error: function() {
                        alert('Unable to fetch company details.');
                    },
                });
            });

            // Live file preview
            $('input[name="logo"]').on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        $('#logo-preview').show();
                        $('#logo-image').attr('src', event.target.result);
                        $('#logo-filename').text(file.name);
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Handle form submit (Add or Update)
            $('#companyForm').on('submit', function(e) {
                e.preventDefault();
                $('.error-text').text('');

                const companyId = $('#company_id').val();
                const formData = new FormData(this);
                let url = companyId ? `/companies/${companyId}` : "{{ route('companies.store') }}";
                let method = companyId ? 'POST' : 'POST';
                if (companyId) formData.append('_method', 'PUT'); // for Laravel PUT

                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            const c = response.data;

                            let logoHtml = '';
                            if (c.logo) {
                                let logoPath;
                                try {
                                    logoPath = JSON.parse(c.logo);
                                } catch {
                                    logoPath = c.logo;
                                }
                                logoHtml = `<img src="/${logoPath}" width="50">`;
                            }

                            const actionsHtml = `
            <button class="btn btn-sm btn-info viewCompany" data-id="${c.id}">View</button>
            <a href="/companies/${c.id}/edit" class="btn btn-sm btn-warning editCompany">Edit</a>
            <form action="/companies/${c.id}" method="POST" class="d-inline delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
        `;

                            if (companyId) {
                                // Update existing row
                                const row = table.row($(
                                        `#companiesTable td[data-id="${companyId}"]`)
                                    .closest('tr'));
                                if (row.node()) {
                                    const serialNumber = row.index() + 1;

                                    row.data([
                                        serialNumber,
                                        c.name,
                                        c.email ?? '',
                                        c.website ?? '',
                                        logoHtml,
                                        actionsHtml
                                    ]).draw(false);

                                    $(row.node()).find('td:first').attr("data-id", c.id);
                                }
                            } else {
                                // Add new row
                                const serialNumber = table.rows().count() + 1;
                                const rowNode = table.row.add([
                                    serialNumber,
                                    c.name,
                                    c.email ?? '',
                                    c.website ?? '',
                                    logoHtml,
                                    actionsHtml
                                ]).draw(false).node();

                                $(rowNode).find('td:first').attr("data-id", c.id);
                            }

                            // Close modal and reset form
                            var modalEl = document.getElementById('companyModal');
                            var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap
                                .Modal(modalEl);
                            modal.hide();
                            $('#companyForm')[0].reset();
                            $('#logo-preview').hide();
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
                    },
                });
            });


            // Handle Delete button
            $(document).on('submit', '.delete-form', function(e) {
                e.preventDefault();
                if (!confirm('Are you sure you want to delete this company?')) return;

                const form = $(this);
                const url = form.attr('action');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success) {
                            const row = form.closest('tr');
                            $('#companiesTable').DataTable().row(row).remove().draw(false);

                            $('body').append(`
                        <div class="alert alert-success alert-dismissible fade show position-fixed bottom-0 end-0 m-4" role="alert">
                            ${response.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `);
                        }
                    },
                    error: function() {
                        alert('Failed to delete company. Please try again.');
                    }
                });
            });

        });
    </script>

@endsection
