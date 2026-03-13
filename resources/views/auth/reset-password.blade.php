<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets/img/Logo.png') }}">
</head>
<body>
    <div class="bg">
        <form class="CentralBox" id="resetPwdForm" method="POST" action="{{ route('password.store') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <input type="hidden" name="email" value="{{ old('email', $request->email) }}">

            <img src="{{ asset('Logo.png') }}" alt="Logo" class="logo_login"/>
            <h1 class="LoginTitle">Reset Password</h1>

            <p class="subtitle" style="text-align: center; margin-bottom: 20px; color: white;">
                Enter your new password below for <strong>{{ $request->email }}</strong>.
            </p>

            <input type="password" name="password" placeholder="New Password" class="inputBox" id="reset-pwd" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" style="color: #ff4d4d;" />

            <input type="password" name="password_confirmation" placeholder="Confirm Password" class="inputBox" id="reset-confirm" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" style="color: #ff4d4d;" />

            <button type="submit" class="loginButton" id="reset-Btn">Update Password</button>           
        </form>
    </div>
    
    <script type="module" src="{{ asset('js/resetPwd.js') }}"></script>
</body>
</html>