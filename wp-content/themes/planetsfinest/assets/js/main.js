/**
 * Planet's Finest — 3D Hero Product Orbital Stage, Category Tabs, Testimonials & UI Controls
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    /* ======================================================================
       1. 3D HERO PRODUCT ORBITAL STAGE & MOUSE PARALLAX
       ====================================================================== */
    var scene = document.getElementById('pf-3d-scene');
    var cards = scene ? Array.prototype.slice.call(scene.querySelectorAll('.pf-3d-card')) : [];
    var dots = Array.prototype.slice.call(document.querySelectorAll('#pf-3d-dots .pf-3d-dot'));
    var prevBtn = document.getElementById('pf-3d-prev');
    var nextBtn = document.getElementById('pf-3d-next');
    var heroSection = document.getElementById('hero-3d');
    var activeIndex = 0;
    var total = cards.length;
    var autoTimer = null;

    function update3DStage() {
      if (!total) return;

      cards.forEach(function (card, idx) {
        // Compute shortest circular distance from activeIndex
        var diff = idx - activeIndex;
        if (diff > total / 2) diff -= total;
        if (diff < -total / 2) diff += total;

        var absDiff = Math.abs(diff);
        card.classList.toggle('is-active', diff === 0);

        if (diff === 0) {
          // Center foreground 3D spotlight card
          card.style.transform = 'translate3d(0px, -6px, 110px) rotateY(0deg) scale(1.04)';
          card.style.opacity = '1';
          card.style.zIndex = '30';
          card.style.pointerEvents = 'auto';
        } else if (absDiff === 1) {
          // Immediate left / right 3D angled wing cards
          var x1 = diff * 195;
          var rotY1 = diff * -34;
          card.style.transform = 'translate3d(' + x1 + 'px, 10px, -30px) rotateY(' + rotY1 + 'deg) scale(0.86)';
          card.style.opacity = '0.82';
          card.style.zIndex = '20';
          card.style.pointerEvents = 'auto';
        } else if (absDiff === 2) {
          // Outer 3D orbital cards
          var x2 = diff * 155;
          var rotY2 = diff * -48;
          card.style.transform = 'translate3d(' + x2 + 'px, 24px, -145px) rotateY(' + rotY2 + 'deg) scale(0.70)';
          card.style.opacity = '0.45';
          card.style.zIndex = '10';
          card.style.pointerEvents = 'auto';
        } else {
          // Back of the 3D orbit
          var x3 = diff * 90;
          card.style.transform = 'translate3d(' + x3 + 'px, 30px, -250px) rotateY(0deg) scale(0.55)';
          card.style.opacity = '0.12';
          card.style.zIndex = '1';
          card.style.pointerEvents = 'none';
        }
      });

      dots.forEach(function (dot, idx) {
        dot.classList.toggle('is-active', idx === activeIndex);
      });
    }

    function goTo3DCard(index) {
      if (!total) return;
      activeIndex = (index + total) % total;
      update3DStage();
    }

    function start3DAutoPlay() {
      stop3DAutoPlay();
      autoTimer = setInterval(function () {
        goTo3DCard(activeIndex + 1);
      }, 3600);
    }

    function stop3DAutoPlay() {
      if (autoTimer) {
        clearInterval(autoTimer);
        autoTimer = null;
      }
    }

    if (total > 0) {
      update3DStage();
      start3DAutoPlay();

      cards.forEach(function (card, idx) {
        card.addEventListener('click', function () {
          goTo3DCard(idx);
          start3DAutoPlay();
        });
      });

      dots.forEach(function (dot, idx) {
        dot.addEventListener('click', function () {
          goTo3DCard(idx);
          start3DAutoPlay();
        });
      });

      if (prevBtn) {
        prevBtn.addEventListener('click', function () {
          goTo3DCard(activeIndex - 1);
          start3DAutoPlay();
        });
      }

      if (nextBtn) {
        nextBtn.addEventListener('click', function () {
          goTo3DCard(activeIndex + 1);
          start3DAutoPlay();
        });
      }

      // Interactive 3D Mouse Parallax Tilt on the Hero Scene
      if (heroSection && scene) {
        heroSection.addEventListener('mousemove', function (e) {
          var rect = heroSection.getBoundingClientRect();
          var relX = (e.clientX - rect.left) / rect.width - 0.5;
          var relY = (e.clientY - rect.top) / rect.height - 0.5;
          var tiltY = (relX * 14).toFixed(2);
          var tiltX = (-relY * 10).toFixed(2);
          scene.style.transform = 'rotateX(' + tiltX + 'deg) rotateY(' + tiltY + 'deg)';
        });

        heroSection.addEventListener('mouseleave', function () {
          scene.style.transform = 'rotateX(0deg) rotateY(0deg)';
        });
      }
    }

    /* ======================================================================
       2. PRODUCT SHOWCASE CATEGORY FILTER TABS
       ====================================================================== */
    var tabButtons = Array.prototype.slice.call(document.querySelectorAll('.pf-tab-btn'));
    var productCards = Array.prototype.slice.call(document.querySelectorAll('#pf-product-grid .pf-product-card'));

    tabButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-filter') || 'all';

        tabButtons.forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });

        productCards.forEach(function (card) {
          var cats = (card.getAttribute('data-categories') || '').split(/\s+/);
          if (filter === 'all' || cats.indexOf(filter) !== -1) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });

    /* ======================================================================
       3. TESTIMONIALS CAROUSEL
       ====================================================================== */
    var testiSlides = Array.prototype.slice.call(document.querySelectorAll('.pf-testimonial-slide'));
    var testiDots = Array.prototype.slice.call(document.querySelectorAll('.pf-testimonial-dot'));
    var activeTesti = 0;

    function showTestimonial(idx) {
      if (!testiSlides.length) return;
      activeTesti = (idx + testiSlides.length) % testiSlides.length;
      testiSlides.forEach(function (s, i) {
        s.classList.toggle('is-active', i === activeTesti);
      });
      testiDots.forEach(function (d, i) {
        d.classList.toggle('is-active', i === activeTesti);
      });
    }

    if (testiSlides.length > 1) {
      testiDots.forEach(function (dot, i) {
        dot.addEventListener('click', function () {
          showTestimonial(i);
        });
      });

      setInterval(function () {
        showTestimonial(activeTesti + 1);
      }, 5200);
    }

    /* ======================================================================
       4. STICKY NAVBAR, SCROLL TO TOP & Q&A INQUIRY MODAL
       ====================================================================== */
    var stickyNavbar = document.getElementById('pf-sticky-navbar');
    var scrollTopBtn = document.getElementById('pf-scroll-top');

    window.addEventListener('scroll', function () {
      var y = window.scrollY || window.pageYOffset;
      if (stickyNavbar) {
        stickyNavbar.classList.toggle('is-scrolled', y > 40);
      }
      if (scrollTopBtn) {
        scrollTopBtn.classList.toggle('is-visible', y > 320);
      }
    });

    if (scrollTopBtn) {
      scrollTopBtn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }

    var qaModal = document.getElementById('pf-qa-modal');
    var qaClose = document.getElementById('pf-qa-modal-close');
    var qaTriggers = Array.prototype.slice.call(document.querySelectorAll('[data-open-qa-modal="true"]'));

    qaTriggers.forEach(function (t) {
      t.addEventListener('click', function (e) {
        e.preventDefault();
        if (qaModal) {
          qaModal.classList.add('is-open');
          qaModal.setAttribute('aria-hidden', 'false');
        }
      });
    });

    if (qaClose && qaModal) {
      qaClose.addEventListener('click', function () {
        qaModal.classList.remove('is-open');
        qaModal.setAttribute('aria-hidden', 'true');
      });
      qaModal.addEventListener('click', function (e) {
        if (e.target === qaModal) {
          qaModal.classList.remove('is-open');
          qaModal.setAttribute('aria-hidden', 'true');
        }
      });
    }
  });
})();
