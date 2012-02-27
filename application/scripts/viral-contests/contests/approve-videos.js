$(function() {
  $('.help').each(function() { $(this).qtip({content:{text: $(this).next('div.tooltip').html()}, position:{my:'left center', at: 'right center'}, style:{classes:'tooltip ui-tooltip-light'} }); });
  $(".approve-form .approve-submitter").click(function(ev) {
    ev.preventDefault();
    var approve_form = $(this).closest(".approve-form");
    if ($("form", approve_form).valid()) {
      $("#ajax-loader").modal({
        close: false,
        maxHeight: 70,
        maxWidth: 120
      });
      $("form", approve_form).ajaxSubmit({
        dataType: "json",
        success: function(data) {
          $.modal.close();
          if (data.response === true) {
            approve_form.closest(".video_frame").animate(
            {
              opacity: 'hide'
            },
            'slow',
            function() {
              $(this).remove();
            });
            $(".video-queue").html(parseInt($(".video-queue").html(), 10) - 1);
          } else {
            alert("Error");
          }
        }
      });
    }
  });
  $(".decline-form .decline-submitter").click(function(ev) {
    ev.preventDefault();
    var decline_form = $(this).closest(".decline-form");
    if ($("form", decline_form).valid()) {
      $("#ajax-loader").modal({
        close: false,
        maxHeight: 70,
        maxWidth: 120
      });
      $("form", decline_form).ajaxSubmit({
        dataType: "json",
        success: function(data) {
          $.modal.close();
          if (data.response === true) {
            decline_form.closest(".video_frame").hide("slow");
            $(".video-queue").html(parseInt($(".video-queue").html(), 10) - 1);
          } else {
            alert("Error");
          }
        }
      });
    }
  });
  $("a.exp").click(function(ev) {
    ev.preventDefault();
    $(".video_frame a.expand-link").click();
  });
  $("a.col").click(function(ev) {
    ev.preventDefault();
    $(".video_frame a.collapse-link").click();
  });
  $(".approve-form .cancel-approve").click(function(ev) {
    ev.preventDefault();
    var approve_form = $(this).closest(".approve-form"), video_frame = $(this).closest(".video_frame");
    approve_form.hide();
    $("div.approve-link", video_frame).show();
    video_frame.css("border-bottom", "solid 1px #666");
  });
  $(".decline-form .cancel-decline").click(function(ev) {
    ev.preventDefault();
    var decline_form = $(this).closest(".decline-form"), video_frame = $(this).closest(".video_frame");
    decline_form.hide();
    $("div.approve-link", video_frame).show();
    video_frame.css("border-bottom", "solid 1px #666");
  });
  $(".video_frame .approve_button").click(function(ev) {
    ev.preventDefault();
    var video_frame = $(this).closest(".video_frame");
    $(".approve-form", video_frame).show();
    $("div.approve-link", video_frame).hide();
    video_frame.css("border-bottom", "0");
  });
  $("input.star", "form.approve-msg").rating({
    required: true
  });
  $(".video_frame .decline_button").click(function(ev) {
    ev.preventDefault();
    var video_frame = $(this).closest(".video_frame");
    $(".decline-form", video_frame).show();
    $("div.approve-link", video_frame).hide();
    video_frame.css("border-bottom", "0");
  });
  $(".video_frame img.play-icon").click(function(ev) {
    ev.preventDefault();
    $("a.expand-link", $(this).closest(".video_frame")).click();
  });
  $(".video_frame a.expand-link").live("click", function(ev) {
    ev.preventDefault();
    var description_body = $(this).closest(".video_frame").find(".description-body"), video_frame = $(this).closest(".video_frame");
    video_frame.removeClass("span-8").addClass("span-24");
    $(".video_right", video_frame).addClass("span-10").removeClass("span-7").removeClass("hidden");
    $(".video_left", video_frame).addClass("span-13").removeClass("span-7");
    $(".video_meat", video_frame).addClass("span-23");
    $(".video-entry img", video_frame).hide();
    $(".video-entry div", video_frame).show();
    $("div.approve-link", video_frame).show();
    $(this).addClass("collapse-link").removeClass("expand-link").html("collapse");
  });
  $(".video_frame a.collapse-link").live("click", function(ev) {
    ev.preventDefault();
    var description_body = $(this).closest(".video_frame").find(".description-body"), video_frame = $(this).closest(".video_frame");
    video_frame.removeClass("span-24").addClass("span-8");
    $(".video_left", video_frame).addClass("span-7").removeClass("span-13");
    $(".video_right", video_frame).addClass("span-7").removeClass("span-10").addClass("hidden");
    $(".video_meat", video_frame).removeClass("span-23");
    $("div.approve-link", video_frame).hide();
    $(".approve-form", video_frame).hide();
    $(".decline-form", video_frame).hide();
    $(".video-entry img", video_frame).show();
    $(".video-entry div").hide();
    $(this).removeClass("collapse-link").addClass("expand-link").html("expand");
    video_frame.css("border-bottom", "solid 1px #666");
  });
});
