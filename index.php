<?php
require_once __DIR__ . '/inc/config.php';
$settings = get_settings();
$content = get_content();
$centers = json_read('centers.json', []);
$openCount = count(array_filter($centers, fn($c) => ($c['status'] ?? '') === 'open'));
$pageTitle = $settings['site_title'] ?? 'VizeGalata';
$activePage = 'home';
include __DIR__ . '/inc/header.php';

$heroTitle = $settings['hero_title'] ?? 'Vize Sürecinizi Profesyonel Ekiple Yönetin';
$heroHighlight = $settings['hero_highlight'] ?? 'Profesyonel';
$heroTitleHtml = str_replace(e($heroHighlight), '<span>' . e($heroHighlight) . '</span>', e($heroTitle));
?>
<section class="hero">
    <div class="hero-orb o1"></div>
    <div class="hero-orb o2"></div>
    <div class="container hero-grid">
        <div>
            <h1><?= $heroTitleHtml ?></h1>
            <p><?= e($settings['hero_subtitle'] ?? '') ?></p>
            <div class="hero-actions">
                <a href="<?= e(base_url('iletisim.php')) ?>" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Ücretsiz Ön Değerlendirme</a>
                <a href="<?= e(base_url('hizmetler.php')) ?>" class="btn btn-glass"><i class="fa-solid fa-compass"></i> Tüm Hizmetler</a>
            </div>
            <div class="hero-mini-stats">
                <div class="hero-stat"><strong><?= e($settings['stat_acceptance'] ?? '%96.4') ?></strong><span>Dosya Kabul Oranı</span></div>
                <div class="hero-stat"><strong><?= e($settings['stat_countries'] ?? '32+') ?></strong><span>Ülke Desteği</span></div>
                <div class="hero-stat"><strong><?= e($settings['stat_check_time'] ?? '24 Saat') ?></strong><span>Hızlı Evrak Kontrolü</span></div>
                <div class="hero-stat"><strong><?= e($settings['stat_support'] ?? '7/24') ?></strong><span>Randevu Takibi</span></div>
            </div>
        </div>

        <!-- Ekteki Görselin Animasyonlu Telefon Bildirim Önizlemesi -->
        <div class="vg-phone-stage" aria-label="Canlı randevu bildirim önizlemesi">
            <div class="vg-orbit vg-orbit-1"></div>
            <div class="vg-orbit vg-orbit-2"></div>
            <div class="vg-phone-glow"></div>

            <div class="vg-iphone">
                <div class="vg-screen">
                    <div class="vg-statusbar">
                        <span id="vgMiniTime">09:41</span>
                        <div class="vg-island"></div>
                        <div class="vg-status-icons" aria-hidden="true">
                            <span class="vg-dot"></span>
                            <span class="vg-pill"></span>
                            <span class="vg-batt"></span>
                        </div>
                    </div>

                    <div class="vg-clock-block">
                        <div class="vg-clock" id="vgClock">09:41</div>
                        <div class="vg-date" id="vgDate">Cumartesi, 10 Ekim</div>
                    </div>

                    <div class="vg-notifs" id="vgNotifs">
                        <div class="vg-notif" style="--d:0s;">
                            <div class="vg-notif-icon" aria-hidden="true"><img src="<?= e(base_url('assets/img/logo.png')) ?>" alt="VizeGalata" style="width:100%;height:100%;object-fit:contain;border-radius:6px;"></div>
                            <div class="vg-notif-body">
                                <div class="vg-notif-top">
                                    <strong>Evrak Kontrolü · Dosyanız</strong>
                                    <span>şimdi</span>
                                </div>
                                <p>Belgeleriniz incelendi, eksiksiz hazır</p>
                            </div>
                        </div>

                        <div class="vg-notif" style="--d:0.18s;">
                            <div class="vg-notif-icon" aria-hidden="true"><img src="<?= e(base_url('assets/img/logo.png')) ?>" alt="VizeGalata" style="width:100%;height:100%;object-fit:contain;border-radius:6px;"></div>
                            <div class="vg-notif-body">
                                <div class="vg-notif-top">
                                    <strong>Danışman Desteği · İtalya</strong>
                                    <span>2 dk</span>
                                </div>
                                <p>Ön değerlendirme raporunuz paylaşıldı</p>
                            </div>
                        </div>

                        <div class="vg-notif" style="--d:0.36s;">
                            <div class="vg-notif-icon" aria-hidden="true"><img src="<?= e(base_url('assets/img/logo.png')) ?>" alt="VizeGalata" style="width:100%;height:100%;object-fit:contain;border-radius:6px;"></div>
                            <div class="vg-notif-body">
                                <div class="vg-notif-top">
                                    <strong>Başvuru Süreci · Fransa</strong>
                                    <span>5 dk</span>
                                </div>
                                <p>Vize dilekçeniz onayınıza sunuldu</p>
                            </div>
                        </div>

                        <div class="vg-notif" style="--d:0.54s;">
                            <div class="vg-notif-icon" aria-hidden="true"><img src="<?= e(base_url('assets/img/logo.png')) ?>" alt="VizeGalata" style="width:100%;height:100%;object-fit:contain;border-radius:6px;"></div>
                            <div class="vg-notif-body">
                                <div class="vg-notif-top">
                                    <strong>Süreç Güncellemesi · Hollanda</strong>
                                    <span>8 dk</span>
                                </div>
                                <p>Dosya teslim aşamasına geçildi</p>
                            </div>
                        </div>
                    </div>

                    <div class="vg-homebar"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$marqueeItems = $content['marquee_items'] ?? [
    'İtalya & Almanya (iDATA)',
    'Fransa & Hollanda (VFS Global)',
    'Yunanistan (Kosmos Vize)',
    'İspanya (BLS International)',
    'İngiltere (TLScontact)',
    'ABD & Kanada Danışmanlığı',
];
if (!is_array($marqueeItems) || empty($marqueeItems)) {
    $marqueeItems = ['İtalya & Almanya (iDATA)', 'Fransa & Hollanda (VFS Global)'];
}
?>
<div class="marquee-wrap">
    <div class="marquee-track">
        <?php for ($r = 0; $r < 2; $r++): ?>
            <?php foreach ($marqueeItems as $mItem): ?>
                <span class="marquee-item"><i class="fa-solid fa-check-circle"></i> <?= e($mItem) ?></span>
            <?php endforeach; ?>
        <?php endfor; ?>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Hizmetlerimiz</span>
            <h2>Tüm Vize Kategorilerinde Tam Destek</h2>
            <p>Başvuru amacınıza uygun güncel evrak listesi ve uzman kontrolü ile red riskini en aza indirin.</p>
        </div>
        <div class="grid-3">
            <?php foreach (array_slice($content['services'] ?? [], 0, 6) as $s): ?>
            <div class="card reveal">
                <div class="icon-box"><i class="fa-solid <?= e($s['icon'] ?? 'fa-globe') ?>"></i></div>
                <h3><?= e($s['title']) ?></h3>
                <p><?= e($s['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>



<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Nasıl Çalışır?</span>
            <h2>4 Adımda Vize Başvurunuz</h2>
        </div>
        <div class="grid-4">
            <div class="card reveal"><div class="step-num">1</div><h3>Ücretsiz Ön Analiz</h3><p>Seyahat planınız ve mesleki durumunuza göre en uygun vize türü belirlenir.</p></div>
            <div class="card reveal"><div class="step-num">2</div><h3>Evrak & Form Hazırlığı</h3><p>Başvuru formu, dilekçeler ve rezervasyonlar eksiksiz hazırlanır.</p></div>
            <div class="card reveal"><div class="step-num">3</div><h3>Randevu Yakalama</h3><p>İlgili aracı kurum sisteminden en erken uygun tarih rezerve edilir.</p></div>
            <div class="card reveal"><div class="step-num">4</div><h3>Biyometri & Sonuç</h3><p>Randevu günü takibi yapılır ve pasaport teslimine kadar süreç yönetilir.</p></div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
