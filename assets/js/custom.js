// Aos animation
function edora_aos_init() {
  AOS.init({
    // delay: 50,
    once: true, // animations fire only once
    duration: 800, // animation duration
  });
}

function isDesktopDevice() {
  return window.matchMedia("(min-width: 1024px)").matches;
}

function isMobileDevice() {
  return window.matchMedia("(max-width: 767px)").matches;
}

function isTabletDevice() {
  return window.matchMedia("(min-width: 768px) and (max-width: 1023px)")
    .matches;
}

// Function to prevent mobile scrolling
function preventScroll(e) {
  e.preventDefault(); // Prevent default touch scrolling
}

// Custom slick slider dots
function ctm_slick_slider_dots(stickSlider) {
  var dot = stickSlider.find(".slick-dots li.slick-active"),
    dotSize1 = "dot-size-1",
    dotSize2 = "dot-size-2",
    dotSize3 = "dot-size-3";
  dotSize4 = "dot-size-4";
  stickSlider.find(".slick-dots li").each(function () {
    jQuery(this)
      .removeClass(dotSize1)
      .removeClass(dotSize2)
      .removeClass(dotSize3)
      .removeClass(dotSize4);
  });

  dot.prev().prev().prev().prev().addClass(dotSize1);
  dot.prev().prev().prev().addClass(dotSize2);
  dot.prev().prev().addClass(dotSize3);
  dot.prev().addClass(dotSize4);
  dot.next().addClass(dotSize4);
  dot.next().next().addClass(dotSize3);
  dot.next().next().next().addClass(dotSize2);
  dot.next().next().next().next().addClass(dotSize1);
}

// Sedora start
// Pgination and filter JS
function filter_pgination() {
  // Term filters
  jQuery(".edora-terms-filter ul li a").on("click", function () {
    jQuery(".edora-terms-filter ul li a").removeClass("active");
    jQuery(this).addClass("active");
    let terms_id = jQuery(this).data("id");
    let typ_terms_id = jQuery(".edora-inbanner-sec").attr("act_term")
      ? jQuery(".edora-inbanner-sec").attr("act_term")
      : "";
    jQuery(".edora-term-default a").attr("data-id", terms_id);
    jQuery(".edora-term-default a").text(jQuery(this).text());
    // Ajax Load news
    AjaxLoadnews(terms_id, 1, typ_terms_id);
  });

  // Pagination JS
  jQuery(".custom-pagination .for-pagi_item a").click(function () {
    let terms_id = parseInt(
      jQuery(".edora-terms-filter li a.active").data("id"),
    );
    let pageno = jQuery(this).attr("page-no");
    let typ_terms_id = jQuery(".edora-inbanner-sec").attr("act_term")
      ? jQuery(".edora-inbanner-sec").attr("act_term")
      : "";
    AjaxLoadnews(terms_id, pageno, typ_terms_id);
  });
}

// Ajax Load news
let isnewsAjaxProcess = false;
function AjaxLoadnews(termid, page_no, typ_terms_id) {
  if (!isnewsAjaxProcess) {
    isnewsAjaxProcess = true;
    jQuery.ajax({
      type: "POST",
      url: js_object.ajax_url, // WooCommerce AJAX URL
      data: {
        action: "news_cpt_posts",
        termid: termid,
        paged: page_no,
        is_ajax: true,
        typ_terms_id: typ_terms_id,
      },
      success: function (response) {
        if (response) {
          jQuery(".edora-news-list").empty();
          jQuery(".custom-pagination").remove();
          jQuery(".edora-news-list").html(response.posts_html);
          jQuery(".edora-news-list").after(response.pagination);
          edora_aos_init();
          filter_pgination();
          if (!isMobileDevice() && !isTabletDevice()) {
            jQuery(".edora-news-topbanner_terms li a").removeClass("active");
            jQuery(
              '.edora-news-topbanner_terms li a[termid="' + termid + '"]',
            ).addClass("active");
          } else {
            jQuery(
              ".edora-news-topbanner_terms #edora-news-default, .edora-news-topbanner_terms ul",
            ).removeClass("active");
          }
          var $target = jQuery(".edora-news-cpt");
          jQuery("html, body")
            .stop()
            .animate(
              {
                scrollTop: 0,
              },
              900,
              "swing",
              function () {},
            );
        }
        isnewsAjaxProcess = false;
      },
      error: function () {},
    });
  }
}

