document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('.main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Mobile: tap dropdown parents to open
  const parents = document.querySelectorAll('.main-nav li');
  parents.forEach(li => {
    const link = li.querySelector(':scope > a');
    const sub = li.querySelector(':scope > ul');
    if (link && sub) {
      link.addEventListener('click', e => {
        if (window.innerWidth <= 960 && !li.classList.contains('open')) {
          e.preventDefault();
          li.classList.add('open');
        }
      });
    }
  });

  // Auto-animate inner page content blocks
  autoAnimateContent();

  // GSAP animations
  initGsapAnimations();

  // Testimonial slider
  initTestimonialSlider();

  function autoAnimateContent() {
    const blocks = document.querySelectorAll(
      '.page-header, .page-header > *, .entry-content > *, .entry-content .my-best-feng-shui-postcontent > *, .entry-content .wp-block-group > *, .entry-content img'
    );
    if ( ! blocks.length ) return;
    blocks.forEach( el => {
      if ( el.nodeType !== 1 ) return;
      if ( el.classList.contains('animate') ) return;
      if ( el.closest && el.closest('.animate') ) return;
      el.classList.add( 'animate', 'fade-up' );
    } );
  }

  function initGsapAnimations() {
    if ( typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined' ) return;

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if ( reduced ) {
      document.querySelectorAll('.animate').forEach( el => {
        el.style.opacity = 1;
        el.style.transform = 'none';
      } );
      return;
    }

    gsap.registerPlugin( ScrollTrigger );

    // Hero load animation
    const hero = document.querySelector('.home-hero-content');
    if ( hero ) {
      const heroItems = hero.querySelectorAll('.animate');
      if ( heroItems.length ) {
        gsap.fromTo(
          heroItems,
          { opacity: 0, y: 50, scale: 0.96 },
          { opacity: 1, y: 0, scale: 1, duration: 1, stagger: 0.12, ease: 'power3.out', delay: 0.2 }
        );
      }
    }

    // Page header
    const pageHeader = document.querySelector('.page-header');
    if ( pageHeader ) {
      gsap.fromTo( pageHeader, { opacity: 0, y: -30 }, { opacity: 1, y: 0, duration: 0.8, ease: 'power2.out' } );
    }

    // Scroll-triggered elements
    const animated = document.querySelectorAll('.animate');
    animated.forEach( el => {
      // Skip hero items already animated on load
      if ( hero && hero.contains( el ) ) return;

      let from = { opacity: 0, y: 40 };
      if ( el.classList.contains('fade-up') ) from = { opacity: 0, y: 40 };
      else if ( el.classList.contains('fade-left') ) from = { opacity: 0, x: -40 };
      else if ( el.classList.contains('fade-right') ) from = { opacity: 0, x: 40 };
      else if ( el.classList.contains('zoom-in') ) from = { opacity: 0, scale: 0.92 };

      let delay = 0;
      for ( let i = 1; i <= 6; i++ ) {
        if ( el.classList.contains( 'delay-' + i ) ) delay = i * 0.1;
      }

      gsap.fromTo(
        el,
        from,
        {
          opacity: 1,
          x: 0,
          y: 0,
          scale: 1,
          duration: 0.9,
          delay: delay,
          ease: 'power2.out',
          scrollTrigger: {
            trigger: el,
            start: 'top 85%',
            toggleActions: 'play none none none',
          },
        }
      );
    } );
  }

  function initTestimonialSlider() {
    const slider = document.querySelector('.testimonial-slider');
    if ( ! slider ) return;
    const track = slider.querySelector('.testimonial-track');
    const slides = slider.querySelectorAll('.testimonial-slide');
    const prev = slider.querySelector('.testimonial-prev');
    const next = slider.querySelector('.testimonial-next');
    const dots = slider.querySelectorAll('.testimonial-dots button');
    if ( ! slides.length ) return;

    let current = 0;
    const autoplay = parseInt( slider.getAttribute('data-autoplay'), 10 ) || 0;
    let timer = null;

    function goTo( index ) {
      if ( index < 0 ) index = slides.length - 1;
      if ( index >= slides.length ) index = 0;
      current = index;
      track.style.transform = 'translateX(' + ( -current * 100 ) + '%)';
      dots.forEach( ( dot, i ) => dot.classList.toggle( 'active', i === current ) );
    }

    function nextSlide() { goTo( current + 1 ); }
    function prevSlide() { goTo( current - 1 ); }

    if ( prev ) prev.addEventListener( 'click', () => { stopAuto(); prevSlide(); startAuto(); } );
    if ( next ) next.addEventListener( 'click', () => { stopAuto(); nextSlide(); startAuto(); } );
    dots.forEach( ( dot, i ) => dot.addEventListener( 'click', () => { stopAuto(); goTo( i ); startAuto(); } ) );

    function startAuto() {
      if ( autoplay > 0 && slides.length > 1 ) {
        timer = setInterval( nextSlide, autoplay );
      }
    }
    function stopAuto() {
      if ( timer ) clearInterval( timer );
    }

    startAuto();
    goTo(0);

    slider.addEventListener( 'mouseenter', stopAuto );
    slider.addEventListener( 'mouseleave', startAuto );
  }
});
