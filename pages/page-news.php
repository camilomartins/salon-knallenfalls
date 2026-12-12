<?php

/**
 *
 * Template Name: Startseite
 * Template Post Type: page
 *
 */
      get_header(); 
?>
<div id="carousel" class="relative z-[55] min-h-[60vh] snap-x snap-mandatory md:scroll-pl-[4vw] ml-[calc(50%-50vw)] mr-[calc(50%-50vw)] mt-12 md:mt-24 pb-24 md:pb-32 flex items-center justify-start overflow-x-scroll scrollbar-hide">
      <?php 
            showCarousel("event");      
      ?>      
</div>
<script>
  // Karussell-Autoplay
  // Es gibt nur eine Position: die echte Scroll-Position von #carousel. Autoplay und
  // Wischen benutzen dieselbe, deshalb weiß das Autoplay immer, wo man gerade ist.
  // - alle INTERVAL ms eine Karte weiter (Scroll-Snap lässt sie sauber einrasten)
  // - am Ende zurück zum Anfang
  // - Pause bei Berührung, Mausrad oder Hover; weiter nach RESUME_DELAY ms Ruhe
  // - beim Laden und Zurück-Navigieren immer am Anfang (erstes Event mittig auf Mobil)
  (function () {
    var carousel = document.getElementById('carousel');
    var track = document.getElementById('scrollingDiv');
    if (!carousel || !track) return;

    var INTERVAL = 3500;
    var RESUME_DELAY = 5000;
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var timer = null;
    var resumeTimer = null;

    function cards() {
      return track.querySelectorAll('.carousel-card');
    }

    function step() {
      var c = cards();
      if (c.length < 2) return 0;
      return c[1].getBoundingClientRect().left - c[0].getBoundingClientRect().left;
    }

    function next() {
      var maxScroll = carousel.scrollWidth - carousel.clientWidth;
      if (carousel.scrollLeft >= maxScroll - 10) {
        carousel.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        carousel.scrollBy({ left: step(), behavior: 'smooth' });
      }
    }

    function start() {
      if (reduceMotion || timer || document.hidden) return;
      timer = setInterval(next, INTERVAL);
    }

    function stop() {
      clearInterval(timer);
      timer = null;
      clearTimeout(resumeTimer);
    }

    function pauseThenResume() {
      stop();
      resumeTimer = setTimeout(start, RESUME_DELAY);
    }

    function reset() {
      stop();
      carousel.scrollTo({ left: 0, behavior: 'instant' });
      start();
    }

    // Nutzer-Interaktion
    carousel.addEventListener('touchstart', stop, { passive: true });
    carousel.addEventListener('touchend', pauseThenResume, { passive: true });
    carousel.addEventListener('wheel', pauseThenResume, { passive: true });
    carousel.addEventListener('mouseenter', stop);
    carousel.addEventListener('mouseleave', pauseThenResume);
    carousel.addEventListener('focusin', stop);
    carousel.addEventListener('focusout', pauseThenResume);

    // Tab im Hintergrund: nicht weiterlaufen
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) stop(); else start();
    });

    window.addEventListener('pageshow', reset);
    reset();
  })();
</script>

<?php get_footer(); ?>


