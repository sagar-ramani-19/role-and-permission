<table id="usersTable" class="table table-bordered">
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

<!-- Pagination and Loading Indicator -->
<div class="mt-3 d-flex justify-content-center">
    <span id="loadingIndicator" class="text-primary d-none">Loading...</span>
</div>

<script>
    $(document).ready(function() {
        const table = $('#usersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('pageusers.index') }}",
                beforeSend: function() {
                    $("#loadingIndicator").fadeIn();
                },
                complete: function() {
                    $("#loadingIndicator").fadeOut();
                }
            },
            columns: {
                data: 'id',
                name: 'id'
            },
            {
                data: 'name',
                name: 'name'
            },
            {
                data: 'email',
                name: 'email'
            },
            {
                data: 'contact_number',
                name: 'contact_number'
            },
            {
                data: 'page_followers',
                name: 'page_followers'
            },
            {
                data: 'page_link',
                name: 'page_link'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        });

        // Open Create Modal
        window.openCreateModal = function() {
            resetForm();
            $('#userModal').modal('show');
        };

        // Function to Reset Form and Errors
        function resetForm() {
            $('#userForm')[0].reset();
            $('#user_id').val('');
            $('#error-name').text('');
            $('#error-email').text('');
            $('#error-contact_number').text('');
            $('#error-page_followers').text('');
            $('#error-page_link').text('');
        }

        // Handle form submission
        $('#userForm').submit(function(e) {
            e.preventDefault();
            let userId = $('#user_id').val();
            let url = userId ?
                `{{ url('pageusers/update') }}/${userId}` :
                `{{ route('pageusers.store') }}`;

            $.ajax({
                url: url,
                type: "POST",
                data: $(this).serialize(),
                beforeSend: function() {
                    $('#userForm button[type="submit"]').prop('disabled', true);
                },
                success: function(response) {
                    $('#userModal').modal('hide');
                    table.draw(false); // Efficient reload
                    toastr.success(response.success);
                },
                error: function(xhr) {
                    if (xhr.responseJSON.errors) {
                        $('#error-name').text(xhr.responseJSON.errors.name[0]);
                        $('#error-email').text(xhr.responseJSON.errors.email[0]);
                        $('#error-contact_number').text(xhr.responseJSON.errors.contact_number[0]);
                        $('#error-page_followers').text(xhr.responseJSON.errors.page_followers[0]);
                        $('#error-page_link').text(xhr.responseJSON.errors.page_link[0]);
                    }
                },
                complete: function() {
                    $('#userForm button[type="submit"]').prop('disabled', false);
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
                        url: `{{ url('pageusers/delete') }}/${id}`,
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        }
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
