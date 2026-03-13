<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets/img/Logo.png') }}">
</head>
<body>
    <div class="bg_su">
        <div class="bgLogo_su">
            <img src="{{ asset('assets/img/Logo.png') }}" alt="Logo" />
        </div>
            
        <form class="CentralBox_su" method="POST" action="{{ route('register') }}">
            @csrf

            <h1>Sign Up</h1>

            <h2>Username</h2>
            <input type="text" name="name" placeholder="Username" value="{{ old('name') }}" class="inputBox_su" id="js_su-username" required />
            <x-input-error :messages="$errors->get('name')" />

            <h2>Password</h2>
            <input type="password" name="password" placeholder="Password" class="inputBox_su" id="js_su-pwd" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />

            <input type="password" name="password_confirmation" placeholder="Confirm Password" class="inputBox_su" id="js_su-confirmPwd" required />
            <x-input-error :messages="$errors->get('password_confirmation')" />

            <h2>Personal Informations</h2>
            <input type="text" name="firstname" placeholder="FirstName" value="{{ old('firstname') }}" class="inputBox_su" id="js_su-firstName"/>
            <x-input-error :messages="$errors->get('firstname')" />

            <input type="text" name="lastname" placeholder="Last Name" value="{{ old('lastname') }}" class="inputBox_su" id="js_su-lastName"/>
            <x-input-error :messages="$errors->get('lastname')" />

            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="inputBox_su" id="js_su-email" required />
            <x-input-error :messages="$errors->get('email')" />

            <input type="tel" name="phone" placeholder="Phone Number" value="{{ old('phone') }}" class="inputBox_su" id="js_su-phone"/>
            <x-input-error :messages="$errors->get('phone')" />

            <h2>Role</h2>
            <div class="role">
                <label>
                    <input type="radio" name="role" value="user" {{ old('role', 'user') === 'user' ? 'checked' : '' }}>
                    <span>User</span>
                </label>

                <label>
                    <input type="radio" name="role" value="admin" {{ old('role') === 'admin' ? 'checked' : '' }}>
                    <span>Admin</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" />

            <button type="submit" class="SignUpButton" id="js_su-Btn">Sign Up</button>

            <div style="text-align: center; margin-top: 15px;">
                <a href="{{ route('login') }}" style="color: white; font-size: 0.8rem; text-decoration: none;">Already registered?</a>
            </div>
        </form>
    </div>
    <script type="module" src="{{ asset('assets/js/signUp.js') }}"></script>
</body>
</html>