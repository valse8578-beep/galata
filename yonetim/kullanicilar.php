<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_perm('users_manage');

$users = json_read('users.json', []);
$me = current_user();
$allPerms = all_permission_keys();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_user') {
        $username = trim($_POST['username'] ?? '');
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = ($_POST['role'] ?? 'personel') === 'admin' ? 'admin' : 'personel';
        $password = (string)($_POST['password'] ?? '');
        $perms = $role === 'admin' ? array_keys($allPerms) : array_values(array_intersect(array_keys($allPerms), $_POST['permissions'] ?? []));

        if ($username === '' || $fullName === '' || strlen($password) < 6) {
            flash('toast', 'Tüm alanları doldurun ve en az 6 karakterli şifre girin.', 'error');
        } else {
            $exists = false;
            foreach ($users as $u) { if (strcasecmp($u['username'], $username) === 0) $exists = true; }
            if ($exists) { flash('toast', 'Bu kullanıcı adı zaten kayıtlı.', 'error'); }
            else {
                $users[] = [
                    'id' => next_id($users), 'username' => $username, 'full_name' => $fullName, 'email' => $email,
                    'role' => $role, 'active' => true, 'permissions' => $perms,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'created_at' => date('Y-m-d H:i:s'), 'last_login' => null,
                ];
                json_write('users.json', $users);
                flash('toast', 'Yeni kullanıcı ve özel yetkileri oluşturuldu!', 'success');
            }
        }
    } elseif ($action === 'update_perms') {
        $uid = (int)($_POST['user_id'] ?? 0);
        $perms = array_values(array_intersect(array_keys($allPerms), $_POST['permissions'] ?? []));
        foreach ($users as $k => $u) {
            if ((int)$u['id'] === $uid) {
                $users[$k]['permissions'] = ($u['role'] === 'admin') ? array_keys($allPerms) : $perms;
            }
        }
        json_write('users.json', $users);
        flash('toast', 'Kullanıcı yetkileri güncellendi.', 'success');
    } elseif ($action === 'toggle_active') {
        $uid = (int)($_POST['user_id'] ?? 0);
        if ($uid !== (int)$me['id']) {
            foreach ($users as $k => $u) { if ((int)$u['id'] === $uid) $users[$k]['active'] = empty($u['active']); }
            json_write('users.json', $users);
            flash('toast', 'Kullanıcı durumu güncellendi.', 'success');
        }
    } elseif ($action === 'reset_password') {
        $uid = (int)($_POST['user_id'] ?? 0);
        $newPw = (string)($_POST['new_password'] ?? '');
        if (strlen($newPw) >= 6) {
            foreach ($users as $k => $u) { if ((int)$u['id'] === $uid) $users[$k]['password_hash'] = password_hash($newPw, PASSWORD_DEFAULT); }
            json_write('users.json', $users);
            flash('toast', 'Şifre sıfırlandı.', 'success');
        }
    } elseif ($action === 'delete_user') {
        $uid = (int)($_POST['user_id'] ?? 0);
        if ($uid !== (int)$me['id']) {
            $users = array_values(array_filter($users, fn($u) => (int)$u['id'] !== $uid));
            json_write('users.json', $users);
            flash('toast', 'Kullanıcı silindi.', 'success');
        }
    }
    redirect('yonetim/kullanicilar.php');
}

$pageTitle = 'Kullanıcılar & Yetki';
$activeNav = 'kullanicilar';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head">
    <div><h1>Kullanıcı & özel yetki yönetimi</h1><p>Her personel için müşteri ekleme, düzenleme, silme, dosya yükleme ve CMS yetkilerini ayrı ayrı belirleyin.</p></div>
    <button type="button" class="btn btn-primary" data-open-modal="addUserModal"><i class="fa-solid fa-user-plus"></i> Yeni kullanıcı ekle</button>
</div>