// Function to set the cookie
function setCookie(name, value, days) {
  // expire limit
  var date = new Date();
  date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
  expires = "; expires=" + date.toUTCString();

  // set cookie
  document.cookie = name + "=" + (value || "") + expires + "; path=/";
  jQuery("body").removeClass("edora-lightbox_open");
}

// Function to get the cookie value
function getCookie(cname) {
  let name = cname + "=";
  let decodedCookie = decodeURIComponent(document.cookie);
  let ca = decodedCookie.split(";");
  for (let i = 0; i < ca.length; i++) {
    let c = ca[i];
    while (c.charAt(0) == " ") {
      c = c.substring(1);
    }
    if (c.indexOf(name) == 0) {
      return c.substring(name.length, c.length);
    }
  }
  return "";
}

// Gsap scroll to top
function gsap_scroll_to_top() {
  gsap.registerPlugin(ScrollTrigger);
  const wrappers = document.querySelectorAll(".cartes-card");

  wrappers.forEach((wrapper, index) => {
    const card = wrapper.querySelector(".cartes-items");

    // Determine scale based on screen width (10% smaller on mobile)
    const isMobile = window.innerWidth <= 768; // adjust breakpoint as needed
    const initialScale = isMobile ? 0.9 : 1;
    const endScale = isMobile ? 0.81 : 0.9; // 10% smaller on mobile

    // For the last card, allow normal scroll without pinning
    if (index === wrappers.length - 1) {
      gsap.set(card, { opacity: 1, scale: initialScale });
    } else {
      gsap
        .timeline({
          scrollTrigger: {
            trigger: wrapper,
            start: isMobile ? "top 2%" : "top 10%", // slightly raise pin height on mobile
            end: "bottom top",
            scrub: true,
            pin: true,
            pinSpacing: false,
          },
        })
        .set(card, { opacity: 1, scale: initialScale })
        .to(card, { opacity: 0, scale: endScale, ease: "none" }, 0.01);
    }
  });
}

