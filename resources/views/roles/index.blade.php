@extends('layouts.app')

@section('content')
    <div class="container">
        <button class="btn btn-primary mb-3" onclick="openCreateModal()">Add Role</button>

        <table id="roleTable" class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Permissions</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>

    <!-- Role Modal -->
    <div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="roleModalLabel">Add Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="roleForm">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="role_id">

                        <!-- Role Name Input -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Role Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <span class="text-danger error-message" id="error-name"></span>
                        </div>

                        <!-- Permissions Checkbox List -->
                        <div class="mb-3">
                            <label class="form-label">Permissions</label>
                            <div id="permissionsList" class="row">
                                @foreach ($permissions->chunk(2) as $chunk)
                                    <div class="col-md-6">
                                        @foreach ($chunk as $permission)
                                            <div class="form-check">
                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                    name="permissions[]" value="{{ $permission->id }}"
                                                    id="perm_{{ $permission->id }}">
                                                <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                    {{ $permission->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                            <span class="text-danger error-message" id="error-permissions"></span>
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
        $(document).ready(function() {
            // Setup CSRF Token for AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Initialize DataTable
            var table = $('#roleTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('roles.index') }}",
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'name', name: 'name' },
                    {
                        data: 'permissions',
                        name: 'permissions',
                        render: function(data) {
                            return data.length > 0
                                ? data.map(permission => permission.name).join(', ')
                                : '<span class="text-muted">No Permissions</span>';
                        }
                    },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            // Open Create Role Modal
            window.openCreateModal = function() {
                $('#role_id').val('');
                $('#name').val('');
                $('.error-message').text('');
                $('.permission-checkbox').prop('checked', false);
                $('#roleModalLabel').text('Add Role');
                $('#roleModal').modal('show');
            };

            // Open Edit Role Modal
            window.openEditModal = function(id) {
                $.get("{{ url('roles/edit') }}/" + id, function(data) {
                    $('#role_id').val(data.id);
                    $('#name').val(data.name);
                    $('.permission-checkbox').prop('checked', false);
                    data.permissions.forEach(perm => $("#perm_" + perm.id).prop('checked', true));
                    $('.error-message').text('');
                    $('#roleModalLabel').text('Edit Role');
                    $('#roleModal').modal('show');
                });
            };

            // Handle Form Submit (Create & Update)
            $('#roleForm').submit(function(e) {
                e.preventDefault();
                let roleId = $('#role_id').val();
                let url = roleId ? "{{ url('roles/update') }}/" + roleId : "{{ route('roles.store') }}";

                let formData = new FormData(this);
                $('.permission-checkbox:checked').each(function() {
                    formData.append('permissions[]', $(this).val());
                });

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('button[type="submit"]').prop('disabled', true);
                    },
                    success: function(response) {
                        $('#roleModal').modal('hide');
                        $('#roleForm')[0].reset();
                        $('.permission-checkbox').prop('checked', false);
                        table.ajax.reload(null, false);
                        toastr.success(response.success);
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        $('.error-message').text('');
                        if (errors) {
                            $.each(errors, function(key, value) {
                                $('#error-' + key).text(value[0]);
                            });
                        }
                    },
                    complete: function() {
                        $('button[type="submit"]').prop('disabled', false);
                    }
                });
            });

            // Delete Role
            window.deleteRole = function(id) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "This action cannot be undone!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ url('roles/delete') }}/" + id,
                            type: "DELETE",
                            success: function(response) {
                                table.ajax.reload(null, false);
                                toastr.success(response.success);
                            }
                        });
                    }
                });
            };
        });
    </script>
@endsection
