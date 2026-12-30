<?php

use yii\db\Migration;

class m261229_120300_seed_eduenrol_reference_data extends Migration
{
    public function safeUp(): void
    {
        $createdAt = gmdate('Y-m-d H:i:s');

        $this->batchInsert('{{%course}}', ['id', 'title', 'sequence', 'description', 'created_at', 'uuid'], [
            [1, 'Pendidikan Agama', 1, '', $createdAt, '53f93c5c-da31-5201-a365-eb742ea4a72e'],
            [2, 'Bahasa Indonesia', 2, '', $createdAt, 'd7bc680a-488c-511e-8d9e-99f681725716'],
            [3, 'Bahasa Inggris', 3, '', $createdAt, '1e19b149-8018-57a6-a360-80f3dd7f2e9c'],
            [4, 'Matematika', 4, '', $createdAt, '979b6dc1-43c1-5d0b-aee1-9e76f0959f6e'],
            [5, 'IPA', 5, 'Mapel SMP, untuk penerimaan siswa di SMA', $createdAt, '1d3ac301-9c1a-5e43-a589-1a52be287022'],
        ]);

        $this->batchInsert('{{%document}}', ['id', 'title', 'quantity', 'sequence', 'description', 'created_at', 'uuid'], [
            [1, 'Juara 1,2,3 OSN', 1, 1, 'Tingkat Provinsi/Kab/Kota Diselenggarakan oleh Kemdikbud', $createdAt, '2a88a194-7187-5776-a8e1-53def9a9c2db'],
            [2, 'Juara 1,2,3 MTQ', 1, 3, 'Tingkat Provinsi/Kab/Kota', $createdAt, '6474b282-e25f-5446-9828-6a23ce0a9e2c'],
            [3, 'Juara 1,2,3 KSM', 1, 2, 'Tingkat Provinsi/Kab/Kota Diselenggarakan oleh Kemenag', $createdAt, 'c44de56a-4907-5416-ae54-233c689e1861'],
            [4, 'Juara 1 FLS2N', 1, 4, 'Tingkat Provinsi/Kab/Kota Bidang lomba perorangan', $createdAt, 'ba436de9-b296-5b0b-86e8-6f9d103e6512'],
            [5, 'Tahfiz 5 Jus', 1, 5, '', $createdAt, 'a8845a41-ddc6-5a33-9185-41b2f98459a4'],
            [6, 'Juara 1 Lomba Karya Tulis', 1, 6, 'Tingkat Provinsi/Kab/Kota	', $createdAt, '19bc8bfd-9b5c-5128-bab7-c5e9ef3bf44a'],
        ]);

        $this->batchInsert('{{%educational_stage}}', ['id', 'title', 'sequence', 'description', 'created_at', 'uuid'], [
            [1, 'Tidak Sekolah', 1, '', $createdAt, 'b4885f1c-5b3f-5453-9cd0-fac63e2be04e'],
            [2, 'Putus SD', 2, '', $createdAt, 'dabe6548-4e3f-58e0-93c8-3ade831ca70a'],
            [3, 'SD Sederajat', 3, '', $createdAt, '67e45afc-bb1b-5b02-8c9e-841899507aae'],
            [4, 'SMP Sederajat', 4, '', $createdAt, 'bde68920-2e8a-5598-9b8e-54591be865e9'],
            [5, 'SMA Sederajat', 5, '', $createdAt, 'dbb26b57-6ddb-540c-9ca4-f62175a47bb4'],
            [6, 'D1', 6, '', $createdAt, 'b21c8cae-d946-5973-bb54-cbf74aeab3e8'],
            [7, 'D2', 7, '', $createdAt, '98c1f79c-df61-5436-8872-cc860b076630'],
            [8, 'D3', 8, '', $createdAt, 'e7a69957-6f2b-5ca1-a102-12181153cfb2'],
            [9, 'D4', 9, '', $createdAt, 'a8a44785-1b94-5580-9604-c26c7ffabdda'],
            [10, 'S1', 10, '', $createdAt, '45bc44d7-a04c-575e-a418-5f47659adb3f'],
            [11, 'S2', 11, '', $createdAt, 'ef5e5204-d9a8-5f7c-b108-7cab7ed468b8'],
            [12, 'S3', 12, '', $createdAt, '3e6b0f32-69f8-5557-a654-b1374974b6a9'],
        ]);

        $this->batchInsert('{{%income}}', ['id', 'title', 'sequence', 'description', 'created_at', 'uuid'], [
            [1, 'Kurang dari Rp. 500,000', 1, '', $createdAt, '19cfd9f4-76aa-51cd-b167-6621e3300947'],
            [2, 'Rp. 500,000 - Rp. 999.999', 2, '', $createdAt, '0af36a75-65bc-50a4-b865-10ac2f6aa513'],
            [3, 'Rp. 1.000.000 - Rp. 1.999.999', 3, '', $createdAt, '362c0668-6dd1-570f-9b1c-a573c75afe82'],
            [4, 'Rp. 2.000.000 - Rp. 4.999.999', 4, '', $createdAt, 'cbdfa18e-4dd0-5349-9650-d90afaf870dc'],
            [5, 'Rp. 5.000.000 - Rp. 20.000.000', 5, '', $createdAt, '3f6f3952-2e2f-524a-9eb5-5a225106f9b1'],
            [6, 'Lebih dari Rp. 20.000.000', 6, '', $createdAt, '683d61bc-d4c1-5b6b-a05e-da1fdc539d55'],
        ]);

        $this->batchInsert('{{%occupation}}', ['id', 'title', 'sequence', 'description', 'created_at', 'uuid'], [
            [1, 'Tidak Bekerja', 1, '', $createdAt, '4ee3bf00-8871-5662-b41f-689e951915c1'],
            [2, 'Nelayan', 2, '', $createdAt, '85db1da9-3ab3-5954-b726-5cbd8918db3c'],
            [3, 'Petani', 3, '', $createdAt, '55446193-744a-5d70-905e-2066996c5eb2'],
            [4, 'Peternak', 4, '', $createdAt, '619faa31-a789-5179-af0d-5ce01101c37f'],
            [5, 'PNS/TNI/Polri', 5, '', $createdAt, '6f58fc8d-426f-539a-a5ed-222da8bf4fbd'],
            [6, 'Karyawan Swasta', 6, '', $createdAt, '61be5197-f868-5574-b77e-087fea45475c'],
            [7, 'Pedagang Kecil', 7, '', $createdAt, 'e71d8304-4416-5f04-92b7-34a8bcf51d30'],
            [8, 'Pedagang Besar', 8, '', $createdAt, 'c0e6db64-a237-561c-a0de-2ac3c200fbf1'],
            [9, 'Wiraswasta', 9, '', $createdAt, 'd4166439-dbce-5cd8-bb2f-2ef807f9d09b'],
            [10, 'Wirausaha', 10, '', $createdAt, '5d6534fc-35de-5301-9dd6-dfe6ad085754'],
            [11, 'Buruh', 11, '', $createdAt, 'e4e81fc1-24cc-580b-80a3-c0bcf759f87b'],
            [12, 'Pensiunan', 12, '', $createdAt, '494aa354-cee2-582b-907a-5d42170fd463'],
            [13, 'Lain-lain', 13, '', $createdAt, '63c39444-9174-54f3-a12e-e931239ac39a'],
            [14, 'Meninggal Dunia', 2, '', $createdAt, 'ea4417cf-ec7f-5e75-a674-79eba2b83eac'],
        ]);

        $this->batchInsert('{{%religion}}', ['id', 'title', 'description', 'created_at', 'uuid'], [
            [1, 'Islam', '-', $createdAt, 'ac8df707-cd7c-50d4-96c9-db4badf6f255'],
            [2, 'Kristen Protestan', '-', $createdAt, '43ecc07e-2191-5a5a-9928-e2855abd2107'],
            [3, 'Kristen Katolik', '-', $createdAt, '110c24c9-7c00-5c31-b737-4ff0524ff38c'],
            [4, 'Hindu', '-', $createdAt, 'd8f45c5d-9a01-5188-838a-730aa6fbd6a0'],
            [5, 'Budha', '-', $createdAt, '3ce1c0dd-c3b4-55f1-bf50-dc35206d624c'],
            [6, 'Konghucu', '', $createdAt, '211a15a8-0848-58e5-b6fe-402e2e4c4b08'],
            [7, 'Lainnya', '', $createdAt, '1ee4110c-008d-50b8-a012-35a83752e6df'],
        ]);

        $this->batchInsert('{{%residence}}', ['id', 'title', 'description', 'created_at', 'uuid'], [
            [1, 'Bersama Orang Tua', '-', $createdAt, 'e245c34d-7565-583a-ae6c-235d66ccd86c'],
            [2, 'Bersama Wali', '-', $createdAt, '9189b056-a521-52c1-b571-acf67cadfb17'],
            [3, 'Kos', '-', $createdAt, 'ec4ca14d-64f2-5907-bc38-69be274e7043'],
            [4, 'Asrama', '-', $createdAt, '37f1f3da-8ac4-57fe-b7e8-b4a2d4e1f2e0'],
            [5, 'Panti Asuhan', '', $createdAt, 'ae03fa90-58af-59eb-8e95-ff3f1269da76'],
            [6, 'Lainnya', '', $createdAt, 'b9a23d0a-1b6c-55dd-9b21-2b29164adb1c'],
        ]);

        $this->batchInsert('{{%semester}}', ['id', 'title', 'sequence', 'description', 'created_at', 'uuid'], [
            [1, 'Semester III', 1, '', $createdAt, 'de8c3757-17c7-5b69-89f8-4e9def5f1461'],
            [2, 'Semester IV', 2, '', $createdAt, '68feecac-3d30-5ea3-94e9-d55a4eaf1bc6'],
            [3, 'Semester V', 3, '', $createdAt, 'a8cc5f03-3dc4-5510-a940-a211b6d4b14e'],
        ]);

        $this->batchInsert('{{%transportation}}', ['id', 'title', 'description', 'created_at', 'uuid'], [
            [1, 'Jalan Kaki', '', $createdAt, 'c4edbd58-9e94-5bce-a321-ad4419532a23'],
            [2, 'Kendaraan Pribadi', '', $createdAt, '9d3602d4-27da-5ec8-bc42-1a0f551399ab'],
            [3, 'Kendaraan Umum', '', $createdAt, '1e80c424-fa44-5a00-9e05-9b4d951959fa'],
            [4, 'Jemputan Sekolah', '', $createdAt, 'da2bd3ae-e075-5c20-b36b-5cb4e2715f5d'],
            [5, 'Kereta Api', '', $createdAt, '3902edb6-c4d2-5150-87a7-991342025876'],
            [6, 'Ojek', '', $createdAt, '8a65123e-8fba-54a8-8c4e-72c203959f1f'],
            [7, 'Andong', '', $createdAt, 'c49b4a57-3574-5565-b6e7-a647643a077c'],
            [8, 'Perahu', '', $createdAt, 'a598a508-74eb-5432-b505-1085416f03ba'],
            [9, 'Lainnya', '', $createdAt, '7867c296-a641-5c1c-8a7d-ee7e12b6d4bb'],
        ]);
    }

    public function safeDown(): bool
    {
        // Reference IDs may be in use by enrollment records.
        return false;
    }
}
