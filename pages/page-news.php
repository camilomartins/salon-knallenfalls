<?php

/**
 *
 * Template Name: Startseite
 * Template Post Type: page
 *
 */
      get_header(); 
?>
<div id="carousel" class="relative z-[55] min-h-[60vh] scroll-smooth ml-[calc(50%-50vw)] mr-[calc(50%-50vw)] mt-12 md:mt-24 pb-24 md:pb-32 flex items-center justify-start overflow-x-scroll scrollbar-hide">
      <?php 
            showCarousel("event");      
      ?>      
</div>
<script>
  // Karussell beim Laden immer am Anfang starten: das erste Event steht auf dem
  // Smartphone dann mittig (erstes Element hat margin-left: 50vw - halbe Kartenbreite).
  // Setzt auch zurück, wenn der Browser die Seite aus dem Verlauf wiederherstellt
  // (Zurück-Button / bfcache) und dabei Scrollposition oder Animation mitbringt.
  (function () {
    var carousel = document.getElementById('carousel');
    var track = document.getElementById('scrollingDiv');
    if (!carousel || !track) return;

    function centerCarousel() {
      carousel.scrollLeft = 0;
      track.style.animation = 'none';
      void track.offsetWidth; // Reflow erzwingen, damit die Animation neu startet
      track.style.animation = '';
    }

    centerCarousel();
    window.addEventListener('load', centerCarousel);
    window.addEventListener('pageshow', function (e) {
      if (e.persisted) centerCarousel();
    });
  })();
</script>

<?php get_footer(); ?>


