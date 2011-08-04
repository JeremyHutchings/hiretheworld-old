google.load("visualization", "1", {
  packages: [ "corechart" ]
});

function addCommas(nStr) {
  nStr += "";
  var x = nStr.split("."), x1 = x[0], x2 = x.length > 1 ? "." + x[1] : "", rgx = /(\d+)(\d{3})/;
  while (rgx.test(x1)) {
    x1 = x1.replace(rgx, "$1" + "," + "$2");
  }
  return x1 + x2;
}

function drawChart(stats, chart_area) {
  var data = new google.visualization.DataTable();
  data.addColumn("string");
  data.addColumn("number", "No. of Video Entries");
  data.addColumn("number", "No. of Applicants Participating");
  $.each(stats, function(date, values) {
    var num_videos = values.num_of_videos, num_participants = values.num_of_participants;
    data.addRow([ date, {
      v: num_videos,
      f: addCommas(num_videos)
    }, {
      v: num_participants,
      f: addCommas(num_participants)
    } ]);
  });
  (new google.visualization.LineChart(chart_area.get(0))).draw(data, {
    width: chart_area.width(),
    height: 300,
    gridlineColor: "lightgrey",
    colors: [ "#006bb3", "#ffdc00" ],
    chartArea: {
      width: chart_area.width() - 100
    },
    hAxis: {
      slantedText: false,
      showTextEvery: 7
    },
    vAxis: {
      slantedText: false
    },
    legend: "bottom",
    pointSize: 5
  });
}

function drawViewChart(stats, chart_area) {
  var data = new google.visualization.DataTable();
  data.addColumn("string");
  data.addColumn("number", "Total Video Views");
  data.addColumn("number", "YouTube Views");
  data.addColumn("number", "HiretheWorld Views");
  data.addColumn("number", "Other External Views");
  $.each(stats, function(date, values) {
    var total = values.total, yt = values.yt, htw = values.htw, other = values.other;
    data.addRow([ date, {
      v: total,
      f: addCommas(total)
    }, {
      v: yt,
      f: addCommas(yt)
    }, {
      v: htw,
      f: addCommas(htw)
    }, {
      v: other,
      f: addCommas(other)
    } ]);
  });
  (new google.visualization.LineChart(chart_area.get(0))).draw(data, {
    width: chart_area.width(),
    height: 300,
    gridlineColor: "lightgrey",
    colors: [ "#006bb3", "#ffdc00", "#9dd52a", "ec72ab" ],
    chartArea: {
      width: chart_area.width() - 100
    },
    hAxis: {
      slantedText: false,
      showTextEvery: 7
    },
    vAxis: {
      slantedText: false
    },
    legend: "bottom",
    pointSize: 5
  });
}

$(function() {
  $(".datepicker").each(function(index, element) {
    $(element).datepicker({
      dateFormat: "MM d, yy",
      minDate: new Date($('input[name="total_points_start"]', ".contest-datepickers").val()),
      maxDate: new Date()
    });
  });
  $(".contest-datepickers .datepicker").change(function(ev) {
    $.getJSON($('input[name="rank-analytics-url"]').val(), {
      id: $("#contest-id").val(),
      start: $(".contest-datepickers input.datepicker:first").val(),
      end: $(".contest-datepickers input.datepicker:last").val()
    }, function(data) {
      drawChart(data, $("#contest-chart"));
    });
  });
  $(".views-datepickers .datepicker").change(function(ev) {
    $.getJSON($('input[name="view-analytics-url"]').val(), {
      id: $("#contest-id").val(),
      start: $(".views-datepickers input.datepicker:first").val(),
      end: $(".views-datepickers input.datepicker:last").val()
    }, function(data) {
      drawViewChart(data, $("#views-chart"));
    });
  });
  $(".datepicker:first").change();
  $(".datepicker:last").change();
});