<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
</head>
<body>
    <div class="bg_su">
        <div class="bgLogo_su">
            <img src="{{ asset('assets/img/Logo.png') }}" alt="Logo" />
            
            <form class="CentralBox_su" method="POST" action="{{ route('register') }}">
                @csrf

                <h1>Sign Up</h1>

                <h2>Username</h2>
                <input type="text" name="name" placeholder="Username" value="{{ old('name') }}" class="inputBox_su" id="js_su-username" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />

                <h2>Password</h2>
                <input type="password" name="password" placeholder="Password" class="inputBox_su" id="js_su-pwd" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />

                <input type="password" name="password_confirmation" placeholder="Confirm Password" class="inputBox_su" id="js_su-confirmPwd" required />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />

                <h2>Personal Informations</h2>
                <input type="text" name="firstname" placeholder="FirstName" class="inputBox_su" id="js_su-firstName"/>
                <input type="text" name="lastname" placeholder="Last Name" class="inputBox_su" id="js_su-lastName"/>

                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="inputBox_su" id="js_su-email" required />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />

                <input type="tel" name="phone" placeholder="Phone Number" class="inputBox_su" id="js_su-phone"/>

                <h2>Role</h2>
                <div class="role">
                    <label>
                        <input type="radio" name="role" value="user" checked>
                        <span>User</span>
                    </label>

                    <label>
                        <input type="radio" name="role" value="admin">
                        <span>Admin</span>
                    </label>
                </div>

                <button type="submit" class="SignUpButton" id="js_su-Btn">Sign Up</button>

                <div class="mt-4" style="text-align: center;">
                    <a href="{{ route('login') }}" style="color: white; font-size: 0.8rem;">Already registered?</a>
                </div>
            </form>
        </div>
    </div>
    <script type="module" src="{{ asset('assets/js/signUp.js') }}"></script>
</body>
</html>