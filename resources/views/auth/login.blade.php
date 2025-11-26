@extends('layouts.auth');
@section('style')
    <style>
        html,
        body {
            height: 100%;
        }

        .form-signin {
            max-width: 330px;
            padding: 1rem;
        }

        .form-signin .form-floating:focus-within {
            z-index: 2;
        }

        .form-signin input[type="email"] {
            margin-bottom: -1px;
            border-bottom-right-radius: 0;
            border-bottom-left-radius: 0;
        }

        .form-signin input[type="password"] {
            margin-bottom: 10px;
            border-top-left-radius: 0;
            border-top-right-radius: 0;
        }
    </style>
@endsection
@section('content')
    <main class="form-signin w-100 m-auto">

        {{-- Success Message --}}
        @if (session()->has('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- Failed Message --}}
        @if (session()->has('failed'))
            <div class="alert alert-danger text-center">
                {{ session('failed') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <img class="mb-4" src="{{ asset('build/assets/img/—Pngtree—cute bun loaf bread in_14606488.png') }}" alt=""
                width="72" height="57">

            <h1 class="h3 mb-3 fw-normal">Please sign in</h1>

            {{-- Email Input --}}
            <div class="form-floating mb-2">
                <input name="email" type="email" class="form-control @error('email') is-invalid @enderror"
                    id="floatingInput" placeholder="name@example.com" value="{{ old('email') }}">

                <label for="floatingInput">Email address</label>

                {{-- Email Error --}}
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password Input --}}
            <div class="form-floating mb-2">
                <input name="password" type="password" class="form-control @error('password') is-invalid @enderror"
                    id="floatingPassword" placeholder="Password">

                <label for="floatingPassword">Password</label>

                {{-- Password Error --}}
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check text-start my-3">
                <input class="form-check-input" type="checkbox" id="checkDefault">
                <label class="form-check-label" for="checkDefault">
                    Remember me
                </label>
            </div>

            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif
            @if (session()->has('error'))
                <div class="alert alert-success">
                    {{ session()->get('error') }}
                </div>
            @endif

            <button class="btn btn-primary w-100 py-2" type="submit">
                Sign in
            </button>

            <p class="mt-5 mb-3 text-body-secondary">&copy; 2017–2025</p>
        </form>
    </main>

@endsection
