Date.prototype.add = function(days) {
  this.setTime(this.getTime() + days * 864e5);
};

function width(n) {
  return parseFloat(n * 100) + "%";
}

function ordinal(n) {
  var rem = n % 10, str = "";
  if (rem === 1 && n !== 11) {
    str = n + "st";
  } else if (rem === 2 && n !== 12) {
    str = n + "nd";
  } else if (rem === 3 && n !== 13) {
    str = n + "rd";
  } else {
    str = n + "th";
  }
  return str;
}

function updatePickers(){
  var cur_year = new Date();
  cur_year = cur_year.getFullYear();
  var cur_date = new Date( $('td.ul_period', 'tr.start-dates').html()+', '+cur_year )
  $('input[name^="early_prize_date"]').datepicker("destroy");
  $('input[name^="early_prize_date"]').datepicker({
    minDate: cur_date,
    dateFormat: "yy-mm-dd"
  });
  var old_date = new Date($('input[name^="early_prize_date"]').val() );
  console.log(old_date);
  console.log(cur_date);
  if (old_date < cur_date) {
    $('input[name^="early_prize_date"]').datepicker('setDate', cur_date);
  }
}

var month = new Array(12);
month[0] = "January";
month[1] = "February";
month[2] = "March";
month[3] = "April";
month[4] = "May";
month[5] = "June";
month[6] = "July";
month[7] = "August";
month[8] = "September";
month[9] = "October";
month[10] = "November";
month[11] = "December";

function custom_format(val) {
  if (String(val).length === 1) {
    return "0" + val;
  } else {
    return val;
  }
}

function updateTimeline(dateText) {
  var date = new Date(dateText);
  $("td", "tr.start-dates").each(function() {
    $(this).text(month[date.getMonth()] + " " + date.getDate());
    date.add($('input[name="' + $(this).attr("class") + '"]').val());
  });
}

function custom_convert(val) {
  var minute = Math.floor(val / 60), sec = val % 60;
  return custom_format(minute) + ":" + custom_format(sec);
}

function addit_prize(count) {
  var html = '<div class="span-3 append-bottom">Prize ' + count + " (optional)</div>";
  html += '<div class="span-3 append-bottom last"><input type="text" name="prize[]" class="span-3 last"></div>';
  return html;
}

