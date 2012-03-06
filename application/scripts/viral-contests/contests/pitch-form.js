$(function() {
  $('.help').each(function() { $(this).qtip({content:{text: $(this).next('div.tooltip').html()}, position:{my:'left center', at: 'right center'}, style:{classes:'tooltip ui-tooltip-light'} }); });
  $("#pitch-form").validate({
    rules: {
      title: {
        maxlength: 60
      },
      description: {
        maxlength: 1e3
      }
    }
  });
  $("#submit-form").click(function(ev) {
    ev.preventDefault();
    if ($("#pitch-form").valid()) {
      $("#ajax-loader").modal({
        close: false,
        maxHeight: 70,
        maxWidth: 120
      });
      $("#pitch-form").append($('#contest-id'));
      $("#pitch-form").submit();
    }
  });
  $("input, textarea").keyup(function(ev) {
    var left = parseInt($(this).attr("maxlength")) - $(this).val().length, text = "";
    $("." + $(this).attr("name")).text(left + " characters left");
    if (left === 0) {
      $(this).val($(this).val().substr(0, parseInt($(this).attr("maxlength"))));
    }
  });
});
