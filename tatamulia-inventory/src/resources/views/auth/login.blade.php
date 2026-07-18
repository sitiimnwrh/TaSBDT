@extends('layouts.guest')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-5">

        <div class="card shadow">

            <div class="card-header bg-dark text-white text-center">
                <h4 class="mb-0">Login TIMS Inventory</h4>
            </div>

            <div class="card-body">

                @if(session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            required
                            autofocus>

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            required>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="form-check mb-3">

                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="remember"
                            name="remember">

                        <label
                            class="form-check-label"
                            for="remember">

                            Remember Me

                        </label>

                    </div>

                    <div class="d-grid">

                        <button
                            type="submit"
                            class="btn btn-primary">

                            Login

                        </button>

                    </div>

                    @if(Route::has('password.request'))

                        <div class="text-center mt-3">

                            <a href="{{ route('password.request') }}">
                                Forgot your password?
                            </a>

                        </div>

                    @endif

                </form>

            </div>

        </div>

    </div>

</div>

@endsection