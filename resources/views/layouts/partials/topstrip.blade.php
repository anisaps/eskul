<div class="app-topstrip z-40 sticky top-0 py-[15px] px-6 bg-[linear-gradient(90deg,_#0f0533_0%,_#1b0a5c_100%)]">
    <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">
        <div class="md:flex hidden items-center gap-5">
            <a href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logos/logo-wrappixel.svg') }}" 
                     width="147" 
                     alt="{{ config('app.name') }}" />
            </a>
        </div>
        
        <div class="flex flex-col md:flex-row items-center gap-4 justify-center">
            <!-- Notification atau Info -->
            <div class="flex items-center gap-3">
                @if(config('app.env') !== 'production')
                    <span class="bg-yellow-500 text-black px-3 py-1 rounded-full text-xs font-semibold">
                        {{ strtoupper(config('app.env')) }} MODE
                    </span>
                @endif
                
                <!-- Welcome Message -->
                <h4 class="text-sm font-normal text-white uppercase font-semibold bg-[linear-gradient(90deg,_#FFFFFF_0%,_#8D70F8_100%)] [-webkit-background-clip:text] [background-clip:text] [-webkit-text-fill-color:transparent]">
                    Welcome back, {{ Auth::user()->name ?? 'Guest' }}!
                </h4>
            </div>
            
            <!-- Additional Info atau Actions -->
            <div class="flex items-center gap-3">
                <!-- Current Time -->
                <div class="text-white text-xs opacity-75" id="current-time">
                    {{ now()->format('D, M j, Y - H:i') }}
                </div>
                
                <!-- Quick Actions -->
                <div class="flex items-center gap-2">
                    <a href="{{ route('profile.edit') }}" 
                       class="text-white hover:text-purple-200 transition-colors duration-200"
                       title="Profile Settings">
                        <i class="ti ti-settings text-lg"></i>
                    </a>
                    
                    @if(Auth::user()->is_admin ?? false)
                        <a href="#" 
                           class="text-white hover:text-purple-200 transition-colors duration-200"
                           title="Admin Panel">
                            <i class="ti ti-shield-check text-lg"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>