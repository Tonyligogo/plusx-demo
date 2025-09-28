<x-marketplace::layouts.master>
    <div class="max-w-3xl mx-auto px-4 py-10">
        <div class="bg-white shadow-md rounded-xl border border-gray-200 p-8">
            <h1 class="text-2xl font-bold text-blue-700 mb-6">Submit a Plugin</h1>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('marketplace.submit.store') }}" method="POST" enctype="multipart/form-data"
                  class="space-y-6" x-data="{ pricingType: '{{ old('pricing_type', 'free') }}' }">
                @csrf

                {{-- Plugin Name --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700">Plugin Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2
                                  focus:border-blue-500 focus:ring focus:ring-blue-200"
                           required>
                    @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                {{-- Version + Slug --}}
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Version</label>
                        <input type="text" name="version" value="{{ old('version','1.0.0') }}"
                               class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2
                                      focus:border-blue-500 focus:ring focus:ring-blue-200">
                        @error('version') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Slug (optional)</label>
                        <input type="text" name="slug" value="{{ old('slug') }}"
                               class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2
                                      focus:border-blue-500 focus:ring focus:ring-blue-200">
                        @error('slug') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Author Info --}}
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Author Name</label>
                        <input type="text" name="author_name" value="{{ old('author_name', auth()->user()->name ?? '') }}"
                               class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2
                                      focus:border-blue-500 focus:ring focus:ring-blue-200"
                               required>
                        @error('author_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Author Email</label>
                        <input type="email" name="author_email" value="{{ old('author_email', auth()->user()->email ?? '') }}"
                               class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2
                                      focus:border-blue-500 focus:ring focus:ring-blue-200"
                               required>
                        @error('author_email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700">Short Description</label>
                    <textarea name="description" rows="4"
                              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2
                                     focus:border-blue-500 focus:ring focus:ring-blue-200">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                {{-- Source --}}
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Repository URL (Git)</label>
                        <input type="url" name="source_url" value="{{ old('source_url') }}"
                               class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2
                                      focus:border-blue-500 focus:ring focus:ring-blue-200"
                               placeholder="https://github.com/username/repo">
                        @error('source_url') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="source_zip" class="block text-sm font-medium text-gray-700">Or Upload ZIP</label>
                        <input type="file" name="source_zip" accept=".zip"
                               class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md px-3 py-2
                                      focus:border-blue-500 focus:ring focus:ring-blue-200">
                        @error('source_zip') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Icon --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700">Plugin Icon (optional)</label>
                    <input type="file" name="icon" accept="image/*"
                           class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md px-3 py-2
                                  focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <p class="text-xs text-gray-500 mt-1">PNG/JPG/SVG, max 2MB</p>
                    @error('icon') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                {{-- Pricing --}}
                <div class="grid grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pricing Type</label>
                        <select name="pricing_type" x-model="pricingType"
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2
                                       focus:border-blue-500 focus:ring focus:ring-blue-200">
                            <option value="free" {{ old('pricing_type') == 'free' ? 'selected' : '' }}>Free</option>
                            <option value="one_time" {{ old('pricing_type') == 'one_time' ? 'selected' : '' }}>One-time Payment</option>
                            <option value="subscription" {{ old('pricing_type') == 'subscription' ? 'selected' : '' }}>Subscription</option>
                        </select>
                        @error('pricing_type') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div x-show="pricingType !== 'free'" x-cloak>
                        <label class="block text-sm font-medium text-gray-700">Price</label>
                        <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0"
                               class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2
                                      focus:border-blue-500 focus:ring focus:ring-blue-200">
                        @error('price') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div x-show="pricingType !== 'free'" x-cloak>
                        <label class="block text-sm font-medium text-gray-700">Currency</label>
                        <input type="text" name="currency" value="{{ old('currency','KSH') }}"
                               class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2
                                      focus:border-blue-500 focus:ring focus:ring-blue-200">
                        @error('currency') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Billing Interval --}}
                <div x-show="pricingType === 'subscription'" x-cloak>
                    <label class="block text-sm font-medium text-gray-700">Billing Interval</label>
                    <select name="billing_interval"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2
                                   focus:border-blue-500 focus:ring focus:ring-blue-200">
                        <option value="">N/A</option>
                        <option value="monthly" {{ old('billing_interval') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="yearly" {{ old('billing_interval') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                    </select>
                    @error('billing_interval') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                {{-- Submit --}}
                <div class="flex justify-end">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md font-medium shadow-sm transition">
                        Submit Plugin
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-marketplace::layouts.master>
