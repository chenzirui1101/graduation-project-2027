<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['name' => 'demo'],
            [
                'email' => 'demo@example.com',
                'password' => Hash::make('123456'),
                'avatar' => '/icon/avatar_default.png',
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $user->id, 'name' => '张三', 'tel' => '13888888888'],
            [
                'area' => '北京市-北京市-东城区',
                'detail' => '东长安街 100 号',
                'is_default' => true,
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $user->id, 'name' => '李四', 'tel' => '13999999999'],
            [
                'area' => '上海市-上海市-浦东新区',
                'detail' => '世纪大道 200 号 8 栋 501',
                'is_default' => false,
            ]
        );
    }
}
