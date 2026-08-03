<?php

namespace App\Services\Security;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * KYC documents (Ghana Cards, passports, licences) are the highest-severity data
 * on the platform — a leak harms users for life and breaches Act 843. Rules:
 *   - ALWAYS the 'private' disk (never public, never web-root reachable)
 *   - random unguessable filename (no sequential IDs, no original names)
 *   - retrieval ONLY via short-lived signed URLs (default 2 minutes)
 *   - encryption-at-rest is enforced at the filesystem/bucket layer (see .env)
 */
class DocumentVault
{
    public function store(UploadedFile $file, string $kind): string
    {
        return $file->storeAs(
            'kyc/'.$kind,
            Str::uuid().'.'.$file->getClientOriginalExtension(),
            'private'
        );
    }

    public function temporaryUrl(string $path, int $seconds = 120): string
    {
        return Storage::disk('private')->temporaryUrl($path, now()->addSeconds($seconds));
    }
}
