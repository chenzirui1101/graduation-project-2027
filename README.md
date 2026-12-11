# 微商城 WeiShop

一个前后端分离的 PC 端商城项目，根据 `.doc` 中的需求文档实现。商城前端使用 Vue 3 + TypeScript + Ant Design Vue（antdv-next）+ Tailwind CSS，后端使用 Laravel 11 + MySQL 8，管理后台基于 H-ui.admin 模板开发。

## 功能清单

- 用户：登录、注册、登录状态持久化、退出登录、个人中心
- 首页：轮播图、分类快捷入口、功能菜单、热卖推荐
- 分类：一级分类切换、二级分类展示、分类热销商品
- 商品：商品列表（分类筛选 / 关键词搜索 / 加载更多 / 价格排序）、商品详情（相册、库存、数量、加入购物车、立即购买）
- 购物车：本地持久化、库存同步、勾选 / 全选、数量调整、删除、合计、去结算
- 订单：确认订单、收货地址选择、订单备注、创建订单、订单列表、订单详情、取消订单、模拟支付
- 收货地址：列表、新增、编辑、删除、默认地址、下单时选择地址
- 消息中心：店铺消息、系统通知（前端静态数据）
- 管理后台：后台登录、图库管理、分类管理、商品管理、回收站、角色管理、权限管理（菜单 + 接口 RBAC）

## 界面预览

| 首页 | 商品分类 |
| --- | --- |
| ![首页](docs/screenshots/home.jpg) | ![商品分类](docs/screenshots/category.jpg) |

| 商品详情 | 购物车 |
| --- | --- |
| ![商品详情](docs/screenshots/goods-detail.jpg) | ![购物车](docs/screenshots/cart.jpg) |

| 订单列表 | 个人中心 |
| --- | --- |
| ![订单列表](docs/screenshots/order-list.jpg) | ![个人中心](docs/screenshots/user.jpg) |

## 技术栈

| 端 | 技术 |
| --- | --- |
| 前端 | Vue 3、TypeScript、Vite 8、antdv-next、Tailwind CSS 4、Pinia、Vue Router、Axios |
| 管理后台 | H-ui.admin、jQuery、Layer、原生 HTML/CSS |
| 后端 | PHP 8.2+、Laravel 11、MySQL 8.0、Eloquent |

## 目录结构

```
graduation-project-2027
├── .doc                      # 需求文档
├── backend                   # Laravel 11 后端
│   ├── app/Http/Controllers/Api       # 商城前台 API 控制器
│   ├── app/Http/Controllers/Api/Admin # 管理后台 API 控制器
│   ├── app/Http/Middleware            # token 登录、管理员认证与权限中间件
│   ├── app/Models                     # 模型
│   ├── app/Support                    # 统一响应
│   ├── database/migrations            # 数据表（含角色、权限、图库）
│   ├── database/seeders               # 演示数据与管理员权限数据
│   ├── public/admin                   # H-ui.admin 管理后台页面
│   └── routes/api.php                 # 前台 / 后台 API 路由
└── frontend                  # Vue 3 前端
    ├── public/images|icon         # 图片素材
    └── src
        ├── api/<模块>             # index.ts / mock.ts / model.d.ts
        ├── components             # 公共组件与布局
        ├── router                 # 路由
        ├── stores                 # Pinia（token / user / cart）
        └── views/<页面>           # index.vue / data.ts
```

## 快速开始

### 环境要求

- Node.js 20+、npm
- PHP 8.2+（需要 `pdo_mysql`、`fileinfo`、`mbstring`、`openssl`、`curl`、`zip` 扩展）
- Composer
- MySQL 8.0

### 1. 启动后端

```bash
cd backend

# 安装依赖
composer install

# 首次运行：复制 .env.example 为 .env，并修改数据库配置
# DB_DATABASE=laravel
# DB_USERNAME=laravel_root
# DB_PASSWORD=你的数据库密码

# 生成应用密钥
php artisan key:generate

# 建表并写入演示数据
php artisan migrate:fresh --seed

# 启动服务
php artisan serve --host=127.0.0.1 --port=8000
```

> 请先在 MySQL 中创建数据库 `laravel`（字符集 `utf8mb4`），并确保 `.env` 中的账号密码可登录。

#### Windows / phpstudy 启动示例

如果系统默认 `php` 指向 8.0，请使用 phpstudy 中 8.2 的完整路径：

```powershell
$php = 'D:\phpstudy_pro\Extensions\php\php8.2.9nts\php.exe'
& $php artisan migrate:fresh --seed
& $php artisan serve --host=127.0.0.1 --port=8000
```

### 2. 启动前端

```bash
cd frontend

npm install
npm run dev
```

打开终端提示的地址（默认 `http://127.0.0.1:5173`）。Vite 已配置 `/api` 代理到 `http://127.0.0.1:8000`，无需额外配置跨域。

生产构建：

```bash
npm run build
```

### 3. 访问管理后台

