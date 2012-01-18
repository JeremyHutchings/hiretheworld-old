google.load("visualization", "1", {
  packages: [ "corechart" ]
});

function drawChart(stats, chart_area) {
  var data = new google.visualization.DataTable();
  data.addColumn("string", "Date");
  data.addColumn("number", "Clicks");
  $.each(stats, function(status, result) {
    data.addRow([ result['formatted_date'], parseInt(result['clicks']) ]);
  });
  (new google.visualization.LineChart(chart_area.get(0))).draw(data, {
    width: chart_area.width(),
    height: 300,
    gridlineColor: "lightgrey",
    colors: [ "#ffdc00" ],
    chartArea: {
      width: chart_area.width() - 100
    },
    hAxis: {
      slantedText: false,
      showTextEvery: 2
    },
    vAxis: {
      slantedText: false
    },
    legend: "none",
    pointSize: 10
  });
}

$(function()
{
  $.getJSON($('input[name="analytics-url"]').val(), {id: $('input[name="contest_id"]').val()}, function(data)
  {
      drawChart(data, $("div.chart-area"));
  });
});