<?php
/**
 * Template Name: WP Case Study
 */
get_header();
$seo_audit_url = 'https://terry-growth-lab.workspace-476160.chatgpt.site/services/wordpress-seo-audit?source=aeropulse-wp';
?>
<section class="section">
  <div class="container">
    <div class="breadcrumbs">
      <a href="<?php echo esc_url(home_url('/')); ?>" data-zh="首页" data-en="Home">首页</a> / <span data-zh="WP 后台与建站复盘" data-en="WP Case Study">WP 后台与建站复盘</span>
    </div>

    <div class="section-head">
      <div>
        <span class="eyebrow" data-zh="面试官专属说明 · 真实 WordPress 7.1 独立建站案例" data-en="FOR INTERVIEWERS · REAL WORDPRESS 6.7 CASE STUDY">面试官专属说明 · 真实 WordPress 7.1 独立建站案例</span>
        <h1 style="margin:0 0 8px;font-size:2rem;" data-zh="AeroPulse FPV 智能硬件官网 — 建站架构与本人负责内容" data-en="AeroPulse FPV Website — Architecture & Responsibilities">AeroPulse FPV 智能硬件官网 — 建站架构与本人负责内容</h1>
        <p data-zh="本项目由 ourship（9 年研发与独立站工程经验）独立完成从站点栏目规划、WordPress 环境搭建、自定义主题开发、插件配置、SEO 优化到静态化上线发布的全流程。" data-en="End-to-end WordPress build by ourship (9 yrs experience): IA planning, Docker WP setup, custom theme & CPT, Elementor/Yoast/CF7 stack, SEO, and deployment.">
          本项目由 ourship（9 年研发与独立站工程经验）独立完成从站点栏目规划、WordPress 环境搭建、自定义主题开发、插件配置、SEO 优化到静态化上线发布的全流程。
        </p>
      </div>
    </div>

    <div class="info-grid" style="margin-bottom:44px;">
      <div class="info-card">
        <h3 data-zh="1. 负责的页面与视觉搭建" data-en="1. Pages & Visual Design">1. 负责的页面与视觉搭建</h3>
        <p data-zh="独立规划并制作 5 大核心页面：品牌首页（Hero + 矩阵 + 旗舰精选）、产品分类筛选页（支持品类切换与实时搜索）、产品参数详情页（规格表 + 包装清单 + JSON-LD）、技术支持与固件下载页、B2B 联系询盘页；全站实现 PC 与移动端自适应及中英文一键切换。" data-en="Designed and built 5 core pages: Homepage, filterable Product Archive, Product Detail with spec table & JSON-LD, Firmware Support Center, and B2B Inquiry page with responsive PC/Mobile layout and CN/EN toggle.">
          独立规划并制作 5 大核心页面：品牌首页（Hero + 矩阵 + 旗舰精选）、产品分类筛选页（支持品类切换与实时搜索）、产品参数详情页（规格表 + 包装清单 + JSON-LD）、技术支持与固件下载页、B2B 联系询盘页；全站实现 PC 与移动端自适应及中英文一键切换。
        </p>
      </div>
      <div class="info-card">
        <h3 data-zh="2. WordPress 后台与插件体系" data-en="2. WordPress Backend & Plugins">2. WordPress 后台与插件体系</h3>
        <p data-zh="基于 WordPress 7.1 + MySQL 8.4 搭建，注册独立产品库自定义文章类型（CPT: fpv_product）与分类法（product_category），让运营无需碰代码即可上新产品；集成并配置 Elementor（可视化页面编辑）、Yoast SEO（站内 SEO 管理）与 Contact Form 7（表单插件）。" data-en="Built on WordPress 7.1 + MySQL 8.4 with Custom Post Type (fpv_product) and taxonomy for no-code product publishing, plus Elementor, Yoast SEO, and Contact Form 7.">
          基于 WordPress 7.1 + MySQL 8.4 搭建，注册独立产品库自定义文章类型（CPT: fpv_product）与分类法（product_category），让运营无需碰代码即可上新产品；集成并配置 Elementor（可视化页面编辑）、Yoast SEO（站内 SEO 管理）与 Contact Form 7（表单插件）。
        </p>
      </div>
      <div class="info-card">
        <h3 data-zh="3. 站内 SEO 与日常运维规范" data-en="3. Technical SEO & Maintenance">3. 站内 SEO 与日常运维规范</h3>
        <p data-zh="配置规范化固定链接（/%postname%/）、页面 TDK、全站图片语义化 ALT 属性、Product/Organization JSON-LD 结构化数据、XML Sitemap（/wp-sitemap.xml）与 robots.txt；提供 Docker Compose 一键复现与数据库/主题备份脚本，便于日常更新升级与故障回滚。" data-en="Configured clean permalinks, page TDK, descriptive image ALT tags, Product JSON-LD, XML Sitemap, robots.txt, and Docker Compose reproducible backup/update workflow.">
          配置规范化固定链接（/%postname%/）、页面 TDK、全站图片语义化 ALT 属性、Product/Organization JSON-LD 结构化数据、XML Sitemap（/wp-sitemap.xml）与 robots.txt；提供 Docker Compose 一键复现与数据库/主题备份脚本，便于日常更新升级与故障回滚。
        </p>
      </div>
    </div>

    <div id="seo-audit" class="info-card" style="margin-bottom:44px;">
      <span class="eyebrow" data-zh="真实服务咨询" data-en="Service enquiries">真实服务咨询</span>
      <h2 style="margin:0 0 10px;" data-zh="英文 WordPress 站点 SEO 诊断" data-en="SEO audit for your WordPress site">英文 WordPress 站点 SEO 诊断</h2>
      <p style="margin:0 0 20px;" data-zh="AeroPulse 的 FPV 商品和询盘是演示。已有英文 WordPress 站点的团队，可以向 Terry Growth Lab 申请诊断报价，沟通搜索可见性、页面结构或询盘路径。" data-en="The FPV catalog and enquiry flow are a demonstration. Teams with an English-language WordPress site can ask Terry Growth Lab for a quote to review search visibility, page structure, or the enquiry path.">
        AeroPulse 的 FPV 商品和询盘是演示。已有英文 WordPress 站点的团队，可以向 Terry Growth Lab 申请诊断报价，沟通搜索可见性、页面结构或询盘路径。
      </p>
      <a href="<?php echo esc_url($seo_audit_url); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" data-zh="申请 WordPress SEO 诊断" data-en="Request a WordPress SEO Audit">申请 WordPress SEO 诊断</a>
    </div>

    <div class="section-head" style="margin-bottom:24px;">
      <div>
        <h2 data-zh="可检查的主题实现" data-en="Theme implementation">可检查的主题实现</h2>
        <p data-zh="主题源码包含产品类型、页面模板和站内 SEO 实现。" data-en="The theme source contains the product type, page templates, and technical SEO implementation.">主题源码包含产品类型、页面模板和站内 SEO 实现。</p>
      </div>
      <a href="https://github.com/outhsics/aeropulse-fpv-wordpress/tree/main/wp-content/themes/aeropulse-fpv" target="_blank" rel="noreferrer" class="btn btn-primary" data-zh="查看主题源码" data-en="View theme source">查看主题源码</a>
    </div>

    <div class="shot-grid">
      <div class="shot-card">
        <div class="shot-caption">
          <h4 data-zh="WordPress 后台 · FPV 产品库（Custom Post Type）" data-en="WP Admin · FPV Product Catalog (CPT)">WordPress 后台 · FPV 产品库（Custom Post Type）</h4>
          <p data-zh="独立注册 fpv_product 产品文章类型与分类法，支持可视化批量编辑产品标题、分类、参数与发布状态。" data-en="Custom post type fpv_product with structured categories for effortless catalog management.">独立注册 fpv_product 产品文章类型与分类法，支持可视化批量编辑产品标题、分类、参数与发布状态。</p>
        </div>
      </div>
      <div class="shot-card">
        <div class="shot-caption">
          <h4 data-zh="WordPress 后台 · 核心插件栈（Elementor / Yoast SEO / CF7）" data-en="WP Admin · Active Plugins (Elementor / Yoast SEO / CF7)">WordPress 后台 · 核心插件栈（Elementor / Yoast SEO / CF7）</h4>
          <p data-zh="安装并启用 Elementor 页面编辑器、Yoast SEO 站内优化插件与 Contact Form 7 联系表单插件。" data-en="Installed and activated Elementor page builder, Yoast SEO, and Contact Form 7.">安装并启用 Elementor 页面编辑器、Yoast SEO 站内优化插件与 Contact Form 7 联系表单插件。</p>
        </div>
      </div>
    </div>
  </div>
</section>
<?php get_footer(); ?>
