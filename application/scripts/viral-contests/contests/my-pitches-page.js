google.load("visualization", "1", {
  packages: [ "corechart" ]
});

function toHex(N) {
  if (N === null) {
    return "00";
  }
  N = parseInt(N);
  if (N === 0 || isNaN(N)) {
    return "00";
  }
  N = Math.max(0, N);
  N = Math.min(N, 255);
  N = Math.round(N);
  return "0123456789ABCDEF".charAt((N - N % 16) / 16) + "0123456789ABCDEF".charAt(N % 16);
}

function rgb2hex(str) {
  if (str.substring(0, 3) === "rgb") {
    var arr = str.split(","), r = arr[0].replace("rgb(", "").trim(), g = arr[1].trim(), b = arr[2].replace(")", "").trim(), hex = [ toHex(r), toHex(g), toHex(b) ];
    return "#" + hex.join("");
  } else {
    return str;
  }
}

function addCommas(nStr) {
  nStr += "";
  var x = nStr.split("."), x1 = x[0], x2 = x.length > 1 ? "." + x[1] : "", rgx = /(\d+)(\d{3})/;
  while (rgx.test(x1)) {
    x1 = x1.replace(rgx, "$1" + "," + "$2");
  }
  return x1 + x2;
}

function drawChart(stats, chart_area, color) {
  var data = new google.visualization.DataTable();
  data.addColumn("string");
  data.addColumn("number", "Points");
  $.each(stats, function(date, values) {
    var points = values.points, rank = values.rank, max_rank = values.max_rank;
    data.addRow([ date, {
      v: points,
      f: addCommas(points) + "\n" + "Rank: " + rank + "/" + max_rank
    } ]);
  });
  (new google.visualization.LineChart(chart_area.get(0))).draw(data, {
    width: chart_area.width(),
    height: 300,
    colors: [ color ],
    gridlineColor: "lightgrey",
    chartArea: {
      width: chart_area.width() - 100
    },
    hAxis: {
      slantedText: false,
      showTextEvery: 4
    },
    vAxis: {
      slantedText: false
    },
    legend: "none",
    pointSize: 10
  });
}

$(function() {
  $(".analytics .analytics-toggler").one("click", function(ev) {
    ev.preventDefault();
    var chart_area = $("div.chart-area", $(this).closest(".section")), color = $(".datepicker", $(this).closest(".section")).css("background-color");
    chart_area.slideDown("slow");
    $(".datepickers", $(this).closest(".section")).fadeIn("slow");
    $(".specific-stats", $(this).closest(".section")).fadeIn("slow");
    $(".analytics-toggler", $(this).closest(".section")).click(function(ev) {
      ev.preventDefault();
      chart_area.slideToggle("slow");
      $(".datepickers", $(this).closest(".section")).fadeToggle("slow");
      $(".specific-stats", $(this).closest(".section")).fadeToggle("slow");
    });
    var options = '';
    if ( $('input[type="checkbox"]', $(this).closest(".section")).length ) {
      $('input[type="checkbox"]:checked', $(this).closest(".section")).each(function(index, val){
        options += $(this).attr('name') + ',';
      });
      options = options.slice(0,-1);
    }
    $.getJSON($('input[name="analytics-url"]').val(), {
      type: $('input[name="point-type"]', $(this).closest(".section")).val(),
      source: $('select[name="sources"]', $(this).closest(".section")).val(),
      id: $('input[name="entry_id"]', $(this).closest(".analytics")).val(),
      start: $("input.datepicker:first", $(this).closest(".analytics")).val(),
      end: $("input.datepicker:last", $(this).closest(".analytics")).val(),
      view_options: options
    }, function(data) {
      drawChart(data, chart_area, rgb2hex(color));
    });
  });
  $(".withdraw-form .current").click(function(ev) {
    ev.preventDefault();
    var withdraw_form = $(this).closest(".withdraw-form");
    withdraw_form.submit();
  });
  $(".listFilter .withdraw_button").click(function(ev) {
    ev.preventDefault();
    $(this).parent().toggle();
    var parent = $(this).closest(".portalContent"), withdraw_form = $(".withdraw_panel", parent);
    withdraw_form.toggle();
  });
  $("#my-pitches .yes").click(function(ev) {
    ev.preventDefault();
    var withdraw_form = $(this).closest("form");
    withdraw_form.submit();
  });
  $("#my-pitches .no").click(function(ev) {
    ev.preventDefault();
    var button = $(this).closest(".portalContent").find(".withdraw_button");
    button.click();
  });
  var contest_start = $('input[name="contest-start-date"]').val(), contest_end = $('input[name="contest-end-date"]').val();
  $(".datepicker").each(function(index, element) {
    var entry_submit_date = $('input[name="entry-submit-date"]', $(element).closest(".portalBlock")).val();
    $(element).datepicker({
      dateFormat: "MM d, yy",
      minDate: new Date(entry_submit_date),
      maxDate: new Date()
    });
  });
  $('select[name="sources"]').change(function(ev) {
    $(".datepicker:first", $(this).closest(".section")).change();
  });
  $('input[type="checkbox"]').click(function(ev){
    $(".datepicker:first", '.viewership-pts-section').change();
  });
  $(".datepicker").change(function(ev) {
    var chart_area = $("div.chart-area", $(this).closest(".section")), color = $(this).css("background-color");
    var options = '';
    if ( $('input[type="checkbox"]', $(this).closest(".section")).length ) {
      $('input[type="checkbox"]', $(this).closest(".section")).each(function(index, val){
        if ( $(this).is(':checked') ) {
          options += $(this).attr('name') + ',';
        }
      });
      options = options.slice(0,-1);
    }
    $.getJSON($('input[name="analytics-url"]').val(), {
      type: $('input[name="point-type"]', $(this).closest(".section")).val(),
      source: $('select[name="sources"]', $(this).closest(".section")).val(),
      id: $('input[name="entry_id"]', $(this).closest(".analytics")).val(),
      start: $("input.datepicker:first", $(this).closest(".section")).val(),
      end: $("input.datepicker:last", $(this).closest(".section")).val(),
      view_options: options
    }, function(data) {
      drawChart(data, chart_area, rgb2hex(color));
    });
  });
});