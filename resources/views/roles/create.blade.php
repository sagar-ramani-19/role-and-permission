<x-app-layout>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h5 class="mb-0">Create Roles</h5>
                <a href="{{ route('roles.index') }}" class="btn btn-light">Back</a>
            </div>
            <div class="card-body">
                <form id="roleForm" method="POST" action="{{ route('roles.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Role Name</label>
                        <input type="text" id="name" name="name" class="form-control"
                            value="{{ old('name') }}" required>
                        @error('name')
                            <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-success">Submit</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    $(document).ready(function () {
        // Optional: Handle form submission via AJAX
        $('#roleForm').submit(function (e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "POST",
                data: form.serialize(),
                beforeSend: function () {
                    $('button[type="submit"]').prop('disabled', true);
                },
                success: function (response) {
                    toastr.success("Role created successfully!");
                    form.trigger("reset"); // Reset form fields
                },
                error: function (xhr) {
                    if (xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function (key, value) {
                            toastr.error(value[0]);
                        });
                    }
                },
                complete: function () {
                    $('button[type="submit"]').prop('disabled', false);
                }
            });
        });
    });
</script>
