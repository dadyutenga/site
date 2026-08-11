(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------------------------------------------------------
     mobile nav toggle
  --------------------------------------------------------- */
  var navToggle = document.getElementById('navToggle');
  var mobileMenu = document.getElementById('mobileMenu');

  if (navToggle && mobileMenu) {
    navToggle.addEventListener('click', function () {
      var isOpen = mobileMenu.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', String(isOpen));
      document.body.style.overflow = isOpen ? 'hidden' : '';
    });

    mobileMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mobileMenu.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      });
    });
  }

  /* ---------------------------------------------------------
     scroll progress bar
  --------------------------------------------------------- */
  var progressBar = document.getElementById('scrollProgress');

  function updateProgress() {
    var scrollTop = window.scrollY;
    var docHeight = document.documentElement.scrollHeight - window.innerHeight;
    var pct = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    if (progressBar) progressBar.style.width = pct + '%';
  }

  window.addEventListener('scroll', updateProgress, { passive: true });
  updateProgress();

  /* ---------------------------------------------------------
     scroll reveal — content is visible by default (see CSS);
     this only arms the fade/rise treatment when it's safe to.
  --------------------------------------------------------- */
  var revealEls = document.querySelectorAll('[data-reveal]');

  if ('IntersectionObserver' in window && !reduceMotion) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.15, rootMargin: '0px 0px -60px 0px' }
    );

    revealEls.forEach(function (el) {
      el.classList.add('reveal-armed');
      observer.observe(el);
    });

    // Safety net: if anything is still armed-but-hidden after a few
    // seconds (slow layout, observer edge case), force it visible
    // rather than leaving content permanently invisible.
    window.setTimeout(function () {
      document.querySelectorAll('[data-reveal].reveal-armed:not(.is-visible)').forEach(function (el) {
        el.classList.add('is-visible');
      });
    }, 2500);
  }
  // else: reduced motion or no IntersectionObserver support —
  // elements simply stay in their default, fully visible state.

  /* ---------------------------------------------------------
     hero seam — cursor-reactive diagonal split
  --------------------------------------------------------- */
  var seamWrap = document.getElementById('heroSeam');
  var seamPoly = document.getElementById('seamPoly');
  var seamLine = document.getElementById('seamLine');

  if (seamWrap && seamPoly && seamLine && !reduceMotion) {
    var baseTopX = 560;
    var baseBottomX = 440;
    var raf = null;

    function moveSeam(clientX) {
      var rect = seamWrap.getBoundingClientRect();
      var relX = (clientX - rect.left) / rect.width; // 0..1
      relX = Math.max(0, Math.min(1, relX));
      var shift = (relX - 0.5) * 160; // px influence

      var topX = baseTopX + shift;
      var bottomX = baseBottomX + shift;

      seamPoly.setAttribute('points', '0,0 ' + topX + ',0 ' + bottomX + ',400 0,400');
      seamLine.setAttribute('x1', String(topX));
      seamLine.setAttribute('x2', String(bottomX));
    }

    seamWrap.addEventListener('mousemove', function (e) {
      if (raf) cancelAnimationFrame(raf);
      raf = requestAnimationFrame(function () {
        moveSeam(e.clientX);
      });
    });

    seamWrap.addEventListener('mouseleave', function () {
      seamPoly.setAttribute('points', '0,0 ' + baseTopX + ',0 ' + baseBottomX + ',400 0,400');
      seamLine.setAttribute('x1', String(baseTopX));
      seamLine.setAttribute('x2', String(baseBottomX));
    });
  }

  /* ---------------------------------------------------------
     magnetic buttons
  --------------------------------------------------------- */
  var magneticEls = document.querySelectorAll('[data-magnetic]');

  if (window.matchMedia('(hover: hover) and (pointer: fine)').matches && !reduceMotion) {
    magneticEls.forEach(function (el) {
      el.addEventListener('mousemove', function (e) {
        var rect = el.getBoundingClientRect();
        var x = e.clientX - rect.left - rect.width / 2;
        var y = e.clientY - rect.top - rect.height / 2;
        el.style.transform = 'translate(' + x * 0.18 + 'px,' + y * 0.35 + 'px)';
      });
      el.addEventListener('mouseleave', function () {
        el.style.transform = 'translate(0,0)';
      });
    });
  }

  /* ---------------------------------------------------------
     custom cursor dot
  --------------------------------------------------------- */
  var cursorDot = document.getElementById('cursorDot');

  if (cursorDot && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    window.addEventListener('mousemove', function (e) {
      cursorDot.style.left = e.clientX + 'px';
      cursorDot.style.top = e.clientY + 'px';
      cursorDot.classList.add('is-active');
    });
    document.addEventListener('mouseleave', function () {
      cursorDot.classList.remove('is-active');
    });
  }
})();
