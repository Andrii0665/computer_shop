<?php

class AdminLog
{
    public static function write(string $action, string $entity, ?int $entityId = null, ?string $details = null): void
    {
        Database::run(
            'INSERT INTO admin_log (admin_id, action, entity, entity_id, details, ip)
             VALUES (:admin_id, :action, :entity, :entity_id, :details, :ip)',
            [
                'admin_id'  => Auth::user()['id'] ?? null,
                'action'    => $action,
                'entity'    => $entity,
                'entity_id' => $entityId,
                'details'   => $details !== null ? mb_substr($details, 0, 255) : null,
                'ip'        => $_SERVER['REMOTE_ADDR'] ?? null,
            ]
        );
    }
}