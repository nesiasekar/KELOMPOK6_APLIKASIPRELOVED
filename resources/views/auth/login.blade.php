<x-guest-layout>
    <style>
        .min-h-screen { background: #f2f2f2 !important; }
        
        .login-card {
            width: 320px;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin: auto;
        }

        .login-header {
            background: #7392FF;
            padding: 45px 0;
            text-align: center;
        }

        .login-header img {
            width: 130px; 
            background: white;
            padding: 12px 18px; 
            border-radius: 20px;
            display: inline-block;
        }

        .login-content {
            padding: 24px;
            text-align: center;
        }

        .login-content h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .login-content p {
            color: gray;
            font-size: 13px;
            margin: 6px 0 20px;
        }

        .custom-form-group {
            margin-bottom: 16px;
            text-align: left;
        }

        .custom-form-group label {
            font-size: 13px;
            margin-bottom: 5px;
            display: block;
            font-weight: 600;
            color: #444;
        }

        .custom-form-group input {
            width: 100%;
            padding: 12px 14px;
            border: none;
            border-radius: 12px;
            background: #e6e6e6;
            font-size: 13px;
            box-sizing: border-box;
            transition: 0.3s;
        }

        .custom-form-group input:focus {
            outline: none;
            background: #ededed;
            box-shadow: 0 0 0 2px #7392FF;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 18px;
            background: #7392FF;
            color: white;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            margin-top: 8px;
            transition: 0.3s;
        }

        .btn-login:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .error-text {
            color: #e53e3e;
            font-size: 11px;
            margin-top: 4px;
            text-align: left;
        }
    </style>

    <div class="login-card">
        <div class="login-header">
            <img src="{{ asset('img/logo.png') }}" alt="LooPin">
        </div>

        <div class="login-content">
            <h2>Login</h2>
            <p>Masuk Dengan Akun SIUP</p>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="custom-form-group">
                    <label for="email">Username</label>
                    <input id="email" type="email" name="email" :value="old('email')" 
                           placeholder="username" required autofocus autocomplete="email">
                    @if($errors->get('email'))
                        <div class="error-text">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <div class="custom-form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" 
                           placeholder="password" required autocomplete="current-password">
                    @if($errors->get('password'))
                        <div class="error-text">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <div class="flex items-center justify-between mb-4">
                    <label class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-blue-500 focus:ring-blue-500">
                        <span class="ms-2 text-xs text-gray-600">Ingat saya</span>
                    </label>
                    
                    @if (Route::has('password.request'))
                        <a class="text-xs text-gray-500 hover:text-blue-500 underline" href="{{ route('password.request') }}">
                            Lupa sandi?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-login">
                    Log in
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>