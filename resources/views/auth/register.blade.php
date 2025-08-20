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
        
        .password-strength {
            height: 4px;
            border-radius: 2px;
            margin-top: 8px;
            transition: all 0.3s ease;
        }
        
        .strength-weak { background-color: #ef4444; }
        .strength-medium { background-color: #f59e0b; }
        .strength-strong { background-color: #10b981; }
        
        .password-requirements {
            font-size: 0.75rem;
            margin-top: 4px;
        }
        
        .requirement {
            display: flex;
            align-items: center;
            margin: 2px 0;
        }
        
        .requirement.met {
            color: #10b981;
        }
        
        .requirement.unmet {
            color: #ef4444;
        }
    </style>
    
    <title>Register - Social Campaigns</title>
</head>

<body class="bg-gray-50">
    <main>
        <!-- Main Content -->
        <div class="flex flex-col w-full overflow-hidden relative min-h-screen radial-gradient items-center justify-center px-4 py-8">
            
            <div class="w-full max-w-md">
                <div class="card p-8">
                    <!-- Logo -->
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="ti ti-user-plus text-white text-2xl"></i>
                        </div>
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">Create Account</h1>
                        <p class="text-gray-500 text-sm">Join Your Social Campaigns Dashboard</p>
                    </div>

                    <!-- Session Status (Success Message) -->
                    @if (session('status'))
                        <div class="success-message">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- Register Form -->
                    <form method="POST" action="{{ route('register') }}" class="space-y-5" id="registerForm">
                        @csrf

                        <!-- Name Field -->
                        <div>
                            <label for="name" class="form-label">{{ __('Full Name') }}</label>
                            <div class="relative">
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    class="form-input w-full pl-12 @error('name') error @enderror" 
                                    placeholder="Enter your full name"
                                    value="{{ old('name') }}"
                                    required 
                                    autofocus
                                    autocomplete="name"
                                />
                                <i class="ti ti-user absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                            @error('name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div>
                            <label for="email" class="form-label">{{ __('Email Address') }}</label>
                            <div class="relative">
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    class="form-input w-full pl-12 @error('email') error @enderror" 
                                    placeholder="Enter your email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="username"
                                />
                                <i class="ti ti-mail absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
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
                                    class="form-input w-full pl-12 pr-12 @error('password') error @enderror" 
                                    placeholder="Create a strong password"
                                    required
                                    autocomplete="new-password"
                                />
                                <i class="ti ti-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <button 
                                    type="button" 
                                    id="togglePassword" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                >
                                    <i class="ti ti-eye text-xl"></i>
                                </button>
                            </div>
                            <!-- Password Strength Indicator -->
                            <div class="password-strength" id="passwordStrength"></div>
                            <div class="password-requirements" id="passwordRequirements">
                                <div class="requirement unmet" id="req-length">
                                    <i class="ti ti-x text-xs mr-1"></i>
                                    <span>At least 8 characters</span>
                                </div>
                                <div class="requirement unmet" id="req-uppercase">
                                    <i class="ti ti-x text-xs mr-1"></i>
                                    <span>One uppercase letter</span>
                                </div>
                                <div class="requirement unmet" id="req-lowercase">
                                    <i class="ti ti-x text-xs mr-1"></i>
                                    <span>One lowercase letter</span>
                                </div>
                                <div class="requirement unmet" id="req-number">
                                    <i class="ti ti-x text-xs mr-1"></i>
                                    <span>One number</span>
                                </div>
                            </div>
                            @error('password')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password Field -->
                        <div>
                            <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    class="form-input w-full pl-12 pr-12 @error('password_confirmation') error @enderror" 
                                    placeholder="Confirm your password"
                                    required
                                    autocomplete="new-password"
                                />
                                <i class="ti ti-lock-check absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <button 
                                    type="button" 
                                    id="toggleConfirmPassword" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                >
                                    <i class="ti ti-eye text-xl"></i>
                                </button>
                            </div>
                            <div id="passwordMatch" class="text-xs mt-1"></div>
                            @error('password_confirmation')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="flex items-start">
                            <input 
                                id="terms" 
                                type="checkbox" 
                                class="w-4 h-4 mt-1 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" 
                                required
                            >
                            <label for="terms" class="ml-3 text-sm text-gray-600">
                                I agree to the 
                                <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Terms of Service</a> 
                                and 
                                <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Privacy Policy</a>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            class="btn w-full py-3 text-white font-medium text-base"
                            id="submitBtn"
                            disabled
                        >
                            <span id="register-text">{{ __('Create Account') }}</span>
                            <span id="register-spinner" class="hidden">
                                <i class="ti ti-loader spinner mr-2"></i>
                                {{ __('Creating Account...') }}
                            </span>
                        </button>
                    </form>

                    <!-- Login Link -->
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            {{ __('Already have an account?') }}
                            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                                {{ __('Sign in here') }}
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script>
        // Password visibility toggles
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

        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password_confirmation');
            const toggleIcon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'ti ti-eye-off text-xl';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'ti ti-eye text-xl';
            }
        });

        // Password strength checker
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /\d/.test(password)
            };

            // Update requirements display
            Object.keys(requirements).forEach(req => {
                const element = document.getElementById(`req-${req}`);
                const icon = element.querySelector('i');
                
                if (requirements[req]) {
                    element.className = 'requirement met';
                    icon.className = 'ti ti-check text-xs mr-1';
                } else {
                    element.className = 'requirement unmet';
                    icon.className = 'ti ti-x text-xs mr-1';
                }
            });

            // Calculate strength
            const metRequirements = Object.values(requirements).filter(Boolean).length;
            let strengthClass = '';
            
            if (metRequirements === 0) {
                strengthBar.style.width = '0%';
            } else if (metRequirements <= 2) {
                strengthBar.style.width = '33%';
                strengthClass = 'strength-weak';
            } else if (metRequirements === 3) {
                strengthBar.style.width = '66%';
                strengthClass = 'strength-medium';
            } else {
                strengthBar.style.width = '100%';
                strengthClass = 'strength-strong';
            }
            
            strengthBar.className = `password-strength ${strengthClass}`;
            checkFormValidity();
        });

        // Password confirmation checker
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const matchElement = document.getElementById('passwordMatch');
            
            if (confirmPassword === '') {
                matchElement.textContent = '';
                matchElement.className = 'text-xs mt-1';
            } else if (password === confirmPassword) {
                matchElement.textContent = '✓ Passwords match';
                matchElement.className = 'text-xs mt-1 text-green-600';
            } else {
                matchElement.textContent = '✗ Passwords do not match';
                matchElement.className = 'text-xs mt-1 text-red-600';
            }
            
            checkFormValidity();
        });

        // Terms checkbox
        document.getElementById('terms').addEventListener('change', checkFormValidity);

        // Check form validity
        function checkFormValidity() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const terms = document.getElementById('terms').checked;
            const submitBtn = document.getElementById('submitBtn');
            
            const passwordValid = password.length >= 8 && 
                                /[A-Z]/.test(password) && 
                                /[a-z]/.test(password) && 
                                /\d/.test(password);
            
            const passwordsMatch = password === confirmPassword && confirmPassword !== '';
            
            if (passwordValid && passwordsMatch && terms) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50');
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50');
            }
        }

        // Form submission with loading state
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const registerText = document.getElementById('register-text');
            const registerSpinner = document.getElementById('register-spinner');
            const submitBtn = document.getElementById('submitBtn');
            
            // Show loading state
            registerText.classList.add('hidden');
            registerSpinner.classList.remove('hidden');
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

        // Initialize form state
        checkFormValidity();
    </script>
</body>

</html>