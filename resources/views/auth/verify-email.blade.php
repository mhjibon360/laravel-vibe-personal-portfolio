@section('title', 'Verify Email')
<x-guest-layout>
    <div class="card card-primary">
        <div class="card-header">
            <h4>Verify Email</h4>
        </div>

        <div class="card-body">
            <p class="text-muted">
                Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success">
                    A new verification link has been sent to the email address you provided during registration.
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary">
                    Resend Verification Email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-link">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
