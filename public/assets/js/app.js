// app.js (PerfectScrollbar removed)
// Keep strict mode
(function ($) {
  "use strict";

  $(function () {
    // --- PerfectScrollbar removed on purpose ---
    // If you used PerfectScrollbar previously, its initialization has been removed.
    // Use native scrollbars or re-add PS initialization guarded by element checks.

    // search bar
    $(".mobile-search-icon").on("click", function () {
      $(".search-bar").addClass("full-search-bar");
    });
    $(".search-close").on("click", function () {
      $(".search-bar").removeClass("full-search-bar");
    });

    // mobile toggle menu
    $(".mobile-toggle-menu").on("click", function () {
      $(".wrapper").addClass("toggled");
    });

    // toggle menu button (desktop)
    $(".toggle-icon").on("click", function () {
      if ($(".wrapper").hasClass("toggled")) {
        // unpin sidebar when hovered
        $(".wrapper").removeClass("toggled");
        $(".sidebar-wrapper").unbind("hover");
      } else {
        $(".wrapper").addClass("toggled");
        $(".sidebar-wrapper").hover(
          function () {
            $(".wrapper").addClass("sidebar-hovered");
          },
          function () {
            $(".wrapper").removeClass("sidebar-hovered");
          }
        );
      }
    });

    // Back To Top
    (function () {
      $(window).on("scroll", function () {
        if ($(this).scrollTop() > 300) {
          $(".back-to-top").fadeIn();
        } else {
          $(".back-to-top").fadeOut();
        }
      });
      $(".back-to-top").on("click", function () {
        $("html, body").animate({ scrollTop: 0 }, 600);
        return false;
      });
    })();

    // menu active item highlighting (keeps original behavior)
    (function () {
      try {
        var currentLocation = window.location.href;
        // find anchor that matches current location
        var $link = $(".metismenu li a").filter(function () {
          return this.href === currentLocation;
        });
        $link.addClass("active").parent().addClass("mm-active");
        // walk up parents and add classes so parent menus expand
        $link.parents("li").each(function () {
          $(this).addClass("mm-active");
          $(this).children("ul").addClass("mm-show");
        });
      } catch (e) {
        // non-fatal
        // console.warn('menu active highlight error', e);
      }
    })();

    // chat toggle
    $(".chat-toggle-btn").on("click", function () {
      $(".chat-wrapper").toggleClass("chat-toggled");
    });
    $(".chat-toggle-btn-mobile").on("click", function () {
      $(".chat-wrapper").removeClass("chat-toggled");
    });

    // email toggle
    $(".email-toggle-btn").on("click", function () {
      $(".email-wrapper").toggleClass("email-toggled");
    });
    $(".email-toggle-btn-mobile").on("click", function () {
      $(".email-wrapper").removeClass("email-toggled");
    });

    // compose mail
    $(".compose-mail-btn").on("click", function () {
      $(".compose-mail-popup").show();
    });
    $(".compose-mail-close").on("click", function () {
      $(".compose-mail-popup").hide();
    });

    // switcher (theme/color)
    $(".switcher-btn").on("click", function () {
      $(".switcher-wrapper").toggleClass("switcher-toggled");
    });
    $(".close-switcher").on("click", function () {
      $(".switcher-wrapper").removeClass("switcher-toggled");
    });

    // theme mode buttons
    $("#lightmode").on("click", function () {
      $("html").attr("class", "light-theme");
    });
    $("#darkmode").on("click", function () {
      $("html").attr("class", "dark-theme");
    });
    $("#semidark").on("click", function () {
      $("html").attr("class", "semi-dark");
    });
    $("#minimaltheme").on("click", function () {
      $("html").attr("class", "minimal-theme");
    });

    // header colors (clear other headercolor classes then add)
    $("#headercolor1").on("click", function () {
      $("html").addClass("color-header headercolor1");
      $("html").removeClass(
        "headercolor2 headercolor3 headercolor4 headercolor5 headercolor6 headercolor7 headercolor8"
      );
    });
    $("#headercolor2").on("click", function () {
      $("html").addClass("color-header headercolor2");
      $("html").removeClass(
        "headercolor1 headercolor3 headercolor4 headercolor5 headercolor6 headercolor7 headercolor8"
      );
    });
    $("#headercolor3").on("click", function () {
      $("html").addClass("color-header headercolor3");
      $("html").removeClass(
        "headercolor1 headercolor2 headercolor4 headercolor5 headercolor6 headercolor7 headercolor8"
      );
    });
    $("#headercolor4").on("click", function () {
      $("html").addClass("color-header headercolor4");
      $("html").removeClass(
        "headercolor1 headercolor2 headercolor3 headercolor5 headercolor6 headercolor7 headercolor8"
      );
    });
    $("#headercolor5").on("click", function () {
      $("html").addClass("color-header headercolor5");
      $("html").removeClass(
        "headercolor1 headercolor2 headercolor4 headercolor3 headercolor6 headercolor7 headercolor8"
      );
    });
    $("#headercolor6").on("click", function () {
      $("html").addClass("color-header headercolor6");
      $("html").removeClass(
        "headercolor1 headercolor2 headercolor4 headercolor5 headercolor3 headercolor7 headercolor8"
      );
    });
    $("#headercolor7").on("click", function () {
      $("html").addClass("color-header headercolor7");
      $("html").removeClass(
        "headercolor1 headercolor2 headercolor4 headercolor5 headercolor6 headercolor3 headercolor8"
      );
    });
    $("#headercolor8").on("click", function () {
      $("html").addClass("color-header headercolor8");
      $("html").removeClass(
        "headercolor1 headercolor2 headercolor4 headercolor5 headercolor6 headercolor7 headercolor3"
      );
    });

    // Additional defensive code: if other scripts dynamically add scroll containers
    // and you previously used PerfectScrollbar, you can initialize native scrollbars
    // or re-add PS init guarded by element checks here.
    // Example (native fallback):
    // document.querySelectorAll('.ps-container').forEach(function(el){
    //   if (el) { el.style.overflow = 'auto'; el.style['-webkit-overflow-scrolling'] = 'touch'; }
    // });

  }); // end of document ready
})(jQuery);
