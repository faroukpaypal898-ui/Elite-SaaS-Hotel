<?php

declare(strict_types=1);

namespace App\Events\Financial;

use App\Events\TenantAwareEvent;
use App\Models\JournalEntry;
use Illuminate\Broadcasting\InteractsWithSockets;

/**
 * Fired when a journal entry is posted (draft → posted).
 *
 * Listeners:
 *   - UpdateAccountBalances (recalculate affected account balances)
 *   - AuditLogEntry (log to audit trail)
 */
class JournalEntryPosted extends TenantAwareEvent
{
    use InteractsWithSockets;

    public function __construct(
        public readonly JournalEntry $journalEntry,
    ) {
        parent::__construct();
    }
}