jQuery(document).ready(function ($) {
  setTimeout(() => {
    // Aos animation
    edora_aos_init();
  }, 500);

  /* Loaded Bar start */
  var $bar = $(".rbt-loadbar");
  var $percent = $("#precent");
  var progress = 0;
  var done = false;

  function setProgress(p) {
    progress = p;
    $bar.css("transform", "scaleX(" + p / 100 + ")");
    $percent.text(Math.round(p) + "%");
  }

  // Creep toward 90% while the page is loading
  var timer = setInterval(function () {
    if (done) return;
    setProgress(progress + (90 - progress) * 0.1);
  }, 150);

  function finish() {
    if (done) return;
    done = true;
    clearInterval(timer);
    setProgress(100);

    setTimeout(function () {
      $bar.addClass("is-done");
      setTimeout(function () {
        $bar.remove();
      }, 500);
    }, 350);
  }

  if (document.readyState === "complete") {
    finish();
  } else {
    window.addEventListener("load", finish);
  }
  setTimeout(finish, 10000); // fallback

  /* Scroll to top button start */
  jQuery(".scroll-to-top").on("click", function () {
    jQuery("html, body")
      .stop()
      .animate(
        {
          scrollTop: 0,
        },
        900,
        "swing",
        function () {},
      );
  });
  /* Scroll to top button end */

  jQuery("li span.icon").remove();
  jQuery("li.menu-item-has-children > .sub-menu").before(
    '<span class="dropdown_arrow"></span>',
  );

  /** Header Responsive Mobile menu icon start SE */
  jQuery(".hamburger-icon").on("click", function (e) {
    e.preventDefault();
    jQuery(this).children(".menu-btn").toggleClass("menu-is-open");
    jQuery("body").toggleClass("edora-responsive-open");
    jQuery("html").toggleClass("edora-open");
    jQuery(".edora-res-menu").toggleClass("open");
    jQuery("#site-header").toggleClass("open-menu");
  });

  jQuery(".dropdown_arrow").click(function () {
    jQuery(this).toggleClass("is-active");
    jQuery(this).next(".sub-menu").slideToggle(300);
  });
  /** Header Responsive Mobile menu icon end SE */

  /** On scroll JS start SE*/
  jQuery(window).on("scroll", function () {
    var scrollTop = $(this).scrollTop();
    var bannerHeight = $(".edora-filiere-banner").outerHeight(true);
    if (scrollTop > bannerHeight) {
      $(".edora-tabbing ul").addClass("fixed");
    } else {
      $(".edora-tabbing ul").removeClass("fixed");
    }
  });

  /** CTA button JS start SE*/
  if (jQuery(".edora-cta-btn").length > 0) {
    jQuery(document).on("click", ".edora-cta-btn", function (e) {
      e.preventDefault();
      e.stopImmediatePropagation();

      const href = jQuery(this).attr("href");
      if (!href) return;

      const tab = new URL(href, window.location.origin).searchParams.get("tab");

      if (!tab) return;

      // Trigger tab logic only (no navigation)
      jQuery(`.edora-tabbing ul li a[href="#${tab}"]`).triggerHandler("click");
    });
  } /** CTA button JS start SE*/

  jQuery(document).on("click", ".edora-cta-btn", function (e) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const href = jQuery(this).attr("href");
    if (!href) return;

    const tab = new URL(href, window.location.origin).searchParams.get("tab");

    if (!tab) return;

    // Trigger tab logic only (no navigation)
    jQuery(`[data-tab="${tab}"]`).triggerHandler("click");
  });

  /** CTA button JS end SE*/
  /** On scroll JS end SE*/
  if (document.querySelector(".edora-membres-lists")) {
    jQuery(".edora-membres-lists").each(function () {
      var membresslider = jQuery(this);

      var isDesktop = window.matchMedia("(min-width: 1025px)").matches;

      // Default slider settings
      var sliderArgs = {
        centerMode: true,
        centerPadding: "110px",
        infinite: true,
        slidesToShow: 4,
        slidesToScroll: 4,
        draggable: false,
        swipe: false,
        touchMove: false,
        dots: false,
        responsive: [
          {
            breakpoint: 1024,
            settings: {
              slidesToShow: 3.2,
              slidesToScroll: 1,
              centerMode: false,
              dots: false,
              infinite: false,
            },
          },
          {
            breakpoint: 767,
            settings: {
              slidesToShow: 2.1,
              slidesToScroll: 1,
              centerMode: false,
              dots: false,
            },
          },
        ],
      };

      // 👉 Add autoplay config ONLY for desktop
      //if (isDesktop) {
      sliderArgs.autoplay = true;
      sliderArgs.autoplaySpeed = 0;
      sliderArgs.speed = 4000;
      sliderArgs.cssEase = "linear";
      sliderArgs.arrows = false;
      sliderArgs.pauseOnHover = false;
      sliderArgs.pauseOnFocus = false;
      //}

      // Init slick
      membresslider.slick(sliderArgs);

      // // Dots control
      // ctm_slick_slider_dots(membresslider);

      // membresslider.find('.slick-dots li').on('click', function() {
      //     ctm_slick_slider_dots(membresslider);
      // });

      // membresslider.on('swipe', function() {
      //     ctm_slick_slider_dots(membresslider);
      // });
    });
  }

  // Photo Slider News
  const phot_lists = document.querySelector(
    ".page-template-template-devenir-membre #photo-lists",
  );
  if (phot_lists) {
    jQuery(phot_lists).each(function () {
      var phot_lists = jQuery(this);
      $(phot_lists).slick({
        arrows: false,
        dots: false,
        infinite: false,
        slidesToShow: 3.8,
        slidesToScroll: 1,
        responsive: [
          {
            breakpoint: 1024,
            settings: {
              slidesToShow: 1,
              centerMode: true,
              centerPadding: "0px",
              infinite: true,
            },
          },
          {
            breakpoint: 767,
            settings: {
              slidesToShow: 1,
              slidesToScroll: 1,
              centerMode: true,
              centerPadding: "32px",
              infinite: true,
            },
          },
        ],
      });
    });
  }

  // Photslider for a propos page
  const a_phot_lists = document.querySelector(
    ".page-template-template-a-propos #photo-lists",
  );
  if (a_phot_lists) {
    jQuery(a_phot_lists).each(function () {
      var a_phot_lists = jQuery(this);
      $(a_phot_lists).slick({
        arrows: false,
        dots: false,
        infinite: false,
        slidesToShow: 4,
        slidesToScroll: 1,
        variableWidth: true,
        responsive: [
          {
            breakpoint: 1024,
            settings: {
              slidesToShow: 1,
              infinite: true,
              centerMode: true,
              // initialSlide: 0
            },
          },
          {
            breakpoint: 767,
            settings: {
              centerMode: true,
              slidesToShow: 1,
              infinite: true,
            },
          },
        ],
      });
    });
  }

  // Slider News
  const news_wrapper = document.querySelector(".edora-news-slider");
  if (news_wrapper) {
    jQuery(".edora-news-slider").each(function () {
      var news_slider = jQuery(this);
      var btn = jQuery(this)
        .closest(".edora-news-section")
        .find(".comman-slider-btn");
      $(news_slider).slick({
        arrows: true,
        dots: false,
        infinite: false,
        slidesToShow: 3.1,
        centerMode: false,
        slidesToScroll: 1,
        variableWidth: false,
        appendArrows: btn,
        responsive: [
          {
            breakpoint: 1140,
            settings: {
              slidesToShow: 3,
            },
          },
          {
            breakpoint: 1024,
            settings: {
              slidesToShow: 2,
              dots: true,
            },
          },
          {
            breakpoint: 767,
            settings: {
              slidesToShow: 1.01,
              slidesToScroll: 1,
              dots: true,
            },
          },
        ],
      });

      // Defualt navigation button of slider
      if (jQuery(this).find(".slick-slide").length <= 4) {
        jQuery(this)
          .closest(".edora-news-section")
          .find(".comman-slider-btn")
          .html(
            '<button class="slick-prev slick-arrow slick-disabled" aria-label="Previous" type="button">Previous</button><button class="slick-next slick-arrow slick-disabled" aria-label="Next" type="button">Next</button>',
          );
      }
      // Slick slide JS with customize the dots
      ctm_slick_slider_dots(news_slider);
      news_slider.find(".slick-dots li").on("click", function () {
        ctm_slick_slider_dots(news_slider);
      });

      news_slider.on("swipe", function (event, slick, direction) {
        ctm_slick_slider_dots(news_slider);
      });
    });
  }

  // is tablet or mobile and member section
  if (
    (isTabletDevice() || isMobileDevice()) &&
    document.querySelector(".member-lists")
  ) {
    jQuery(".member-lists").each(function () {
      var mem_lists = jQuery(this);
      $(mem_lists).slick({
        arrows: false,
        dots: true,
        infinite: false,
        slidesToShow: 2.1,
        centerMode: false,
        slidesToScroll: 1,
        variableWidth: false,
        responsive: [
          {
            breakpoint: 1024,
            settings: {
              slidesToShow: 2,
            },
          },
          {
            breakpoint: 767,
            settings: {
              slidesToShow: 1.4,
            },
          },
        ],
      });
      // Slick slide JS with customize the dots
      ctm_slick_slider_dots(mem_lists);
      mem_lists.find(".slick-dots li").on("click", function () {
        ctm_slick_slider_dots(mem_lists);
      });

      mem_lists.on("swipe", function (event, slick, direction) {
        ctm_slick_slider_dots(mem_lists);
      });
    });
  }

  if (jQuery(".edora-fillieres-item").length > 0) {
    jQuery(".edora-fillieres-item").hover(
      function () {
        let gradient1 = jQuery(this).data("gradient_one");
        let gradient2 = jQuery(this).data("gradient_sec");
        jQuery(this).css(
          "background",
          "transparent linear-gradient(180deg, " +
            gradient1 +
            " 0%, " +
            gradient2 +
            " 100%) 0% 0% no-repeat padding-box",
        );
      },
      function () {
        jQuery(this).css("background", "unset");
      },
    );
  }

  if (jQuery(".edora-tabbing").length > 0) {
    var $ttarget = jQuery(".edora-team-section");
    $(".edora-tabbing").tabs({
      activate: function (event, ui) {
        jQuery("html, body")
          .stop()
          .animate(
            {
              scrollTop: $ttarget.offset().top,
            },
            900,
            "swing",
            function () {},
          );
        jQuery(".member-lists").each(function () {
          jQuery(this).slick("setPosition");
        });
      },
    });
  }

  // Edora Members Toggle dropdown
  $(".edora-members-drop-sec .dropdown-label").on("click", function () {
    var parent = $(this).closest(".edora-members-drop-sec");
    var dropdown = parent.find(".edora-dropdown-ul");

    // Toggle dropdown classes
    if (dropdown.hasClass("show")) {
      dropdown.removeClass("show").addClass("hide");
      parent.removeClass("open").addClass("closed");
    } else {
      dropdown.removeClass("hide").addClass("show");
      parent.removeClass("closed").addClass("open");
    }
  });

  // Edora Members Category click
  $(".edora-dropdown-ul .edora-dropdown-item").on("click", function () {
    let parent = $(this).closest(".edora-members-drop-sec");
    let dropdown = parent.find(".edora-dropdown-ul");
    let term = $(this).data("term");
    // 1. Update label text
    parent.find(".dropdown-label").text($(this).text());
    // 2. Close dropdown (hide)
    dropdown.removeClass("show").addClass("hide");
    // 3. Update parent state (open → closed)
    parent.removeClass("open").addClass("closed");
    // 4. AJAX Request
    $.ajax({
      url: js_object.ajax_url,
      type: "POST",
      data: {
        action: "edora_filter_membres",
        term: term,
      },
      beforeSend: function () {
        $(".edora-members-list").addClass("loading");
      },
      success: function (response) {
        $(".edora-members-list").html(response);
        $(".edora-members-list").removeClass("loading");
      },
    });
  });

  if (document.querySelector(".edora-news-section")) {
    // filter and pagination
    filter_pgination();

    // dropdown menu
    jQuery(".edora-terms-filter").click(function () {
      jQuery(this).toggleClass("is-active");
    });
  }

  if (document.querySelector(".edora-flexible-group")) {
    /**News single page nav JS SE*/
    jQuery(".edora-flexible-group").each(function () {
      var flexible_group = jQuery(this);
      flexible_group.find(".flex-nav-link").on("click", function () {
        var $target = jQuery(this).data("class");
        jQuery("html, body")
          .stop()
          .animate(
            {
              scrollTop: jQuery("." + $target).offset().top - 20,
            },
            900,
            "swing",
            function () {},
          );
      });
    });
  }

  // Cartes scroll Gsap
  if (document.querySelector(".cartes-repeater-wrapper")) {
    if (window.scrollY === 0) {
      gsap_scroll_to_top();
    } else {
      window.scrollTo(0, 0);
      setTimeout(() => {
        gsap_scroll_to_top();
      }, 1500);
    }
  }
});
