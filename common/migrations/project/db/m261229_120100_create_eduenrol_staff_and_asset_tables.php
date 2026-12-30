<?php

use yii\db\Migration;

class m261229_120100_create_eduenrol_staff_and_asset_tables extends Migration
{
    public function up(): void
    {
        $this->createTable('{{%employment}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'office_id' => 'int(11) DEFAULT NULL',
            'title' => 'varchar(100) DEFAULT NULL',
            'description' => 'text DEFAULT NULL',
            'sequence' => 'tinyint(4) DEFAULT NULL',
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
            'UNIQUE KEY `job_title_name_UNIQUE` (`title`)',
            'KEY `FK_tx_employment_office` (`office_id`)',
            'CONSTRAINT `FK_tx_employment_office` FOREIGN KEY (`office_id`) REFERENCES {{%office}} (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci');

        $this->createTable('{{%staff}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'office_id' => 'int(11) DEFAULT NULL',
            'user_id' => 'int(11) DEFAULT NULL',
            'employment_id' => 'int(11) DEFAULT NULL',
            'title' => 'varchar(100) DEFAULT NULL',
            'initial' => 'varchar(10) NOT NULL',
            'identity_number' => 'varchar(100) DEFAULT NULL',
            'phone_number' => 'varchar(50) DEFAULT NULL',
            'gender_status' => 'int(11) DEFAULT NULL',
            'active_status' => 'int(11) DEFAULT NULL',
            'address' => 'tinytext DEFAULT NULL',
            'asset_name' => 'varchar(200) DEFAULT NULL',
            'email' => 'varchar(100) DEFAULT NULL',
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
            'KEY `FK_tx_staff_gender` (`gender_status`)',
            'KEY `FK_tx_staff_role` (`employment_id`)',
            'KEY `Fk_staff_office` (`office_id`)',
            'KEY `Fk_staff_user` (`user_id`)',
            'CONSTRAINT `FK_tx_staff_employment` FOREIGN KEY (`employment_id`) REFERENCES {{%employment}} (`id`)',
            'CONSTRAINT `Fk_staff_office` FOREIGN KEY (`office_id`) REFERENCES {{%office}} (`id`)',
            'CONSTRAINT `Fk_staff_user` FOREIGN KEY (`user_id`) REFERENCES {{%user}} (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci');

        $this->createTable('{{%asset}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'is_visible' => 'int(11) DEFAULT NULL',
            'asset_type' => 'int(11) DEFAULT NULL',
            'asset_group' => 'int(11) DEFAULT NULL',
            'asset_category_id' => 'int(11) DEFAULT NULL',
            'title' => 'varchar(200) DEFAULT NULL',
            'date_issued' => 'date DEFAULT NULL',
            'asset_name' => 'varchar(100) DEFAULT NULL',
            'asset_url' => 'varchar(500) DEFAULT NULL',
            'size' => 'int(11) DEFAULT NULL',
            'mime_type' => 'varchar(100) DEFAULT NULL',
            'view_counter' => 'int(11) DEFAULT NULL',
            'download_counter' => 'int(11) DEFAULT NULL',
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
            'KEY `FK_tx_archive_category` (`asset_category_id`)',
            'CONSTRAINT `FK_tx_archive_category` FOREIGN KEY (`asset_category_id`) REFERENCES {{%asset_category}} (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci');

        $this->createTable('{{%counter}}', [
            'id' => 'varchar(8) NOT NULL',
            'counter' => 'int(11) DEFAULT NULL',
            'created_at' => 'int(11) DEFAULT NULL',
            'updated_at' => 'int(11) DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'is_deleted' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'int(11) DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) DEFAULT NULL',
            'uuid' => 'varchar(36) DEFAULT NULL',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci');
    }

    public function down(): void
    {
        $this->dropTable('{{%counter}}');
        $this->dropTable('{{%asset}}');
        $this->dropTable('{{%staff}}');
        $this->dropTable('{{%employment}}');
    }
}
