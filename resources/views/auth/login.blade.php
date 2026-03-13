<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets/img/Logo.png') }}">
</head>
<body>
    <div class="bg">
        <form class="CentralBox" method="POST" action="{{ route('login') }}">
            @csrf <img src="{{ asset('assets/img/Logo.png') }}" alt="Logo" class="logo_login"/>
            <h1 class="LoginTitle">TicketOwl</h1>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" 
                   class="inputBox" id="js_login-username" required autofocus />
            
            @if($errors->get('email'))
                <span class="error-msg titanic">{{ $errors->first('email') }}</span>
            @endif

            <input type="password" name="password" placeholder="Password" 
                   class="inputBox" id="js_login-pwd" required />
            
            @if($errors->get('password'))
                <span class="error-msg titanic">{{ $errors->first('password') }}</span>
            @endif

            @if (Route::has('password.request'))
                <a class="fgtPwd" href="{{ route('password.request') }}">Forgot Password</a>
            @endif

            <button type="submit" class="loginButton" id="js_login-Btn">Login</button>

            <a class="signUp-btn" href="{{ route('register') }}">Sign Up</a>
        </form>
    </div>
    
    <script type="module" src="{{ asset('assets/js/login/login.js') }}"></script>
</body>
</html>