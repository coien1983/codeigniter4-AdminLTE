# codeigniter4-AdminLTE
codeigniter4-AdminLTE

## 安装步骤

### 运行要求
PHP `8.2` 或更高版本，以及 Composer 2。依赖由 `composer.lock` 锁定。

### 安装项目
```sh
composer install
cp .env.example .env
```

在 `.env` 中设置站点 URL、数据库连接及部署环境。真实 `.env` 已加入 `.gitignore`，不要提交数据库口令、加密密钥或第三方服务密钥。

### 配置数据库
创建 MySQL 数据库，并将 `data/ci4_adminlte.sql` 导入其中。连接配置使用 `database.default.*` 环境变量，字符集默认使用 `utf8mb4`。当前仓库提供 SQL 导入文件，尚未建立应用数据库迁移脚本。

### 其他配置
- 将 `writable/` 设置为 PHP 进程可写。
- 默认使用本地文件会话；安装 PHP Redis 扩展后可通过 `.env` 将会话驱动切换为 Redis。
- 图片上传到七牛云时，在 `.env` 配置 `qiniu.*`；未配置时上传接口会明确拒绝上传。
- 生产环境应设置 HTTPS，并将 `cookie.secure` 设为 `true`。

### 启动与检查
```sh
php spark routes
php spark serve
composer test
```

#### 配置URL重写
apache重写：
```
<IfModule mod_rewrite.c>

RewriteEngine on

RewriteCond %{REQUEST_FILENAME} !-d

RewriteCond %{REQUEST_FILENAME} !-f

RewriteRule ^(.*)$ /index.php/$1 [QSA,PT,L]

</IfModule>
```
nginx重写：
```
location / {
    if (!-f $request_filename){
        set $rule_0 1$rule_0;
    }
    if (!-d $request_filename){
        set $rule_0 2$rule_0;
    }
    if ($rule_0 = "21"){
        rewrite ^/(.*)$ /index.php?/$1 last;
    }
}
```
### 访问后台
访问 `/admin/manage/login`。导入旧 SQL 后请立即轮换历史管理员口令，不要在生产环境使用演示账号或仓库外泄露过的口令。

### 后台权限路由添加方式
新增后台页面时，需要在 `app/Config/Routes.php` 注册明确的 HTTP 方法与路由；`app/Config/Routing.php` 已关闭自动路由。若需要在后台权限/菜单管理中显示该操作，还要同步维护 `app/Config/Aci.php` 中对应的模块权限定义。

AI 协作与项目结构说明见 [`AI_GUIDE.md`](AI_GUIDE.md)。

## 其他说明
本项目采用大量的开源代码，包括CodeIgniter4，AdminLTE等等。
部分代码可能署名已被某些前辈去掉，我也没来得及去查找具体的作者。
在此，对所有用到的开源代码作者表示由衷的感谢。
关于CodeIgniter4,中文文档请移步至https://codeigniter.org.cn/

## 20200930版本更新
新闻模块集成，使用bootstrap-fileinput组件，wangEditor组件，集成图片上传七牛云。
