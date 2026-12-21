<?php
declare(strict_types=1);

function json_read(string $filename, array $default = []): array {
    $path = DATA_DIR . '/' . $filename;
    if (!is_file($path)) { return $default; }
    $fp = @fopen($path, 'r');
    if (!$fp) { return $default; }
    flock($fp, LOCK_SH);
    $content = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    $decoded = json_decode((string)$content, true);
    return is_array($decoded) ? $decoded : $default;
}

function json_write(string $filename, array $data): bool {
    $path = DATA_DIR . '/' . $filename;
    $fp = @fopen($path, 'c+');
    if (!$fp) { return false; }
    if (!flock($fp, LOCK_EX)) { fclose($fp); return false; }
    ftruncate($fp, 0);
    rewind($fp);
    $ok = fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $ok;
}

function next_id(array $items): int {
    $max = 0;
    foreach ($items as $item) {
        $id = (int)($item['id'] ?? 0);
        if ($id > $max) { $max = $id; }
    }
    return $max + 1;
}

function default_country_providers(): array {
    return [
        'İtalya' => 'iDATA',
        'Almanya' => 'iDATA',
        'Fransa' => 'VFS Global',
        'Hollanda' => 'VFS Global',
        'Yunanistan' => 'Kosmos Vize',
        'İspanya' => 'BLS International',
        'İngiltere' => 'TLScontact',
        'ABD' => 'Büyükelçilik / Konsolosluk',
        'Kanada' => 'VFS Global',
        'Avusturya' => 'VFS Global',
        'Belçika' => 'VFS Global',
        'İsviçre' => 'VFS Global',
        'Portekiz' => 'VFS Global',
        'Çekya' => 'VFS Global',
        'Polonya' => 'VFS Global',
        'Macaristan' => 'AS Visa',
        'Norveç' => 'VFS Global',
        'İsveç' => 'VFS Global',
        'Danimarka' => 'VFS Global',
        'Finlandiya' => 'VFS Global',
    ];
}

function all_permission_keys(): array {
    return [
        'client_create' => 'Müşteri Ekleme',
        'client_edit' => 'Dosya / Müşteri Düzenleme',
        'client_delete' => 'Müşteri Silme',
        'doc_upload' => 'Belge Yükleme',
        'queue_claim' => 'Randevu Kuyruğundan Dosya Alma',
        'center_manage' => 'Başvuru Merkezi Durumu Değiştirme',
        'messages_manage' => 'Gelen Mesajları Yönetme',
        'cms_manage' => 'Site İçeriği (CMS) Yönetimi',
        'users_manage' => 'Kullanıcı & Yetki Yönetimi',
        'settings_manage' => 'Genel Site Ayarları',
    ];
}

