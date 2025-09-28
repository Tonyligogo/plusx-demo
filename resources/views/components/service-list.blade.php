@php
    // 1. Define the static service data array directly in the view
    $services = [
        [
            'title' => 'Automated Invoicing',
            'description' => 'Create and send professional invoices with a single click. Automate reminders for late payments.',
            'icon' => 'invoice',
        ],
        [
            'title' => 'Expense Tracking',
            'description' => 'Capture receipts and categorize expenses instantly. Syncs with your bank for real-time reporting.',
            'icon' => 'expense',
        ],
        [
            'title' => 'Tax Compliance',
            'description' => 'Automatically calculate VAT and sales tax. Generate compliant reports for tax season effortlessly.',
            'icon' => 'tax',
        ],
    ];

    // 2. Define a simple function to return the SVG based on the identifier
    function getSvg(string $iconName): string
    {
        switch ($iconName) {
            case 'invoice':
                return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.016 2C18.903 2 18 4.686 18 8h2.016c.972 0 1.457 0 1.758-.335c.3-.336.248-.778.144-1.661C21.64 3.67 20.894 2 20.016 2Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M18 8.054v10.592c0 1.511 0 2.267-.462 2.565c-.755.486-1.922-.534-2.509-.904c-.485-.306-.727-.458-.996-.467c-.291-.01-.538.137-1.062.467l-1.911 1.205c-.516.325-.773.488-1.06.488s-.545-.163-1.06-.488l-1.91-1.205c-.486-.306-.728-.458-.997-.467c-.291-.01-.538.137-1.062.467c-.587.37-1.754 1.39-2.51.904C2 20.913 2 20.158 2 18.646V8.054c0-2.854 0-4.28.879-5.167C3.757 2 5.172 2 8 2h12"/><path stroke-linecap="round" d="M10 8c-1.105 0-2 .672-2 1.5s.895 1.5 2 1.5s2 .672 2 1.5s-.895 1.5-2 1.5m0-6c.87 0 1.612.417 1.886 1M10 8V7m0 7c-.87 0-1.612-.417-1.886-1M10 14v1"/></g></svg>';
            case 'expense':
                return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></g></svg>';
            case 'tax':
                return '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M8.487 21h7.026a4 4 0 0 0 3.808-5.224l-1.706-5.306A5 5 0 0 0 12.855 7h-1.71a5 5 0 0 0-4.76 3.47l-1.706 5.306A4 4 0 0 0 8.487 21M15 3q-1 4-3 4T9 3z"/><path d="M14 11h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3H10m2-7v1m0 6v1"/></g></svg>';
            default:
                return '';
        }
    }
@endphp
<div class='pb-6'>
    <h1 class="text-3xl font-semibold">Featured</h1>
    <p class='text-sm text-gray-600 dark:text-gray-400 mb-5'>Some of our favourite and most popular integrations</p>
    <div class="grid grid-cols-1 gap-8 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
        @foreach ($services as $service)
            <div class="p-6 bg-white dark:bg-gray-800 rounded-lg hover:shadow-xl transition duration-300">
                
                <div class="mb-4 text-primary-dark dark:text-primary-light">
                    {{-- 3. Render the raw SVG HTML --}}
                    {!! getSvg($service['icon']) !!}
                </div>
                
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                    {{ $service['title'] }}
                </h3>
                
                <p class="text-gray-600 dark:text-gray-400">
                    {{ $service['description'] }}
                </p>
            </div>
        @endforeach
    </div>
</div>