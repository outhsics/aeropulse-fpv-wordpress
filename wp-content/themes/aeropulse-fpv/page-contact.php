<?php
/**
 * Template Name: Contact & Inquiry
 */
get_header();
?>
<section class="section">
  <div class="container">
    <div class="breadcrumbs">
      <a href="<?php echo esc_url(home_url('/')); ?>" data-zh="首页" data-en="Home">首页</a> / <span data-zh="联系与询盘" data-en="Contact">联系与询盘</span>
    </div>
    <div class="section-head">
      <div>
        <h1 style="margin:0 0 8px;font-size:2rem;" data-zh="B2B 询盘流程演示" data-en="B2B enquiry demo">B2B 询盘流程演示</h1>
        <p data-zh="请使用虚构姓名、示例邮箱和规格。表单只在浏览器内演示校验与回执。" data-en="Use a fictional name, example email, and sample requirements. This form demonstrates validation and confirmation in your browser.">请使用虚构姓名、示例邮箱和规格。表单只在浏览器内演示校验与回执。</p>
      </div>
    </div>

    <div class="contact-grid">
      <div class="form-panel">
        <h3 style="margin:0 0 18px;" data-zh="填写一条示例询盘" data-en="Try a sample enquiry">填写一条示例询盘</h3>
        <form id="ap-inquiry-form">
          <div class="form-row">
            <div class="field">
              <label data-zh="您的姓名 *" data-en="Your Name *">您的姓名 *</label>
              <input type="text" required placeholder="例如：Alex Chen" data-zh="例如：张经理 / Alex Chen" data-en="e.g. Alex Chen">
            </div>
            <div class="field">
              <label data-zh="企业邮箱 *" data-en="Business Email *">企业邮箱 *</label>
              <input type="email" required placeholder="buyer@example.com" data-zh="buyer@example.com" data-en="buyer@example.com">
            </div>
          </div>
          <div class="form-row">
            <div class="field">
              <label data-zh="合作类型" data-en="Inquiry Type">合作类型</label>
              <select>
                <option value="distributor" data-zh="海外经销商 / 代理商采购" data-en="Global Distributor / Wholesale">海外经销商 / 代理商采购</option>
                <option value="oem" data-zh="OEM / ODM 定制开发" data-en="OEM / ODM Customization">OEM / ODM 定制开发</option>
                <option value="sample" data-zh="样机评测与媒体合作" data-en="Review Sample & Media">样机评测与媒体合作</option>
                <option value="support" data-zh="技术售后与固件支持" data-en="Technical Support">技术售后与固件支持</option>
              </select>
            </div>
            <div class="field">
              <label data-zh="意向型号" data-en="Interested Product">意向型号</label>
              <input type="text" placeholder="CinePulse 35 O4 Pro / Vortex 5" data-zh="CinePulse 35 O4 Pro / Vortex 5" data-en="CinePulse 35 O4 Pro / Vortex 5">
            </div>
          </div>
          <div class="field">
            <label data-zh="需求详情（数量、目标市场、定制要求）*" data-en="Project Details (Qty, Market, Specs) *">需求详情（数量、目标市场、定制要求）*</label>
            <textarea required placeholder="请简述您的采购数量、交付周期或定制需求..." data-zh="请简述您的采购数量、交付周期或定制需求..." data-en="Tell us your target quantity, destination market, or customization requirements..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary" data-zh="运行询盘演示" data-en="Run the enquiry demo">运行询盘演示</button>
          <div class="form-feedback" id="ap-form-feedback" role="status" aria-live="polite"></div>
        </form>
      </div>

      <div style="display:grid;gap:18px;align-content:start;">
        <div class="info-card">
          <h3 data-zh="真实服务咨询" data-en="SEO audit enquiries">真实服务咨询</h3>
          <p data-zh="为自己的英文 WordPress 网站申请 SEO 诊断报价。" data-en="Request a quote for an SEO audit of your own English-language WordPress site.">为自己的英文 WordPress 网站申请 SEO 诊断报价。</p>
          <a href="<?php echo esc_url(home_url('/case-study/#seo-audit')); ?>" class="link-arrow" data-zh="查看诊断报价入口" data-en="Find the audit quote form">查看诊断报价入口</a>
        </div>
        <div class="info-card">
          <h3 data-zh="查看 WordPress 建站实操说明" data-en="Inspect WordPress Implementation">查看 WordPress 建站实操说明</h3>
          <p style="margin-bottom:12px;" data-zh="查看产品库、主题和站内 SEO 的实现说明。" data-en="Review the catalog, theme, and technical SEO implementation.">查看产品库、主题和站内 SEO 的实现说明。</p>
          <a href="<?php echo esc_url(home_url('/case-study/')); ?>" class="link-arrow" data-zh="查看建站案例" data-en="View the WordPress case study">查看建站案例</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php get_footer(); ?>
