<?php

namespace App\Console\Commands;

use App\Models\GratificationReport;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class SecureGratificationFiles extends Command
{
    protected $signature = 'upg:secure-files {--apply : Move existing public UPG attachments to private storage}';

    protected $description = 'Move legacy public UPG attachments to private storage.';

    public function handle(): int
    {
        $apply = (bool) $this->option('apply');
        $pending = 0;
        $moved = 0;
        $alreadyPrivate = 0;
        $duplicatesRemoved = 0;
        $missing = 0;

        GratificationReport::query()
            ->select(['id', 'attachment_path'])
            ->whereNotNull('attachment_path')
            ->lazyById()
            ->each(function (GratificationReport $report) use (
                $apply,
                &$pending,
                &$moved,
                &$alreadyPrivate,
                &$duplicatesRemoved,
                &$missing,
            ): void {
                $path = $report->attachment_path;

                if (
                    str_starts_with($path, '/') ||
                    str_contains($path, '\\') ||
                    str_contains($path, '..') ||
                    !Str::startsWith($path, 'gratification-reports/')
                ) {
                    throw new RuntimeException('Unexpected UPG attachment path; verify the database record before continuing.');
                }

                $public = Storage::disk('public');
                $private = Storage::disk('local');
                $publicExists = $public->exists($path);
                $privateExists = $private->exists($path);

                if ($privateExists) {
                    $alreadyPrivate++;

                    if ($publicExists) {
                        if ($public->checksum($path) !== $private->checksum($path)) {
                            throw new RuntimeException('Public and private UPG files conflict; neither copy was removed.');
                        }

                        if ($apply && !$public->delete($path)) {
                            throw new RuntimeException('Failed to remove a public duplicate UPG file.');
                        }

                        if ($apply) {
                            $duplicatesRemoved++;
                        } else {
                            $pending++;
                        }
                    }

                    return;
                }

                if (!$publicExists) {
                    $missing++;

                    return;
                }

                $pending++;
                if (!$apply) {
                    return;
                }

                $stream = $public->readStream($path);
                if (!is_resource($stream)) {
                    throw new RuntimeException('Failed to read a public UPG file.');
                }

                try {
                    if (!$private->writeStream($path, $stream) || !$private->exists($path)) {
                        $private->delete($path);
                        throw new RuntimeException('Failed to write a private UPG file.');
                    }
                } finally {
                    fclose($stream);
                }

                if ($public->checksum($path) !== $private->checksum($path)) {
                    $private->delete($path);
                    throw new RuntimeException('UPG file checksum mismatch after copying; public copy was preserved.');
                }

                if (!$public->delete($path)) {
                    throw new RuntimeException('Failed to remove a public UPG file after copying it.');
                }

                $moved++;
            });

        $this->info("Files awaiting move: {$pending}");
        $this->info("Files moved: {$moved}");
        $this->info("Files already private: {$alreadyPrivate}");
        $this->info("Public duplicates removed: {$duplicatesRemoved}");
        $this->info("Referenced files missing from both disks: {$missing}");

        if (!$apply) {
            $this->comment('Dry run only. Use --apply after taking a backup to perform the move.');
        }

        return $missing === 0 ? self::SUCCESS : self::FAILURE;
    }
}
