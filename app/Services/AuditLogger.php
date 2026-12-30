<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    public static function log(
        string $action,
        string $entityType,
        ?int $entityId,
        string $summary,
        array $metadata = []
    ): AuditLog {
        return AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'summary' => $summary,
            'metadata' => empty($metadata) ? null : $metadata,
            'ip_address' => request()?->ip(),
            'created_at' => now(),
        ]);
    }
}
