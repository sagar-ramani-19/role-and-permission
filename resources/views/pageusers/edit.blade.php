<x-app-layout>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center bg-warning text-dark">
                <h5 class="mb-0">Edit User</h5>
                <a href="{{ route('pageusers.index') }}" class="btn btn-light">Back</a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('pageusers.update', $user->id) }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="name" class="form-label">User Name</label>
                        <input type="text" id="name" name="name" class="form-control"
                            value="{{ old('name', $user->name) }}">
                        @error('name')
                            <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror

                        <label for="email" class="form-label">Email</label>
                        <input type="text" id="email" name="email" class="form-control"
                            value="{{ old('email', $user->email) }}">
                        @error('email')
                            <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror

                        <label for="contact_number" class="form-label">Contact No</label>
                        <input type="text" id="contact_number" name="contact_number" class="form-control"
                            value="{{ old('contact_number', $user->contact_number) }}">
                        @error('contact_number')
                            <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror

                        <label for="page_followers" class="form-label">Page Follower</label>
                        <input type="text" id="page_followers" name="page_followers" class="form-control"
                            value="{{ old('page_followers', $user->page_followers) }}">
                        @error('page_followers')
                            <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror

                        <label for="page_link" class="form-label">Page Link</label>
                        <input type="text" id="page_link" name="page_link" class="form-control"
                            value="{{ old('page_link', $user->page_link) }}">
                        @error('page_link')
                            <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

@push('scripts')
    @if ($errors->any())
        <script>
            $(document).ready(function() {
                @foreach ($errors->all() as $error)
                    toastr.error("{{ $error }}");
                @endforeach
            });
        </script>
    @endif
@endpush
