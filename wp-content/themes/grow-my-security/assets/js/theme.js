document.addEventListener('DOMContentLoaded', () => {
  const navToggle = document.querySelector('.gms-nav-toggle');
  const nav = document.querySelector('.gms-primary-nav');

  if (navToggle && nav) {
    navToggle.addEventListener('click', () => {
      const expanded = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!expanded));
      nav.classList.toggle('is-open');
    });
  }

  document.querySelectorAll('.gms-faq-item').forEach((item) => {
    const button = item.querySelector('.gms-faq-question');

    if (!button) {
      return;
    }

    button.addEventListener('click', () => {
      item.classList.toggle('is-open');
    });
  });

  document.querySelectorAll('.gms-service-accordion').forEach((accordion) => {
    const items = accordion.querySelectorAll('.gms-service-accordion__item');

    items.forEach((item) => {
      const button = item.querySelector('.gms-service-accordion__button');

      if (!button) {
        return;
      }

      button.addEventListener('click', () => {
        items.forEach((otherItem) => {
          otherItem.classList.toggle('is-open', otherItem === item);
        });
      });
    });
  });

  document.querySelectorAll('[data-gms-slider]').forEach((slider) => {
    const slides = slider.querySelectorAll('.gms-hero-slide');
    const dots = slider.querySelectorAll('.gms-hero-dot');
    let index = 0;

    if (slides.length < 2) {
      return;
    }

    const activate = (nextIndex) => {
      slides.forEach((slide, slideIndex) => {
        slide.classList.toggle('is-active', slideIndex === nextIndex);
      });

      dots.forEach((dot, dotIndex) => {
        dot.classList.toggle('is-active', dotIndex === nextIndex);
      });

      index = nextIndex;
    };

    dots.forEach((dot, dotIndex) => {
      dot.addEventListener('click', () => activate(dotIndex));
    });

    setInterval(() => {
      activate((index + 1) % slides.length);
    }, 5000);
  });
});
