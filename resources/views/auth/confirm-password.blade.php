@section('title', 'Confirm Password')
<x-guest-layout>
    <div class="card card-primary">
        <div class="card-header">
            <h4>Confirm Password</h4>
        </div>

        <div class="card-body">
            <p class="text-muted">This is a secure area of the application. Please confirm your password before continuing.</p>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-0">
                    <button type="submit" class="btn btn-primary">
                        Confirm
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
