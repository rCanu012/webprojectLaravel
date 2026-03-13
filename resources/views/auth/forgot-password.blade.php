<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets/img/Logo.png') }}">
</head>
<body>
    <div class="bg">
        <form id="fgPwdForm" class="CentralBox_fgPwd" method="POST" action="{{ route('password.email') }}">
            @csrf

            <img src="{{ asset('assets/img/Logo.png') }}" alt="Logo" class="logo_login"/>
            <h1 class="forgotTitle_brandName">TicketOwl</h1>

            <h2 class="forgotTitle">Forgot Password</h2>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <p style="color: black; font-size: 0.8rem; text-align: center; margin-bottom: 10px;">
                Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.
            </p>

            <input type="email" name="email" placeholder="Email" class="inputBox" value="{{ old('email') }}" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" style="color: #ff4d4d;" />

            <button type="submit" id="sendEmailBtn" class="loginButton">Send an Email</button>

            <a href="{{ route('register') }}">Sign Up</a>
        </form>
    </div>

    @if (session('status'))
    <div id="emailModal" class="modal-overlay">
        <div class="modal-content">
            <h3>Email Sent!</h3>
            <p>{{ session('status') }}</p>
            <button id="closeModalBtn" class="loginButton" onclick="this.parentElement.parentElement.style.display='none'">OK</button>
        </div>
    </div>
    @endif

    <script src="{{ asset('assets/js/forgotPwd.js') }}"></script>
</body>
</html>