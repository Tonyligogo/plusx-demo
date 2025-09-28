<?php

namespace Modules\Journals\Services;

use Modules\Journals\Models\Journal;
use Modules\Journals\Models\JournalEntry;
use Modules\Accounts\Models\Account;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class JournalsService
{
    /**
     * Create a new journal with entries
     */
    public function createJournal(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Validate that debits equal credits
            $totalDebits = collect($data['entries'])->sum('debit');
            $totalCredits = collect($data['entries'])->sum('credit');
            
            if (abs($totalDebits - $totalCredits) > 0.01) {
                throw new \Exception('Total debits must equal total credits. Debits: $' . number_format($totalDebits, 2) . ', Credits: $' . number_format($totalCredits, 2));
            }

            // Create journal header
            $journal = Journal::create([
                'journal_number' => $this->generateJournalNumber(),
                'description' => $data['description'],
                'journal_date' => $data['date'] ?? now(),
                'reference' => $data['reference'] ?? null,
                'total_amount' => $totalDebits, // or $totalCredits, they should be equal
                'status' => $data['status'] ?? 'draft',
                'tenant_id' => $data['tenant_id'] ?? $this->getCurrentTenantId(),
                'created_by' => Auth::id(),
            ]);

            // Create journal entries
            foreach ($data['entries'] as $entryData) {
                $this->createJournalEntry($journal, $entryData);
            }

            return $journal->load('journalEntries.account');
        });
    }

    /**
     * Create a journal entry
     */
    protected function createJournalEntry(Journal $journal, array $entryData)
    {
        // Validate account exists
        $account = Account::find($entryData['account_id']);
        if (!$account) {
            throw new \Exception('Account not found: ' . $entryData['account_id']);
        }

        return JournalEntry::create([
            'journal_id' => $journal->id,
            'account_id' => $entryData['account_id'],
            'debit' => $entryData['debit'] ?? 0,
            'credit' => $entryData['credit'] ?? 0,
            'description' => $entryData['description'] ?? $journal->description,
            'currency' => $entryData['currency'] ?? 'USD',
            'exchange_rate' => $entryData['exchange_rate'] ?? 1,
            'tenant_id' => $journal->tenant_id,
            'user_id' => Auth::id(),
        ]);
    }

    /**
     * Create journal entries for a sale transaction
     */
    public function createSaleJournal(array $saleData)
    {
        $entries = [];
        $saleAmount = $saleData['total_amount'];
        $taxAmount = $saleData['tax_amount'] ?? 0;
        $subtotal = $saleAmount - $taxAmount;

        // Debit: Accounts Receivable (or Cash if paid immediately)
        $receivableAccountId = $this->getAccountByType('accounts_receivable');
        $entries[] = [
            'account_id' => $receivableAccountId,
            'debit' => $saleAmount,
            'credit' => 0,
            'description' => 'Sale to ' . ($saleData['customer_name'] ?? 'Customer'),
        ];

        // Credit: Sales Revenue
        $salesAccountId = $this->getAccountByType('sales_revenue');
        $entries[] = [
            'account_id' => $salesAccountId,
            'debit' => 0,
            'credit' => $subtotal,
            'description' => 'Sales revenue',
        ];

        // Credit: Sales Tax (if applicable)
        if ($taxAmount > 0) {
            $taxAccountId = $this->getAccountByType('sales_tax_payable');
            $entries[] = [
                'account_id' => $taxAccountId,
                'debit' => 0,
                'credit' => $taxAmount,
                'description' => 'Sales tax collected',
            ];
        }

        return $this->createJournal([
            'description' => 'Sale #' . $saleData['sale_number'],
            'date' => $saleData['sale_date'],
            'reference' => $saleData['sale_number'],
            'entries' => $entries,
        ]);
    }

    /**
     * Create journal entries for a payment transaction
     */
    public function createPaymentJournal(array $paymentData)
    {
        $entries = [];
        $paymentAmount = $paymentData['amount'];

        // Debit: Cash/Bank Account (based on payment method)
        $cashAccountId = $this->getCashAccountByMethod($paymentData['payment_method']);
        $entries[] = [
            'account_id' => $cashAccountId,
            'debit' => $paymentAmount,
            'credit' => 0,
            'description' => 'Payment received via ' . str_replace('_', ' ', $paymentData['payment_method']),
        ];

        // Credit: Accounts Receivable
        $receivableAccountId = $this->getAccountByType('accounts_receivable');
        $entries[] = [
            'account_id' => $receivableAccountId,
            'debit' => 0,
            'credit' => $paymentAmount,
            'description' => 'Payment from ' . ($paymentData['customer_name'] ?? 'Customer'),
        ];

        return $this->createJournal([
            'description' => 'Payment #' . $paymentData['payment_number'],
            'date' => $paymentData['payment_date'],
            'reference' => $paymentData['payment_number'],
            'entries' => $entries,
        ]);
    }

    /**
     * Create journal entries for expense transactions
     */
    public function createExpenseJournal(array $expenseData)
    {
        $entries = [];
        $expenseAmount = $expenseData['amount'];

        // Debit: Expense Account
        $expenseAccountId = $expenseData['expense_account_id'];
        $entries[] = [
            'account_id' => $expenseAccountId,
            'debit' => $expenseAmount,
            'credit' => 0,
            'description' => $expenseData['description'] ?? 'Expense',
        ];

        // Credit: Cash/Bank Account
        $cashAccountId = $this->getCashAccountByMethod($expenseData['payment_method'] ?? 'cash');
        $entries[] = [
            'account_id' => $cashAccountId,
            'debit' => 0,
            'credit' => $expenseAmount,
            'description' => 'Payment for expense',
        ];

        return $this->createJournal([
            'description' => $expenseData['description'] ?? 'Expense Entry',
            'date' => $expenseData['expense_date'] ?? now(),
            'reference' => $expenseData['reference'] ?? null,
            'entries' => $entries,
        ]);
    }

    /**
     * Post a journal (change status from draft to posted)
     */
    public function postJournal(Journal $journal)
    {
        if ($journal->status === 'posted') {
            throw new \Exception('Journal is already posted.');
        }

        return DB::transaction(function () use ($journal) {
            $journal->update([
                'status' => 'posted',
                'posted_at' => now(),
                'posted_by' => Auth::id(),
            ]);

            // Update account balances
            $this->updateAccountBalances($journal);

            return $journal;
        });
    }

    /**
     * Reverse a journal entry (create reversing entries)
     */
    public function reverseJournal(Journal $journal, string $reason = null)
    {
        if ($journal->status !== 'posted') {
            throw new \Exception('Only posted journals can be reversed.');
        }

        return DB::transaction(function () use ($journal, $reason) {
            // Create reversing entries
            $reversingEntries = [];
            foreach ($journal->journalEntries as $entry) {
                $reversingEntries[] = [
                    'account_id' => $entry->account_id,
                    'debit' => $entry->credit, // Reverse: debit becomes credit
                    'credit' => $entry->debit, // Reverse: credit becomes debit
                    'description' => 'REVERSAL: ' . $entry->description,
                ];
            }

            $reversingJournal = $this->createJournal([
                'description' => 'REVERSAL: ' . $journal->description . ($reason ? ' - ' . $reason : ''),
                'date' => now(),
                'reference' => 'REV-' . $journal->journal_number,
                'entries' => $reversingEntries,
                'status' => 'posted', // Auto-post reversing entries
            ]);

            // Mark original journal as reversed
            $journal->update([
                'status' => 'reversed',
                'reversed_at' => now(),
                'reversed_by' => Auth::id(),
                'reversal_reason' => $reason,
            ]);

            // Update account balances for the reversing journal
            $this->updateAccountBalances($reversingJournal);

            return $reversingJournal;
        });
    }

    /**
     * Update account balances after posting
     */
    protected function updateAccountBalances(Journal $journal)
    {
        foreach ($journal->journalEntries as $entry) {
            $account = $entry->account;
            
            // Calculate balance change based on account type
            $balanceChange = $this->calculateBalanceChange($account, $entry->debit, $entry->credit);
            
            // Update account balance
            $account->increment('balance', $balanceChange);
            
            // Update last transaction date
            $account->update(['last_transaction_date' => $journal->journal_date]);
        }
    }

    /**
     * Calculate balance change based on account type and normal balance
     */
    protected function calculateBalanceChange(Account $account, $debit, $credit)
    {
        // Normal debit accounts: Assets, Expenses
        // Normal credit accounts: Liabilities, Equity, Revenue
        
        $normalDebitTypes = ['asset', 'expense'];
        $normalCreditTypes = ['liability', 'equity', 'revenue'];
        
        if (in_array($account->account_type, $normalDebitTypes)) {
            // For debit accounts: debit increases balance, credit decreases balance
            return $debit - $credit;
        } elseif (in_array($account->account_type, $normalCreditTypes)) {
            // For credit accounts: credit increases balance, debit decreases balance
            return $credit - $debit;
        }
        
        return 0;
    }

    /**
     * Get account ID by account type
     */
    protected function getAccountByType(string $type)
    {
        $account = Account::where('account_code', $type)
                         ->orWhere('account_type', $type)
                         ->first();
        
        if (!$account) {
            throw new \Exception("Account not found for type: {$type}");
        }
        
        return $account->id;
    }

    /**
     * Get cash account based on payment method
     */
    protected function getCashAccountByMethod(string $paymentMethod)
    {
        $accountMapping = [
            'cash' => 'cash',
            'bank_transfer' => 'bank_account',
            'credit_card' => 'credit_card_clearing',
            'cheque' => 'bank_account',
            'mobile_money' => 'mobile_money_account',
            'other' => 'cash',
        ];
        
        $accountType = $accountMapping[$paymentMethod] ?? 'cash';
        
        return $this->getAccountByType($accountType);
    }

    /**
     * Generate unique journal number
     */
    protected function generateJournalNumber()
    {
        $year = date('Y');
        $month = date('m');
        
        $lastJournal = Journal::whereYear('created_at', $year)
                            ->whereMonth('created_at', $month)
                            ->orderBy('id', 'desc')
                            ->first();
        
        $number = $lastJournal ? intval(substr($lastJournal->journal_number, -4)) + 1 : 1;
        
        return 'JE-' . $year . $month . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get current tenant ID (implement based on your multi-tenancy setup)
     */
    protected function getCurrentTenantId()
    {
        // Implement based on your tenant resolution logic
        // For example, if you store tenant_id in session or user model:
        return Auth::user()->tenant_id ?? null;
    }

    /**
     * Get journal by ID with entries
     */
    public function getJournal($journalId)
    {
        return Journal::with(['journalEntries.account'])->findOrFail($journalId);
    }

    /**
     * Get journals with filters
     */
    public function getJournals(array $filters = [], $perPage = 15)
    {
        $query = Journal::with(['journalEntries.account'])
                       ->orderBy('journal_date', 'desc');

        // Apply filters
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('journal_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('journal_date', '<=', $filters['date_to']);
        }

        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('journal_number', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('reference', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (!empty($filters['account_id'])) {
            $query->whereHas('journalEntries', function($q) use ($filters) {
                $q->where('account_id', $filters['account_id']);
            });
        }

        return $query->paginate($perPage);
    }

    /**
     * Get account balance as of a specific date
     */
    public function getAccountBalance($accountId, $asOfDate = null)
    {
        $asOfDate = $asOfDate ?? now();
        
        $account = Account::findOrFail($accountId);
        
        // Get all journal entries for this account up to the specified date
        $entries = JournalEntry::whereHas('journal', function($query) use ($asOfDate) {
                                   $query->where('status', 'posted')
                                         ->where('journal_date', '<=', $asOfDate);
                               })
                               ->where('account_id', $accountId)
                               ->get();
        
        $balance = 0;
        foreach ($entries as $entry) {
            $balance += $this->calculateBalanceChange($account, $entry->debit, $entry->credit);
        }
        
        return $balance;
    }

    /**
     * Get trial balance as of a specific date
     */
    public function getTrialBalance($asOfDate = null)
    {
        $asOfDate = $asOfDate ?? now();
        
        $accounts = Account::where('is_active', true)->get();
        $trialBalance = [];
        
        foreach ($accounts as $account) {
            $balance = $this->getAccountBalance($account->id, $asOfDate);
            
            if ($balance != 0) {
                $trialBalance[] = [
                    'account' => $account,
                    'debit_balance' => $balance > 0 && in_array($account->account_type, ['asset', 'expense']) ? $balance : 0,
                    'credit_balance' => $balance > 0 && in_array($account->account_type, ['liability', 'equity', 'revenue']) ? $balance : 0,
                ];
            }
        }
        
        return collect($trialBalance);
    }

    /**
     * Delete a draft journal
     */
    public function deleteJournal(Journal $journal)
    {
        if ($journal->status !== 'draft') {
            throw new \Exception('Only draft journals can be deleted.');
        }

        return DB::transaction(function () use ($journal) {
            // Delete journal entries first
            $journal->journalEntries()->delete();
            
            // Delete journal
            $journal->delete();
            
            return true;
        });
    }

    /**
     * Update a draft journal
     */
    public function updateJournal(Journal $journal, array $data)
    {
        if ($journal->status !== 'draft') {
            throw new \Exception('Only draft journals can be updated.');
        }

        return DB::transaction(function () use ($journal, $data) {
            // Validate that debits equal credits
            if (isset($data['entries'])) {
                $totalDebits = collect($data['entries'])->sum('debit');
                $totalCredits = collect($data['entries'])->sum('credit');
                
                if (abs($totalDebits - $totalCredits) > 0.01) {
                    throw new \Exception('Total debits must equal total credits.');
                }
            }

            // Update journal header
            $journal->update([
                'description' => $data['description'] ?? $journal->description,
                'journal_date' => $data['date'] ?? $journal->journal_date,
                'reference' => $data['reference'] ?? $journal->reference,
                'total_amount' => isset($data['entries']) ? collect($data['entries'])->sum('debit') : $journal->total_amount,
            ]);

            // Update entries if provided
            if (isset($data['entries'])) {
                // Delete existing entries
                $journal->journalEntries()->delete();
                
                // Create new entries
                foreach ($data['entries'] as $entryData) {
                    $this->createJournalEntry($journal, $entryData);
                }
            }

            return $journal->load('journalEntries.account');
        });
    }
}