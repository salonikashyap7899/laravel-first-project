<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Modern UI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Floating label styles */
        input:focus + label,
        input:not(:placeholder-shown) + label {
            transform: translateY(-1.5rem);
            font-size: 0.75rem;
            color: #4f46e5; /* Indigo-600 */
        }
        label {
            transition: all 0.2s ease;
            pointer-events: none;
            position: absolute;
            left: 1rem;
            top: 1rem;
            color: #9ca3af; /* Gray-400 */
            background: white;
            padding: 0 0.25rem;
        }
    </style>
</head>
<body class="bg-gradient-to-tr from-indigo-600 via-purple-600 to-pink-600 min-h-screen flex items-center justify-center px-4">

    <div class="bg-white rounded-3xl shadow-2xl max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 overflow-hidden">
        <!-- Left side - Illustration & welcome -->
        <div class="hidden md:flex flex-col justify-center items-center bg-gradient-to-br from-indigo-700 via-purple-700 to-pink-700 p-12 text-white">
            <h2 class="text-4xl font-extrabold mb-4">Welcome Back!</h2>
            <p class="text-lg max-w-md text-indigo-200 mb-8">Sign in to access your personalized dashboard and manage your projects with ease.</p>
            <img src="https://www.shutterstock.com/image-photo/cyber-security-password-login-online-260nw-2194098833.jpg" alt="Welcome illustration showing a person working on a laptop" class="w-72 h-72 object-contain" />
        </div>

        <!-- Right side - Login form -->
        <div class="p-10 md:p-16 flex flex-col justify-center">
            <h1 class="text-3xl font-bold text-gray-900 mb-8 text-center">Log in to your account</h1>

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <!-- Email -->
                <div class="relative mb-8">
                    <input id="email" name="email" type="email" placeholder=" " required autofocus
                        class="peer w-full border-b-2 border-gray-300 focus:border-indigo-600 text-gray-900 py-3 px-1 outline-none transition" />
                    <label for="email" class="absolute left-0 top-0 text-gray-400 text-base">Email address</label>
                </div>

                <!-- Password -->
                <div class="relative mb-8">
                    <input id="password" name="password" type="password" placeholder=" " required
                        class="peer w-full border-b-2 border-gray-300 focus:border-indigo-600 text-gray-900 py-3 px-1 outline-none transition" />
                    <label for="password" class="absolute left-0 top-0 text-gray-400 text-base">Password</label>
                </div>

      

                <!-- Submit button -->
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl shadow-lg transition duration-300">
                    Log In
                </button>

                <!-- Forgot password -->
                @if (Route::has('password.request'))
                    <div class="mt-6 text-center">
                        <a href="{{ route('password.request') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                            Forgot your password?
                        </a>
                    </div>
                @endif

                <!-- Display errors -->
                @if ($errors->any())
                    <div class="mt-6 text-red-600 text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mt-6 text-red-600 text-center font-semibold">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('status'))
                    <div class="mt-6 text-green-600 text-center font-semibold">
                        {{ session('status') }}
                    </div>
                @endif
            </form>
        </div>
    </div>

</body>
</html>