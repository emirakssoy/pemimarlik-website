/**
 * PE Mimarlik - Main JavaScript
 * Modern Architecture Website
 */

(function() {
  'use strict';

  // Global state
  const state = {
    currentLang: 'tr',
    projects: [],
    settings: {},
    translations: {},
    currentFilter: 'all',
    lightboxImages: [],
    lightboxIndex: 0
  };

  // DOM Elements
  const DOM = {};

  // Initialize
  document.addEventListener('DOMContentLoaded', init);

  async function init() {
    cacheDOMElements();
    await loadData();
    setupEventListeners();
    initHeroSlider();
    initScrollEffects();
    renderProjects();
    applySettings();
  }

  function cacheDOMElements() {
    DOM.header = document.querySelector('.header');
    DOM.menuToggle = document.querySelector('.menu-toggle');
    DOM.nav = document.querySelector('.nav');
    DOM.langButtons = document.querySelectorAll('.lang-switch__btn');
    DOM.heroSlider = document.querySelector('.hero__slider');
    DOM.heroNavDots = document.querySelectorAll('.hero__nav-dot');
    DOM.filterButtons = document.querySelectorAll('.filter__btn');
    DOM.projectsGrid = document.querySelector('.projects__grid');
    DOM.lightbox = document.querySelector('.lightbox');
    DOM.lightboxImage = document.querySelector('.lightbox__image');
    DOM.lightboxCounter = document.querySelector('.lightbox__counter');
  }

  // Data Loading
  async function loadData() {
    try {
      const [projectsRes, settingsRes, translationsRes] = await Promise.all([
        fetch('../data/projects.json'),
        fetch('../data/settings.json'),
        fetch('../data/translations.json')
      ]);

      state.projects = (await projectsRes.json()).projects;
      state.settings = await settingsRes.json();
      state.translations = await translationsRes.json();

      // Detect language from URL or localStorage
      const pathLang = window.location.pathname.includes('/en/') ? 'en' : 'tr';
      const storedLang = localStorage.getItem('pemimarlik_lang');
      state.currentLang = storedLang || pathLang;
    } catch (error) {
      console.error('Error loading data:', error);
    }
  }

  // Event Listeners
  function setupEventListeners() {
    // Header scroll effect
    window.addEventListener('scroll', handleScroll);

    // Mobile menu toggle
    if (DOM.menuToggle) {
      DOM.menuToggle.addEventListener('click', toggleMobileMenu);
    }

    // Language switch
    DOM.langButtons.forEach(btn => {
      btn.addEventListener('click', handleLanguageSwitch);
    });

    // Filter buttons
    DOM.filterButtons.forEach(btn => {
      btn.addEventListener('click', handleFilter);
    });

    // Lightbox controls
    if (DOM.lightbox) {
      DOM.lightbox.querySelector('.lightbox__close')?.addEventListener('click', closeLightbox);
      DOM.lightbox.querySelector('.lightbox__prev')?.addEventListener('click', () => navigateLightbox(-1));
      DOM.lightbox.querySelector('.lightbox__next')?.addEventListener('click', () => navigateLightbox(1));
      DOM.lightbox.addEventListener('click', (e) => {
        if (e.target === DOM.lightbox) closeLightbox();
      });
    }

    // Keyboard navigation
    document.addEventListener('keydown', handleKeyboard);

    // Project card clicks
    document.addEventListener('click', handleProjectClick);
  }

  // Scroll Effects
  function handleScroll() {
    const scrollY = window.scrollY;

    // Header background
    if (DOM.header) {
      DOM.header.classList.toggle('header--scrolled', scrollY > 50);
    }

    // Reveal animations
    document.querySelectorAll('.reveal:not(.reveal--visible)').forEach(el => {
      const rect = el.getBoundingClientRect();
      if (rect.top < window.innerHeight - 100) {
        el.classList.add('reveal--visible');
      }
    });
  }

  function initScrollEffects() {
    // Add reveal class to elements
    document.querySelectorAll('.project-card, .about__content, .about__image, .team-member, .contact__info, .contact__form').forEach(el => {
      el.classList.add('reveal');
    });

    // Trigger initial check
    handleScroll();
  }

  // Mobile Menu
  function toggleMobileMenu() {
    DOM.menuToggle.classList.toggle('menu-toggle--open');
    DOM.nav.classList.toggle('nav--open');
    document.body.style.overflow = DOM.nav.classList.contains('nav--open') ? 'hidden' : '';
  }

  // Language Switch
  function handleLanguageSwitch(e) {
    const lang = e.target.dataset.lang;
    if (lang === state.currentLang) return;

    localStorage.setItem('pemimarlik_lang', lang);

    // Redirect to corresponding page
    const currentPath = window.location.pathname;
    let newPath;

    if (lang === 'en') {
      newPath = currentPath.replace('/tr/', '/en/');
      if (!newPath.includes('/en/')) {
        newPath = '/en/' + currentPath.split('/').pop();
      }
    } else {
      newPath = currentPath.replace('/en/', '/tr/');
      if (!newPath.includes('/tr/')) {
        newPath = '/tr/' + currentPath.split('/').pop();
      }
    }

    // Map page names
    const pageMap = {
      'projeler.html': 'projects.html',
      'projects.html': 'projeler.html',
      'hakkimizda.html': 'about.html',
      'about.html': 'hakkimizda.html',
      'iletisim.html': 'contact.html',
      'contact.html': 'iletisim.html',
      'index.html': 'index.html'
    };

    const fileName = newPath.split('/').pop();
    if (pageMap[fileName]) {
      newPath = newPath.replace(fileName, pageMap[fileName]);
    }

    window.location.href = newPath;
  }

  // Hero Slider
  function initHeroSlider() {
    if (!DOM.heroSlider) return;

    const slides = DOM.heroSlider.querySelectorAll('.hero__slide');
    if (slides.length === 0) return;

    let currentSlide = 0;
    const slideCount = slides.length;

    function showSlide(index) {
      slides.forEach((slide, i) => {
        slide.classList.toggle('hero__slide--active', i === index);
      });

      DOM.heroNavDots.forEach((dot, i) => {
        dot.classList.toggle('hero__nav-dot--active', i === index);
      });
    }

    // Auto advance
    setInterval(() => {
      currentSlide = (currentSlide + 1) % slideCount;
      showSlide(currentSlide);
    }, 5000);

    // Nav dots click
    DOM.heroNavDots.forEach((dot, index) => {
      dot.addEventListener('click', () => {
        currentSlide = index;
        showSlide(currentSlide);
      });
    });

    // Initialize first slide
    showSlide(0);
  }

  // Projects Filter
  function handleFilter(e) {
    const filter = e.target.dataset.filter;
    state.currentFilter = filter;

    DOM.filterButtons.forEach(btn => {
      btn.classList.toggle('filter__btn--active', btn.dataset.filter === filter);
    });

    renderProjects();
  }

  // Render Projects
  function renderProjects() {
    if (!DOM.projectsGrid) return;

    // Ana sayfada sadece featured projeleri göster
    const isHomePage = window.location.pathname.endsWith('index.html') || window.location.pathname.endsWith('/');

    let filteredProjects;
    if (state.currentFilter === 'all') {
      filteredProjects = isHomePage
        ? state.projects.filter(p => p.featured === true)
        : state.projects;
    } else {
      const categoryProjects = state.projects.filter(p => p.category === state.currentFilter);
      filteredProjects = isHomePage
        ? categoryProjects.filter(p => p.featured === true)
        : categoryProjects;
    }

    const html = filteredProjects.map(project => `
      <div class="project-card reveal" data-project-id="${project.id}">
        <img class="project-card__image" src="../${project.thumbnail}" alt="${project.title[state.currentLang]}" loading="lazy">
        <div class="project-card__overlay"></div>
        <div class="project-card__content">
          <h3 class="project-card__title">${project.title[state.currentLang]}</h3>
          <span class="project-card__category">${getCategoryName(project.category)}</span>
        </div>
      </div>
    `).join('');

    DOM.projectsGrid.innerHTML = html;

    // Re-trigger reveal animations
    setTimeout(() => {
      DOM.projectsGrid.querySelectorAll('.reveal').forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight - 100) {
          el.classList.add('reveal--visible');
        }
      });
    }, 100);
  }

  function getCategoryName(category) {
    const categoryMap = {
      'alkent': { tr: 'Alkent', en: 'Alkent' },
      'villa': { tr: 'Villa', en: 'Villa' },
      'magaza': { tr: 'Mağaza', en: 'Store' },
      'fuar': { tr: 'Fuar', en: 'Exhibition' },
      'insaat': { tr: 'İnşaat', en: 'Construction' }
    };
    return categoryMap[category]?.[state.currentLang] || category;
  }

  // Project Click Handler
  function handleProjectClick(e) {
    const card = e.target.closest('.project-card');
    if (!card) return;

    const projectId = parseInt(card.dataset.projectId);
    const project = state.projects.find(p => p.id === projectId);
    if (!project) return;

    openLightbox(project.images, 0);
  }

  // Lightbox
  function openLightbox(images, startIndex = 0) {
    if (!DOM.lightbox) return;

    state.lightboxImages = images;
    state.lightboxIndex = startIndex;

    updateLightboxImage();
    DOM.lightbox.classList.add('lightbox--active');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    if (!DOM.lightbox) return;

    DOM.lightbox.classList.remove('lightbox--active');
    document.body.style.overflow = '';
  }

  function navigateLightbox(direction) {
    state.lightboxIndex += direction;

    if (state.lightboxIndex < 0) {
      state.lightboxIndex = state.lightboxImages.length - 1;
    } else if (state.lightboxIndex >= state.lightboxImages.length) {
      state.lightboxIndex = 0;
    }

    updateLightboxImage();
  }

  function updateLightboxImage() {
    if (!DOM.lightboxImage || state.lightboxImages.length === 0) return;

    DOM.lightboxImage.src = '../' + state.lightboxImages[state.lightboxIndex];

    if (DOM.lightboxCounter) {
      DOM.lightboxCounter.textContent = `${state.lightboxIndex + 1} / ${state.lightboxImages.length}`;
    }
  }

  // Keyboard Navigation
  function handleKeyboard(e) {
    if (!DOM.lightbox?.classList.contains('lightbox--active')) return;

    switch (e.key) {
      case 'Escape':
        closeLightbox();
        break;
      case 'ArrowLeft':
        navigateLightbox(-1);
        break;
      case 'ArrowRight':
        navigateLightbox(1);
        break;
    }
  }

  // Apply Settings from JSON
  function applySettings() {
    if (!state.settings || !state.settings.site) return;

    const site = state.settings.site;
    const about = state.settings.about;
    const lang = state.currentLang;

    // Update footer contact info
    const footerEmail = document.querySelector('.footer__nav-link[href^="mailto:"]');
    if (footerEmail && site.email) {
      footerEmail.href = 'mailto:' + site.email;
      footerEmail.textContent = site.email;
    }

    // Update footer address
    const footerAddress = document.querySelector('.footer__nav-list span.footer__nav-link');
    if (footerAddress && site.address && site.address[lang]) {
      footerAddress.textContent = site.address[lang];
    }

    // Update contact page info (using IDs)
    const contactEmail = document.getElementById('contact-email');
    if (contactEmail && site.email) {
      contactEmail.href = 'mailto:' + site.email;
      contactEmail.textContent = site.email;
    }

    const contactPhone = document.getElementById('contact-phone');
    if (contactPhone && site.phone) {
      contactPhone.href = 'tel:' + site.phone.replace(/\s/g, '');
      contactPhone.textContent = site.phone;
    }

    const contactAddress = document.getElementById('contact-address');
    if (contactAddress && site.address && site.address[lang]) {
      contactAddress.textContent = site.address[lang];
    }

    // Update about page text
    const aboutTexts = document.querySelectorAll('.about__text');
    if (aboutTexts.length > 0 && about && about.description && about.description[lang]) {
      const paragraphs = about.description[lang].split(/\r?\n\r?\n/);
      aboutTexts.forEach((el, i) => {
        if (paragraphs[i]) {
          el.textContent = paragraphs[i];
        }
      });
    }

    // Update team members
    if (about && about.team) {
      const teamMembers = document.querySelectorAll('.team-member');
      teamMembers.forEach((member, i) => {
        if (about.team[i]) {
          const nameEl = member.querySelector('.team-member__name');
          const titleEl = member.querySelector('.team-member__title');
          const bioEl = member.querySelector('.team-member__bio');
          if (nameEl && about.team[i].name) {
            nameEl.textContent = about.team[i].name;
          }
          if (titleEl && about.team[i].title && about.team[i].title[lang]) {
            titleEl.textContent = about.team[i].title[lang];
          }
          if (bioEl && about.team[i].bio && about.team[i].bio[lang]) {
            bioEl.textContent = about.team[i].bio[lang];
          }
        }
      });
    }

    // Update social links
    if (site.social) {
      const instagramLinks = document.querySelectorAll('[aria-label="Instagram"]');
      instagramLinks.forEach(link => {
        if (site.social.instagram) {
          link.href = site.social.instagram;
        }
      });

      const linkedinLinks = document.querySelectorAll('[aria-label="LinkedIn"]');
      linkedinLinks.forEach(link => {
        if (site.social.linkedin) {
          link.href = site.social.linkedin;
        }
      });
    }
  }

  // Contact Form Handler
  window.handleContactForm = async function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const messageEl = form.querySelector('.form__message');

    try {
      const response = await fetch('../api/contact.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.json();

      if (result.success) {
        messageEl.textContent = state.translations.contact?.form?.success?.[state.currentLang] || 'Mesajiniz gonderildi!';
        messageEl.className = 'form__message form__message--success';
        form.reset();
      } else {
        throw new Error(result.message);
      }
    } catch (error) {
      messageEl.textContent = state.translations.contact?.form?.error?.[state.currentLang] || 'Bir hata olustu.';
      messageEl.className = 'form__message form__message--error';
    }

    messageEl.style.display = 'block';
    setTimeout(() => {
      messageEl.style.display = 'none';
    }, 5000);
  };

  // Utility: Get translation
  window.t = function(key) {
    const keys = key.split('.');
    let value = state.translations;

    for (const k of keys) {
      value = value?.[k];
    }

    return value?.[state.currentLang] || key;
  };

})();
