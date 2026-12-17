<?php

namespace App\Console\Commands;

use App\Models\PpidInformationRequest;
use App\Models\PpidObjection;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class SecurePpidFiles extends Command
{
    protected $signature = 'ppid:secure-files {--apply : Move existing PPID files to private storage and remove public copies}';

    protected $description = 'Move legacy public PPID uploads to private storage.';

    private bool $apply = false;

    private int $pending = 0;

    private int $moved = 0;

    private int $alreadyPrivate = 0;

    private int $duplicatesRemoved = 0;

    private int $missing = 0;

    public function handle(): int
    {
        $this->apply = (bool) $this->option('apply');
        $this->pending = 0;
        $this->moved = 0;
        $this->alreadyPrivate = 0;
        $this->duplicatesRemoved = 0;
        $this->missing = 0;

        PpidInformationRequest::query()
            ->select(['id', 'identity_file', 'voice_recording'])
            ->lazyById()
            ->each(function (PpidInformationRequest $request): void {
                $this->securePath($request->identity_file);
                $this->securePath($request->voice_recording);
            });

        PpidObjection::query()
            ->select(['id', 'voice_recording'])
            ->lazyById()
            ->each(function (PpidObjection $objection): void {
                $this->securePath($objection->voice_recording);
            });

        $this->info("Files awaiting move: {$this->pending}");
        $this->info("Files moved: {$this->moved}");
        $this->info("Files already private: {$this->alreadyPrivate}");
        $this->info("Public duplicates removed: {$this->duplicatesRemoved}");
        $this->info("Referenced files missing from both disks: {$this->missing}");

        if (!$this->apply) {
            $this->comment('Dry run only. Use --apply after taking a backup to perform the move.');
        }

        return $this->missing === 0 ? self::SUCCESS : self::FAILURE;
    }

    private function securePath(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        if (
            str_starts_with($path, '/') ||
            str_contains($path, '\\') ||
            str_contains($path, '..') ||
            !Str::startsWith($path, [
                'ppid/identity/',
                'ppid/information/',
                'ppid/objection/',
            ])
        ) {
            throw new RuntimeException('Unexpected PPID storage path; verify the database record before continuing.');
        }

        $public = Storage::disk('public');
        $private = Storage::disk('local');
        $publicExists = $public->exists($path);
        $privateExists = $private->exists($path);

        if ($privateExists) {
            $this->alreadyPrivate++;

            if ($publicExists) {
                if ($public->checksum($path) !== $private->checksum($path)) {
                    throw new RuntimeException('Public and private PPID files conflict; neither copy was removed.');
                }

                if ($this->apply && !$public->delete($path)) {
                    throw new RuntimeException('Failed to remove a public duplicate PPID file.');
                }

                if ($this->apply) {
                    $this->duplicatesRemoved++;
                } else {
                    $this->pending++;
                }
            }

            return;
        }

        if (!$publicExists) {
            $this->missing++;

            return;
        }

        $this->pending++;

        if (!$this->apply) {
            return;
        }

        $stream = $public->readStream($path);
        if (!is_resource($stream)) {
            throw new RuntimeException('Failed to read a public PPID file.');
        }

        try {
            if (!$private->writeStream($path, $stream) || !$private->exists($path)) {
                $private->delete($path);
                throw new RuntimeException('Failed to write a private PPID file.');
            }
        } finally {
            fclose($stream);
        }

        if (!$public->delete($path)) {
            throw new RuntimeException('Failed to remove a public PPID file after copying it.');
        }

        $this->moved++;
    }
}
