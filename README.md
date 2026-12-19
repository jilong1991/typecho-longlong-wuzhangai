# Typecho 龙龙无障碍优化版

基于 **Typecho 1.2.1** 的整站一键安装包，主题为 **Simplecho 深色版**，针对读屏软件（NVDA / 争渡 / 保益 / TalkBack）做了无障碍优化。

## 这个包里有什么

- Typecho 1.2.1 官方程序（含 `install.php`）
- 主题 `Simplecho-master`：深色配色，安装时自动设为默认主题，装完即是深色站点
- `localcdn/` 本地 CDN 镜像：页面所有静态资源走本地，不依赖外网 jsDelivr
- 文章、分类、评论数据已清空，装完是干净站点

## 无障碍优化点

1. **Alt+X / Alt+Z 全文快捷跳转**（`js/skip-heading.js`）：读屏用户不靠鼠标也能快速在页面结构之间移动焦点。
   - 文章页：按 `Alt+X` 在「文章标题 → 正文 → 评论区」之间循环前后跳；按 `Alt+Z` 在「导航菜单 → 标题 → 评论框」之间循环。加 `Shift` 可反向。
   - 列表页：`Alt+X` 在文章链接之间跳，`Alt+Z` 在导航菜单里跳。
   - 焦点会自动滚入可视区（`block: center`），不会跳到屏幕外。
2. 装饰性图标统一 `aria-hidden="true"`，避免读屏把图标字符当正文念出来。
3. 搜索按钮补齐 `aria-label="搜索文章"`、`aria-controls`、`aria-expanded`。
4. 导航栏折叠按钮补齐 `aria-label="导航菜单"`、`aria-controls`、`aria-expanded`。
5. 搜索表单标注 `role="search"`。
6. 头像 `<img>` 补 `alt`（页头头像、评论头像）。
7. 底栏社交图标加 `visually-hidden` 文字标签：邮件 / 微信 / QQ / 抖音 / GitHub。
8. 分类、标签前的 `#` 标记加 `aria-hidden`，读屏只念分类名。

## 安装步骤

1. 把整个目录上传到网站根目录
2. 浏览器访问 `/install.php`，按提示填数据库信息
3. 安装完成后自动启用深色主题，无需再进后台手动设置

> **注意**：`localcdn/` 目录必须与 `index.php` 同级放在根目录，否则页面样式会丢失。

## 环境要求

- PHP 7.2 及以上（推荐 8.x）
- MySQL / MariaDB
- 环境要求与 Typecho 1.2.1 官方一致

## 换配色

主题自带多套配色，在 `assets/css/` 与 `localcdn/` 中均可找到。修改 `header.php` 里引用的 CSS 文件名即可切换：
`black.min.css` 深色 / `white.min.css` 浅色 / `green.min.css` 绿 / `gray.min.css` 灰。

## 图片上传接口（可选）

`upload-api.php` 是一个独立的小接口，让别的站点（例如 Cloudflare 上的新站）把图片直接存到本站服务器，不经过第三方图床。

- 接口地址：`https://你的域名/upload-api.php`
- 鉴权：请求头 `X-Upload-Token`，值等于文件里 `$TOKEN` 的字符串（**本仓库里是 `%%TOKEN%%` 占位，部署时换成自己的随机串**）
- 字段：`file`（multipart），只收 jpg / png / webp / gif，上限 8MB
- 落盘：`uploads/年月/随机名.ext`，返回 `{ok:true,url:"https://你的域名/uploads/..."}`
- 要求：服务器 PHP 8.x；`uploads/` 目录归属 web 用户（宝塔下一般 `www:www`）

## 许可

- Typecho 程序：Apache-2.0
- Simplecho 主题：MIT（原作者 XiaoXi，本项目在其 0.1.13 版基础上做无障碍改造）
- 无障碍改造部分：MIT
