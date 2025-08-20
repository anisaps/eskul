<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/favicon.png') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom CSS -->
    <style>
        .radial-gradient {
            background: radial-gradient(ellipse at center, #1e3a8a 0%, #1e40af 35%, #3b82f6 100%);
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .btn {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
        }
        
        .btn:disabled {
            opacity: 0.6;
            transform: none;
            cursor: not-allowed;
        }
        
        .form-input {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px 16px;
            transition: all 0.3s ease;
            background: #f9fafb;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .form-input.error {
            border-color: #ef4444;
            background: #fef2f2;
        }
        
        .form-label {
            color: #374151;
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
        }
        
        .error-message {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 4px;
        }
        
        .success-message {
            color: #10b981;
            font-size: 0.875rem;
            margin-bottom: 16px;
            padding: 12px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
        }
        
        .spinner {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
    
    <title>Login - Social Campaigns</title>
</head>

<body class="bg-gray-50">
    <main>
        <!-- Main Content -->
        <div class="flex flex-col w-full overflow-hidden relative min-h-screen radial-gradient items-center justify-center px-4">
            
            <div class="w-full max-w-md">
                <div class="card p-8">
                    <!-- Logo -->
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="ti ti-brand-tabler text-white text-2xl"></i>
                        </div>
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">Welcome Back</h1>
                        <p class="text-gray-500 text-sm">Your Social Campaigns Dashboard</p>
                    </div>

                    <!-- Session Status (Success Message) -->
                    @if (session('status'))
                        <div class="success-message">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-6" id="loginForm">
                        @csrf

                        <!-- Email Field -->
                        <div>
                            <label for="email" class="form-label">{{ __('Email') }}</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="form-input w-full @error('email') error @enderror" 
                                placeholder="Enter your email"
                                value="{{ old('email') }}"
                                required 
                                autofocus
                                autocomplete="username"
                            />
                            @error('email')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="form-input w-full pr-12 @error('password') error @enderror" 
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="current-password"
                                />
                                <button 
                                    type="button" 
                                    id="togglePassword" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                >
                                    <i class="ti ti-eye text-xl"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between">
                            <label for="remember_me" class="flex items-center">
                                <input 
                                    id="remember_me" 
                                    type="checkbox" 
                                    class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" 
                                    name="remember"
                                >
                                <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                            </label>
                            
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                                    {{ __('Forgot your password?') }}
                                </a>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            class="btn w-full py-3 text-white font-medium text-base"
                            id="submitBtn"
                        >
                            <span id="login-text">{{ __('Log in') }}</span>
                            <span id="login-spinner" class="hidden">
                                <i class="ti ti-loader spinner mr-2"></i>
                                {{ __('Signing in...') }}
                            </span>
                        </button>
                    </form>

                    <!-- Register Link -->
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            Don't have an account? 
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                                    {{ __('Create an account') }}
                                </a>
                            @else
                                <a href="#" class="text-blue-600 hover:text-blue-700 font-semibold">
                                    {{ __('Create an account') }}
                                </a>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'ti ti-eye-off text-xl';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'ti ti-eye text-xl';
            }
        });

        // Form submission with loading state
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const loginText = document.getElementById('login-text');
            const loginSpinner = document.getElementById('login-spinner');
            const submitBtn = document.getElementById('submitBtn');
            
            // Show loading state
            loginText.classList.add('hidden');
            loginSpinner.classList.remove('hidden');
            submitBtn.disabled = true;
            
            // Remove error styling from inputs
            document.querySelectorAll('.form-input').forEach(input => {
                input.classList.remove('error');
            });
        });

        // Clear error styling on input focus
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function() {
                this.classList.remove('error');
            });
        });

        // Auto-hide success message after 5 seconds
        const successMessage = document.querySelector('.success-message');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.opacity = '0';
                setTimeout(() => {
                    successMessage.remove();
                }, 300);
            }, 5000);
        }
    </script>
</body>

</html>