<?php foreach ($users as $u): ?>
<div class="panel">
    <div class="panel-head">
        <div>
            <h3><?= e($u['full_name']) ?> <span class="badge <?= $u['role'] === 'admin' ? 'badge-purple' : 'badge-blue' ?>"><?= e(strtoupper($u['role'])) ?></span>
            <span class="status-pill <?= !empty($u['active']) ? 'status-open' : 'status-closed' ?>"><?= !empty($u['active']) ? 'Aktif' : 'Pasif' ?></span></h3>
            <small style="color:var(--muted);">@<?= e($u['username']) ?> · <?= e($u['email']) ?> · Son giriş: <?= e($u['last_login'] ?: '-') ?></small>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <form method="post" style="display:inline-flex; gap:6px;">
                <?= csrf_field() ?><input type="hidden" name="action" value="reset_password"><input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                <input type="password" name="new_password" class="form-control" style="width:120px; padding:5px 8px;" placeholder="Yeni şifre" required minlength="6">
                <button type="submit" class="btn btn-outline btn-sm"><i class="fa-solid fa-key"></i></button>
            </form>
            <?php if ((int)$u['id'] !== (int)$me['id']): ?>
            <form method="post" style="display:inline;"><?= csrf_field() ?><input type="hidden" name="action" value="toggle_active"><input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>"><button type="submit" class="btn btn-outline btn-sm"><i class="fa-solid fa-power-off"></i></button></form>
            <form method="post" style="display:inline;" onsubmit="return confirm('Silinsin mi?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete_user"><input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>"><button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button></form>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($u['role'] === 'admin'): ?>
        <small style="color:var(--muted);"><i class="fa-solid fa-shield-check"></i> Admin rolü tüm yetkilere otomatik olarak sahiptir.</small>
    <?php else: ?>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_perms">
            <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
            <div class="perm-grid">
                <?php foreach ($allPerms as $pk => $label): ?>
                <label class="perm-item">
                    <input type="checkbox" name="permissions[]" value="<?= e($pk) ?>" <?= in_array($pk, $u['permissions'] ?? [], true) ? 'checked' : '' ?>>
                    <span><?= e($label) ?></span>
                </label>
                <?php endforeach; ?>
            </div>
            <button type="submit" class="btn btn-dark btn-sm" style="margin-top:12px;"><i class="fa-solid fa-floppy-disk"></i> Yetkileri Kaydet</button>
        </form>
    <?php endif; ?>
</div>
<?php endforeach; ?>

<div class="modal-backdrop" id="addUserModal">
    <div class="modal">
        <div class="panel-head"><h3>Yeni kullanıcı ekle</h3><button type="button" class="icon-btn" data-close-modal><i class="fa-solid fa-xmark"></i></button></div>
        <form method="post">
            <?= csrf_field() ?><input type="hidden" name="action" value="add_user">
            <div class="form-grid">
                <div class="form-group"><label>Ad Soyad *</label><input type="text" name="full_name" class="form-control" required></div>
                <div class="form-group"><label>Kullanıcı Adı *</label><input type="text" name="username" class="form-control" required></div>
                <div class="form-group"><label>E-posta</label><input type="email" name="email" class="form-control"></div>
                <div class="form-group"><label>Rol</label><select name="role" class="form-control"><option value="personel">Personel (Özel Yetkili)</option><option value="admin">Admin (Tam Yetki)</option></select></div>
            </div>
            <div class="form-group"><label>Şifre * (en az 6 karakter)</label><input type="password" name="password" class="form-control" required minlength="6"></div>
            <div class="form-group">
                <label>Personel Özel Yetkileri</label>
                <div class="perm-grid">
                    <?php foreach ($allPerms as $pk => $label): ?>
                    <label class="perm-item">
                        <input type="checkbox" name="permissions[]" value="<?= e($pk) ?>" <?= in_array($pk, ['client_create','client_edit','doc_upload','queue_claim'], true) ? 'checked' : '' ?>>
                        <span><?= e($label) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-outline" data-close-modal>Vazgeç</button>
                <button type="submit" class="btn btn-primary">Kullanıcıyı Oluştur</button>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/_layout_bottom.php'; ?>
