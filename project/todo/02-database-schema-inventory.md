# Stage 02 schema inventory

[Stage 02 plan](02-database-analysis.md)

## Authoritative dev schema

Source is `dev:sql/zttrhcuc_psb.sql`, exported 29 December 2026. These are source definitions, including separate index, auto-increment and FK statements. No row data or current sequence values are included. Each retained project table maps every listed column to the same name and definition in the corresponding `t_` table, subject to the explicit exceptions and decisions in the plan. Each block begins with the legacy table name. SQL fragments are for review only.

### `tx_applicant`

```text
`id` int(11) NOT NULL,
  `office_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `record_number` varchar(15) DEFAULT NULL,
  `family_card_number` varchar(50) DEFAULT NULL COMMENT 'No KK',
  `identity_number` varchar(50) DEFAULT NULL COMMENT 'NIK',
  `birth_certificate_number` varchar(50) DEFAULT NULL COMMENT 'No Akte',
  `title` varchar(100) DEFAULT NULL,
  `nick_name` varchar(100) DEFAULT NULL,
  `gender_status` int(11) DEFAULT NULL,
  `birth_place` varchar(50) DEFAULT NULL,
  `date_birth` datetime DEFAULT NULL,
  `religion_id` int(11) DEFAULT NULL,
  `citizenship_status` int(11) DEFAULT NULL,
  `address_street` varchar(50) DEFAULT NULL,
  `address_village` varchar(50) DEFAULT NULL,
  `address_sub_district` varchar(50) DEFAULT NULL,
  `address_city` varchar(50) DEFAULT NULL,
  `address_province` varchar(50) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `hobby` tinytext DEFAULT NULL,
  `blood_type` int(11) DEFAULT NULL,
  `height` int(11) DEFAULT NULL,
  `weight` int(11) DEFAULT NULL,
  `head_circle` int(11) DEFAULT NULL,
  `number_of_sibling` int(4) DEFAULT NULL,
  `number_of_dependent` int(4) DEFAULT NULL,
  `number_of_step_sibling` int(4) DEFAULT NULL,
  `birth_order` int(4) DEFAULT NULL,
  `child_status` int(11) DEFAULT NULL,
  `native_language` varchar(100) DEFAULT NULL,
  `illness` tinytext DEFAULT NULL,
  `disability` tinytext DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `final_status` int(11) DEFAULT NULL,
  `date_final` datetime DEFAULT NULL,
  `approval_status` int(11) DEFAULT NULL,
  `date_approval` int(11) DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_applicant_user` (`user_id`),
  ADD KEY `FK_tx_applicant_citizenship` (`citizenship_status`),
  ADD KEY `FK_tx_applicant_religion` (`religion_id`),
  ADD KEY `FK_tx_applicant_gender` (`gender_status`),
  ADD KEY `FK_tx_applicant_blood_type` (`blood_type`),
  ADD KEY `FK_tx_applicant_child_status` (`child_status`),
  ADD KEY `FK_tx_applicant_event` (`event_id`),
  ADD KEY `FK_tx_applicant_office` (`office_id`)
ADD CONSTRAINT `FK_tx_applicant_event` FOREIGN KEY (`event_id`) REFERENCES `tx_event` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_office` FOREIGN KEY (`office_id`) REFERENCES `tx_office` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_religion` FOREIGN KEY (`religion_id`) REFERENCES `tx_religion` (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_applicant_almamater`