$(function() {
  var file_count = 2, choice_prize_count = $(".choice_prizes").attr("name") ? parseInt($(".choice_prizes").attr("name")) + 1 : 3, viral_prize_count = $(".viral_prizes").attr("name") ? parseInt($(".viral_prizes").attr("name")) + 1 : 3, sharing_prize_count = $(".sharing_prizes").attr("name") ? parseInt($(".sharing_prizes").attr("name")) + 1 : 3;
  $("textarea[maxlength]").each(function() {
    var left = parseInt($(this).attr("maxlength")) - $(this).val().length, text = "";
    $(".chars_left", 'label[for="' + $(this).attr("name") + '"]').text("(" + left + " characters left)");
  });
  $("textarea[maxlength]").keyup(function() {
    var left = parseInt($(this).attr("maxlength")) - $(this).val().length, text = "";
    $(".chars_left", 'label[for="' + $(this).attr("name") + '"]').text("(" + left + " characters left)");
    if (left === 0) {
      $(this).val($(this).val().substr(0, parseInt($(this).attr("maxlength"))));
    }
  });
  $(".save").click(function(ev) {
    ev.preventDefault();
    if ( $("#vt").valid() ) {
      $("#ajax-loader").modal({
        close: false,
        maxHeight: 70,
        maxWidth: 120
      });
      $('input[name="next"]').val(0);
      $("#vt").submit();
    }
  });
  $(".confirm").click(function(ev) {
    ev.preventDefault();
    if ( $("#vt").valid() ) {
      $("#ajax-loader").modal({
        close: false,
        maxHeight: 70,
        maxWidth: 120
      });
      $('input[name="next"]').val(1);
      $("#vt").submit();
    }
  });
  $(".more_awards").click();
  $(".format_adder").live("click", function(ev) {
    ev.preventDefault();
    $('input[name="file_formats"]').show();
    $(".default_file_formats").remove();
    $(this).remove();
  });
  $('input[value="no_min_res"]').click(function(ev) {
    $('input[name="min_res"]').val("");
  });
  $('input[name="min_res"]').click(function(ev) {
    $('input[value="yes_min_res"]').click();
  });
  $('input[name="other"]').change(function(ev) {
    if ($(this).not(":checked").length === 1) {
      $('input[name="other_must_have"]').val("");
    }
  });
  $('input[name="other_must_have"]').keyup(function(ev) {
    if ($(this).val() !== "") {
      'input[name="other"]'.attr("checked", "checked");
    }
  });
  $(".file_adder").live("click", function(ev) {
    ev.preventDefault();
    $(".files").append('<input type="file" name="file_' + file_count + '"/><a href="#" class="clear-file">(-) Clear</a><br/>');
    file_count++;
  });
  $(".choice_prize_adder").live("click", function(ev) {
    ev.preventDefault();
    $(".choice_prizes").append('<label for="choice_prize" class="span-4">' + ordinal(choice_prize_count) + ' Prize (optional)</label><div class="span-3 last"><input type="text" name="choice_prize[]" value="" class="span-3"></div>');
    choice_prize_count++;
  });
  $(".early_prize_adder").live("click", function(ev) {
    ev.preventDefault();
    var cur_year = new Date();
    cur_year = cur_year.getFullYear();
    $(".early_prizes").append('<div class="early-prize-group"><div class="span-3 append-1"><label for="early_prize" class="right">Early Entry Prize</label></div><div class="span-3 right last"><input type="text" name="early_prize[]" class="span-3"></div><div class="span-3 append-1"><label for="early_prize_date" class="tiny right">by this date</label></div><div class="span-3 right last"><input type="text" name="early_prize_date[]" class="span-2 tiny right last"></div></div>');
    $('input[name^="early_prize_date"]').datepicker({
      minDate: new Date( $('td.ul_period', 'tr.start-dates').html()+', '+cur_year ),
      dateFormat: "yy-mm-dd"
    });
  });
  $(".viral_prize_adder").live("click", function(ev) {
    ev.preventDefault();
    $(".viral_prizes").append('<label for="viral_prize" class="span-4">' + ordinal(viral_prize_count) + ' Prize (optional)</label><div class="span-3 last"><input type="text" name="viral_prize[]" value="" class="span-3"></div>');
    viral_prize_count++;
  });
  $(".sharing_prize_adder").live("click", function(ev) {
    ev.preventDefault();
    $(".sharing_prizes").append('<label for="sharing_prize" class="span-3">' + ordinal(sharing_prize_count) + ' Prize (optional)</label><div class="span-3 last"><input type="text" name="sharing_prize[]" value="" class="span-3"></div>');
    sharing_prize_count++;
  });
  $(".bonus_adder").live("click", function(ev) {
    ev.preventDefault();
    $(".geo_bonuses").append('<div><label for="point_multiplier" class="span-2">Views in</label><select name="country[]" class="span-4 last">' + $('select[name="country[]"]').html() + '</select></div><div class="prepend-2"><input type="text" name="point_multiplier[]" value="" class="span-2" min="1.5"><label for="point_multiplier" class="span-2 last">x Points</label></div>');
  });
  $(".file-remover").live("click", function(ev) {
    ev.preventDefault();
    var link = $(this), url = $("#base_url").val() + "viral-contests/contests/removeFile/" + $(this).attr("name") + "/";
    $.getJSON(url, function(data) {
      if (data.response === true) {
        link.next("br").remove();
        $('a[name="' + link.attr("name") + '"]', ".files").remove();
      }
    });
  });
  $("#logo_remover").live("click", function(ev) {
    ev.preventDefault();
    var remove_link = $(this), url = $("#base_url").val() + "viral-contests/contests/removeFile/" + $(this).attr("name") + "/";
    $.getJSON(url, function(data) {
      if (data.response === true) {
        $(".contest-logo").closest("div").remove();
        remove_link.remove();
        $(".logo-place").append('<input type="file" name="logo" value=""><a href="#" class="clear-file">(-) Clear</a>');
      }
    });
  });
  $("a.clear-file").live("click", function(ev) {
    ev.preventDefault();
    $(this).prev('input[type="file"]').wrap('<span id="temp-form">');
    $("input", "#temp-form").val("");
    $("#temp-form").replaceWith($("#temp-form").contents());
  });
  $('input[name="start_date"]').datepicker({
    onSelect: function(dateText, inst) {
      updateTimeline(dateText);
    },
    minDate: new Date(),
    dateFormat: "yy-mm-dd"
  });
  $('input[name^="early_prize_date"]').datepicker({
    minDate: new Date(),
    dateFormat: "yy-mm-dd"
  });
  $("#video-length-slider").slider({
    min: 30,
    max: 600,
    value: $('input[name="video_length"]').val(),
    step: 30,
    slide: function(event, ui) {
      $('input[name="video_length"]').val(ui.value);
      $(".digital").html(custom_convert(ui.value));
    }
  });
  $(".criteria-slider").each(function() {
    var input_element = $(this).next('input[type="hidden"]');
    $(this).slider({
      min: 0,
      max: 100,
      value: input_element.val(),
      step: 1,
      slide: function(event, ui) {
        input_element.val(ui.value);
      }
    });
  });
  $(".digital").html(custom_convert($("#video-length-slider").slider("value")));
  $("input", ".period").keyup(function() {
    var total = 0;
    $("td." + $(this).attr("name"), "tr.lengths").text($(this).val() + " Days");
    $("input", ".period").each(function() {
      total += parseInt($(this).val());
    });
    if (total !== 0) {
      $("input", ".period").each(function() {
        $("td." + $(this).attr("name")).css("width", width($(this).val() / total));
      });
    }
    if ($('input[name="start_date"]').val()) {
      updateTimeline($('input[name="start_date"]').val());
    }
  }).keyup();
  if ($('input[name="dl_period"]').length) {
    updatePickers();
    $('input[name="dl_period"]').live('change', function(){
      updatePickers();
    });
  }
  
});