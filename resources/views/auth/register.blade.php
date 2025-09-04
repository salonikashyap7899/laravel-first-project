<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register - Modern UI</title>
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
            <h2 class="text-4xl font-extrabold mb-4">Join Us Today!</h2>
            <p class="text-lg max-w-md text-indigo-200 mb-8">Create your account to start managing your projects and collaborating with your team seamlessly.</p>
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRy5YZfhLWfpiqyDr9aLTfbJLWEU-mtlGVW9w&s" alt="Illustration showing a person signing up on a laptop" class="w-72 h-72 object-contain" />
        </div>

        <!-- Right side - Registration form -->
        <div class="p-10 md:p-16 flex flex-col justify-center">
            <h1 class="text-3xl font-bold text-gray-900 mb-8 text-center">Create your account</h1>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-6 text-red-600 bg-red-100 border border-red-300 rounded px-4 py-3">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <!-- Name -->
                <div class="relative mb-8">
                    <input id="name" name="name" type="text" placeholder=" " value="{{ old('name') }}" required autofocus
                        class="peer w-full border-b-2 border-gray-300 focus:border-indigo-600 text-gray-900 py-3 px-1 outline-none transition" />
                    <label for="name" class="absolute left-0 top-0 text-gray-400 text-base">Full Name</label>
                </div>

                <!-- Email -->
                <div class="relative mb-8">
                    <input id="email" name="email" type="email" placeholder=" " value="{{ old('email') }}" required
                        class="peer w-full border-b-2 border-gray-300 focus:border-indigo-600 text-gray-900 py-3 px-1 outline-none transition" />
                    <label for="email" class="absolute left-0 top-0 text-gray-400 text-base">Email address</label>
                </div>

                <!-- Password -->
                <div class="relative mb-8">
                    <input id="password" name="password" type="password" placeholder=" " required autocomplete="new-password"
                        class="peer w-full border-b-2 border-gray-300 focus:border-indigo-600 text-gray-900 py-3 px-1 outline-none transition" />
                    <label for="password" class="absolute left-0 top-0 text-gray-400 text-base">Password</label>
                </div>

                <!-- Confirm Password -->
                <div class="relative mb-8">
                    <input id="password_confirmation" name="password_confirmation" type="password" placeholder=" " required
                        class="peer w-full border-b-2 border-gray-300 focus:border-indigo-600 text-gray-900 py-3 px-1 outline-none transition" />
                    <label for="password_confirmation" class="absolute left-0 top-0 text-gray-400 text-base">Confirm Password</label>
                </div>

                <!-- Submit button -->
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl shadow-lg transition duration-300">
                    Register
                </button>

                <!-- Already registered -->
                <div class="mt-6 text-center">
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                        Already registered? Log in
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>