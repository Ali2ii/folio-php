<?php
return [
    'table_name' => 'settings',
    'columns' => [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        
        // --- تنظیمات اصلی ---
        'site_name' => 'VARCHAR(255) NULL DEFAULT "My Portfolio"',
        'site_description' => 'TEXT NULL',
        'admin_email' => 'VARCHAR(255) NULL',
        'about_text' => 'TEXT NULL',
        
        // --- شبکه‌های اجتماعی ---
        'social_instagram' => 'VARCHAR(255) NULL',
        'social_github' => 'VARCHAR(255) NULL',
        'social_linkedin' => 'VARCHAR(255) NULL',
        
        // --- اطلاعات تماس و فوتر ---
        'email' => 'VARCHAR(255) NULL',
        'location' => 'VARCHAR(255) NULL',
        'resume_link' => 'VARCHAR(255) NULL',
        
        // --- بخش هیرو (Hero Section) ---
        'hero_name' => 'VARCHAR(255) NULL',
        'hero_title' => 'VARCHAR(255) NULL',
        'hero_bio' => 'TEXT NULL',
        'hero_bg_image' => 'VARCHAR(255) NULL',
        'hero_status' => 'VARCHAR(255) NULL DEFAULT "AVAILABLE FOR WORK"',
        
        // --- تکنولوژی‌ها و آیکون‌ها ---
        'home_tech_stack' => 'TEXT NULL',
        'tech_icon_map' => 'TEXT NULL',
        
        // --- آمار (Stats) ---
        'stats_number' => 'VARCHAR(50) NULL',
        'stats_title' => 'VARCHAR(255) NULL',
        'stats_desc' => 'VARCHAR(255) NULL',
        
        // --- سئو و ظاهر ---
        'favicon' => 'VARCHAR(255) NULL',
        'default_og_image' => 'VARCHAR(255) NULL',
        'google_verification' => 'VARCHAR(255) NULL',
        
        // --- سایر ---
        'custom_statuses' => 'TEXT NULL',

        // --- زمان‌بندی ---
        'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        'updated_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
    ]
];