
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | FixFlow</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">

    <div class="card border-0 shadow-sm rounded-4"
         style="max-width: 460px; width: 100%;">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h2 class="fw-bold" style="color: #398A6A;">
                    FixFlow
                </h2>

                <p class="text-muted mb-0">
                    Property Maintenance Management
                </p>
            </div>

            <h4 class="fw-semibold mb-4">Welcome Back</h4>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <div class="form-check mb-4">
                    <input
                        type="checkbox"
                        name="remember"
                        id="remember"
                        class="form-check-input"
                    >

                    <label for="remember" class="form-check-label">
                        Remember me
                    </label>
                </div>

                <button
                    type="submit"
                    class="btn w-100 text-white py-2"
                    style="background-color: #398A6A;"
                >
                    Login
                </button>
            </form>

            <p class="text-center mt-4 mb-0">
                Don't have an account?

                <a href="{{ route('register') }}"
                   style="color: #398A6A;">
                    Register
                </a>
            </p>

        </div>
    </div>
</div>

</body>
</html>
