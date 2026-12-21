<?php
require_once dirname(__DIR__, 2) . '/inc/config.php';
require_auth();

header('Content-Type: application/json; charset=utf-8');

$unreadMessages = count(array_filter(json_read('messages.json', []), fn($m) => empty($m['is_read'])));
$botAlerts = count(array_filter(json_read('bot_tasks.json', []), fn($t) => in_array($t['status'] ?? '', ['slot_bulundu', 'hata'], true)));
$unassignedClients = count(array_filter(json_read('clients.json', []), fn($c) => empty($c['assigned_to'])));

echo json_encode([
    'count' => $unreadMessages + $botAlerts,
    'unread_messages' => $unreadMessages,
    'bot_alerts' => $botAlerts,
    'unassigned_clients' => $unassignedClients,
], JSON_UNESCAPED_UNICODE);
