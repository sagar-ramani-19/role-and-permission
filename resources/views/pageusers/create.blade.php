<x-app-layout>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h5 class="mb-0">Create User</h5>
                <a href="{{ route('pageusers.index') }}" class="btn btn-light">Back</a>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    @push('scripts')
                        <script>
                            $(document).ready(function() {
                                @foreach ($errors->all() as $error)
                                    toastr.error("{{ $error }}");
                                @endforeach
                            });
                        </script>
                    @endpush
                @endif

                <form method="POST" action="{{ route('pageusers.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">User Name</label>
                        <input type="text" id="name" name="name" class="form-control"
                            value="{{ old('name') }}">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" id="email" name="email" class="form-control"
                            value="{{ old('email') }}">
                    </div>
                    <div class="mb-3">
                        <label for="contact_number" class="form-label">Contact No</label>
                        <input type="text" id="contact_number" name="contact_number" class="form-control"
                            value="{{ old('contact_number') }}">
                    </div>
                    <div class="mb-3">
                        <label for="page_followers" class="form-label">Page Follower</label>
                        <input type="text" id="page_followers" name="page_followers" class="form-control"
                            value="{{ old('page_followers') }}">
                    </div>
                    <div class="mb-3">
                        <label for="page_link" class="form-label">Page Link</label>
                        <input type="text" id="page_link" name="page_link" class="form-control"
                            value="{{ old('page_link') }}">
                    </div>
                    <button type="submit" class="btn btn-success">Submit</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