function ensure_seed_data(): void {
    if (!is_file(DATA_DIR . '/settings.json')) {
        json_write('settings.json', [
            'site_title' => 'VizeGalata | Profesyonel Vize Danışmanlığı',
            'company_name' => 'VizeGalata Operasyon Merkezi',
            'phone' => '+90 (212) 555 01 92',
            'email' => 'info@vizegalata.com',
            'whatsapp' => '905555550192',
            'address' => 'Bereketzade Mah. Galata Kulesi Sok. No: 18/4 Beyoğlu / İstanbul',
            'working_hours' => 'Pazartesi - Cumartesi: 09:00 - 18:30',
            'announcement' => '2027 Schengen randevu takvimleri açılıyor! Erken başvuru için hemen randevu oluşturun.',
            'hero_title' => 'Vize Sürecinizi Profesyonel Ekiple Yönetin',
            'hero_highlight' => 'Profesyonel',
            'hero_subtitle' => 'Schengen, İngiltere, ABD ve Kanada başvurularınızda eksiksiz evrak hazırlığı, anlık randevu takibi ve şeffaf dosya yönetimi ile yanınızdayız.',
            'stat_acceptance' => '%96.4',
            'stat_countries' => '32+',
            'stat_check_time' => '24 Saat',
            'stat_support' => '7/24',
        ]);
    }

    if (!is_file(DATA_DIR . '/content.json')) {
        json_write('content.json', [
            'services' => [
                ['id' => 1, 'icon' => 'fa-earth-europe', 'title' => 'Schengen Vizesi', 'desc' => 'İtalya, Almanya, Fransa, Hollanda, İspanya ve Yunanistan başta olmak üzere tüm Schengen ülkeleri.'],
                ['id' => 2, 'icon' => 'fa-crown', 'title' => 'İngiltere Vizesi', 'desc' => 'Standart ziyaretçi, eğitim ve uzun süreli başvurular için tercüme ve TLScontact randevu süreci.'],
                ['id' => 3, 'icon' => 'fa-flag-usa', 'title' => 'ABD & Kanada Vizesi', 'desc' => 'DS-160 form doldurma, mülakat hazırlığı ve erken randevu tarihi takip hizmeti.'],
                ['id' => 4, 'icon' => 'fa-briefcase', 'title' => 'Ticari & Fuar Vizeleri', 'desc' => 'Şirket çalışanları ve yöneticileri için toplu grup başvuruları ve kurumsal destek.'],
                ['id' => 5, 'icon' => 'fa-graduation-cap', 'title' => 'Eğitim & Erasmus', 'desc' => 'Dil okulu, lisans ve yüksek lisans başvurularında sponsorluk evrakı ve vize dosyası.'],
                ['id' => 6, 'icon' => 'fa-people-roof', 'title' => 'Aile / Grup Başvuruları', 'desc' => 'Aileler ve seyahat grupları için eş zamanlı randevu planlaması ve dosya koordinasyonu.'],
            ],
            'faqs' => [
                ['id' => 1, 'q' => 'Vize başvurusu ne kadar önceden yapılmalıdır?', 'a' => 'Seyahat tarihinizden en az 6-8 hafta önce başvuru sürecini başlatmanız önerilir. Yoğun dönemlerde randevu bulma süresi uzayabilir.'],
                ['id' => 2, 'q' => 'Randevu bulma süreci nasıl işliyor?', 'a' => 'Evrak hazırlığınız paralel olarak yürütülürken uzman ekibimiz iDATA, VFS Global, Kosmos, BLS ve TLScontact takvimlerini düzenli kontrol ederek uygun slotu rezerve eder.'],
                ['id' => 3, 'q' => 'Ailece başvurursak aynı güne randevu alabilir miyiz?', 'a' => 'Evet, yönetim sistemimizde aile ve grup dosyaları tek grup kodu altında birleştirilerek eş zamanlı randevu planlanır.'],
                ['id' => 4, 'q' => 'Pasaport geçerlilik süresi ne kadar olmalıdır?', 'a' => 'Planlanan dönüş tarihinden itibaren en az 6 ay geçerli ve en az 2 boş sayfası olan pasaport gerekmektedir.'],
                ['id' => 5, 'q' => 'Vize reddi durumunda tekrar başvuru yapılabilir mi?', 'a' => 'Red gerekçesi detaylı analiz edilerek eksik veya zayıf noktalar giderildikten sonra yeni bir dosya ile başvuru yapılabilir.'],
            ],
            'pages' => [
                'hakkimizda' => [
                    'title' => 'Hakkımızda',
                    'subtitle' => 'Şeffaf, hızlı ve güvenilir vize danışmanlığı.',
                    'body' => "VizeGalata, bireysel ve kurumsal başvurularda modern operasyon takip yazılımı ile uzman danışmanlık deneyimini birleştirir. Tüm müşteri dosyaları aşama bazlı takip edilir, hiçbir randevu ve evrak detayı gözden kaçırılmaz.

İstanbul merkezli ekibimiz Türkiye genelindeki tüm başvuru merkezleri (iDATA, VFS Global, Kosmos, BLS, TLScontact) için aktif süreç yönetimi sağlamaktadır.",
                ],
                'kvkk' => [
                    'title' => 'KVKK Aydınlatma Metni',
                    'subtitle' => '6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında bilgilendirme.',
                    'body' => 'Kişisel verileriniz yalnızca vize danışmanlığı ve randevu süreçlerinin yürütülmesi amacıyla, yetkilendirilmiş personel erişimi ile güvenli ortamda işlenmektedir.',
                ],
                'gizlilik' => [
                    'title' => 'Gizlilik Politikası',
                    'subtitle' => 'Veri güvenliği ve çerez politikamız.',
                    'body' => 'VizeGalata web sitesi ve operasyon paneli, oturum güvenliği için yalnızca zorunlu teknik çerezleri kullanır. Verileriniz üçüncü şahıslarla izinsiz paylaşılmaz.',
                ],
            ],
        ]);
    }

    if (!is_file(DATA_DIR . '/users.json')) {
        json_write('users.json', [
            [
                'id' => 1,
                'username' => 'admin',
                'full_name' => 'Sistem Yöneticisi',
                'email' => 'admin@vizegalata.com',
                'role' => 'admin',
                'active' => true,
                'permissions' => array_keys(all_permission_keys()),
                'password_hash' => password_hash('VizeGalata2026!', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'last_login' => null,
            ],
            [
                'id' => 2,
                'username' => 'mehmet',
                'full_name' => 'Mehmet Esen',
                'email' => 'mehmet@vizegalata.com',
                'role' => 'personel',
                'active' => true,
                'permissions' => ['client_create', 'client_edit', 'doc_upload', 'queue_claim', 'messages_manage'],
                'password_hash' => password_hash('Mehmet2026!', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'last_login' => null,
            ],
        ]);
    }

    if (!is_file(DATA_DIR . '/centers.json')) {
        json_write('centers.json', [
            ['id' => 1, 'country' => 'İtalya', 'provider' => 'iDATA', 'city' => 'İstanbul (Altunizade)', 'status' => 'open', 'note' => 'Turistik ve ticari slotlar aktif.', 'updated_at' => date('Y-m-d H:i')],
            ['id' => 2, 'country' => 'Almanya', 'provider' => 'iDATA', 'city' => 'İstanbul (Gayrettepe)', 'status' => 'limited', 'note' => 'Sabah saatlerinde sınırlı açılış.', 'updated_at' => date('Y-m-d H:i')],
            ['id' => 3, 'country' => 'Fransa', 'provider' => 'VFS Global', 'city' => 'İstanbul (Beyoğlu)', 'status' => 'open', 'note' => 'Kısa süreli başvurular açık.', 'updated_at' => date('Y-m-d H:i')],
            ['id' => 4, 'country' => 'Hollanda', 'provider' => 'VFS Global', 'city' => 'Ankara (Çankaya)', 'status' => 'closed', 'note' => 'Slot bekleniyor.', 'updated_at' => date('Y-m-d H:i')],
            ['id' => 5, 'country' => 'Yunanistan', 'provider' => 'Kosmos Vize', 'city' => 'İzmir (Konak)', 'status' => 'open', 'note' => 'Normal akış devam ediyor.', 'updated_at' => date('Y-m-d H:i')],
            ['id' => 6, 'country' => 'İspanya', 'provider' => 'BLS International', 'city' => 'İstanbul (Harbiye)', 'status' => 'limited', 'note' => 'VIP randevu mevcut.', 'updated_at' => date('Y-m-d H:i')],
            ['id' => 7, 'country' => 'İngiltere', 'provider' => 'TLScontact', 'city' => 'İstanbul (Levent)', 'status' => 'open', 'note' => 'Tüm kategoriler açık.', 'updated_at' => date('Y-m-d H:i')],
            ['id' => 8, 'country' => 'ABD', 'provider' => 'Büyükelçilik / Konsolosluk', 'city' => 'Ankara', 'status' => 'limited', 'note' => 'Erken tarih takibi yapılıyor.', 'updated_at' => date('Y-m-d H:i')],
            ['id' => 9, 'country' => 'Kanada', 'provider' => 'VFS Global', 'city' => 'İstanbul (Harbiye)', 'status' => 'open', 'note' => 'Biyometri randevuları açık.', 'updated_at' => date('Y-m-d H:i')],
        ]);
    }

    if (!is_file(DATA_DIR . '/clients.json')) {
        json_write('clients.json', [
            [
                'id' => 1, 'file_code' => 'VG-2026-101', 'type' => 'Bireysel', 'group_name' => '',
                'first_name' => 'Selin', 'last_name' => 'Yılmaz', 'phone' => '0532 411 22 33', 'email' => 'selin.yilmaz@example.com',
                'city' => 'İstanbul', 'country' => 'İtalya', 'purpose' => 'Turistik', 'provider' => 'iDATA', 'center' => 'İstanbul (Altunizade)',
                'stage' => 'randevu_bekliyor', 'created_by' => 'Sistem Yöneticisi', 'assigned_to' => '', 'priority' => 'Yüksek',
                'travel_date' => '2027-02-14', 'appointment_date' => '', 'notes' => 'Pasaport geçerlilik süresi 2031. Banka dökümü güncel.',
                'docs' => ['Pasaport' => true, 'Biyometrik Fotoğraf' => true, 'Banka Dökümü' => true, 'Uçak/Otel Rezervasyonu' => false, 'Seyahat Sağlık Sigortası' => true],
                'uploads' => [], 'created_at' => date('Y-m-d H:i', strtotime('-14 days')), 'updated_at' => date('Y-m-d H:i', strtotime('-1 day')),
            ],
            [
                'id' => 2, 'file_code' => 'VG-2026-102', 'type' => 'Aile / Grup', 'group_name' => 'Kaya Ailesi (3 Kişi)',
                'first_name' => 'Emre', 'last_name' => 'Kaya', 'phone' => '0544 312 88 90', 'email' => 'emre.kaya@example.com',
                'city' => 'Ankara', 'country' => 'Hollanda', 'purpose' => 'Turistik', 'provider' => 'VFS Global', 'center' => 'Ankara (Çankaya)',
                'stage' => 'evrak_bekleniyor', 'created_by' => 'Mehmet Esen', 'assigned_to' => '', 'priority' => 'Normal',
                'travel_date' => '2027-03-05', 'appointment_date' => '', 'notes' => 'Eş ve çocuk için muvafakatname kontrol edilecek.',
                'docs' => ['Pasaport' => true, 'Biyometrik Fotoğraf' => true, 'Banka Dökümü' => false, 'Uçak/Otel Rezervasyonu' => false, 'Seyahat Sağlık Sigortası' => false],
                'uploads' => [], 'created_at' => date('Y-m-d H:i', strtotime('-10 days')), 'updated_at' => date('Y-m-d H:i', strtotime('-2 days')),
            ],
            [
                'id' => 3, 'file_code' => 'VG-2026-103', 'type' => 'Bireysel', 'group_name' => '',
                'first_name' => 'Deniz', 'last_name' => 'Demir', 'phone' => '0505 789 45 12', 'email' => 'deniz.demir@example.com',
                'city' => 'İzmir', 'country' => 'Fransa', 'purpose' => 'Ticari', 'provider' => 'VFS Global', 'center' => 'İstanbul (Beyoğlu)',
                'stage' => 'dosya_hazirlaniyor', 'created_by' => 'Sistem Yöneticisi', 'assigned_to' => 'Mehmet Esen', 'priority' => 'Acil',
                'travel_date' => '2027-01-25', 'appointment_date' => '2026-12-28 10:30', 'notes' => 'Davetiye mektubu Paris merkezden geldi.',
                'docs' => ['Pasaport' => true, 'Biyometrik Fotoğraf' => true, 'Banka Dökümü' => true, 'Uçak/Otel Rezervasyonu' => true, 'Seyahat Sağlık Sigortası' => true],
                'uploads' => [], 'created_at' => date('Y-m-d H:i', strtotime('-7 days')), 'updated_at' => date('Y-m-d H:i', strtotime('-3 hours')),
            ],
            [
                'id' => 4, 'file_code' => 'VG-2026-104', 'type' => 'Bireysel', 'group_name' => '',
                'first_name' => 'Kerem', 'last_name' => 'Arslan', 'phone' => '0533 998 77 66', 'email' => 'kerem.arslan@example.com',
                'city' => 'Bursa', 'country' => 'Almanya', 'purpose' => 'Aile Ziyareti', 'provider' => 'iDATA', 'center' => 'İstanbul (Gayrettepe)',
                'stage' => 'sorunlu_randevu', 'created_by' => 'Sistem Yöneticisi', 'assigned_to' => 'Sistem Yöneticisi', 'priority' => 'Acil',
                'travel_date' => '2027-01-18', 'appointment_date' => '', 'notes' => 'PNR numarası eşleşmedi, müşteri aranacak.',
                'docs' => ['Pasaport' => true, 'Biyometrik Fotoğraf' => false, 'Banka Dökümü' => true, 'Uçak/Otel Rezervasyonu' => false, 'Seyahat Sağlık Sigortası' => false],
                'uploads' => [], 'created_at' => date('Y-m-d H:i', strtotime('-18 days')), 'updated_at' => date('Y-m-d H:i', strtotime('-5 hours')),
            ],
            [
                'id' => 5, 'file_code' => 'VG-2026-105', 'type' => 'Bireysel', 'group_name' => '',
                'first_name' => 'Zeynep', 'last_name' => 'Aydın', 'phone' => '0551 642 19 88', 'email' => 'zeynep.aydin@example.com',
                'city' => 'İstanbul', 'country' => 'İngiltere', 'purpose' => 'Eğitim / Dil Okulu', 'provider' => 'TLScontact', 'center' => 'İstanbul (Levent)',
                'stage' => 'vize_sonucu_bekliyor', 'created_by' => 'Mehmet Esen', 'assigned_to' => 'Mehmet Esen', 'priority' => 'Normal',
                'travel_date' => '2027-02-01', 'appointment_date' => '2026-12-12 09:15', 'notes' => 'Biyometri tamamlandı, karar bekleniyor.',
                'docs' => ['Pasaport' => true, 'Biyometrik Fotoğraf' => true, 'Banka Dökümü' => true, 'Uçak/Otel Rezervasyonu' => true, 'Seyahat Sağlık Sigortası' => true],
                'uploads' => [], 'created_at' => date('Y-m-d H:i', strtotime('-22 days')), 'updated_at' => date('Y-m-d H:i', strtotime('-1 day')),
            ],
            [
                'id' => 6, 'file_code' => 'VG-2026-106', 'type' => 'Bireysel', 'group_name' => '',
                'first_name' => 'Burak', 'last_name' => 'Şahin', 'phone' => '0535 204 51 70', 'email' => 'burak.sahin@example.com',
                'city' => 'Antalya', 'country' => 'İspanya', 'purpose' => 'Turistik', 'provider' => 'BLS International', 'center' => 'İstanbul (Harbiye)',
                'stage' => 'bekleme_listesinde', 'created_by' => 'Sistem Yöneticisi', 'assigned_to' => '', 'priority' => 'Normal',
                'travel_date' => '2027-04-10', 'appointment_date' => '', 'notes' => 'Mail bekleme listesine eklendi.',
                'docs' => ['Pasaport' => true, 'Biyometrik Fotoğraf' => true, 'Banka Dökümü' => false, 'Uçak/Otel Rezervasyonu' => false, 'Seyahat Sağlık Sigortası' => false],
                'uploads' => [], 'created_at' => date('Y-m-d H:i', strtotime('-5 days')), 'updated_at' => date('Y-m-d H:i', strtotime('-2 days')),
            ],
        ]);
    }

    if (!is_file(DATA_DIR . '/messages.json')) {
        json_write('messages.json', [
            [
                'id' => 1, 'name' => 'Merve Çelik', 'email' => 'merve.celik@example.com', 'phone' => '0530 111 22 44',
                'subject' => 'İtalya Schengen Randevusu',
                'message' => 'Şubat ayı için eşimle birlikte İtalya turistik vize başvurusu yapmak istiyoruz. Ücret ve evrak listesi paylaşabilir misiniz?',
                'is_read' => false, 'created_at' => date('Y-m-d H:i', strtotime('-6 hours')),
            ],
        ]);
    }
}
