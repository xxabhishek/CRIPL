@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="authentication-forgot d-flex align-items-center justify-content-center">
            <div class="card">
                <div class="card-body p-sm-5">
                    <div class="p-3">
                        <div class="text-center">
                            <img src="{{ asset('assets/images/classicrooflogo.png') }}" width="200" alt="Logo">

                        </div>
                        <h4 class="mt-5 font-weight-bold">Forgot Password?</h4>
                        <p class="text-muted">Enter your registered email ID to reset the password</p>
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <div class="my-4">
                                <label for="email" class="form-label">Email ID</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="example@user.com" />

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Send</button>
                                <a href="{{ route('login') }}" class="btn btn-light">
                                    <i class='bx bx-arrow-back me-1'></i> Back to Login
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
