<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['name' => '图库管理', 'code' => 'gallery', 'icon' => '&#xe613;', 'path' => 'gallery.html', 'sort' => 10],
            ['name' => '分类管理', 'code' => 'category', 'icon' => '&#xe620;', 'path' => 'category.html', 'sort' => 20],
            ['name' => '商品管理', 'code' => 'goods', 'icon' => '&#xe616;', 'path' => 'goods.html', 'sort' => 30],
            ['name' => '回收站', 'code' => 'recycle', 'icon' => '&#xe6e2;', 'path' => 'recycle.html', 'sort' => 40],
            ['name' => '角色管理', 'code' => 'role', 'icon' => '&#xe62d;', 'path' => 'role.html', 'sort' => 50],
            ['name' => '权限管理', 'code' => 'permission', 'icon' => '&#xe62e;', 'path' => 'permission.html', 'sort' => 60],
        ];

        $actions = [
            'gallery' => [
                ['name' => '上传图片', 'code' => 'gallery.upload'],
                ['name' => '删除图片', 'code' => 'gallery.delete'],
            ],
            'category' => [
                ['name' => '保存分类', 'code' => 'category.save'],
                ['name' => '删除分类', 'code' => 'category.delete'],
            ],
            'goods' => [
                ['name' => '保存商品', 'code' => 'goods.save'],
                ['name' => '商品上下架', 'code' => 'goods.status'],
                ['name' => '删除商品', 'code' => 'goods.delete'],
            ],
            'recycle' => [
                ['name' => '还原商品', 'code' => 'recycle.restore'],
                ['name' => '彻底删除', 'code' => 'recycle.delete'],
            ],
            'role' => [
                ['name' => '保存角色', 'code' => 'role.save'],
                ['name' => '删除角色', 'code' => 'role.delete'],
            ],
            'permission' => [
                ['name' => '保存权限', 'code' => 'permission.save'],
                ['name' => '删除权限', 'code' => 'permission.delete'],
            ],
        ];

        foreach ($menus as $menu) {
            $permission = Permission::updateOrCreate(
                ['code' => $menu['code']],
                [
                    'parent_id' => null,
                    'name' => $menu['name'],
                    'type' => 'menu',
                    'path' => $menu['path'],
                    'icon' => $menu['icon'],
                    'sort' => $menu['sort'],
                ]
            );

            foreach ($actions[$menu['code']] ?? [] as $index => $action) {
                Permission::updateOrCreate(
                    ['code' => $action['code']],
                    [
                        'parent_id' => $permission->id,
                        'name' => $action['name'],
                        'type' => 'action',
                        'path' => null,
                        'icon' => null,
                        'sort' => $index + 1,
                    ]
                );
            }
        }

        $superRole = Role::updateOrCreate(
            ['name' => '超级管理员'],
            ['description' => '拥有全部菜单与操作权限', 'is_super' => true]
        );

        $superRole->permissions()->sync(Permission::pluck('id')->all());

        $operatorRole = Role::updateOrCreate(
            ['name' => '运营管理员'],
            ['description' => '负责图库、分类、商品与回收站管理', 'is_super' => false]
        );

        $operatorRole->permissions()->sync(
            Permission::whereIn('code', [
                'gallery', 'gallery.upload', 'gallery.delete',
                'category', 'category.save', 'category.delete',
                'goods', 'goods.save', 'goods.status', 'goods.delete',
                'recycle', 'recycle.restore', 'recycle.delete',
            ])->pluck('id')->all()
        );

        User::updateOrCreate(
            ['name' => 'admin'],
            [
                'email' => 'admin@example.com',
                'password' => Hash::make('123456'),
                'avatar' => '/icon/avatar_default.png',
                'is_admin' => true,
                'role_id' => $superRole->id,
            ]
        );
    }
}
