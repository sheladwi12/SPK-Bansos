<x-guest-layout>

    <style>
        body {
            background: #0b1f3a;
        }

        .login-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .login-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-header h2 {
            font-size: 22px;
            font-weight: bold;
            color: #0b1f3a;
        }

        .login-header p {
            margin: 5px 0;
            color: #555;
        }

        .login-header img {
            width: 80px;
            margin-top: 10px;
        }

        .form-control {
            border-radius: 8px;
        }

        .btn-primary {
            background: #1e3a8a;
            border: none;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background: #163172;
        }
    </style>

        <!-- HEADER -->
        <div class="login-header">
            <h2>Selamat Datang</h2>

            <div style="text-align:center;">
                <img src="{{ asset('images/Tanah laut.png') }}"
                    alt="Logo Kabupaten"
                    style="width:130px; display:block; margin:0 auto;">
            </div>

            <p><b>SPK BANSOS</b></p>
            <p>Sistem Penunjang Keputusan Penerima Bantuan Sosial</p>
        </div>

        <!-- SESSION STATUS -->
        <x-auth-session-status class="mb-3" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email"
                    class="block mt-1 w-full form-control"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input id="password"
                    class="block mt-1 w-full form-control"
                    type="password"
                    name="password"
                    required />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember -->
            <div class="block mt-4">
                <label class="inline-flex items-center">
                    <input type="checkbox"
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        name="remember">
                    <span class="ms-2 text-sm text-gray-600">Remember me</span>
                </label>
            </div>

            <!-- BUTTON -->
            <div class="flex items-center justify-end mt-4">

                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900"
                       href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif

                <x-primary-button class="ms-3">
                    Login
                </x-primary-button>

            </div>

        </form>

</x-guest-layout>