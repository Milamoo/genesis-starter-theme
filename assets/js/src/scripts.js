(function($) {
  'use strict';

  // Document ready
  $(document).ready(function() {
    
    // Mobile menu toggle
    $('.menu-toggle').on('click', function() {
      $(this).toggleClass('activated');
      $(this).next('.genesis-nav-menu').slideToggle('fast').toggleClass('activated');
    });

    // Smooth scroll for anchor links
    $('a[href*="#"]:not([href="#"])').on('click', function() {
      if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && 
          location.hostname === this.hostname) {
        var target = $(this.hash);
        target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
        if (target.length) {
          $('html, body').animate({
            scrollTop: target.offset().top - 100
          }, 1000);
          return false;
        }
      }
    });

    // Add your custom JavaScript here
    
  });

  // Window load
  $(window).on('load', function() {
    // Code to run after page is fully loaded
  });

  // Window resize
  $(window).on('resize', function() {
    // Responsive JavaScript
  });

})(jQuery);
