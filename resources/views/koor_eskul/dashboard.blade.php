<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container full-container p-0 flex flex-col gap-6">
        <!-- Your dashboard content from the template -->
        <div class="grid grid-cols-1 lg:grid-cols-3 lg:gap-x-6 gap-x-0 lg:gap-y-0 gap-y-6">
            <!-- Profit & Expenses Card -->
            <div class="col-span-2">
                <div class="card">
                    <div class="card-body">
                        <!-- Content from template -->
                    </div>
                </div>
            </div>
            
            <!-- Other cards -->
            <div class="flex flex-col gap-6">
                <!-- Traffic Distribution -->
                <div class="card">
                    <div class="card-body">
                        <!-- Content from template -->
                    </div>
                </div>
                
                <!-- Product Sales -->
                <div class="card">
                    <div class="card-body">
                        <!-- Content from template -->
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Rest of your dashboard content -->
    </div>
</x-app-layout>