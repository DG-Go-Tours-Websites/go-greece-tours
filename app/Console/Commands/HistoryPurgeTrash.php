<?php

namespace App\Console\Commands;

use App\Http\Controllers\Admin\TrashController;
use App\Services\History\Versions;
use Illuminate\Console\Command;

/** Removes items that have been in the Trash for more than 60 days. Enquiries are never in the Trash and are never touched. */
class HistoryPurgeTrash extends Command
{
    protected $signature = 'history:purge-trash {--days=60 : Days an item stays in the Trash}';

    protected $description = 'Permanently delete items that have been in the Trash for more than 60 days';

    public function handle(): int
    {
        $cutoff = now()->subDays((int) $this->option('days'));
        $removed = 0;
        $kept = 0;

        foreach (array_keys(Versions::ROOTS) as $class) {
            if (! Versions::usesTrash($class)) {
                continue;
            }
            foreach ($class::onlyTrashed()->where('deleted_at', '<', $cutoff)->get() as $item) {
                try {
                    TrashController::erase($item);
                    $removed++;
                } catch (\Illuminate\Database\QueryException $e) {
                    $kept++; // still used by something (for example a package in the Trash): try again tomorrow
                }
            }
        }

        $this->info("Purged {$removed} item(s) from the Trash".($kept ? ", kept {$kept} that are still in use." : '.'));

        return self::SUCCESS;
    }
}
