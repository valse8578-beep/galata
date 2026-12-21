<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_perm('messages_manage');
$messages = json_read('messages.json', []);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $mid = (int)($_POST['message_id'] ?? 0);
    if (($_POST['action'] ?? '') === 'mark_read') {
        foreach ($messages as $k => $m) { if ((int)$m['id'] === $mid) $messages[$k]['is_read'] = true; }
        json_write('messages.json', $messages);
        flash('toast', 'Mesaj okundu işaretlendi.', 'success');
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $messages = array_values(array_filter($messages, fn($m) => (int)$m['id'] !== $mid));
        json_write('messages.json', $messages);
        flash('toast', 'Mesaj silindi.', 'success');
    }
    redirect('yonetim/mesajlar.php');
}
$pageTitle = 'Gelen mesajlar';
$activeNav = 'mesajlar';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head"><div><h1>Gelen iletişim mesajları</h1><p>Web sitesi iletişim formundan gelen talepler.</p></div></div>
<?php if (empty($messages)): ?>
    <div class="panel" style="text-align:center; padding:42px; color:var(--muted);">Henüz mesaj bulunmuyor.</div>
<?php else: foreach (array_reverse($messages) as $m): ?>
    <div class="panel" style="<?= empty($m['is_read']) ? 'border-left:4px solid #2563eb;' : '' ?>">
        <div class="panel-head">
            <div><h3><?= e($m['subject']) ?> <?= empty($m['is_read']) ? '<span class="badge badge-blue">Yeni</span>' : '' ?></h3>
            <small style="color:var(--muted);"><?= e($m['name']) ?> · <?= e($m['email']) ?> · <?= e($m['phone']) ?> · <?= e($m['created_at']) ?></small></div>
            <div style="display:flex; gap:8px;">
                <?php if (empty($m['is_read'])): ?>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="mark_read"><input type="hidden" name="message_id" value="<?= (int)$m['id'] ?>"><button type="submit" class="btn btn-outline btn-sm"><i class="fa-solid fa-check"></i> Okundu</button></form>
                <?php endif; ?>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="message_id" value="<?= (int)$m['id'] ?>"><button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button></form>
            </div>
        </div>
        <p><?= nl2br(e($m['message'])) ?></p>
    </div>
<?php endforeach; endif; ?>
<?php include __DIR__ . '/_layout_bottom.php'; ?>
