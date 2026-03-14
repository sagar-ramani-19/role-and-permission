@extends('layouts.app')

@section('content')
    <div class="container table-responsive">
        <button class="btn btn-primary mb-3" onclick="openCreateModal()">Add User</button>
        <table id="usersTable" class="datatable table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact No</th>
                    <th>Page Follower</th>
                    <th>Page Link</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>

    <!-- Permission Modal -->
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Add User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="userForm">
                    @csrf
                    <input type="hidden" id="user_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">User Name</label>
                            <input type="text" class="form-control" id="name" name="name">
                            <span id="error-name" class="text-danger"></span>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email" name="email">
                            <span id="error-name" class="text-danger"></span>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Contact No</label>
                            <input type="text" class="form-control" id="contact_number" name="contact_number">
                            <span id="error-name" class="text-danger"></span>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Page Follower</label>
                            <input type="text" class="form-control" id="page_followers" name="page_followers">
                            <span id="error-name" class="text-danger"></span>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Page Link</label>
                            <input type="text" class="form-control" id="page_link" name="page_link">
                            <span id="error-name" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            if ($.fn.DataTable.isDataTable("#usersTable")) {
                $("#usersTable").DataTable().clear().destroy(); // Properly clear & destroy previous instance
            }

            table = $("#usersTable").DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                scrollX: true, // Helps when columns overflow
                autoWidth: false,
                ajax: "{{ route('pageusers.index') }}",
                columns: [{
                        data: "id",
                        name: "id"
                    },
                    {
                        data: "name",
                        name: "name"
                    },
                    {
                        data: "email",
                        name: "email"
                    },
                    {
                        data: "contact_number",
                        name: "contact_number"
                    },
                    {
                        data: "page_followers",
                        name: "page_followers"
                    },
                    {
                        data: "page_link",
                        name: "page_link"
                    },
                    {
                        data: "action",
                        name: "action",
                        orderable: false,
                        searchable: false
                    }
                ],
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });

            // Open Create Modal
            window.openCreateModal = function() {
                resetForm();
                $('#userModalLabel').text('Add User');
                $('#userModal').modal('show');
            };

            // Open Edit Modal
            window.openEditModal = function(id) {
                $.get(`{{ url('pageusers/edit') }}/${id}`, function(data) {
                    resetForm();
                    $('#user_id').val(data.id);
                    $('#name').val(data.name);
                    $('#email').val(data.email);
                    $('#contact_number').val(data.contact_number);
                    $('#page_followers').val(data.page_followers);
                    $('#page_link').val(data.page_link);
                    $('#userModalLabel').text('Edit User');
                    $('#userModal').modal('show');
                });
            };

            // Reset Form and Errors
            function resetForm() {
                $('#userForm')[0].reset();
                $('#user_id').val('');
                $('#error-name').text('');
                $('#error-email').text('');
                $('#error-contact_number').text('');
                $('#error-page_followers').text('');
                $('#error-page_link').text('');
            }

            // Handle Form Submission
            $('#userForm').submit(function(e) {
                e.preventDefault();
                let userId = $('#user_id').val();
                let url = userId ?
                    `{{ url('pageusers/update') }}/${userId}` :
                    `{{ route('pageusers.store') }}`;

                $.post(url, $(this).serialize())
                    .done(response => {
                        $('#userModal').modal('hide');
                        table.ajax.reload();
                        toastr.success(response.success);
                    })
                    .fail(xhr => {
                        if (xhr.responseJSON.errors) {
                            $('#error-name').text(xhr.responseJSON.errors.name[0]);
                            $('#error-email').text(xhr.responseJSON.errors.email[0]);
                            $('#error-contact_number').text(xhr.responseJSON.errors.contact_number[0]);
                            $('#error-page_followers').text(xhr.responseJSON.errors.page_followers[0]);
                            $('#error-page_link').text(xhr.responseJSON.errors.page_link[0]);
                        }
                    });
            });

            // Delete Permission
            window.deletePageUser = function(id) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "This action cannot be undone!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes, delete it!"
                }).then(result => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ url('pageusers/delete') }}/${id}`,
                            type: "DELETE",
                            success: function(response) {
                                table.ajax.reload();
                                toastr.success(response.success);
                            }
                        });
                    }
                });
            };
        });
    </script>
@endsection
