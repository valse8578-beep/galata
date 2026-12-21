<?php
declare(strict_types=1);

function e(string|int|float|null $val): string {
    return htmlspecialchars((string)$val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(string $path = ''): string {
    $path = ltrim($path, '/');
    return BASE_URL . ($path !== '' ? '/' . $path : '');
}

function redirect(string $path): never {
    header('Location: ' . (str_starts_with($path, 'http') ? $path : base_url($path)));
    exit;
}

function flash(string $key, ?string $message = null, string $type = 'success'): ?array {
    if ($message !== null) {
        $_SESSION['flash'][$key] = ['message' => $message, 'type' => $type];
        return null;
    }
    if (isset($_SESSION['flash'][$key])) {
        $data = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $data;
    }
    return null;
}

function stage_labels(): array {
    return [
        'randevu_bekliyor' => ['label' => 'Randevu bekliyor', 'color' => 'amber', 'icon' => 'fa-clock'],
        'bekleme_listesinde' => ['label' => 'Bekleme listesinde', 'color' => 'blue', 'icon' => 'fa-envelope-open-text'],
        'evrak_listesi_bekliyor' => ['label' => 'Evrak listesi bekliyor', 'color' => 'slate', 'icon' => 'fa-list-check'],
        'evrak_bekleniyor' => ['label' => 'Evrak bekleniyor', 'color' => 'indigo', 'icon' => 'fa-file-arrow-up'],
        'dosya_hazirlaniyor' => ['label' => 'Dosya hazırlanıyor', 'color' => 'emerald', 'icon' => 'fa-folder-open'],
        'vize_sonucu_bekliyor' => ['label' => 'Vize sonucu bekliyor', 'color' => 'purple', 'icon' => 'fa-hourglass-half'],
        'sorunlu_randevu' => ['label' => 'Sorunlu randevu', 'color' => 'red', 'icon' => 'fa-triangle-exclamation'],
        'tamamlandi' => ['label' => 'Tamamlandı', 'color' => 'green', 'icon' => 'fa-circle-check'],
    ];
}

function stage_badge(string $stage): string {
    $map = stage_labels();
    $meta = $map[$stage] ?? ['label' => $stage, 'color' => 'slate', 'icon' => 'fa-circle'];
    return '<span class="badge badge-' . e($meta['color']) . '"><i class="fa-solid ' . e($meta['icon']) . '"></i> ' . e($meta['label']) . '</span>';
}

function center_status_meta(string $status): array {
    return match ($status) {
        'open' => ['label' => 'Açık', 'class' => 'status-open'],
        'limited' => ['label' => 'Sınırlı', 'class' => 'status-limited'],
        default => ['label' => 'Kapalı', 'class' => 'status-closed'],
    };
}

function get_settings(): array {
    return json_read('settings.json', []);
}

function get_content(): array {
    return json_read('content.json', ['services' => [], 'faqs' => [], 'pages' => []]);
}

function provider_for_country(string $country): string {
    $map = default_country_providers();
    return $map[$country] ?? 'VFS Global';
}

function vg_money(float|int $val): string {
    return number_format((float)$val, 2, ',', '.') . ' ₺';
}

function vg_log_action(string $action, string $table, ?int $targetId = null, array $details = []): void {
    $u = function_exists('current_user') ? current_user() : null;
    $entry = [
        'id' => time() . random_int(10, 99),
        'user_id' => $u['id'] ?? null,
        'username' => $u['username'] ?? ($u['full_name'] ?? 'sistem'),
        'action' => $action,
        'target_table' => $table,
        'target_id' => $targetId,
        'details' => $details ? json_encode($details, JSON_UNESCAPED_UNICODE) : '',
        'created_at' => date('Y-m-d H:i:s'),
    ];
    $logs = json_read('audit_logs.json', []);
    array_unshift($logs, $entry);
    if (count($logs) > 500) {
        $logs = array_slice($logs, 0, 500);
    }
    json_write('audit_logs.json', $logs);

    $pdo = function_exists('vg_db') ? vg_db() : null;
    if ($pdo) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO audit_logs (user_id, username, action, target_table, target_id, details, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $entry['user_id'],
                $entry['username'],
                $entry['action'],
                $entry['target_table'],
                $entry['target_id'],
                $entry['details'] !== '' ? $entry['details'] : null,
                $entry['created_at'],
            ]);
        } catch (Throwable $e) {}
    }
}

function vg_finance_summary(): array {
    $clients = json_read('clients.json', []);
    $payments = json_read('payments.json', []);
    $totalFee = 0.0;
    foreach ($clients as $c) {
        $totalFee += (float)($c['total_fee'] ?? 0);
    }
    $totalPaid = 0.0;
    foreach ($payments as $p) {
        $totalPaid += (float)($p['amount'] ?? 0);
    }
    return [
        'total_fee' => $totalFee,
        'total_paid' => $totalPaid,
        'remaining' => max(0.0, $totalFee - $totalPaid),
        'payment_count' => count($payments),
    ];
}
