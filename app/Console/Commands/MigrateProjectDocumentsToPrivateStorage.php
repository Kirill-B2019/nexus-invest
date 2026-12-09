<?php

namespace App\Console\Commands;

use App\Models\ProjectDocument;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MigrateProjectDocumentsToPrivateStorage extends Command
{
    protected $signature = 'projects:migrate-private-documents {--dry-run : Report affected files without moving them}';

    protected $description = 'Move publicly stored project documents into private local storage';

    public function handle(): int
    {
        $public = Storage::disk('public');
        $private = Storage::disk('local');
        $moved = 0;
        $missing = 0;
        $failed = false;
        $dryRun = (bool) $this->option('dry-run');

        ProjectDocument::query()->orderBy('id')->chunkById(100, function ($documents) use ($public, $private, $dryRun, &$moved, &$missing, &$failed): bool {
            foreach ($documents as $document) {
                if (! $public->exists($document->path)) {
                    if (! $private->exists($document->path)) {
                        $missing++;
                        $this->warn("Document {$document->id} is missing from both storage disks.");
                    }

                    continue;
                }

                if ($dryRun) {
                    $moved++;

                    continue;
                }

                if (! $private->exists($document->path)) {
                    $stream = $public->readStream($document->path);
                    if (! is_resource($stream)) {
                        $this->error("Could not read public document {$document->id}.");

                        $failed = true;
                        return false;
                    }

                    try {
                        $written = $private->writeStream($document->path, $stream);
                    } finally {
                        fclose($stream);
                    }

                    if (! $written) {
                        $this->error("Could not write private document {$document->id}.");

                        $failed = true;
                        return false;
                    }
                }

                if (! $public->delete($document->path)) {
                    $this->error("Private copy exists but public document {$document->id} could not be removed.");

                    $failed = true;
                    return false;
                }

                $moved++;
            }

            return true;
        });

        $this->info(($dryRun ? 'Would move ' : 'Moved ').$moved.' project document(s).');
        if ($missing > 0) {
            $this->warn("Missing documents: {$missing}.");
        }

        return $missing > 0 || $failed ? self::FAILURE : self::SUCCESS;
    }
}
