<?php

namespace App\Observers;

use App\Models\JournalEntry;
use Illuminate\Support\Facades\Log;

class JournalEntryObserver
{
    /**
     * Handle the JournalEntry "updating" event.
     * Rule 4: Posted entries cannot be modified — only reversed.
     */
    public function updating(JournalEntry $journalEntry): void
    {
        if ($journalEntry->isDirty('status') && $journalEntry->getOriginal('status') === 'draft') {
            // Allow transition from draft to posted
            return;
        }

        if (in_array($journalEntry->getOriginal('status'), ['posted', 'locked', 'reversed'])) {
            Log::warning("Immutability Violation: Attempt to update {$journalEntry->status} journal entry #{$journalEntry->entry_number}");
            throw new \DomainException("Financial Integrity Rule 4: Posted or Locked journal entries cannot be modified. You must create a reversing entry for corrections.");
        }
    }

    /**
     * Handle the JournalEntry "deleting" event.
     * Financial records must never be deleted once posted.
     */
    public function deleting(JournalEntry $journalEntry): void
    {
        if (in_array($journalEntry->status, ['posted', 'locked', 'reversed'])) {
            Log::warning("Immutability Violation: Attempt to delete {$journalEntry->status} journal entry #{$journalEntry->entry_number}");
            throw new \DomainException("Financial Integrity Violation: Posted financial records cannot be deleted. They must be preserved for audit trails.");
        }
    }
}
