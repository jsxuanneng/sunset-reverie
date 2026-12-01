# SunsetReverie

高性能 WordPress 主题基座，基于 Underscores 精简而来。

## 当前状态

- 只加载一个编译后的 `style.css`，主题自身零 JS
- 零 JS 移动端导航：`details` + `summary`
- 移除评论、侧边栏、Customizer、Jetpack、WooCommerce、RTL 兼容代码
- `functions.php` 只做模块加载，功能拆分到 `inc/`
- 使用系统字体栈，无字体请求

## 模块

- `inc/setup.php`：主题支持、菜单、内容宽度
- `inc/enqueue.php`：资源加载与 `wp_head` 清理
- `inc/template-tags.php`：模板复用标签

## 开发命令

```bash
npm install
npm run dev
npm run build
```

`dev` 监听 SCSS 变化，`build` 生成压缩后的 `style.css`。

## 后续阶段

按 `docs/03-极致性能自写主题方案.md` 继续实现：
产品 CPT、ACF 字段、Polylang 适配、JSON-LD、首页/产品/联系模板、性能预算验收。
