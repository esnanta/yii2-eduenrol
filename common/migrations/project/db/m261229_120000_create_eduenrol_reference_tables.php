<?php

use yii\db\Migration;

class m261229_120000_create_eduenrol_reference_tables extends Migration
{
    public function up(): void
    {
        $this->createTable('{{%office}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'unique_id' => 'varchar(15) DEFAULT NULL',
            'token' => 'varchar(5) DEFAULT NULL',
            'title' => 'varchar(100) DEFAULT NULL',
            'phone_number' => 'varchar(100) DEFAULT NULL',
            'fax_number' => 'varchar(100) DEFAULT NULL',
            'email' => 'varchar(100) DEFAULT NULL',
            'web' => 'varchar(100) DEFAULT NULL',
            'address' => 'varchar(100) DEFAULT NULL',
            'latitude' => 'varchar(100) DEFAULT NULL',
            'longitude' => 'varchar(100) DEFAULT NULL',
            'facebook' => 'varchar(100) DEFAULT NULL',
            'google_plus' => 'varchar(100) DEFAULT NULL',
            'instagram' => 'varchar(100) DEFAULT NULL',
            'twitter' => 'varchar(100) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'is_deleted' => 'int(11) NOT NULL DEFAULT 0',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci');

        $this->createTable('{{%event}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(200) DEFAULT NULL',
            'date_start' => 'datetime DEFAULT NULL',
            'date_end' => 'datetime DEFAULT NULL',
            'location' => 'tinytext DEFAULT NULL',
            'content' => 'text DEFAULT NULL',
            'view_counter' => 'int(11) DEFAULT NULL',
            'description' => 'text DEFAULT NULL',
            'is_open_registration' => 'tinyint(1) DEFAULT NULL',
            'is_using_comingsoon' => 'tinyint(1) DEFAULT NULL',
            'is_active' => 'tinyint(1) DEFAULT NULL',
            'days_for_comingsoon' => 'tinyint(2) DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'is_deleted' => 'int(11) NOT NULL DEFAULT 0',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci');

        $this->createTable('{{%course}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) DEFAULT NULL',
            'sequence' => 'int(11) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'is_deleted' => 'tinyint NOT NULL DEFAULT 0',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci');

        $this->createTable('{{%document}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) DEFAULT NULL',
            'quantity' => 'int(11) DEFAULT NULL',
            'sequence' => 'int(11) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'is_deleted' => 'tinyint NOT NULL DEFAULT 0',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci');

        $this->createTable('{{%educational_stage}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) DEFAULT NULL',
            'sequence' => 'int(11) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'is_deleted' => 'tinyint NOT NULL DEFAULT 0',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci');

        $this->createTable('{{%income}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) DEFAULT NULL',
            'sequence' => 'int(11) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'is_deleted' => 'tinyint NOT NULL DEFAULT 0',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci');

        $this->createTable('{{%occupation}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) DEFAULT NULL',
            'sequence' => 'int(11) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'is_deleted' => 'tinyint NOT NULL DEFAULT 0',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci');

        $this->createTable('{{%religion}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'is_deleted' => 'tinyint NOT NULL DEFAULT 0',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci');

        $this->createTable('{{%residence}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'is_deleted' => 'tinyint NOT NULL DEFAULT 0',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci');

        $this->createTable('{{%semester}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) DEFAULT NULL',
            'sequence' => 'int(11) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'is_deleted' => 'tinyint NOT NULL DEFAULT 0',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci');

        $this->createTable('{{%transportation}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'is_deleted' => 'tinyint NOT NULL DEFAULT 0',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci');

        $this->createTable('{{%asset_category}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(200) DEFAULT NULL',
            'sequence' => 'int(11) DEFAULT NULL',
            'description' => 'text DEFAULT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'is_deleted' => 'int(11) NOT NULL DEFAULT 0',
            'deleted_at' => 'datetime DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) NOT NULL DEFAULT 0',
            'uuid' => 'varchar(36) NOT NULL',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci');
    }

    public function down(): void
    {
        $this->dropTable('{{%asset_category}}');
        $this->dropTable('{{%transportation}}');
        $this->dropTable('{{%semester}}');
        $this->dropTable('{{%residence}}');
        $this->dropTable('{{%religion}}');
        $this->dropTable('{{%occupation}}');
        $this->dropTable('{{%income}}');
        $this->dropTable('{{%educational_stage}}');
        $this->dropTable('{{%document}}');
        $this->dropTable('{{%course}}');
        $this->dropTable('{{%event}}');
        $this->dropTable('{{%office}}');
    }
}
