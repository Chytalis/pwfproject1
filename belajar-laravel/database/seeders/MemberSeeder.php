<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['name' => 'Andi Pratama', 'member_code' => 'AGT-001', 'phone' => '081200000001', 'address' => 'Karawang'],
            ['name' => 'Budi Santoso', 'member_code' => 'AGT-002', 'phone' => '081200000002', 'address' => 'Cikampek'],
            ['name' => 'Citra Lestari', 'member_code' => 'AGT-003', 'phone' => '081200000003', 'address' => 'Purwakarta'],
            ['name' => 'Dewi Anggraini', 'member_code' => 'AGT-004', 'phone' => '081200000004', 'address' => 'Bekasi'],
            ['name' => 'Eko Wijaya', 'member_code' => 'AGT-005', 'phone' => '081200000005', 'address' => 'Subang'],
        ];

        foreach ($members as $member) {
            Member::firstOrCreate(['member_code' => $member['member_code']], $member);
        }
    }
}