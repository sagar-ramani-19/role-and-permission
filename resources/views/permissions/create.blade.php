<x-app-layout>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h5 class="mb-0">Create Permission</h5>
                <a href="{{ route('permissions.index') }}" class="btn btn-light">Back</a>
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

                <form method="POST" action="{{ route('permissions.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Permission Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <button type="submit" class="btn btn-success">Submit</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
