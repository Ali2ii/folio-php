<?php
return [
    'table_name' => 'projects',
    'columns' => [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'title' => 'VARCHAR(255) NOT NULL',
        'slug'  => 'VARCHAR(255) DEFAULT NULL', // ستون جدید سئو
        'description' => 'TEXT',
        'image_path' => 'VARCHAR(255)',
        'tech_stack' => 'VARCHAR(255)',
        
        // فیلدهای سئو
        'seo_title' => 'VARCHAR(255)',
        'seo_desc' => 'TEXT',
        'seo_keywords' => 'VARCHAR(255)',
        
        'created_at' => 'DATETIME DEFAULT CURRENT_TIMESTAMP',
        'updated_at' => 'DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
    ]
];