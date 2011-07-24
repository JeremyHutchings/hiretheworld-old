$(function() {
  $(".contest-header a").click(function(ev) {
    ev.preventDefault();
  });
  $('a[href="#top"]').click(function(ev) {
    ev.preventDefault();
    $("html, body").animate({
      scrollTop: $("body").offset().top
    }, 1111);
  });
  $(".upload-entry, .submit-pitch, .package").click(function(ev) {
    ev.preventDefault();
  });
  $("#brief div.listFilter a").click(function(ev) {
    ev.preventDefault();
    $("html, body").animate({
      scrollTop: $($(this).attr("href")).offset().top
    }, 1111);
  });
  $(".portalBlock .action").click(function(ev) {
    ev.preventDefault();
    if ($(this).html() === "Click for more details") {
      $(this).html("Click to hide details");
    } else {
      $(this).html("Click for more details");
    }
    $("." + $(this).attr("name")).slideToggle();
  });
});