@extends('auth.app')

@section('content')
    <main class="register-box">
        <h1 class="register-logo">
            <a href="{{ url('/') }}"><b>Med</b>Track</a>
        </h1>
        <!-- /.register-logo -->
        <div class="card">
            <div class="card-body register-card-body">
                <p class="register-box-msg">Register a new membership</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <label class="visually-hidden" for="registerName">Full Name</label>
                    <div class="input-group mb-3">
                        <input id="registerName" type="text"
                            class="form-control @error('name') is-invalid @enderror" name="name"
                            value="{{ old('name') }}" required autocomplete="name" autofocus
                            placeholder="Full Name" />
                        <div class="input-group-text">
                            <span class="bi bi-person"></span>
                        </div>
                    </div>
                    @error('name')
                        <span class="invalid-feedback d-block mb-2" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror

                    <label class="visually-hidden" for="registerEmail">Email</label>
                    <div class="input-group mb-3">
                        <input id="registerEmail" type="email"
                            class="form-control @error('email') is-invalid @enderror" name="email"
                            value="{{ old('email') }}" required autocomplete="email" placeholder="Email" />
                        <div class="input-group-text">
                            <span class="bi bi-envelope"></span>
                        </div>
                    </div>
                    @error('email')
                        <span class="invalid-feedback d-block mb-2" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror

                    <label class="visually-hidden" for="registerPassword">Password</label>
                    <div class="input-group mb-3">
                        <input id="registerPassword" type="password"
                            class="form-control @error('password') is-invalid @enderror" name="password"
                            required autocomplete="new-password" placeholder="Password" />
                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>
                    </div>
                    @error('password')
                        <span class="invalid-feedback d-block mb-2" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror

                    <label class="visually-hidden" for="registerPasswordConfirm">Confirm password</label>
                    <div class="input-group mb-3">
                        <input id="registerPasswordConfirm" type="password" class="form-control"
                            name="password_confirmation" required autocomplete="new-password"
                            placeholder="Confirm password" />
                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>
                    </div>

                    <!--begin::Row-->
                    <div class="row align-items-center">
                        <div class="col-8">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="agreeTerms" required />
                                <label class="form-check-label" for="agreeTerms">
                                    I agree to the <a href="#">terms</a>
                                </label>
                            </div>
                        </div>
                        <!-- /.col -->
                        <div class="col-4">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Register</button>
                            </div>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!--end::Row-->
                </form>

                @if (Route::has('login'))
                    <p class="mt-3 mb-0">
                        <a class="btn btn-link px-0" href="{{ route('login') }}"> I already have a membership </a>
                    </p>
                @endif
            </div>
            <!-- /.register-card-body -->
        </div>
    </main>
@endsection