# AI 协作指南

## 项目与运行基线

- 这是基于 CodeIgniter 4 的 AdminLTE 后台项目；`composer.lock` 当前锁定 `codeigniter4/framework` `4.7.7`，PHP 最低版本为 `8.2`。
- 框架源码由 Composer 安装到 `vendor/codeigniter4/framework`。`app/Config/Paths.php` 指向该目录，`public/index.php` 和根目录 `spark` 使用新版 `CodeIgniter\Boot` 启动流程。不要把仓库根目录的旧 `system/` 副本当作运行框架来修改。
- HTTP 入口是 `public/index.php`，CLI 入口是 `spark`；本地开发使用 `php spark serve`，生产环境的 Web 根目录应指向 `public/`。
- PHP 与依赖版本以 `composer.json`、`composer.lock` 为准。更新依赖时保留并提交锁文件；项目配置了官方 Packagist 源。

## 目录职责

- `app/Config/`：站点、数据库、会话、Cookie、安全过滤器、验证、显式路由及后台权限配置。
- `app/Controllers/`：HTTP 控制器；后台业务页面位于 `app/Controllers/admin/`。
- `app/Service/`：业务逻辑；管理员、菜单、角色等业务主要由 `AdminService` 处理。
- `app/Models/`：数据访问；`BaseModel` 提供通用查询构造器封装。
- `app/Views/admin/`：AdminLTE 页面模板；`app/Libraries/`：树形菜单、面包屑等辅助组件。
- `public/assets/`：静态资源；`writable/`：运行时缓存、日志和本地文件会话。
- `data/ci4_adminlte.sql`：现有数据库导入脚本。当前项目没有应用层 Migration/Seeder 流程，不要把 SQL 导入描述成迁移命令。

## 请求与控制器

1. 在 `app/Config/Routes.php` 显式注册每个 URL，并按语义区分 HTTP 方法：页面/查询使用 `GET`，创建、修改、删除和状态切换使用 `POST`。`app/Config/Routing.php` 已关闭自动路由；只新增控制器方法而不注册路由不会生效。
2. 需要后台登录和权限校验的控制器继承 `App\Controllers\admin\AdminController`，构造函数遵循现有模式并调用 `parent::__construct()`。该类通过 `MemberController`/`BackendController` 加载登录态、菜单和权限；登录入口 `ManageController` 是单独的公开控制器。
3. 控制器负责 HTTP 参数、验证、调用 Service 和选择页面/JSON 响应；业务规则及跨模型操作放在 `app/Service/`，不要把 SQL/业务流程堆进视图。
4. 复用 `app/Config/Validation.php` 中的规则，使用请求对象读取输入（例如 `$this->request->getPost()`），不要直接信任客户端字段。
5. `jsonMessage($status, $message, $data)` 输出 JSON 后会立即 `exit`，调用后不要依赖后续语句继续执行。

## 路由权限与后台菜单

- `app/Config/Routes.php` 定义 URL 与控制器方法；`app/Config/Aci.php` 还维护后台权限/菜单可选的模块、控制器和方法清单。新增后台操作时，按需要同时更新两处。
- URL 的路由定义、前端 Ajax URL、HTTP 方法和控制器读取的 URI/表单参数必须一致。删除、修改、退出等有副作用的操作不能用 `GET`。
- `app/Controllers/admin/AdminController.php` 中包含后台控制器基类层级；不要只改权限菜单清单而遗漏实际路由或授权检查。

## CSRF、会话与表单

- `app/Config/Filters.php` 全局启用了 `csrf`；安全参数在 `app/Config/Security.php`。所有写请求都必须携带有效 token。
- 普通 POST 表单在 `<form>` 中加入 `<?= csrf_field() ?>`。后台 Ajax 请求使用 `app/Views/admin/public/header.php` 的 CSRF 请求头配置；登录页使用 `app/Views/admin/login_public/footer.php` 的配置。新页面应复用这些公共模板。
- CSRF token 当前不按请求轮换，便于同一页面连续 Ajax 提交。若更改为请求后轮换，必须同步更新浏览器端 token，否则后续 Ajax 会被拒绝。
- 会话配置在 `app/Config/Session.php`：使用 `.env` 的 `session.driver`/`session.savePath` 指定驱动；`.env.example` 默认选文件会话，Redis 环境可显式切换。Cookie 在 `app/Config/Cookie.php`，生产 HTTPS 应设置 `cookie.secure = true`。

## 配置与敏感信息

- 从 `.env.example` 复制为本地 `.env`，配置 `app.baseURL`、`database.default.*`。真实 `.env` 被 `.gitignore` 忽略，不要提交密码、密钥或凭据。
- 数据库驱动默认 MySQLi，字符集为 `utf8mb4`；首次使用需创建数据库并导入 `data/ci4_adminlte.sql`。
- 七牛参数通过 `qiniu.accessKey`、`qiniu.secretKey`、`qiniu.bucket`、`qiniu.domainUrl` 配置；没有凭据时图片上传不可用。加密密钥由 `encryption.key` 提供，生产环境需生成唯一密钥。
- SQL 中可能包含历史演示管理员数据。部署后立即轮换管理员口令；新密码使用 `password_hash`，旧版双重 MD5 仅为兼容现有账号，并在成功登录后迁移。不要重新引入 MD5 密码存储。
- 图片上传服务只接受服务器识别的 JPG/PNG/GIF，限制单文件 `5 MB` 和像素数，并以随机对象名上传；不要使用客户端文件名或扩展名作为可信依据。

## 开发与验证

```sh
composer install
php spark routes
php spark serve
composer test
composer check-platform-reqs
```

- PHPUnit 配置在 `phpunit.xml.dist`，应用测试放在 `tests/`；新增业务逻辑时为成功、失败和兼容路径补测试。
- 修改路由/过滤器后运行 `php spark routes`；修改 PHP 依赖后运行 `composer validate` 与 `composer check-platform-reqs`。
- 视图输出用户或数据库内容时使用 `esc($value)`；新写代码遵循附近文件的命名、缩进和现有 Controller → Service → Model 分层。