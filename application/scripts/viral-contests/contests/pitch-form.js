$(function() {
  $(".help").tooltip({
    position: "center right",
    offset: [ 10, 10 ]
  });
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
    console.log($("#pitch-form").valid())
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