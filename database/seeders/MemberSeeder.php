<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'npm'           => '2021001001',
                'name'          => 'Andi Pratama',
                'address'       => 'Jl. Merdeka No. 10, Jakarta',
                'phone'         => '081234567890',
                'postal_code'   => '10110',
                'prodi'         => 'S1 Sistem Informasi',
                'registered_at' => '2021-09-01',
            ],
            [
                'npm'           => '2021001002',
                'name'          => 'Siti Rahayu',
                'address'       => 'Jl. Sudirman No. 25, Bandung',
                'phone'         => '082345678901',
                'postal_code'   => '40114',
                'prodi'         => 'S1 Akuntansi',
                'registered_at' => '2021-09-01',
            ],
            [
                'npm'           => '2021001003',
                'name'          => 'Budi Santoso',
                'address'       => 'Jl. Gatot Subroto No. 5, Surabaya',
                'phone'         => '083456789012',
                'postal_code'   => '60131',
                'prodi'         => 'S1 Manajemen',
                'registered_at' => '2022-02-01',
            ],
            [
                'npm'           => '2021001004',
                'name'          => 'Dewi Anggraini',
                'address'       => 'Jl. Diponegoro No. 15, Yogyakarta',
                'phone'         => '084567890123',
                'postal_code'   => '55231',
                'prodi'         => 'S1 Teknologi Informasi',
                'registered_at' => '2022-02-01',
            ],
            [
                'npm'           => '2022001005',
                'name'          => 'Rizky Firmansyah',
                'address'       => 'Jl. Ahmad Yani No. 30, Malang',
                'phone'         => '085678901234',
                'postal_code'   => '65112',
                'prodi'         => 'D4 Bisnis Digital',
                'registered_at' => '2022-09-01',
            ],
            [
                'npm'           => '2023001006',
                'name'          => 'Maya Sari',
                'address'       => 'Jl. Pahlawan No. 5, Semarang',
                'phone'         => '086789012345',
                'postal_code'   => '50132',
                'prodi'         => 'S2 Magister Manajemen',
                'registered_at' => '2023-09-01',
            ],
            [
                'npm'           => '2023001007',
                'name'          => 'Hendra Wijaya',
                'address'       => 'Jl. Imam Bonjol No. 12, Medan',
                'phone'         => '087890123456',
                'postal_code'   => '20112',
                'prodi'         => 'S2 Magister Akuntansi',
                'registered_at' => '2023-09-01',
            ],
        ];

        foreach ($members as $data) {
            $expiresAt = Member::calculateExpiresAt($data['prodi'], $data['registered_at']);

            Member::firstOrCreate(
                ['npm' => $data['npm']],
                array_merge($data, [
                    'expires_at' => $expiresAt->toDateString(),
                    'is_active'  => true,
                ])
            );
        }
    }
}
