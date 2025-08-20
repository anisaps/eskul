<footer class="mt-8">
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <!-- Main Footer Content -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Company Info -->
            <div class="md:col-span-1">
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('assets/images/logos/logo-light.svg') }}" 
                         alt="{{ config('app.name') }}" 
                         class="h-8">
                    <h3 class="text-lg font-semibold text-gray-800">{{ config('app.name') }}</h3>
                </div>
                <p class="text-gray-500 text-sm">
                    Modern admin dashboard built with Laravel Breeze and TailwindCSS. 
                    Providing powerful tools for your business management needs.
                </p>
                
                <!-- Social Links -->
                <div class="flex items-center gap-3 mt-4">
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                        <i class="ti ti-brand-facebook text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                        <i class="ti ti-brand-twitter text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                        <i class="ti ti-brand-linkedin text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                        <i class="ti ti-brand-instagram text-lg"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="md:col-span-1">
                <h4 class="text-base font-semibold text-gray-800 mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('dashboard') }}" 
                           class="text-gray-500 hover:text-blue-600 text-sm transition-colors duration-200">
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.edit') }}" 
                           class="text-gray-500 hover:text-blue-600 text-sm transition-colors duration-200">
                            Profile Settings
                        </a>
                    </li>
                    <li>
                        <a href="#" 
                           class="text-gray-500 hover:text-blue-600 text-sm transition-colors duration-200">
                            Help & Support
                        </a>
                    </li>
                    <li>
                        <a href="#" 
                           class="text-gray-500 hover:text-blue-600 text-sm transition-colors duration-200">
                            Documentation
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- System Info -->
            <div class="md:col-span-1">
                <h4 class="text-base font-semibold text-gray-800 mb-4">System Info</h4>
                <ul class="space-y-2 text-sm text-gray-500">
                    <li>
                        <span class="font-medium">Version:</span> 
                        {{ config('app.version', '1.0.0') }}
                    </li>
                    <li>
                        <span class="font-medium">Laravel:</span> 
                        {{ app()->version() }}
                    </li>
                    <li>
                        <span class="font-medium">Environment:</span> 
                        <span class="px-2 py-1 rounded-full text-xs {{ config('app.env') === 'production' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst(config('app.env')) }}
                        </span>
                    </li>
                    <li>
                        <span class="font-medium">Last Updated:</span> 
                        {{ \Carbon\Carbon::now()->format('M j, Y') }}
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Divider -->
        <hr class="border-gray-200 mb-4">
        
        <!-- Bottom Footer -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <!-- Copyright -->
            <div class="text-center md:text-left">
                <p class="text-sm text-gray-500">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    Design and Developed by 
                    <a href="https://www.wrappixel.com/" 
                       class="text-blue-600 hover:text-blue-700 font-medium transition-colors duration-200">
                        WrapPixel
                    </a>
                    . Distributed by 
                    <a href="https://themewagon.com" 
                       target="_blank" 
                       class="text-blue-600 hover:text-blue-700 font-medium transition-colors duration-200">
                        ThemeWagon
                    </a>
                </p>
            </div>
            
            <!-- User Info & Last Login -->
            <div class="flex items-center gap-4 text-sm text-gray-500">
                @auth
                    <div class="flex items-center gap-2">
                        <i class="ti ti-user text-xs"></i>
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="ti ti-clock text-xs"></i>
                        <span>Last login: {{ Auth::user()->last_login_at?->diffForHumans() ?? 'First time' }}</span>
                    </div>
                @endauth
            </div>
        </div>
        
        <!-- Additional Footer Info (Optional) -->
        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="flex flex-wrap items-center justify-center md:justify-between gap-2 text-xs text-gray-400">
                <div class="flex items-center gap-4">
                    <a href="#" class="hover:text-gray-600 transition-colors duration-200">Privacy Policy</a>
                    <a href="#" class="hover:text-gray-600 transition-colors duration-200">Terms of Service</a>
                    <a href="#" class="hover:text-gray-600 transition-colors duration-200">Contact Us</a>
                </div>
                
                <div class="flex items-center gap-2">
                    <i class="ti ti-heart text-red-500"></i>
                    <span>Made with Laravel & TailwindCSS</span>
                </div>
            </div>
        </div>
    </div>
</footer>