<?php

namespace Modules\Accounts\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Accounts\Models\Account;
//use Stancl\Tenancy\Database\Models\Tenant;
use App\Models\Tenant;

class BasicChartOfAccountsSeeder extends Seeder
{
    public function run()
    {
        echo "Starting account seeding...\n";

        // Get the first tenant (adjust if you want a specific one)
        $tenantId = Tenant::first()?->id;

        $accounts = [
            [
                'account_code' => '1000',
                'account_name' => 'Cash',
                'account_type' => 'asset',
                'account_subtype' => 'current_asset',
                'description' => 'Cash on hand and in banks',
                'normal_balance' => 'debit',
                'is_active' => true,
                'is_system' => true
            ],
            [
                'account_code' => '1010',
                'account_name' => 'Checking Account',
                'account_type' => 'asset',
                'account_subtype' => 'current_asset',
                'description' => 'Bank checking account',
                'normal_balance' => 'debit',
                'is_active' => true,
                'is_system' => true
            ],
            [
                'account_code' => '2000',
                'account_name' => 'Accounts Payable',
                'account_type' => 'liability',
                'account_subtype' => 'current_liability',
                'description' => 'Money owed to suppliers',
                'normal_balance' => 'credit',
                'is_active' => true,
                'is_system' => true
            ],
            [
                'account_code' => '3000',
                'account_name' => 'Owner Equity',
                'account_type' => 'equity',
                'account_subtype' => 'capital',
                'description' => 'Owner investment in business',
                'normal_balance' => 'credit',
                'is_active' => true,
                'is_system' => true
            ],
            [
                'account_code' => '4000',
                'account_name' => 'Sales Revenue',
                'account_type' => 'revenue',
                'account_subtype' => 'operating_revenue',
                'description' => 'Revenue from sales',
                'normal_balance' => 'credit',
                'is_active' => true,
                'is_system' => true
            ],
            [
                'account_code' => '5000',
                'account_name' => 'General Expenses',
                'account_type' => 'expense',
                'account_subtype' => 'operating_expense',
                'description' => 'General business expenses',
                'normal_balance' => 'debit',
                'is_active' => true,
                'is_system' => false
            ],
            [
                'account_code' => '5100',
                'account_name' => 'Rent Expense',
                'account_type' => 'expense',
                'account_subtype' => 'operating_expense',
                'description' => 'Office and facility rent',
                'normal_balance' => 'debit',
                'is_active' => true,
                'is_system' => false
            ],
            [
                'account_code' => '5200',
                'account_name' => 'Utilities Expense',
                'account_type' => 'expense',
                'account_subtype' => 'operating_expense',
                'description' => 'Electricity, water, internet',
                'normal_balance' => 'debit',
                'is_active' => true,
                'is_system' => false
            ]
        ];

        $created = 0;
        foreach ($accounts as $accountData) {
            try {
                $accountData['tenant_id'] = $tenantId; // Set tenant_id if multi-tenant
                $existing = Account::where('account_code', $accountData['account_code'])->first();
                
                if (!$existing) {
                    Account::create($accountData);
                    $created++;
                    echo "✓ Created: {$accountData['account_code']} - {$accountData['account_name']}\n";
                } else {
                    echo "- Exists: {$accountData['account_code']} - {$accountData['account_name']}\n";
                }
            } catch (\Exception $e) {
                echo "✗ Error creating {$accountData['account_code']}: " . $e->getMessage() . "\n";
            }
        }

        echo "\nSeeding completed! Created {$created} new accounts.\n";
        echo "Total accounts: " . Account::count() . "\n";
    }
}