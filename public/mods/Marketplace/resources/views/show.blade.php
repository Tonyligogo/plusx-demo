<x-marketplace::layouts.master>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Back Navigation -->
        <div class="mb-6">
            <a href="{{ route('marketplace.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Plugins
            </a>
        </div>
    
        <!-- Plugin Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Hero Section -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-8 py-12">
                <div class="flex items-center space-x-6">
                    <!-- Plugin Icon -->
                    @if ($plugin->icon)
                    <img src="{{ Storage::url($plugin->icon) }}" 
                    class="w-16 h-16 object-contain" 
                    alt="{{ $plugin->name }} icon">
                    @else    
                        <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                    @endif
                    
                    <!-- Plugin Info -->
                    <div class="flex-1 min-w-0">
                        <h1 class="text-3xl font-bold text-white mb-2">{{ $plugin->name }}</h1>
                        <div class="flex items-center space-x-4 text-blue-100">
                            <div class="flex items-center space-x-2">
                                <span class="font-medium">By {{ $plugin->author_name ?? 'Unknown' }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="font-medium">Version {{ $plugin->version }}</span>
                            </div>
                            <div class="flex items-center text-yellow-300">
                                <svg class="w-4 h-4 fill-current mr-1" viewBox="0 0 20 20">
                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                </svg>
                                <span class="font-medium">4.8 stars</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    
            <!-- Content Section -->
            <div class="p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Main Content -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- What this plugin does -->
                        <div>
                            <h2 class="text-2xl font-semibold text-gray-900 mb-4">What does this plugin do?</h2>
                            <div class="bg-blue-50 rounded-lg p-6">
                                <p class="text-gray-700 leading-relaxed text-lg">{{ $plugin->description }}</p>
                            </div>
                        </div>
    
                        <!-- How to Install -->
                        <div>
                            <h2 class="text-2xl font-semibold text-gray-900 mb-4">How to Install</h2>
                            <div class="space-y-4">
                                <div class="flex items-start space-x-4">
                                    <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">1</div>
                                    <div>
                                        <h3 class="font-medium text-gray-900 mb-1">Click the Install Button</h3>
                                        <p class="text-gray-600">Simply click the "Install Plugin" button on the right side of this page.</p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-4">
                                    <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">2</div>
                                    <div>
                                        <h3 class="font-medium text-gray-900 mb-1">Wait for Installation</h3>
                                        <p class="text-gray-600">The plugin will be automatically downloaded and installed on your system. This usually takes less than a minute.</p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-4">
                                    <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">3</div>
                                    <div>
                                        <h3 class="font-medium text-gray-900 mb-1">Start Using</h3>
                                        <p class="text-gray-600">Once installed, the plugin will be active and ready to use. You'll see new features available in your dashboard.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <!-- How to Uninstall -->
                        <div>
                            <h2 class="text-2xl font-semibold text-gray-900 mb-4">How to Uninstall</h2>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <div class="space-y-3">
                                    <div class="flex items-start space-x-3">
                                        <div class="w-6 h-6 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5">1</div>
                                        <p class="text-gray-700">Go to your <span class="font-medium">Installed Plugins</span> page in your dashboard</p>
                                    </div>
                                    <div class="flex items-start space-x-3">
                                        <div class="w-6 h-6 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5">2</div>
                                        <p class="text-gray-700">Find this plugin and click the <span class="font-medium">"Uninstall"</span> button</p>
                                    </div>
                                    <div class="flex items-start space-x-3">
                                        <div class="w-6 h-6 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5">3</div>
                                        <p class="text-gray-700">Confirm your choice and the plugin will be completely removed</p>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <!-- What happens after installation -->
                        <div>
                            <h2 class="text-2xl font-semibold text-gray-900 mb-4">What happens after installation?</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-green-50 rounded-lg p-4">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="font-medium text-gray-900">Automatically Active</span>
                                    </div>
                                    <p class="text-sm text-gray-700">The plugin starts working immediately after installation</p>
                                </div>
                                <div class="bg-blue-50 rounded-lg p-4">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="font-medium text-gray-900">New Features Available</span>
                                    </div>
                                    <p class="text-sm text-gray-700">You'll see new options and features in your dashboard</p>
                                </div>
                                <div class="bg-purple-50 rounded-lg p-4">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                        <span class="font-medium text-gray-900">Help Documentation</span>
                                    </div>
                                    <p class="text-sm text-gray-700">Instructions will be available in your help section</p>
                                </div>
                                <div class="bg-yellow-50 rounded-lg p-4">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 12h.01"/>
                                        </svg>
                                        <span class="font-medium text-gray-900">Automatic Updates</span>
                                    </div>
                                    <p class="text-sm text-gray-700">Plugin will update automatically when new versions are available</p>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Installation Card -->
                        <div class="bg-white rounded-lg border-2 border-blue-200 p-6 sticky top-8">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">Ready to install?</h3>
                                <p class="text-sm text-gray-600 mb-6">This plugin is safe and trusted by thousands of users</p>
                                
                                <div class="bg-white rounded-lg border-2 border-blue-200 p-6 sticky top-8">
                                    <div class="text-center">
                                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Pricing</h3>
                                
                                        @if($plugin->pricing_type === 'free')
                                            <p class="text-green-600 font-bold">Free</p>
                                            <form method="POST" action="{{ route('marketplace.plugins.install', $plugin->id) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-primary w-full mt-4">Install Plugin</button>
                                            </form>
                                        @else
                                            <p class="text-gray-800 font-bold text-lg">
                                                {{ strtoupper($plugin->currency) }} {{ number_format($plugin->price, 2) }}
                                            </p>
                                            <p class="text-sm text-gray-500 mb-4">
                                                {{ $plugin->pricing_type === 'one_time' ? 'One-Time Payment' : ucfirst($plugin->billing_interval) . ' Subscription' }}
                                            </p>
                                            <a href="{{ route('payments.checkout', $plugin->id) }}"
                                               class="w-full">Proceed to Checkout</a>
                                        @endif
                                    </div>
                                </div>
                                
    
                                <p class="text-xs text-gray-500 mt-4">
                                    <svg class="w-4 h-4 inline mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    100% safe and secure
                                </p>
                            </div>
                        </div>
    
                        <!-- Quick Info -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="font-semibold text-gray-900 mb-4">Quick Info</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Downloads</span>
                                    <span class="text-sm font-medium text-gray-900">2,145 users</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Last Updated</span>
                                    <span class="text-sm font-medium text-gray-900">2 days ago</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Size</span>
                                    <span class="text-sm font-medium text-gray-900">1.2 MB</span>
                                </div>
                            </div>
                        </div>
    
                        <!-- Need Help -->
                        <div class="bg-green-50 rounded-lg p-6">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h3 class="font-medium text-gray-900 mb-2">Need Help?</h3>
                                <p class="text-sm text-gray-600 mb-4">Having trouble with installation or have questions?</p>
                                <button class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200 text-sm">
                                    Get Support
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-marketplace::layouts.master>
