<?php

use yii\db\Migration;

class m261229_120250_create_eduenrol_support_tables extends Migration
{
    public function up(): void
    {
        $this->createTable('{{%dashblock}}', [
            'id' => 'int(11) UNSIGNED NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(255) NOT NULL DEFAULT \'\'',
            'actions' => 'text DEFAULT NULL',
            'weight' => 'int(11) UNSIGNED NOT NULL DEFAULT 0',
            'status' => 'tinyint(4) UNSIGNED NOT NULL DEFAULT 1',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci');

        $this->createTable('{{%import_data}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'modul_type' => 'int(11) DEFAULT NULL',
            'title' => 'varchar(100) DEFAULT NULL',
            'row_start' => 'int(11) DEFAULT NULL',
            'row_end' => 'int(11) DEFAULT NULL',
            'file_name' => 'varchar(100) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'int(11) DEFAULT NULL',
            'updated_at' => 'int(11) DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'is_deleted' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'int(11) DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) DEFAULT NULL',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci');

        $this->createTable('{{%import_attribute}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'import_data_id' => 'int(11) DEFAULT NULL',
            'title' => 'varchar(100) DEFAULT NULL COMMENT \'column title\'',
            'column_index' => 'int(11) DEFAULT NULL',
            'conversion' => 'int(11) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'int(11) DEFAULT NULL',
            'updated_at' => 'int(11) DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'is_deleted' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'int(11) DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) DEFAULT NULL',
            'PRIMARY KEY (`id`)',
            'KEY `FK_tx_import_attribute_import` (`import_data_id`)',
            'CONSTRAINT `FK_tx_import_attribute_import` FOREIGN KEY (`import_data_id`) REFERENCES {{%import_data}} (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci');

        $this->createTable('{{%notification}}', [
            'id' => 'bigint(11) NOT NULL AUTO_INCREMENT',
            'notification_type' => 'int(11) DEFAULT NULL',
            'reference' => 'int(11) DEFAULT NULL',
            'url' => 'varchar(200) DEFAULT NULL',
            'user_id' => 'int(11) DEFAULT NULL',
            'notify_from' => 'varchar(100) DEFAULT NULL',
            'content' => 'text DEFAULT NULL',
            'description' => 'text DEFAULT NULL',
            'approval_status' => 'int(11) DEFAULT NULL',
            'read_status' => 'tinyint(4) DEFAULT NULL',
            'create_time' => 'int(11) DEFAULT NULL',
            'update_time' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) DEFAULT NULL',
            'PRIMARY KEY (`id`)',
            'KEY `FK_tx_notification_given_by` (`notify_from`)',
            'KEY `FK_tx_notification_given_to` (`user_id`)',
            'KEY `FK_tx_notification_approval` (`approval_status`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci');

        $this->createTable('{{%site_link}}', [
            'id' => 'int(11) NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) DEFAULT NULL',
            'url' => 'varchar(200) DEFAULT NULL',
            'sequence' => 'int(11) DEFAULT NULL',
            'description' => 'tinytext DEFAULT NULL',
            'created_at' => 'int(11) DEFAULT NULL',
            'created_by' => 'int(11) DEFAULT NULL',
            'updated_at' => 'int(11) DEFAULT NULL',
            'updated_by' => 'int(11) DEFAULT NULL',
            'is_deleted' => 'int(11) DEFAULT NULL',
            'deleted_at' => 'int(11) DEFAULT NULL',
            'deleted_by' => 'int(11) DEFAULT NULL',
            'verlock' => 'bigint(20) DEFAULT NULL',
            'PRIMARY KEY (`id`)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci');
    }

    public function down(): void
    {
        $this->dropTable('{{%site_link}}');
        $this->dropTable('{{%notification}}');
        $this->dropTable('{{%import_attribute}}');
        $this->dropTable('{{%import_data}}');
        $this->dropTable('{{%dashblock}}');
    }
}
