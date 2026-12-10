/*
 * TW Universal theme script
 * No dependencies. Carousels, drawer, colour mode, lightbox, small details.
 */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* -------------------------------------------------------------------
   * Colour mode
   * ----------------------------------------------------------------- */
  var MODE_KEY = 'tw-color-mode';

  function systemMode() {
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  function applyMode(mode, persist) {
    var dark = mode === 'dark';
    document.documentElement.classList.toggle('dark', dark);
    document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
    document.querySelectorAll('[data-tw-mode-toggle]').forEach(function (button) {
      var label = button.getAttribute(dark ? 'data-label-light' : 'data-label-dark');
      if (label) {
        button.setAttribute('aria-label', label);
        button.setAttribute('title', label);
      }
    });
    if (persist) {
      try {
        localStorage.setItem(MODE_KEY, mode);
      } catch (e) {}
    }
  }

  document.querySelectorAll('[data-tw-mode-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      applyMode(document.documentElement.classList.contains('dark') ? 'light' : 'dark', true);
    });
  });

  applyMode(document.documentElement.classList.contains('dark') ? 'dark' : 'light', false);

  var media = window.matchMedia('(prefers-color-scheme: dark)');
  media.addEventListener('change', function () {
    var saved = null;
    try {
      saved = localStorage.getItem(MODE_KEY);
    } catch (e) {}
    if (!saved) {
      applyMode(systemMode(), false);
    }
  });

  /* -------------------------------------------------------------------
   * Mobile drawer
   * ----------------------------------------------------------------- */
  var drawer = document.querySelector('[data-tw-drawer]');
  var lastFocus = null;

  function openDrawer() {
    if (!drawer) return;
    lastFocus = document.activeElement;
    drawer.hidden = false;
    document.documentElement.classList.add('tw-locked');
    requestAnimationFrame(function () {
      drawer.classList.add('is-open');
    });
    document.querySelectorAll('[data-tw-drawer-open]').forEach(function (button) {
      button.setAttribute('aria-expanded', 'true');
    });
    var close = drawer.querySelector('[data-tw-drawer-close]');
    if (close) close.focus();
  }

  function closeDrawer() {
    if (!drawer) return;
    drawer.classList.remove('is-open');
    document.documentElement.classList.remove('tw-locked');
    document.querySelectorAll('[data-tw-drawer-open]').forEach(function (button) {
      button.setAttribute('aria-expanded', 'false');
    });
    window.setTimeout(function () {
      drawer.hidden = true;
    }, reduceMotion ? 0 : 200);
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }

  document.querySelectorAll('[data-tw-drawer-open]').forEach(function (button) {
    button.addEventListener('click', openDrawer);
  });
  document.querySelectorAll('[data-tw-drawer-close]').forEach(function (button) {
    button.addEventListener('click', closeDrawer);
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && drawer && !drawer.hidden) closeDrawer();
  });

  /* -------------------------------------------------------------------
   * Header on scroll and back to top
   * ----------------------------------------------------------------- */
  var header = document.querySelector('[data-tw-header]');
  var topButton = document.querySelector('[data-tw-top]');

  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    if (header) header.classList.toggle('is-scrolled', y > 8);
    if (topButton) topButton.classList.toggle('is-visible', y > 400);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (topButton) {
    topButton.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
  }

  /* -------------------------------------------------------------------
   * Carousels: slide, fade, cards, thumbs
   * ----------------------------------------------------------------- */
  function initCarousel(root) {
    var variant = root.getAttribute('data-variant') || 'slide';
    var track = root.querySelector('[data-tw-track]');
    var viewport = root.querySelector('[data-tw-viewport]');
    if (!track || !viewport) return;

    var slides = Array.prototype.slice.call(track.querySelectorAll('[data-tw-slide]'));
    if (!slides.length) return;

    var dotsBox = root.querySelector('[data-tw-dots]');
    var thumbs = Array.prototype.slice.call(root.querySelectorAll('[data-tw-thumb]'));
    var interval = parseInt(root.getAttribute('data-interval'), 10) || 6000;
    var autoplay = root.getAttribute('data-autoplay') === '1' && slides.length > 1 && !reduceMotion;
    var index = 0;
    var timer = null;
    var dots = [];

    function buildDots() {
      if (!dotsBox) return;
      slides.forEach(function (slide, i) {
        var dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'tw-carousel__dot';
        dot.setAttribute('role', 'tab');
        dot.setAttribute('aria-label', (i + 1) + ' / ' + slides.length);
        dot.addEventListener('click', function () {
          go(i);
          restart();
        });
        dotsBox.appendChild(dot);
        dots.push(dot);
      });
    }

    function updateUI() {
      dots.forEach(function (dot, i) {
        dot.classList.toggle('is-active', i === index);
        dot.setAttribute('aria-selected', i === index ? 'true' : 'false');
      });
      thumbs.forEach(function (thumb, i) {
        thumb.classList.toggle('is-active', i === index);
        thumb.setAttribute('aria-current', i === index ? 'true' : 'false');
      });
      slides.forEach(function (slide, i) {
        if (variant === 'slide') {
          slide.classList.remove('is-active');
        } else {
          slide.classList.toggle('is-active', i === index);
        }
        slide.setAttribute('aria-hidden', i === index ? 'false' : 'true');
      });
    }

    function go(next) {
      index = (next + slides.length) % slides.length;
      if (variant === 'slide') {
        track.style.transform = 'translate3d(-' + index * 100 + '%,0,0)';
      } else if (variant === 'cards') {
        var slide = slides[index];
        var left = slide.offsetLeft - track.offsetLeft;
        track.scrollTo({ left: left, behavior: reduceMotion ? 'auto' : 'smooth' });
      }
      updateUI();
    }

    function next() {
      go(index + 1);
    }
    function prev() {
      go(index - 1);
    }

    function stop() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    }
    function start() {
      if (!autoplay) return;
      stop();
      timer = window.setInterval(next, interval);
    }
    function restart() {
      stop();
      start();
    }

    root.querySelectorAll('[data-tw-next]').forEach(function (button) {
      button.addEventListener('click', function () {
        next();
        restart();
      });
    });
    root.querySelectorAll('[data-tw-prev]').forEach(function (button) {
      button.addEventListener('click', function () {
        prev();
        restart();
      });
    });

    thumbs.forEach(function (thumb) {
      thumb.addEventListener('click', function () {
        go(parseInt(thumb.getAttribute('data-tw-thumb'), 10) || 0);
        restart();
      });
    });

    viewport.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowRight') {
        next();
        restart();
      }
      if (event.key === 'ArrowLeft') {
        prev();
        restart();
      }
    });

    var startX = null;
    viewport.addEventListener('touchstart', function (event) {
      startX = event.touches[0].clientX;
    }, { passive: true });
    viewport.addEventListener('touchend', function (event) {
      if (startX === null) return;
      var delta = event.changedTouches[0].clientX - startX;
      if (Math.abs(delta) > 45) {
        delta < 0 ? next() : prev();
        restart();
      }
      startX = null;
    }, { passive: true });

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', function () {
      if (!root.contains(document.activeElement)) start();
    });

    buildDots();
    if (variant === 'slide') {
      track.style.transform = 'translate3d(0,0,0)';
    }
    updateUI();
    start();
  }

  document.querySelectorAll('[data-tw-carousel]').forEach(initCarousel);

  /* -------------------------------------------------------------------
   * Gallery lightbox
   * ----------------------------------------------------------------- */
  var lightbox = null;

  function buildLightbox() {
    var box = document.createElement('div');
    box.className = 'tw-lightbox';
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');
    box.innerHTML = '<button type="button" class="tw-lightbox__close" aria-label="Close">&times;</button><img alt="">';
    box.querySelector('.tw-lightbox__close').addEventListener('click', closeLightbox);
    box.addEventListener('click', function (event) {
      if (event.target === box) closeLightbox();
    });
    document.body.appendChild(box);
    return box;
  }

  function openLightbox(src, alt) {
    if (!src) return;
    if (!lightbox) lightbox = buildLightbox();
    var image = lightbox.querySelector('img');
    image.src = src;
    image.alt = alt || '';
    lightbox.classList.add('is-open');
    document.documentElement.classList.add('tw-locked');
    lightbox.querySelector('.tw-lightbox__close').focus();
  }

  function closeLightbox() {
    if (!lightbox) return;
    lightbox.classList.remove('is-open');
    document.documentElement.classList.remove('tw-locked');
  }

  document.querySelectorAll('[data-tw-lightbox]').forEach(function (button) {
    button.addEventListener('click', function () {
      openLightbox(button.getAttribute('data-src'), button.getAttribute('data-alt'));
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closeDrawer();
      closeLightbox();
    }
  });
})();
