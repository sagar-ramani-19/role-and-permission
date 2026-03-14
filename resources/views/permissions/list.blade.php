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

<!-- Pagination and Loading Indicator -->
<div class="mt-3 d-flex justify-content-center">
    <span id="loadingIndicator" class="text-primary d-none">Loading...</span>
</div>

<script>
    $(document).ready(function() {
        const table = $('#permissionsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('permissions.index') }}",
                beforeSend: function() {
                    $("#loadingIndicator").fadeIn();
                },
                complete: function() {
                    $("#loadingIndicator").fadeOut();
                }
            },
            columns: [
                { data: 'id', name: 'id' },
                { data: 'name', name: 'name' },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });

        // Open Create Modal
        window.openCreateModal = function() {
            resetForm();
            $('#permissionModal').modal('show');
        };

        // Function to Reset Form and Errors
        function resetForm() {
            $('#permissionForm')[0].reset();
            $('#permission_id').val('');
            $('#error-name').text('');
        }

        // Handle form submission
        $('#permissionForm').submit(function(e) {
            e.preventDefault();
            let permissionId = $('#permission_id').val();
            let url = permissionId
                ? `{{ url('permissions/update') }}/${permissionId}`
                : `{{ route('permissions.store') }}`;

            $.ajax({
                url: url,
                type: "POST",
                data: $(this).serialize(),
                beforeSend: function() {
                    $('#permissionForm button[type="submit"]').prop('disabled', true);
                },
                success: function(response) {
                    $('#permissionModal').modal('hide');
                    table.draw(false); // Efficient reload
                    toastr.success(response.success);
                },
                error: function(xhr) {
                    if (xhr.responseJSON.errors) {
                        $('#error-name').text(xhr.responseJSON.errors.name[0]);
                    }
                },
                complete: function() {
                    $('#permissionForm button[type="submit"]').prop('disabled', false);
                }
            });
        });

        // Delete function with better UX
        window.deletePermission = function(id) {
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
                        url: `{{ url('permissions/delete') }}/${id}`,
                        type: "DELETE",
                        data: { _token: "{{ csrf_token() }}" }
                    }).done(response => {
                        table.draw(false);
                        toastr.success(response.success);
                    }).fail(() => {
                        Swal.fire("Error!", "Something went wrong.", "error");
                    });
                }
            });
        };
    });
</script>
