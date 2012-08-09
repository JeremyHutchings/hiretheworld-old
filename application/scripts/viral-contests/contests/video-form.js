function stripForm() {
  $("form#video-form").hide("fast");
  $("form#video-form").find("input,textarea,select").not('input[name="file"],input[name="token"]').remove();
}
function getYoutubeCreds() {
  $.post($("form#video-form").attr("action"),{
    genre_id: $('select[name="genre_id"]').val(),
    rating_id: $('select[name="rating_id"]').val(),
    tags: $('textarea[name="tags"]').val(),
    id: $('input[name="id"]').val(),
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
  $('.help').each(function() { $(this).qtip({content:{text: $(this).next('div.tooltip').html()}, position:{my:'left center', at: 'right center'}, style:{classes:'tooltip ui-tooltip-light'} }); });
  $("#video-form").validate({
    rules: {
      title: {
        maxlength: 60
      },
      description: {
        minlength: 75,
        maxlength: 5e3
      },
      tags: {
        csvMaxLength: 25,
        alphanumericTags: 1
      }
    }
  });
  $("#submit-form").click(function(ev) {
    ev.preventDefault();
    if ($("#video-form").valid()) {
      $("#ajax-loader").modal({
        close: false,
        maxHeight: 70,
        maxWidth: 120
      });
      $.ajaxFileUpload({
        url: $("#base_url").val() + "viral-contests/entries/setThumbnail/" + $('input[name="contest_id"]').val() + '/',
        secureuri: true,
        fileElementId: "thumbnail",
        dataType: "json",
        success: function(data, status) {
          $("form#video-form").append('<input type="hidden" name="id" value="' + data.entry_id + '" />');
          getYoutubeCreds();
        },
        error: function(data, status, e) {
          alert("Your video did not upload correctly.");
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