```text
`id` int(11) NOT NULL,
  `office_id` int(11) DEFAULT NULL,
  `applicant_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL COMMENT 'almamater name',
  `national_school_principal_number` varchar(20) DEFAULT NULL COMMENT 'npsn',
  `national_registration_number` varchar(20) DEFAULT NULL COMMENT 'nisn',
  `school_registration_number` varchar(20) DEFAULT NULL COMMENT 'nis',
  `educational_stage_id` int(11) DEFAULT NULL,
  `school_status` int(11) DEFAULT NULL,
  `phone_number` varchar(100) DEFAULT NULL,
  `date_graduation` datetime DEFAULT NULL,
  `study_time_length` int(11) DEFAULT NULL,
  `tuition_payer` int(11) DEFAULT NULL,
  `certificate_serial_number` varchar(15) DEFAULT NULL COMMENT 'nomor seri ijazah',
  `examination_serial_number` varchar(15) DEFAULT NULL COMMENT 'nomor seri skhun',
  `examination_card_number` varchar(15) DEFAULT NULL COMMENT 'nomor peserta ujian',
  `address_street` tinytext DEFAULT NULL,
  `address_village` tinytext DEFAULT NULL,
  `address_sub_district` tinytext DEFAULT NULL,
  `address_city` tinytext DEFAULT NULL,
  `address_province` tinytext DEFAULT NULL,
  `residence_id` int(11) DEFAULT NULL,
  `distance` int(11) DEFAULT NULL,
  `transportation_id` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_applicant_almamater` (`applicant_id`),
  ADD KEY `FK_tx_applicant_almamater_school_status` (`school_status`),
  ADD KEY `FK_tx_applicant_almamater_educational_stage` (`educational_stage_id`),
  ADD KEY `FK_tx_applicant_almamater_transportation` (`transportation_id`),
  ADD KEY `FK_tx_applicant_almamater_residence` (`residence_id`),
  ADD KEY `FK_tx_applicant_almamater_event` (`event_id`),
  ADD KEY `Fk_applicant_almamater_office` (`office_id`)
ADD CONSTRAINT `FK_tx_applicant_almamater` FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_almamater_educational_stage` FOREIGN KEY (`educational_stage_id`) REFERENCES `tx_educational_stage` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_almamater_event` FOREIGN KEY (`event_id`) REFERENCES `tx_event` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_almamater_residence` FOREIGN KEY (`residence_id`) REFERENCES `tx_residence` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_almamater_transportation` FOREIGN KEY (`transportation_id`) REFERENCES `tx_transportation` (`id`),
  ADD CONSTRAINT `Fk_applicant_almamater_office` FOREIGN KEY (`office_id`) REFERENCES `tx_office` (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_applicant_document`

```text
`id` int(11) NOT NULL,
  `office_id` int(11) DEFAULT NULL,
  `applicant_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `document_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `file_name` varchar(200) DEFAULT NULL,
  `document_status` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_applicant_document_applicant` (`applicant_id`),
  ADD KEY `FK_tx_applicant_document_document` (`document_id`),
  ADD KEY `FK_tx_applicant_document_event` (`event_id`),
  ADD KEY `FK_tx_applicant_document_status` (`document_status`),
  ADD KEY `Fk_applicant_document_office` (`office_id`)
