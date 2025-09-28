<x-accounts::layouts.master>
    <div class="container mx-auto px-6 py-4">
        <h1 class="text-2xl font-bold mb-4">Edit Account</h1>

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

        <form method="POST" action="{{ route('accounts.accounts.update', $account->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium">Account Code</label>
                <input type="text" name="account_code" value="{{ old('account_code', $account->account_code) }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm" required>
            </div>

            <div>
                <label class="block font-medium">Account Name</label>
                <input type="text" name="account_name" value="{{ old('account_name', $account->account_name) }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm" required>
            </div>

            <div>
                <label class="block font-medium">Account Type</label>
                <select name="account_type" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                    <option value="asset"   @selected($account->account_type === 'asset')>Asset</option>
                    <option value="liability" @selected($account->account_type === 'liability')>Liability</option>
                    <option value="equity" @selected($account->account_type === 'equity')>Equity</option>
                    <option value="revenue" @selected($account->account_type === 'revenue')>Revenue</option>
                    <option value="expense" @selected($account->account_type === 'expense')>Expense</option>
                </select>
            </div>

            <div>
                <label class="block font-medium">Account Subtype</label>
                <input type="text" name="account_subtype"
                       value="{{ old('account_subtype', $account->account_subtype) }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm">
            </div>

            <div>
                <label class="block font-medium">Description</label>
                <textarea name="description" rows="3"
                          class="w-full border-gray-300 rounded-lg shadow-sm">{{ old('description', $account->description) }}</textarea>
            </div>

            <div>
                <label class="block font-medium">Normal Balance</label>
                <select name="normal_balance" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                    <option value="debit" @selected($account->normal_balance === 'debit')>Debit</option>
                    <option value="credit" @selected($account->normal_balance === 'credit')>Credit</option>
                </select>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" value="1" class="mr-2"
                       @checked($account->is_active)>
                <label>Active</label>
            </div>

            <div class="mt-6">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update Account
                </button>
                <a href="{{ route('accounts.accounts.index') }}"
                   class="ml-2 px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-accounts::layouts.master>
