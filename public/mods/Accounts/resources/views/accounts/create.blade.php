<x-accounts::layouts.master>
    <div class="container mx-auto px-6 py-4">
        <h1 class="text-2xl font-bold mb-4">Create Account</h1>

        <p class="mb-6 text-gray-600">Module: {!! config('accounts.name') !!}</p>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                <strong>There were some errors:</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('accounts.accounts.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Account Code</label>
                <input type="text" name="account_code" value="{{ old('account_code') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm" required>
            </div>

            <div>
                <label class="block font-medium">Account Name</label>
                <input type="text" name="account_name" value="{{ old('account_name') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm" required>
            </div>

            <div>
                <label class="block font-medium">Account Type</label>
                <select name="account_type" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                    <option value="">-- Select Type --</option>
                    <option value="asset">Asset</option>
                    <option value="liability">Liability</option>
                    <option value="equity">Equity</option>
                    <option value="revenue">Revenue</option>
                    <option value="expense">Expense</option>
                </select>
            </div>

            <div>
                <label class="block font-medium">Account Subtype</label>
                <input type="text" name="account_subtype" value="{{ old('account_subtype') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm">
            </div>

            <div>
                <label class="block font-medium">Description</label>
                <textarea name="description" rows="3"
                          class="w-full border-gray-300 rounded-lg shadow-sm">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block font-medium">Normal Balance</label>
                <select name="normal_balance" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                    <option value="debit">Debit</option>
                    <option value="credit">Credit</option>
                </select>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" value="1" class="mr-2" checked>
                <label>Active</label>
            </div>

            <div class="mt-6">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Save Account
                </button>
                <a href="{{ route('accounts.accounts.index') }}"
                   class="ml-2 px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-accounts::layouts.master>
