<x-accounts::layouts.master>
    <div class="mx-auto px-6 py-4 bg-green-500">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Accounts</h1>
            <a href="{{ route('accounts.accounts.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                + Create Account
            </a>
        </div>

        <p class="mb-6 text-gray-600">
            Module: {!! config('accounts.name') !!}
        </p>

        @if ($accounts->count() > 0)
            <div class="overflow-x-auto bg-white shadow rounded-lg">
                <table class="min-w-full border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="px-4 py-2 border-b">Code</th>
                            <th class="px-4 py-2 border-b">Name</th>
                            <th class="px-4 py-2 border-b">Type</th>
                            <th class="px-4 py-2 border-b">Subtype</th>
                            <th class="px-4 py-2 border-b">Balance</th>
                            <th class="px-4 py-2 border-b">Active</th>
                            <th class="px-4 py-2 border-b">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($accounts as $account)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border-b">{{ $account->account_code }}</td>
                                <td class="px-4 py-2 border-b">{{ $account->account_name }}</td>
                                <td class="px-4 py-2 border-b">{{ ucfirst($account->account_type) }}</td>
                                <td class="px-4 py-2 border-b">{{ ucfirst($account->account_subtype) }}</td>
                                <td class="px-4 py-2 border-b">
                                    {{ number_format($account->opening_balance ?? 0, 2) }}
                                </td>
                                <td class="px-4 py-2 border-b">
                                    @if ($account->is_active)
                                        <span class="text-green-600 font-semibold">Yes</span>
                                    @else
                                        <span class="text-red-600 font-semibold">No</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 border-b">
                                    <a href="{{ route('accounts.accounts.edit', $account->id) }}"
                                       class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">No accounts found.</p>
        @endif
    </div>
</x-accounts::layouts.master>
