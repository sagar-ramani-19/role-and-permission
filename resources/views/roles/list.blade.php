<table id="rolesTable" class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Permission</th>
            <th>Actions</th>
        </tr>
    </thead>
</table>

<!-- Pagination and Loading Indicator -->
<div class="mt-3 d-flex justify-content-center">
    <span id="loadingIndicator" class="text-primary d-none">Loading...</span>
</div>

<script>
    $(document).ready(function() {
        let table = $('#rolesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('roles.index') }}",
                beforeSend: function() {
                    $("#loadingIndicator").removeClass('d-none');
                },
                complete: function() {
                    $("#loadingIndicator").addClass('d-none');
                }
            },
            columns: [{
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'permission',
                    name: 'permission'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ]
        });

        // Open Create Modal
        window.openCreateModal = function() {
            $('#role_id').val('');
            $('#name').val('');
            $('#error-name').text('');
            $('#roleModal').modal('show');
        };

        // Handle form submission
        $('#roleForm').submit(function(e) {
            e.preventDefault();
            let roleId = $('#role_id').val();
            let url = roleId ? "{{ url('roles/update') }}/" + roleId :
                "{{ route('roles.store') }}";

            $.ajax({
                url: url,
                type: "POST",
                data: $(this).serialize(),
                beforeSend: function() {
                    $('#roleForm button[type="submit"]').prop('disabled', true);
                },
                success: function(response) {
                    $('#roleModal').modal('hide');
                    reloadTable();
                    toastr.success(response.success);
                },
                error: function(xhr) {
                    if (xhr.responseJSON.errors) {
                        $('#error-name').text(xhr.responseJSON.errors.name[0]);
                    }
                },
                complete: function() {
                    $('#roleForm button[type="submit"]').prop('disabled', false);
                }
            });
        });

        // Function to reload table without resetting pagination
        function reloadTable() {
            table.ajax.reload(null, false);
        }

        // Delete function with better UX
        window.deleteRole = function(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "This action cannot be undone!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return $.ajax({
                        url: "{{ url('roles/delete') }}/" + id,
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            reloadTable();
                            toastr.success(response.success);ś
                        },
                        error: function() {
                            Swal.fire("Error!", "Something went wrong.", "error");
                        }
                    });
                }
            });
        };
    });
</script>