后端启动后直接访问 [http://127.0.0.1:8000/admin/login.html](http://127.0.0.1:8000/admin/login.html)，管理后台页面由 Laravel 直接提供，与 API 同源，无需额外启动服务。

| 账号 | 密码 | 角色 |
| --- | --- | --- |
| `admin` | `123456` | 超级管理员 |

管理后台基于 H-ui.admin，包含图库管理、分类管理、商品管理、回收站、角色管理、权限管理。`AdminSeeder` 会初始化菜单/操作权限节点、超级管理员与运营管理员两个角色。

### 演示账号

商城前台演示账号：

| 用户名 | 密码 |
| --- | --- |
| `demo` | `123456` |

也可以在前端注册新账号。

## API 约定

后端统一返回：

```json
{
  "code": 1,
  "data": {},
  "msg": "",
  "errors": []
}
```

| code | 含义 |
| --- | --- |
| 1 | 成功 |
| 0 | 未登录 / 登录过期 |
| 400 | 表单校验失败（`errors` 为错误信息数组） |
| 2 | 业务错误 |

登录成功后返回 `session_id`，前端保存在 `localStorage`，并在后续请求的请求头 `user` 中携带。

管理后台接口统一前缀 `/api/admin`，登录成功返回 `token`，同样通过请求头 `user` 携带（兼容 `Authorization: Bearer`）。后台接口会校验账号 `is_admin = 1` 并按角色的菜单/操作权限做二次校验，未登录返回 `code = 0`，无操作权限返回 `code = 2`。

### 接口列表

| 方法 | 路径 | 说明 | 登录 |
| --- | --- | --- | --- |
| GET | `/api/imglist` | 首页轮播图 | 否 |
| GET | `/api/category` | 分类树（含二级分类） | 否 |
| GET | `/api/goodslist` | 商品列表（`category_id`、`last_id`、`keyword`） | 否 |
| GET | `/api/goodsinfo` | 商品详情（`id`） | 否 |
| GET | `/api/shopcart` | 根据商品 ID 批量获取商品（`ids`） | 否 |
| POST | `/api/login` | 登录 | 否 |
| POST | `/api/register` | 注册 | 否 |
| GET | `/api/user` | 当前用户信息 | 是 |
| POST | `/api/logout` | 退出登录 | 是 |
| GET | `/api/address` | 收货地址列表 | 是 |
| GET | `/api/address/edit` | 地址详情（`id`） | 是 |
| GET | `/api/address/def` | 默认/指定地址（`id` 可选） | 是 |
| POST | `/api/address/save` | 新增 / 保存地址 | 是 |
| POST | `/api/address/del` | 删除地址 | 是 |
| POST | `/api/order/create` | 创建订单 | 是 |
| GET | `/api/order/list` | 订单列表 | 是 |
| GET | `/api/order/show` | 订单详情（`id`） | 是 |
| POST | `/api/order/cancel` | 取消订单 | 是 |
| POST | `/api/order/pay` | 模拟支付 | 是 |

### 管理后台接口（`/api/admin`，均需管理员登录）

| 方法 | 路径 | 说明 |
| --- | --- | --- |
| POST | `/api/admin/login` | 管理员登录（返回 `token`） |
| GET | `/api/admin/me` | 当前管理员信息、角色、权限与菜单 |
| POST | `/api/admin/logout` | 退出登录 |
| GET | `/api/admin/permissions` | 权限节点树 |
| POST | `/api/admin/permissions/save` | 新增 / 编辑权限 |
| POST | `/api/admin/permissions/delete` | 删除权限 |
| GET | `/api/admin/roles` | 角色列表（含权限 ID） |
| POST | `/api/admin/roles/save` | 新增 / 编辑角色并分配权限 |
| POST | `/api/admin/roles/delete` | 删除角色 |
| GET | `/api/admin/galleries` | 图库列表（分页 / 关键词） |
| POST | `/api/admin/galleries/upload` | 上传图片（multipart，字段 `file`） |
| POST | `/api/admin/galleries/delete` | 删除图库图片（`ids` 数组） |
| GET | `/api/admin/categories` | 分类树与管理列表 |
| POST | `/api/admin/categories/save` | 新增 / 编辑分类 |
| POST | `/api/admin/categories/delete` | 删除分类 |
| GET | `/api/admin/goods` | 商品列表（分页 / 分类 / 状态 / 关键词） |
| GET | `/api/admin/goods/show` | 商品详情（`id`，含相册） |
| POST | `/api/admin/goods/save` | 新增 / 编辑商品（含相册） |
| POST | `/api/admin/goods/status` | 商品上下架 |
| POST | `/api/admin/goods/delete` | 删除商品（软删除进回收站） |
| GET | `/api/admin/recycle/goods` | 回收站商品列表 |
| POST | `/api/admin/recycle/goods/restore` | 还原商品 |
| POST | `/api/admin/recycle/goods/force-delete` | 彻底删除商品 |

## Mock 开关

每个接口模块都包含 `index.ts`、`mock.ts`、`model.d.ts`。在 `src/api/<模块>/index.ts` 顶部：

```ts
// Mock 开关：true 使用 mock 数据，false 请求 Laravel 后端
const USE_MOCK = false
```

将 `USE_MOCK` 改为 `true` 即可在不启动后端的情况下使用本地 mock 数据调试页面。

## 开发说明

- 图片使用相对路径（如 `/images/top1.jpg`），前端 `public` 与 `backend/public` 下都保留了素材。
- 购物车、登录状态均保存在浏览器 `localStorage`。
- 商品详情内容支持 HTML；订单创建时会校验库存并在事务中扣减库存，取消订单会恢复库存。
- 后端登录令牌为自定义 token（`user_tokens` 表），通过请求头 `user` 传递，未使用 Laravel Session / Sanctum。
- 管理员与商城用户共用 `users` 表，`is_admin = 1` 表示后台管理员，`role_id` 关联角色；角色与权限通过 `roles`、`permissions`、`role_permission` 三张表维护。
- 商品删除为软删除（`deleted_at`），商城前台自动过滤，管理后台可在回收站还原或彻底删除。
- 图库图片保存在 `backend/public/uploads/gallery`，单张限制 5MB，支持 jpg/png/gif/webp；被商品引用的图片禁止删除。
