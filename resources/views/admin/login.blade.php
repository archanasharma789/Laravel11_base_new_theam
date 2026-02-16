<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4f6fb;
            position: relative;
            overflow: hidden;
        }

        /* Animated theme color blobs */
        .bg-shape {
            position: absolute;
            border-radius: 50%;
            background: var(--bs-primary);
            opacity: 0.08;
            animation: float 8s ease-in-out infinite;
        }

        .shape1 {
            width: 350px;
            height: 350px;
            top: -100px;
            left: -100px;
        }

        .shape2 {
            width: 250px;
            height: 250px;
            bottom: -80px;
            right: -80px;
            animation-delay: 3s;
        }

        @keyframes float {
            0%,100% { transform: translateY(0px); }
            50% { transform: translateY(30px); }
        }

        .login-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 45px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            position: relative;
            z-index: 2;
            animation: fadeUp 0.6s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-title {
            text-align: center;
            font-weight: 600;
            margin-bottom: 30px;
            color: #333;
        }

        /* Custom input */
        .custom-input {
            position: relative;
            margin-bottom: 30px;
        }

        .custom-input input {
            width: 100%;
            padding: 14px 10px;
            border: none;
            border-bottom: 2px solid #ddd;
            outline: none;
            font-size: 14px;
            background: transparent;
            transition: 0.3s;
        }

        .custom-input label {
            position: absolute;
            left: 10px;
            top: 14px;
            font-size: 14px;
            color: #888;
            pointer-events: none;
            transition: 0.3s;
        }

        .custom-input input:focus,
        .custom-input input:not(:placeholder-shown) {
            border-bottom: 2px solid var(--bs-primary);
        }

        .custom-input input:focus ~ label,
        .custom-input input:not(:placeholder-shown) ~ label {
            top: -8px;
            font-size: 12px;
            color: var(--bs-primary);
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 14px;
            cursor: pointer;
            color: #888;
        }

        .password-toggle:hover {
            color: var(--bs-primary);
        }

        /* Button */
        .btn-login {
            background: var(--bs-primary);
            border: none;
            height: 45px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #5e93e1;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(62,65,238,0.3);
        }

        .btn-login.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .spinner-border {
            width: 1rem;
            height: 1rem;
        }

        .form-check-input:checked {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }

        .alert {
            font-size: 14px;
        }
    </style>
</head>
<body>

<!-- Background shapes -->
<div class="bg-shape shape1"></div>
<div class="bg-shape shape2"></div>

<div class="login-card">

    <h4 class="login-title">Admin Login</h4>

    @if (Session::get('success'))
        <div class="alert alert-danger text-center">
            {{ Session::get('success') }}
        </div>
    @endif

    <form id="loginForm" action="{{ url('login') }}" method="POST">
        @csrf

        <!-- Email -->
        <div class="custom-input">
            <input type="email" name="email" id="email" placeholder=" " required>
            <label for="email">Email Address</label>
        </div>

        <!-- Password -->
        <div class="custom-input position-relative">
            <input type="password" name="password" id="password" placeholder=" " required>
            <label for="password">Password</label>

            <span class="password-toggle" onclick="togglePassword()">
                <i class="fa fa-eye" id="toggleIcon"></i>
            </span>
        </div>

        <div class="mb-3 form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">
                Remember me
            </label>
        </div>

        <button type="submit" class="btn btn-login w-100 text-white" id="loginBtn">
            <span id="btnText">Login</span>
            <span class="spinner-border spinner-border-sm d-none" id="btnSpinner"></span>
        </button>

    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function togglePassword() {
        const password = document.getElementById("password");
        const icon = document.getElementById("toggleIcon");

        if (password.type === "password") {
            password.type = "text";
            icon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            password.type = "password";
            icon.classList.replace("fa-eye-slash", "fa-eye");
        }
    }

    document.getElementById("loginForm").addEventListener("submit", function() {
        let btn = document.getElementById("loginBtn");
        let spinner = document.getElementById("btnSpinner");
        let text = document.getElementById("btnText");

        btn.classList.add("loading");
        text.classList.add("d-none");
        spinner.classList.remove("d-none");
    });
</script>

</body>
</html>
