function stripForm() {
  $("form#video-form").hide("fast");
  $("form#video-form").find("input,textarea,select").not('input[name="file"],input[name="token"]').remove();
}
function getYoutubeCreds() {
  $.post($("form#video-form").attr("action"), {
    genre_id: $('select[name="genre_id"]').val(),
    rating_id: $('select[name="rating_id"]').val(),
    tags: $('textarea[name="tags"]').val(),
    id: $('input[name="id"]').val(),
    user_id: $('input[name="user_id"]').val(),
    contest_id: $('input[name="contest_id"]').val(),
    title: $('input[name="title"]').val(),
    description: $('textarea[name="description"]').val()
  }, function(data) {
    $("form#video-form").attr("action", data.action);
    $("form#video-form").append('<input type="hidden" name="token" value="' + data.token + '" />');
    $("form#video-form").append('<input type="hidden" name="credits_set" value="true" />');
    stripForm();
    $("form#video-form").submit();
  }, "json");
}
$(function() {
  $(".help").tooltip({
    position: "center right",
    offset: [ 0, 10 ]
  });
  $("form#video-form").validate({
    rules: {
      title: {
        maxlength: 60
      },
      description: {
        minlength: 75,
        maxlength: 5e3
      },
      tags: {
        maxlength: 500
      }
    }
  });
  $("a#submit-form").click(function(ev) {
    ev.preventDefault();
    if ($("form#video-form").valid()) {
      $("#ajax-loader").modal({
        close: false,
        maxHeight: 70,
        maxWidth: 120
      });
      $.ajaxFileUpload({
        url: $("#base_url").val() + "viral-contests/entries/setThumbnail/" + $('input[name="contest-id"]').val(),
        secureuri: true,
        fileElementId: "thumbnail",
        dataType: "json",
        success: function(data, status) {
          $("form#video-form").append('<input type="hidden" name="id" value="' + data.entry_id + '" />');
          getYoutubeCreds();
        },
        error: function(data, status, e) {
          alert(e);
        }
      });
    }
  });
  $("input, textarea").keyup(function(ev) {
    var left = parseInt($(this).attr("maxlength")) - $(this).val().length, text = "";
    $('.'+$(this).attr('name')).text(left + " characters left");
    if (left === 0) {
      $(this).val($(this).val().substr(0, parseInt($(this).attr("maxlength"))));
    }
  });
});