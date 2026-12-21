<?php $settings = get_settings(); ?>
</main>
<?php if (!empty($settings['whatsapp'])): ?>
<a href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', $settings['whatsapp'])) ?>" target="_blank" class="wa-float" title="WhatsApp Destek">
    <i class="fa-brands fa-whatsapp"></i>
</a>
<?php endif; ?>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <div class="brand footer-brand">
                <img src="<?= e(base_url('assets/img/logo.png')) ?>" alt="VizeGalata" class="brand-logo">
                <div class="brand-text">
                    <strong>Vize<span>Galata</span></strong>
                    <small>VİZE DANIŞMANLIK MERKEZİ</small>
                </div>
            </div>
            <p class="footer-desc">Schengen, İngiltere, ABD ve Kanada vize başvurularınızda uçtan uca evrak hazırlama, randevu takibi ve profesyonel operasyon desteği.</p>
        </div>

        <div>
            <h4>Hızlı Bağlantılar</h4>
            <ul>
                <li><a href="<?= e(base_url()) ?>">Ana Sayfa</a></li>
                <li><a href="<?= e(base_url('hizmetler.php')) ?>">Hizmetlerimiz</a></li>
                <li><a href="<?= e(base_url('sss.php')) ?>">Sıkça Sorulan Sorular</a></li>
                <li><a href="<?= e(base_url('iletisim.php')) ?>">İletişim</a></li>
            </ul>
        </div>

        <div>
            <h4>Kurumsal</h4>
            <ul>
                <li><a href="<?= e(base_url('sayfa.php?slug=hakkimizda')) ?>">Hakkımızda</a></li>
                <li><a href="<?= e(base_url('sayfa.php?slug=kvkk')) ?>">KVKK Aydınlatma</a></li>
                <li><a href="<?= e(base_url('sayfa.php?slug=gizlilik')) ?>">Gizlilik Politikası</a></li>
                <li><a href="<?= e(base_url('yonetim/login.php')) ?>">Yönetim Paneli</a></li>
            </ul>
        </div>

        <div>
            <h4>İletişim</h4>
            <p class="footer-contact"><i class="fa-solid fa-location-dot"></i> <?= e($settings['address'] ?? '') ?></p>
            <p class="footer-contact"><i class="fa-solid fa-phone"></i> <?= e($settings['phone'] ?? '') ?></p>
            <p class="footer-contact"><i class="fa-solid fa-envelope"></i> <?= e($settings['email'] ?? '') ?></p>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <span>© <?= date('Y') ?> <?= e($settings['company_name'] ?? 'VizeGalata') ?>. Tüm hakları saklıdır.</span>
            <span>Türkiye Saati (UTC+3)</span>
        </div>
    </div>
</footer>
<script src="<?= e(base_url('assets/js/main.js')) ?>"></script>
</body>
</html>
