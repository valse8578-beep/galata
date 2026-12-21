<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_auth();
$clients = json_read('clients.json', []);
$countryMap = default_country_providers();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf()) {
        flash('toast', 'CSRF doğrulaması başarısız.', 'error');
        redirect('yonetim/musteriler.php');
    }
    if ($_POST['action'] === 'create') {
        require_perm('client_create');
        $first = trim($_POST['first_name'] ?? '');
        $last = trim($_POST['last_name'] ?? '');
        if ($first === '' || $last === '') {
            flash('toast', 'Ad ve soyad zorunludur.', 'error');
        } else {
            $country = trim($_POST['country'] ?? 'İtalya');
            $provider = trim($_POST['provider'] ?? '') ?: provider_for_country($country);
            $newId = next_id($clients);
            $clients[] = [
                'id' => $newId,
                'file_code' => 'VG-' . date('Y') . '-' . (100 + $newId),
                'type' => $_POST['type'] ?? 'Bireysel',
                'group_name' => trim($_POST['group_name'] ?? ''),
                'first_name' => $first,
                'last_name' => $last,
                'phone' => trim($_POST['phone'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'city' => trim($_POST['city'] ?? ''),
                'country' => $country,
                'purpose' => trim($_POST['purpose'] ?? 'Turistik'),
                'provider' => $provider,
                'center' => trim($_POST['center'] ?? ''),
                'stage' => $_POST['stage'] ?? 'randevu_bekliyor',
                'created_by' => current_user()['full_name'],
                'assigned_to' => '', // Yeni kayıt otomatik olarak BOŞTA düşer!
                'priority' => $_POST['priority'] ?? 'Normal',
                'travel_date' => trim($_POST['travel_date'] ?? ''),
                'appointment_date' => trim($_POST['appointment_date'] ?? ''),
                'notes' => trim($_POST['notes'] ?? ''),
                'docs' => ['Pasaport' => false, 'Biyometrik Fotoğraf' => false, 'Banka Dökümü' => false, 'Uçak/Otel Rezervasyonu' => false, 'Seyahat Sağlık Sigortası' => false],
                'uploads' => [],
                'created_at' => date('Y-m-d H:i'),
                'updated_at' => date('Y-m-d H:i'),
            ];
            json_write('clients.json', $clients);
            flash('toast', 'Müşteri eklendi ve kuyruğa "Boşta" olarak düştü!', 'success');
        }
        redirect('yonetim/musteriler.php');
    }

    if ($_POST['action'] === 'delete') {
        require_perm('client_delete');
        $did = (int)($_POST['client_id'] ?? 0);
        $clients = array_values(array_filter($clients, fn($c) => (int)$c['id'] !== $did));
        json_write('clients.json', $clients);
        flash('toast', 'Müşteri kaydı silindi.', 'success');
        redirect('yonetim/musteriler.php');
    }
}

$q = trim($_GET['q'] ?? '');
$stageFilter = $_GET['stage'] ?? '';
$list = array_filter($clients, function ($cl) use ($q, $stageFilter) {
    if ($stageFilter !== '' && ($cl['stage'] ?? '') !== $stageFilter) return false;
    if ($q !== '') {
        $hay = mb_strtolower($cl['file_code'] . ' ' . $cl['first_name'] . ' ' . $cl['last_name'] . ' ' . $cl['country'] . ' ' . $cl['group_name'], 'UTF-8');
        return str_contains($hay, mb_strtolower($q, 'UTF-8'));
    }
    return true;
});

$pageTitle = 'Tüm müşteriler';
$activeNav = 'musteriler';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head">
    <div><h1>Tüm müşteriler</h1><p>Toplam <?= count($clients) ?> kayıtlı müşteri ve aile/grup dosyası.</p></div>
    <?php if (has_perm('client_create')): ?>
    <button type="button" class="btn btn-primary" data-open-modal="newClientModal"><i class="fa-solid fa-plus"></i> Yeni müşteri kaydı</button>
    <?php endif; ?>
</div>

<div class="panel">
    <form method="get" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px;">
        <input type="text" name="q" class="form-control" style="max-width:300px;" placeholder="Ad, soyad, kod veya ülke ara..." value="<?= e($q) ?>">
        <select name="stage" class="form-control" style="max-width:220px;">
            <option value="">Tüm aşamalar</option>
            <?php foreach (stage_labels() as $k => $meta): ?>
                <option value="<?= e($k) ?>" <?= $stageFilter === $k ? 'selected' : '' ?>><?= e($meta['label']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-dark"><i class="fa-solid fa-filter"></i> Filtrele</button>
        <?php if ($q !== '' || $stageFilter !== ''): ?><a href="<?= e(base_url('yonetim/musteriler.php')) ?>" class="btn btn-outline">Temizle</a><?php endif; ?>
    </form>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Kod</th><th>Müşteri / Tip</th><th>Ülke & Kurum</th><th>Atanan</th><th>Aşama</th><th>İşlem</th></tr></thead>
            <tbody>
                <?php foreach (array_reverse($list) as $cl): ?>
                <tr>
                    <td><strong><?= e($cl['file_code']) ?></strong></td>
                    <td><strong><?= e($cl['first_name'] . ' ' . $cl['last_name']) ?></strong><br><small style="color:var(--muted);"><?= e($cl['type']) ?><?= !empty($cl['group_name']) ? ' · ' . e($cl['group_name']) : '' ?></small></td>
                    <td><?= e($cl['country']) ?><br><small style="color:var(--muted);"><?= e($cl['provider']) ?></small></td>
                    <td><?= empty($cl['assigned_to']) ? '<span class="badge badge-slate">Boşta</span>' : e($cl['assigned_to']) ?></td>
                    <td><?= stage_badge($cl['stage']) ?></td>
                    <td style="white-space:nowrap;">
                        <a href="<?= e(base_url('yonetim/musteri-detay.php?id=' . (int)$cl['id'])) ?>" class="btn btn-outline btn-sm"><i class="fa-solid fa-pen"></i> Detay</a>
                        <?php if (has_perm('client_delete')): ?>
                        <form method="post" style="display:inline;" onsubmit="return confirm('Bu kaydı silmek istediğinize emin misiniz?');">
                            <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="client_id" value="<?= (int)$cl['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (has_perm('client_create')): ?>
<div class="modal-backdrop <?= isset($_GET['new']) ? 'open' : '' ?>" id="newClientModal">
    <div class="modal">
        <div class="panel-head">
            <h3><i class="fa-solid fa-user-plus" style="color:var(--primary);"></i> Yeni müşteri kaydı</h3>
            <button type="button" class="icon-btn" data-close-modal><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
                <div class="form-group"><label>Ad *</label><input type="text" name="first_name" class="form-control" required></div>
                <div class="form-group"><label>Soyad *</label><input type="text" name="last_name" class="form-control" required></div>
                <div class="form-group"><label>Dosya Tipi</label><select name="type" class="form-control"><option>Bireysel</option><option>Aile / Grup</option></select></div>
                <div class="form-group"><label>Grup Adı (Opsiyonel)</label><input type="text" name="group_name" class="form-control"></div>
                <div class="form-group"><label>Telefon</label><input type="text" name="phone" class="form-control"></div>
                <div class="form-group"><label>E-posta</label><input type="email" name="email" class="form-control"></div>
                <div class="form-group">
                    <label>Başvuru Ülkesi</label>
                    <select name="country" id="clientCountrySelect" class="form-control">
                        <?php foreach (array_keys($countryMap) as $ct): ?>
                            <option value="<?= e($ct) ?>"><?= e($ct) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Aracı Kurum <small id="autoProviderHint" style="color:var(--primary); font-weight:600;"></small></label>
                    <select name="provider" id="clientProviderSelect" class="form-control">
                        <option>iDATA</option>
                        <option>VFS Global</option>
                        <option>Kosmos Vize</option>
                        <option>BLS International</option>
                        <option>TLScontact</option>
                        <option>AS Visa</option>
                        <option>Büyükelçilik / Konsolosluk</option>
                    </select>
                </div>
                <div class="form-group"><label>Başvuru Merkezi / Şehir</label><input type="text" name="center" class="form-control" placeholder="İstanbul (Altunizade)"></div>
                <div class="form-group">
                    <label>Dosya Aşaması</label>
                    <select name="stage" class="form-control">
                        <?php foreach (stage_labels() as $k => $meta): ?><option value="<?= e($k) ?>"><?= e($meta['label']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>Seyahat Tarihi</label><input type="date" name="travel_date" class="form-control"></div>
                <div class="form-group"><label>Öncelik</label><select name="priority" class="form-control"><option>Normal</option><option>Yüksek</option><option>Acil</option></select></div>
            </div>
            <div class="form-group"><label>Notlar</label><textarea name="notes" rows="3" class="form-control"></textarea></div>
            <p style="font-size:12px; color:var(--muted); margin-bottom:12px;"><i class="fa-solid fa-circle-info"></i> Not: Yeni kayıt oluşturulduğunda kimseye atanmaz; <strong>Randevu Masası</strong>'nda "Boşta" olarak görünür.</p>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-outline" data-close-modal>Vazgeç</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Dosyayı kaydet</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<?php include __DIR__ . '/_layout_bottom.php'; ?>
