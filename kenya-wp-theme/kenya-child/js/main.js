/**
 * Kenya Professional Theme — main.js
 * Handles: navigation, registration form, contact form, password strength, back-to-top
 */

(function () {
  'use strict';

  /* ============================================================
     NAVIGATION — mobile toggle
     ============================================================ */
  const navToggle = document.getElementById('nav-toggle');
  const primaryNav = document.getElementById('primary-nav');

  if (navToggle && primaryNav) {
    navToggle.addEventListener('click', function () {
      const isOpen = primaryNav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      navToggle.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
      // Animate hamburger → X
      const spans = navToggle.querySelectorAll('span');
      if (isOpen) {
        spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
        spans[1].style.opacity   = '0';
        spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
      } else {
        spans[0].style.transform = '';
        spans[1].style.opacity   = '';
        spans[2].style.transform = '';
      }
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
      if (!navToggle.contains(e.target) && !primaryNav.contains(e.target)) {
        primaryNav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
      }
    });

    // Close on ESC
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        primaryNav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* ============================================================
     BACK TO TOP
     ============================================================ */
  const backToTop = document.getElementById('back-to-top');
  if (backToTop) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 400) {
        backToTop.classList.add('visible');
      } else {
        backToTop.classList.remove('visible');
      }
    }, { passive: true });

    backToTop.addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ============================================================
     SCROLL ANIMATIONS — fade-in on scroll
     ============================================================ */
  const animateEls = document.querySelectorAll('[data-animate]');
  if (animateEls.length && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    animateEls.forEach(function (el) {
      el.classList.add('will-animate');
      observer.observe(el);
    });
  }

  /* ============================================================
     PASSWORD STRENGTH INDICATOR
     ============================================================ */
  const passwordInput = document.getElementById('reg_password');
  const strengthBar   = document.getElementById('strength-bar');
  const strengthText  = document.getElementById('strength-text');

  if (passwordInput && strengthBar) {
    passwordInput.addEventListener('input', function () {
      const pw    = this.value;
      let score   = 0;
      let label   = '';
      let color   = '#BB0000';

      if (pw.length >= 8)                        score++;
      if (/[A-Z]/.test(pw))                      score++;
      if (/[0-9]/.test(pw))                      score++;
      if (/[^A-Za-z0-9]/.test(pw))               score++;
      if (pw.length >= 12)                       score++;

      switch (score) {
        case 0: case 1: label = 'Weak';          color = '#BB0000'; break;
        case 2:          label = 'Fair';          color = '#E08A00'; break;
        case 3:          label = 'Good';          color = '#006600'; break;
        case 4: case 5:  label = 'Strong ✓';     color = '#1A8A1A'; break;
      }

      strengthBar.style.width      = (score / 5 * 100) + '%';
      strengthBar.style.background = color;
      if (strengthText) {
        strengthText.textContent = pw.length ? 'Password strength: ' + label : 'Minimum 8 characters. Mix of upper, lower, numbers, and symbols recommended.';
        strengthText.style.color = pw.length ? color : '';
      }
    });
  }

  /* ============================================================
     REGISTRATION FORM — AJAX Submit
     ============================================================ */
  const regForm = document.getElementById('kenya-reg-form');
  if (regForm) {
    regForm.addEventListener('submit', function (e) {
      e.preventDefault();

      const btn     = document.getElementById('reg-submit');
      const btnText = document.getElementById('reg-btn-text');
      const alert   = document.getElementById('reg-alert');

      // Clear errors
      document.querySelectorAll('.form-error').forEach(function (el) {
        el.textContent = '';
        el.classList.remove('visible');
      });
      alert.className = 'form-alert';
      alert.textContent = '';

      // Client-side UA-friendly email check
      const emailInput = document.getElementById('reg_email');
      const email      = emailInput.value.trim();
      if (email && !isValidEmail(email)) {
        showFieldError('err_email', 'Please enter a valid email address. International formats are supported.');
        emailInput.focus();
        return;
      }

      // Disable button
      btn.disabled  = true;
      btnText.textContent = 'Creating account…';

      const formData = new FormData(regForm);
      formData.set('action', 'kenya_register');
      formData.set('nonce',  window.kenyaData ? window.kenyaData.nonce : '');

      fetch(window.kenyaData ? window.kenyaData.ajaxUrl : '/wp-admin/admin-ajax.php', {
        method: 'POST',
        body:   formData,
      })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (data.success) {
            alert.className = 'form-alert form-alert--success visible';
            alert.textContent = data.data.message;
            regForm.reset();
            if (strengthBar) { strengthBar.style.width = '0'; }
            // Scroll to message
            alert.scrollIntoView({ behavior: 'smooth', block: 'center' });
          } else {
            alert.className = 'form-alert form-alert--error visible';
            const messages = data.data && data.data.messages ? data.data.messages : ['Registration failed. Please try again.'];
            alert.textContent = messages.join(' ');
            alert.scrollIntoView({ behavior: 'smooth', block: 'center' });
          }
        })
        .catch(function () {
          alert.className = 'form-alert form-alert--error visible';
          alert.textContent = 'A network error occurred. Please try again.';
        })
        .finally(function () {
          btn.disabled  = false;
          btnText.textContent = 'Create Account';
        });
    });
  }

  /* ============================================================
     CONTACT FORM — AJAX Submit
     ============================================================ */
  const contactForm = document.getElementById('kenya-contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();

      const btn   = document.getElementById('contact-submit');
      const alert = document.getElementById('contact-alert');

      alert.className = 'form-alert';
      alert.textContent = '';
      btn.disabled = true;
      btn.textContent = 'Sending…';

      const formData = new FormData(contactForm);
      formData.set('action', 'kenya_contact');

      fetch(window.kenyaData ? window.kenyaData.ajaxUrl : '/wp-admin/admin-ajax.php', {
        method: 'POST',
        body:   formData,
      })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (data.success) {
            alert.className = 'form-alert form-alert--success visible';
            alert.textContent = data.data.message;
            contactForm.reset();
          } else {
            alert.className = 'form-alert form-alert--error visible';
            const messages = data.data && data.data.messages ? data.data.messages : ['Failed to send. Please try again.'];
            alert.textContent = messages.join(' ');
          }
          alert.scrollIntoView({ behavior: 'smooth', block: 'center' });
        })
        .catch(function () {
          alert.className = 'form-alert form-alert--error visible';
          alert.textContent = 'A network error occurred. Please try again.';
        })
        .finally(function () {
          btn.disabled = false;
          btn.textContent = 'Send Message';
        });
    });
  }

  /* ============================================================
     HELPERS
     ============================================================ */
  function showFieldError(id, message) {
    const el = document.getElementById(id);
    if (el) {
      el.textContent = message;
      el.classList.add('visible');
    }
  }

  /**
   * UA-friendly email validation (client-side mirror of server function)
   * Accepts internationalized email addresses.
   */
  function isValidEmail(email) {
    if (!email || email.trim() === '') return false;
    const at = email.lastIndexOf('@');
    if (at < 1) return false;
    const local  = email.substring(0, at);
    const domain = email.substring(at + 1);
    if (local.length < 1 || local.length > 254) return false;
    if (domain.length < 1 || domain.length > 253) return false;
    if (domain.indexOf('.') === -1) return false;
    return true;
  }

  /* ============================================================
     SMOOTH SCROLL for in-page anchors
     ============================================================ */
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
        target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
      }
    });
  });

  /* ============================================================
     HEADER — sticky scroll effect
     ============================================================ */
  const siteHeader = document.querySelector('.site-header');
  if (siteHeader) {
    let lastScroll = 0;
    window.addEventListener('scroll', function () {
      const current = window.scrollY;
      if (current > 80) {
        siteHeader.classList.add('is-scrolled');
      } else {
        siteHeader.classList.remove('is-scrolled');
      }
      lastScroll = current;
    }, { passive: true });
  }

  /* ============================================================
     ANIMATE CSS helper class
     ============================================================ */
  const style = document.createElement('style');
  style.textContent = `
    .will-animate { opacity: 0; transform: translateY(20px); transition: opacity 0.5s ease, transform 0.5s ease; }
    .will-animate.is-visible { opacity: 1; transform: translateY(0); }
    .site-header.is-scrolled { box-shadow: 0 2px 30px rgba(0,0,0,0.5); }
  `;
  document.head.appendChild(style);

})();
