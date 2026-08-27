<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'مدير النظام',
                'description' => 'لديه صلاحيات كاملة على النظام',
            ],
            [
                'name' => 'trusted_agent',
                'display_name' => 'وكيل معتمد',
                'description' => 'وكيل معتمد لديه صلاحيات إضافية',
            ],
            [
                'name' => 'organization_staff',
                'display_name' => 'موظف دائرة',
                'description' => 'موظف في الدائرة المسؤولة عن القضايا',
            ],
            [
                'name' => 'delivery',
                'display_name' => 'مندوب توصيل',
                'description' => 'مسؤول عن توصيل الشحنات للعملاء',
            ],
            [
                'name' => 'customer',
                'display_name' => 'عميل',
                'description' => 'عميل عادي يقوم بإنشاء طلبات الشحن',
            ],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }

        $this->command->info('تم إنشاء الأدوار بنجاح!');
    }
}