ADD CONSTRAINT `FK_tx_applicant_document_applicant` FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_document_document` FOREIGN KEY (`document_id`) REFERENCES `tx_document` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_document_event` FOREIGN KEY (`event_id`) REFERENCES `tx_event` (`id`),
  ADD CONSTRAINT `Fk_applicant_document_office` FOREIGN KEY (`office_id`) REFERENCES `tx_office` (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_applicant_family`

```text
`id` int(11) NOT NULL,
  `office_id` int(11) DEFAULT NULL,
  `applicant_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `family_type` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `identity_number` varchar(50) DEFAULT NULL,
  `birth_place` varchar(100) DEFAULT NULL,
  `date_birth` datetime DEFAULT NULL,
  `religion_id` int(11) DEFAULT NULL,
  `educational_stage_id` int(11) DEFAULT NULL,
  `occupation_id` int(11) DEFAULT NULL,
  `income_id` int(11) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `citizenship_status` int(11) DEFAULT NULL,
  `address_street` varchar(50) DEFAULT NULL,
  `address_village` varchar(50) DEFAULT NULL,
  `address_sub_district` varchar(50) DEFAULT NULL,
  `address_city` varchar(50) DEFAULT NULL,
  `address_province` varchar(50) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_applicant_family` (`applicant_id`),
  ADD KEY `FK_tx_applicant_family_type` (`family_type`),
  ADD KEY `FK_tx_applicant_family_income` (`income_id`),
  ADD KEY `FK_tx_applicant_family_religion` (`religion_id`),
  ADD KEY `FK_tx_applicant_family_occupation` (`occupation_id`),
  ADD KEY `FK_tx_applicant_family_citizenship` (`citizenship_status`),
  ADD KEY `FK_tx_applicant_family_educational_stage` (`educational_stage_id`),
  ADD KEY `FK_tx_applicant_family_event` (`event_id`),
  ADD KEY `Fk_applicant_family_office` (`office_id`)
ADD CONSTRAINT `FK_tx_applicant_family` FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_family_educational_stage` FOREIGN KEY (`educational_stage_id`) REFERENCES `tx_educational_stage` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_family_event` FOREIGN KEY (`event_id`) REFERENCES `tx_event` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_family_income` FOREIGN KEY (`income_id`) REFERENCES `tx_income` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_family_occupation` FOREIGN KEY (`occupation_id`) REFERENCES `tx_occupation` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_family_religion` FOREIGN KEY (`religion_id`) REFERENCES `tx_religion` (`id`),
  ADD CONSTRAINT `Fk_applicant_family_office` FOREIGN KEY (`office_id`) REFERENCES `tx_office` (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_applicant_grade`

```text
`id` int(11) NOT NULL,
  `office_id` int(11) DEFAULT NULL,
  `applicant_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `semester_id` int(11) DEFAULT NULL,
  `grade` decimal(18,2) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_applicant_grade_semester` (`semester_id`),
  ADD KEY `FK_tx_applicant_grade_course` (`course_id`),
  ADD KEY `FK_tx_applicant_grade_applicnat` (`applicant_id`),
  ADD KEY `FK_tx_applicant_grade_event` (`event_id`),
  ADD KEY `Fk_applicant_grade_office` (`office_id`)
ADD CONSTRAINT `FK_tx_applicant_grade_applicnat` FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_grade_course` FOREIGN KEY (`course_id`) REFERENCES `tx_course` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_grade_event` FOREIGN KEY (`event_id`) REFERENCES `tx_event` (`id`),
  ADD CONSTRAINT `FK_tx_applicant_grade_semester` FOREIGN KEY (`semester_id`) REFERENCES `tx_semester` (`id`),
  ADD CONSTRAINT `Fk_applicant_grade_office` FOREIGN KEY (`office_id`) REFERENCES `tx_office` (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_applicant_standing`

```text
`id` int(11) NOT NULL,
  `applicant_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `final_status` int(11) DEFAULT NULL,
  `date_final` int(11) DEFAULT NULL,
  `approval_status` int(11) DEFAULT NULL,
  `date_approval` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_applicant_standing_applicant` (`applicant_id`),
  ADD KEY `FK_tx_applicant_standing_final` (`final_status`),
  ADD KEY `FK_tx_applicant_standing_approval` (`approval_status`)
ADD CONSTRAINT `FK_tx_applicant_standing_applicant` FOREIGN KEY (`applicant_id`) REFERENCES `tx_applicant` (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_asset`

```text
`id` int(11) NOT NULL,
  `is_visible` int(11) DEFAULT NULL,
  `asset_type` int(11) DEFAULT NULL,
  `asset_group` int(11) DEFAULT NULL,
  `asset_category_id` int(11) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `date_issued` date DEFAULT NULL,
  `asset_name` varchar(100) DEFAULT NULL,
  `asset_url` varchar(500) DEFAULT NULL,
  `size` int(11) DEFAULT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `view_counter` int(11) DEFAULT NULL,
  `download_counter` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `is_deleted` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci
ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_archive_category` (`asset_category_id`)
ADD CONSTRAINT `FK_tx_archive_category` FOREIGN KEY (`asset_category_id`) REFERENCES `tx_asset_category` (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_asset_category`

```text
`id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `is_deleted` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_auth_assignment`

```text
`item_name` varchar(64) NOT NULL,
  `user_id` varchar(64) NOT NULL,
  `created_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci
ADD PRIMARY KEY (`item_name`,`user_id`),
  ADD KEY `auth_assignment_user_id_idx` (`user_id`)
ADD CONSTRAINT `tx_auth_assignment_ibfk_1` FOREIGN KEY (`item_name`) REFERENCES `tx_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
```

### `tx_auth_item`

```text
`name` varchar(64) NOT NULL,
  `type` smallint(6) NOT NULL,
  `description` text DEFAULT NULL,
  `rule_name` varchar(64) DEFAULT NULL,
  `data` blob DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci
ADD PRIMARY KEY (`name`),
  ADD KEY `rule_name` (`rule_name`),
  ADD KEY `idx-auth_item-type` (`type`)
ADD CONSTRAINT `tx_auth_item_ibfk_1` FOREIGN KEY (`rule_name`) REFERENCES `tx_auth_rule` (`name`) ON DELETE SET NULL ON UPDATE CASCADE
```

### `tx_auth_item_child`

```text
`parent` varchar(64) NOT NULL,
  `child` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci
ADD PRIMARY KEY (`parent`,`child`),
  ADD KEY `child` (`child`)
ADD CONSTRAINT `tx_auth_item_child_ibfk_1` FOREIGN KEY (`parent`) REFERENCES `tx_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tx_auth_item_child_ibfk_2` FOREIGN KEY (`child`) REFERENCES `tx_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
```

### `tx_auth_rule`

```text
`name` varchar(64) NOT NULL,
  `data` blob DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci
ADD PRIMARY KEY (`name`)
```

### `tx_counter`

```text
`id` varchar(8) NOT NULL,
  `counter` int(11) DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `is_deleted` int(11) DEFAULT NULL,
  `deleted_at` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci
ADD PRIMARY KEY (`id`)
```

### `tx_course`

```text
`id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_dashblock`

```text
`id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL DEFAULT '',
  `actions` text DEFAULT NULL,
  `weight` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `status` tinyint(4) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT
```

### `tx_document`

```text
`id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_educational_stage`

```text
`id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_employment`

```text
`id` int(11) NOT NULL,
  `office_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `sequence` tinyint(4) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `is_deleted` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci
ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_title_name_UNIQUE` (`title`),
  ADD KEY `FK_tx_employment_office` (`office_id`)
ADD CONSTRAINT `FK_tx_employment_office` FOREIGN KEY (`office_id`) REFERENCES `tx_office` (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_event`

```text
`id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `date_start` datetime DEFAULT NULL,
  `date_end` datetime DEFAULT NULL,
  `location` tinytext DEFAULT NULL,
  `content` text DEFAULT NULL,
  `view_counter` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_open_registration` tinyint(1) DEFAULT NULL,
  `is_using_comingsoon` tinyint(1) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT NULL,
  `days_for_comingsoon` tinyint(2) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `is_deleted` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_import_attribute`

```text
`id` int(11) NOT NULL,
  `import_data_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL COMMENT 'column title',
  `column_index` int(11) DEFAULT NULL,
  `conversion` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `is_deleted` int(11) DEFAULT NULL,
  `deleted_at` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_import_attribute_import` (`import_data_id`)
ADD CONSTRAINT `FK_tx_import_attribute_import` FOREIGN KEY (`import_data_id`) REFERENCES `tx_import_data` (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_import_data`

```text
`id` int(11) NOT NULL,
  `modul_type` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `row_start` int(11) DEFAULT NULL,
  `row_end` int(11) DEFAULT NULL,
  `file_name` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `is_deleted` int(11) DEFAULT NULL,
  `deleted_at` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_income`

```text
`id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_migration`

```text
`version` varchar(180) NOT NULL,
  `apply_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`version`)
```

### `tx_notification`

```text
`id` bigint(11) NOT NULL,
  `notification_type` int(11) DEFAULT NULL,
  `reference` int(11) DEFAULT NULL,
  `url` varchar(200) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `notify_from` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `approval_status` int(11) DEFAULT NULL,
  `read_status` tinyint(4) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci
ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_notification_given_by` (`notify_from`),
  ADD KEY `FK_tx_notification_given_to` (`user_id`),
  ADD KEY `FK_tx_notification_approval` (`approval_status`)
MODIFY `id` bigint(11) NOT NULL AUTO_INCREMENT
```

### `tx_occupation`

```text
`id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_office`

```text
`id` int(11) NOT NULL,
  `unique_id` varchar(15) DEFAULT NULL,
  `token` varchar(5) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `phone_number` varchar(100) DEFAULT NULL,
  `fax_number` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `web` varchar(100) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `latitude` varchar(100) DEFAULT NULL,
  `longitude` varchar(100) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `google_plus` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `twitter` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `is_deleted` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_page`

```text
`id` int(11) NOT NULL,
  `page_type` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `file_name` varchar(200) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `is_deleted` int(11) DEFAULT NULL,
  `deleted_at` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_profile`

```text
`user_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `public_email` varchar(255) DEFAULT NULL,
  `gravatar_email` varchar(255) DEFAULT NULL,
  `gravatar_id` varchar(32) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `timezone` varchar(40) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `file_name` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci
ADD PRIMARY KEY (`user_id`)
ADD CONSTRAINT `fk_profile_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`) ON DELETE CASCADE
MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_religion`

```text
`id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_residence`

```text
`id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_semester`

```text
`id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_session`

```text
`id` char(32) NOT NULL,
  `expire` int(11) DEFAULT NULL,
  `data` longblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci
ADD PRIMARY KEY (`id`)
```

### `tx_site_link`

```text
`id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `url` varchar(200) DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `is_deleted` int(11) DEFAULT NULL,
  `deleted_at` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_social_account`

```text
`id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `provider` varchar(255) NOT NULL,
  `client_id` varchar(255) NOT NULL,
  `code` varchar(32) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `data` text DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci
ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_social_account_provider_client_id` (`provider`,`client_id`),
  ADD UNIQUE KEY `idx_social_account_code` (`code`),
  ADD KEY `fk_social_account_user` (`user_id`)
ADD CONSTRAINT `fk_social_account_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`) ON DELETE CASCADE
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_staff`

```text
`id` int(11) NOT NULL,
  `office_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `employment_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `initial` varchar(10) NOT NULL,
  `identity_number` varchar(100) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `gender_status` int(11) DEFAULT NULL,
  `active_status` int(11) DEFAULT NULL,
  `address` tinytext DEFAULT NULL,
  `asset_name` varchar(200) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `is_deleted` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci
ADD PRIMARY KEY (`id`),
  ADD KEY `FK_tx_staff_gender` (`gender_status`),
  ADD KEY `FK_tx_staff_role` (`employment_id`),
  ADD KEY `Fk_staff_office` (`office_id`),
  ADD KEY `Fk_staff_user` (`user_id`)
ADD CONSTRAINT `FK_tx_staff_employment` FOREIGN KEY (`employment_id`) REFERENCES `tx_employment` (`id`),
  ADD CONSTRAINT `Fk_staff_office` FOREIGN KEY (`office_id`) REFERENCES `tx_office` (`id`),
  ADD CONSTRAINT `Fk_staff_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_token`

```text
`user_id` int(11) DEFAULT NULL,
  `code` varchar(32) NOT NULL,
  `type` smallint(6) NOT NULL,
  `created_at` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci
ADD UNIQUE KEY `idx_token_user_id_code_type` (`user_id`,`code`,`type`)
ADD CONSTRAINT `fk_token_user` FOREIGN KEY (`user_id`) REFERENCES `tx_user` (`id`) ON DELETE CASCADE
```

### `tx_transportation`

```text
`id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `verlock` bigint(20) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
ADD PRIMARY KEY (`id`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

### `tx_user`

```text
`id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(60) NOT NULL,
  `auth_key` varchar(32) NOT NULL,
  `unconfirmed_email` varchar(255) DEFAULT NULL,
  `registration_ip` varchar(45) DEFAULT NULL,
  `flags` int(11) NOT NULL DEFAULT 0,
  `confirmed_at` int(11) DEFAULT NULL,
  `blocked_at` int(11) DEFAULT NULL,
  `updated_at` int(11) NOT NULL,
  `created_at` int(11) NOT NULL,
  `last_login_at` int(11) DEFAULT NULL,
  `auth_tf_key` varchar(16) DEFAULT NULL,
  `auth_tf_enabled` tinyint(1) DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL,
  `verlock` int(11) DEFAULT NULL,
  `uuid` varchar(36) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci
ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_user_username` (`username`),
  ADD UNIQUE KEY `idx_user_email` (`email`)
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT
```

## Other snapshot coverage

These differences describe repository artifacts. An absent table in a mirror or an older dump does not establish that a deployed database lacks it.

### `assets/sql/01-main/yii2-enrolment13.sql`

- Tables exclusive relative to the designated dev schema: tx_album, tx_archive, tx_archive_category, tx_area, tx_author, tx_blog, tx_category, tx_customer, tx_feature, tx_lookup, tx_measure, tx_note, tx_note_type, tx_page_type, tx_photo, tx_pricing, tx_pricing_detail, tx_product, tx_product_feature, tx_product_image, tx_product_type, tx_quote, tx_ranking, tx_subscriber, tx_tag, tx_theme, tx_theme_detail, tx_village.
- Designated tables absent here: tx_applicant_standing, tx_asset, tx_asset_category.

Column differences (includes inline auto-increment and DDL spelling differences).

- `tx_applicant` designated only deleted_at, deleted_by, office_id, uuid / changed definitions created_at, date_birth, date_final, id, updated_at.
- `tx_applicant_almamater` designated only deleted_at, deleted_by, office_id, uuid / changed definitions created_at, date_graduation, id, updated_at.
- `tx_applicant_document` designated only deleted_at, deleted_by, office_id, uuid / changed definitions created_at, id, updated_at.
- `tx_applicant_family` designated only deleted_at, deleted_by, office_id, uuid / changed definitions created_at, date_birth, id, updated_at.
- `tx_applicant_grade` designated only deleted_at, deleted_by, office_id, uuid / changed definitions created_at, id, updated_at.
- `tx_auth_assignment` changed definitions created_at, item_name, user_id.
- `tx_auth_item` changed definitions description, name, rule_name, updated_at.
- `tx_auth_item_child` changed definitions child, parent.
- `tx_auth_rule` changed definitions name, updated_at.
- `tx_counter` designated only uuid.
- `tx_course` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_dashblock` changed definitions id, status, weight.
- `tx_document` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_educational_stage` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_employment` designated only office_id, uuid / changed definitions created_at, deleted_at, id, updated_at.
- `tx_event` designated only days_for_comingsoon, is_active, uuid / changed definitions created_at, date_end, date_start, deleted_at, id, is_using_comingsoon, updated_at.
- `tx_import_attribute` changed definitions id, verlock.
- `tx_import_data` changed definitions id, verlock.
- `tx_income` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_migration` changed definitions apply_time.
- `tx_notification` changed definitions id, verlock.
- `tx_occupation` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_office` designated only unique_id, uuid / changed definitions created_at, deleted_at, id, updated_at.
- `tx_page` older only page_type_id, sequence, view_counter / designated only file_name, page_type, uuid / changed definitions content, id.
- `tx_profile` changed definitions bio, file_name, gravatar_email, gravatar_id, location, name, public_email, timezone, user_id, website.
- `tx_religion` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_residence` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_semester` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_session` changed definitions data.
- `tx_site_link` changed definitions id, verlock.
- `tx_social_account` changed definitions client_id, code, created_at, data, email, id, provider, username.
- `tx_staff` older only facebook, file_name, google_plus, instagram, twitter / designated only asset_name, office_id, user_id, uuid / changed definitions created_at, deleted_at, id, updated_at.
- `tx_token` changed definitions code, created_at.
- `tx_transportation` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_user` designated only deleted_at, deleted_by, uuid, verlock / changed definitions auth_key, auth_tf_key, email, id, password_hash, registration_ip, unconfirmed_email, username.

### `assets/sql/01-main/zttrhcuc_psb.sql`

- Tables exclusive relative to the designated dev schema: tx_academic_year, tx_album, tx_archive, tx_area, tx_author, tx_blog, tx_category, tx_comment, tx_customer, tx_feature, tx_lookup, tx_measure, tx_note, tx_note_type, tx_page_type, tx_photo, tx_pricing, tx_pricing_detail, tx_product, tx_product_feature, tx_product_image, tx_product_type, tx_quote, tx_ranking, tx_subscriber, tx_tag, tx_theme, tx_theme_detail, tx_village.
- Designated tables absent here: tx_asset, tx_asset_category, tx_site_link.

Column differences (includes inline auto-increment and DDL spelling differences).

- `tx_applicant` designated only deleted_at, deleted_by, event_id, family_card_number, head_circle, office_id, uuid / changed definitions birth_certificate_number, created_at, date_birth, date_final, updated_at, verlock.
- `tx_applicant_almamater` designated only deleted_at, deleted_by, event_id, office_id, uuid / changed definitions created_at, date_graduation, updated_at, verlock.
- `tx_applicant_document` designated only deleted_at, deleted_by, event_id, office_id, uuid / changed definitions created_at, updated_at, verlock.
- `tx_applicant_family` designated only deleted_at, deleted_by, event_id, office_id, uuid / changed definitions created_at, date_birth, updated_at, verlock.
- `tx_applicant_grade` designated only deleted_at, deleted_by, event_id, office_id, uuid / changed definitions created_at, updated_at, verlock.
- `tx_applicant_standing` changed definitions verlock.
- `tx_auth_assignment` changed definitions created_at, item_name, user_id.
- `tx_auth_item` changed definitions description, name, rule_name, updated_at.
- `tx_auth_item_child` changed definitions child, parent.
- `tx_auth_rule` changed definitions name, updated_at.
- `tx_counter` designated only uuid / changed definitions verlock.
- `tx_course` designated only deleted_at, deleted_by, uuid / changed definitions created_at, updated_at, verlock.
- `tx_dashblock` changed definitions status.
- `tx_document` designated only deleted_at, deleted_by, uuid / changed definitions created_at, updated_at, verlock.
- `tx_educational_stage` designated only deleted_at, deleted_by, uuid / changed definitions created_at, updated_at, verlock.
- `tx_employment` designated only office_id, uuid / changed definitions created_at, deleted_at, updated_at, verlock.
- `tx_event` designated only days_for_comingsoon, is_active, is_open_registration, is_using_comingsoon, uuid / changed definitions created_at, date_end, date_start, deleted_at, updated_at, verlock.
- `tx_import_attribute` changed definitions verlock.
- `tx_import_data` changed definitions verlock.
- `tx_income` designated only deleted_at, deleted_by, uuid / changed definitions created_at, updated_at, verlock.
- `tx_migration` changed definitions apply_time.
- `tx_notification` changed definitions verlock.
- `tx_occupation` designated only deleted_at, deleted_by, uuid / changed definitions created_at, updated_at, verlock.
- `tx_office` designated only unique_id, uuid / changed definitions created_at, deleted_at, updated_at, verlock.
- `tx_page` older only page_type_id, sequence, view_counter / designated only file_name, page_type, uuid / changed definitions content, verlock.
- `tx_profile` changed definitions bio, file_name, gravatar_email, gravatar_id, location, name, public_email, timezone, website.
- `tx_religion` designated only deleted_at, deleted_by, uuid / changed definitions created_at, updated_at, verlock.
- `tx_residence` designated only deleted_at, deleted_by, uuid / changed definitions created_at, updated_at, verlock.
- `tx_semester` designated only deleted_at, deleted_by, uuid / changed definitions created_at, updated_at, verlock.
- `tx_session` changed definitions data.
- `tx_social_account` changed definitions client_id, code, created_at, data, email, provider, username.
- `tx_staff` older only facebook, file_name, google_plus, instagram, twitter / designated only asset_name, office_id, user_id, uuid / changed definitions created_at, deleted_at, initial, updated_at, verlock.
- `tx_token` changed definitions code, created_at.
- `tx_transportation` designated only deleted_at, deleted_by, uuid / changed definitions created_at, updated_at, verlock.
- `tx_user` designated only deleted_at, deleted_by, uuid, verlock / changed definitions auth_key, auth_tf_enabled, auth_tf_key, email, password_hash, registration_ip, unconfirmed_email, username.

### `assets/sql/02-theme-lawyer/theme.sql`

- Tables exclusive relative to the designated dev schema: tx_content, tx_theme.
- Designated tables absent here: tx_applicant, tx_applicant_almamater, tx_applicant_document, tx_applicant_family, tx_applicant_grade, tx_applicant_standing, tx_asset, tx_asset_category, tx_auth_assignment, tx_auth_item, tx_auth_item_child, tx_auth_rule, tx_counter, tx_course, tx_dashblock, tx_document, tx_educational_stage, tx_employment, tx_event, tx_import_attribute, tx_import_data, tx_income, tx_migration, tx_notification, tx_occupation, tx_office, tx_page, tx_profile, tx_religion, tx_residence, tx_semester, tx_session, tx_site_link, tx_social_account, tx_staff, tx_token, tx_transportation, tx_user.

### `assets/sql/yii2-enrolment13.sql`

- Tables exclusive relative to the designated dev schema: tx_album, tx_archive, tx_archive_category, tx_area, tx_author, tx_blog, tx_category, tx_customer, tx_feature, tx_measure, tx_note, tx_note_type, tx_page_type, tx_photo, tx_pricing, tx_pricing_detail, tx_product, tx_product_feature, tx_product_image, tx_product_type, tx_quote, tx_ranking, tx_subscriber, tx_tag, tx_theme, tx_theme_detail, tx_village.
- Designated tables absent here: tx_applicant_standing, tx_asset, tx_asset_category.

Column differences (includes inline auto-increment and DDL spelling differences).

- `tx_applicant` designated only deleted_at, deleted_by, office_id, uuid / changed definitions created_at, date_birth, date_final, id, updated_at.
- `tx_applicant_almamater` designated only deleted_at, deleted_by, office_id, uuid / changed definitions created_at, date_graduation, id, updated_at.
- `tx_applicant_document` designated only deleted_at, deleted_by, office_id, uuid / changed definitions created_at, id, updated_at.
- `tx_applicant_family` designated only deleted_at, deleted_by, office_id, uuid / changed definitions created_at, date_birth, id, updated_at.
- `tx_applicant_grade` designated only deleted_at, deleted_by, office_id, uuid / changed definitions created_at, id, updated_at.
- `tx_auth_assignment` changed definitions created_at, item_name, user_id.
- `tx_auth_item` changed definitions description, name, rule_name, updated_at.
- `tx_auth_item_child` changed definitions child, parent.
- `tx_auth_rule` changed definitions name, updated_at.
- `tx_counter` designated only uuid.
- `tx_course` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_dashblock` changed definitions id, status, weight.
- `tx_document` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_educational_stage` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_employment` designated only office_id, uuid / changed definitions created_at, deleted_at, id, updated_at.
- `tx_event` designated only is_active, uuid / changed definitions created_at, date_end, date_start, deleted_at, id, updated_at.
- `tx_import_attribute` changed definitions id, verlock.
- `tx_import_data` changed definitions id, verlock.
- `tx_income` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_migration` changed definitions apply_time.
- `tx_notification` changed definitions id, verlock.
- `tx_occupation` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_office` designated only unique_id, uuid / changed definitions created_at, deleted_at, id, updated_at.
- `tx_page` older only page_type_id, sequence, view_counter / designated only file_name, page_type, uuid / changed definitions content, id.
- `tx_profile` changed definitions bio, file_name, gravatar_email, gravatar_id, location, name, public_email, timezone, user_id, website.
- `tx_religion` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_residence` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_semester` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_session` changed definitions data.
- `tx_site_link` changed definitions id, verlock.
- `tx_social_account` changed definitions client_id, code, created_at, data, email, id, provider, username.
- `tx_staff` older only facebook, file_name, google_plus, instagram, twitter / designated only asset_name, office_id, user_id, uuid / changed definitions created_at, deleted_at, id, updated_at.
- `tx_token` changed definitions code, created_at.
- `tx_transportation` designated only deleted_at, deleted_by, uuid / changed definitions created_at, id, updated_at.
- `tx_user` designated only deleted_at, deleted_by, uuid, verlock / changed definitions auth_key, auth_tf_key, email, id, password_hash, registration_ip, unconfirmed_email, username.

### `assets/sql/zttrhcuc_psb.sql`

- Tables exclusive relative to the designated dev schema: none.
- Designated tables absent here: none.
