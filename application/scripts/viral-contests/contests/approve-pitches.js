$(function() {
  $("a.exp").click(function(ev) {
    ev.preventDefault();
    $(".pitch_frame a.expand-link").click();
  });
  $("a.col").click(function(ev) {
    ev.preventDefault();
    $(".pitch_frame a.collapse-link").click();
  });
  $(".reply-form .radio3").click(function(ev) {
    var reply_form = $(this).closest(".reply-form");
    reply_form.find("textarea").addClass("required");
  });
  $(".reply-form .radio1, .reply-form .radio2").click(function(ev) {
    var reply_form = $(this).closest(".reply-form");
    reply_form.find("textarea").removeClass("required");
    reply_form.find("textarea").removeClass("error");
  });
  $(".reply-form .reply-submitter").click(function(ev) {
    ev.preventDefault();
    var reply_form = $(this).closest(".reply-form");
    if ($("form", reply_form).valid()) {
      $("#ajax-loader").modal({
        close: false,
        maxHeight: 70,
        maxWidth: 120
      });
      $("form", reply_form).ajaxSubmit({
        dataType: "json",
        success: function(data) {
          $.modal.close();
          if (data.response === true) {
            reply_form.closest(".pitch_frame").hide("slow");
            $(".pitch-queue").html(parseInt($(".pitch-queue").html(), 10) - 1);
          } else {
            alert("Error");
          }
        }
      });
    }
  });
  $(".reply-form .cancel-reply").click(function(ev) {
    ev.preventDefault();
    var reply_form = $(this).closest(".reply-form"), pitch_frame = $(this).closest(".pitch_frame");
    reply_form.hide();
    $("div.reply-link", pitch_frame).show();
    pitch_frame.css("border-bottom", "solid 1px #666");
  });
  $(".pitch_frame .reply_button").click(function(ev) {
    ev.preventDefault();
    var pitch_frame = $(this).closest(".pitch_frame");
    $(".reply-form", pitch_frame).show();
    $("div.reply-link", pitch_frame).hide();
    pitch_frame.css("border-bottom", "0");
  });
  $(".pitch_frame .reply_button").click(function(ev) {
    ev.preventDefault();
    var pitch_frame = $(this).closest(".pitch_frame");
    $(".reply-form", pitch_frame).show();
    $("div.reply-link", pitch_frame).hide();
    pitch_frame.css("border-bottom", "0");
  });
  $(".pitch_frame a.expand-link").live("click", function(ev) {
    ev.preventDefault();
    var description_body = $(this).closest(".pitch_frame").find(".description-body"), pitch_frame = $(this).closest(".pitch_frame");
    $(".excerpt", description_body).addClass("hidden");
    $(".full-body", description_body).removeClass("hidden");
    pitch_frame.removeClass("span-8").addClass("span-24");
    $(".pitch_left", pitch_frame).addClass("span-16").removeClass("span-7");
    $(".pitch_right", pitch_frame).removeClass("hidden");
    $(".pitch_meat", pitch_frame).addClass("span-23");
    $(this).addClass("collapse-link").removeClass("expand-link").html("collapse");
    $("div.reply-link", pitch_frame).show();
  });
  $(".pitch_frame a.collapse-link").live("click", function(ev) {
    ev.preventDefault();
    var description_body = $(this).closest(".pitch_frame").find(".description-body"), pitch_frame = $(this).closest(".pitch_frame");
    $(".excerpt", description_body).removeClass("hidden");
    $(".full-body", description_body).addClass("hidden");
    pitch_frame.removeClass("span-24").addClass("span-8");
    $(".pitch_left", pitch_frame).addClass("span-7").removeClass("span-16");
    $(".pitch_right", pitch_frame).addClass("hidden");
    $(".pitch_meat", pitch_frame).removeClass("span-23");
    $(this).removeClass("collapse-link").addClass("expand-link").html("expand");
    $("div.reply-link", pitch_frame).hide();
    $(".reply-form", pitch_frame).hide();
    pitch_frame.css("border-bottom", "solid 1px #666");
  });
  $("a.show-more").live("click", function(ev) {
    ev.preventDefault();
    $("a.expand-link", $(this).closest(".pitch_frame")).click();
  });
});