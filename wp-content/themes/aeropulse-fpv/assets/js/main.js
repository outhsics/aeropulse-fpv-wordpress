(function () {
  const LANG_KEY = 'aeropulse_lang';
  const defaultLang = 'zh';

  function applyLang(lang) {
    document.documentElement.setAttribute('data-lang', lang);
    document.documentElement.lang = lang === 'zh' ? 'zh-CN' : 'en';
    document.querySelectorAll('[data-zh][data-en]').forEach((el) => {
      const val = lang === 'zh' ? el.getAttribute('data-zh') : el.getAttribute('data-en');
      if (val !== null) {
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
          el.placeholder = val;
        } else {
          el.textContent = val;
        }
      }
    });
    const toggleBtn = document.getElementById('ap-lang-toggle');
    if (toggleBtn) {
      toggleBtn.textContent = lang === 'zh' ? '中文 / EN' : 'EN / 中文';
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    const saved = localStorage.getItem(LANG_KEY) || defaultLang;
    applyLang(saved);

    const toggleBtn = document.getElementById('ap-lang-toggle');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        const next = (document.documentElement.getAttribute('data-lang') || 'zh') === 'zh' ? 'en' : 'zh';
        localStorage.setItem(LANG_KEY, next);
        applyLang(next);
      });
    }

    const menuBtn = document.getElementById('ap-mobile-menu');
    const nav = document.getElementById('ap-main-nav');
    if (menuBtn && nav) {
      menuBtn.addEventListener('click', () => nav.classList.toggle('open'));
    }

    // Product catalog filter & search
    const filterPills = document.querySelectorAll('.filter-pill');
    const searchInput = document.getElementById('ap-product-search');
    const cards = document.querySelectorAll('.product-card[data-cat]');

    if (cards.length > 0) {
      let activeCat = new URLSearchParams(window.location.search).get('cat') || 'all';

      function updateCatalog() {
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        cards.forEach((card) => {
          const cat = card.getAttribute('data-cat') || '';
          const text = card.textContent.toLowerCase();
          const matchCat = activeCat === 'all' || cat === activeCat;
          const matchQ = !q || text.includes(q);
          card.style.display = matchCat && matchQ ? '' : 'none';
        });
        filterPills.forEach((pill) => {
          pill.classList.toggle('active', pill.getAttribute('data-filter') === activeCat);
        });
      }

      filterPills.forEach((pill) => {
        pill.addEventListener('click', () => {
          activeCat = pill.getAttribute('data-filter') || 'all';
          updateCatalog();
        });
      });

      if (searchInput) {
        searchInput.addEventListener('input', updateCatalog);
      }
      updateCatalog();
    }

    // 演示回执只说明浏览器校验结果，正式报价使用 Growth Lab 的收件系统。
    const form = document.getElementById('ap-inquiry-form');
    const feedback = document.getElementById('ap-form-feedback');
    if (form && feedback) {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const lang = document.documentElement.getAttribute('data-lang') || 'zh';
        feedback.style.display = 'block';
        feedback.textContent =
          lang === 'zh'
            ? '演示完成。示例已通过浏览器校验，未发送或保存。'
            : 'Demo complete. The sample passed browser validation. Nothing was sent or stored.';
        form.reset();
      });
    }
  });
})();
