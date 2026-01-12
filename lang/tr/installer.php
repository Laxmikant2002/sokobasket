<?php

return [
    'title'       => 'Zotehapa Yükleyici',
    'next'        => 'Sonraki Adım',
    'welcome'     => [
        'templateTitle' => 'Hoş Geldiniz',
        'title'         => 'Zotehapa Yükleyici',
        'message'       => 'Kolay Kurulum ve Ayarlama Sihirbazı.',
        'next'          => 'Gereksinimleri Kontrol Et',
    ],
    'requirement' => [
        'templateTitle' => 'Adım 1 | Sunucu Gereksinimleri',
        'title'         => 'Sunucu Gereksinimleri',
        'next'          => 'İzinleri Kontrol Et',
        'version'       => 'versiyon',
        'required'      => 'gerekli'
    ],
    'permission'  => [
        'templateTitle'       => 'Adım 2 | İzinler',
        'title'               => 'İzinler',
        'next'                => 'Site Kurulumu',
        'permission_checking' => 'İzin Kontrolü'
    ],
    'license' => [
        'templateTitle'       => 'Adım 3 | Lisans',
        'title'               => 'Lisans Kurulumu',
        'next'                => 'Site Kurulumu',
        'active_process'      => 'Aktif İşlem',
        'label'               => [
            'license_key' => 'Lisans Anahtarı'
        ]
    ],
    'site'        => [
        'templateTitle' => 'Adım 3 | Site Kurulumu',
        'title'         => 'Site Kurulumu',
        'next'          => 'Veritabanı Kurulumu',
        'label'         => [
            'app_name' => 'Uygulama Adı',
            'app_url'  => 'Uygulama URL\'si',
        ]
    ],
    'database'    => [
        'templateTitle'            => 'Adım 4 | Veritabanı Kurulumu',
        'title'                    => 'Veritabanı Kurulumu',
        'next'                     => 'Son Kurulum',
        'fail_message'             => 'Veritabanına bağlanılamadı.',
        'fail_mysql_version'       => 'MySQL sürümü 8.0 veya daha yeni bir sürüm kullanın.',
        'fail_mariadb_version'     => 'MariaDB sürümü 10.2 veya daha yeni bir sürüm kullanın.',
        'fail_postgresql_version'  => 'PostgreSQL sürümü 9.4 veya daha yeni bir sürüm kullanın.',
        'fail_sqlserver_version'   => 'SQL Server sürümü 2008 veya daha yeni bir sürüm kullanın.',
        'fail_singlestore_version' => 'SingleStore sürümü 8.1 veya daha yeni bir sürüm kullanın.',
        'label'                    => [
            'database_connection' => 'Veritabanı Bağlantısı',
            'database_host'       => 'Veritabanı Sunucusu',
            'database_port'       => 'Veritabanı Portu',
            'database_name'       => 'Veritabanı Adı',
            'database_username'   => 'Veritabanı Kullanıcı Adı',
            'database_password'   => 'Veritabanı Şifresi',
        ]
    ],
    'final'       => [
        'templateTitle'   => 'Adım 6 | Son Kurulum',
        'title'           => 'Son Kurulum',
        'success_message' => 'Uygulama başarıyla kuruldu.',
        'login_info'      => 'Giriş Bilgileri',
        'email'           => 'E-posta',
        'password'        => 'Şifre',
        'email_info'      => 'admin@example.com',
        'password_info'   => '123456',
        'next'            => 'Bitir',
    ],
    'installed'   => [
        'success_log_message' => 'Zotehapa yükleyicisi başarıyla KURULDU ',
        'update_log_message'  => 'Zotehapa yükleyicisi başarıyla GÜNCELLENDİ ',
    ],
];
