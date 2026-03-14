@extends('layouts.app')

@section('content')
    <div class="container">
        <button class="btn btn-primary mb-3" onclick="openCreateModal()">Add Permission</button>
        <table id="permissionsTable" class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>

    <!-- Permission Modal -->
    <div class="modal fade" id="permissionModal" tabindex="-1" aria-labelledby="permissionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="permissionModalLabel">Add Permission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="permissionForm">
                    @csrf
                    <input type="hidden" id="permission_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Permission Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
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
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        $(document).ready(function() {
            const table = $('#permissionsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('permissions.index') }}",
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'name', name: 'name' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
            });

            // Open Create Modal
            window.openCreateModal = function() {
                resetForm();
                $('#permissionModalLabel').text('Add Permission');
                $('#permissionModal').modal('show');
            };

            // Open Edit Modal
            window.openEditModal = function(id) {
                $.get(`{{ url('permissions/edit') }}/${id}`, function(data) {
                    resetForm();
                    $('#permission_id').val(data.id);
                    $('#name').val(data.name);
                    $('#permissionModalLabel').text('Edit Permission');
                    $('#permissionModal').modal('show');
                });
            };

            // Reset Form and Errors
            function resetForm() {
                $('#permissionForm')[0].reset();
                $('#permission_id').val('');
                $('#error-name').text('');
            }

            // Handle Form Submission
            $('#permissionForm').submit(function(e) {
                e.preventDefault();
                let permissionId = $('#permission_id').val();
                let url = permissionId
                    ? `{{ url('permissions/update') }}/${permissionId}`
                    : `{{ route('permissions.store') }}`;

                $.post(url, $(this).serialize())
                    .done(response => {
                        $('#permissionModal').modal('hide');
                        table.ajax.reload();
                        toastr.success(response.success);
                    })
                    .fail(xhr => {
                        if (xhr.responseJSON.errors) {
                            $('#error-name').text(xhr.responseJSON.errors.name[0]);
                        }
                    });
            });

            // Delete Permission
            window.deletePermission = function(id) {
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
                            url: `{{ url('permissions/delete') }}/${id}`,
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
