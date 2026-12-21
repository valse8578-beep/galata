<?php
require_once dirname(__DIR__, 2) . '/inc/config.php';
require_admin();

$backup = [
    'created_at' => date('c'),
    'app' => APP_NAME . ' ' . APP_VERSION,
    'clients' => json_read('clients.json', []),
    'centers' => json_read('centers.json', []),
    'messages' => json_read('messages.json', []),
    'payments' => json_read('payments.json', []),
    'bot_tasks' => json_read('bot_tasks.json', []),
    'audit_logs' => json_read('audit_logs.json', []),
    'settings' => json_read('settings.json', []),
];

vg_log_action('yedek_aldi', 'system', null, ['format' => 'json']);
header('Content-Type: application/json; charset=utf-8');
header('Content-Disposition: attachment; filename="vizegalata_yedek_' . date('Y-m-d_His') . '.json"');
echo json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
