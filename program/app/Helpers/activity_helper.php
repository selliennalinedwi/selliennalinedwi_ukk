<?php

use App\Models\ActivityLogModel;
use Config\Services;

if (!function_exists('log_activity')) {
    function log_activity(string $action, string $entity, ?int $entityId = null, array $metadata = []): void
    {
        $session = Services::session();
        $user = $session->get('user');
        $model = new ActivityLogModel();
        $model->insert([
            'user_id'    => $user['id'] ?? null,
            'action'     => $action,
            'entity'     => $entity,
            'entity_id'  => $entityId,
            'metadata'   => json_encode($metadata),
            'ip'         => Services::request()->getIPAddress(),
            'user_agent' => Services::request()->getUserAgent()->getAgentString(),
        ]);
    }
}
