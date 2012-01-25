google.load("visualization", "1", {
  packages: [ "corechart" ]
});

function drawChart(stats, chart_area) {
  var data = new google.visualization.DataTable();
  data.addColumn("string");
  data.addColumn("number", "Total Clicks");
  data.addColumn("number", "Facebook Clicks");
  data.addColumn("number", "Twitter Clicks");
  data.addColumn("number", "LinkedIn Clicks");
  $.each(stats, function(date, values) {
    var total = values.total, fb = values.fb, tw=values.tw, lin=values.lin;
    var rank = (values.rank == 0) ? 'N/A' : values.rank + '/' + values.max_rank;

    data.addRow([ date, 
      {v: parseInt(total),f: total + "\n" + "Rank: " + rank},
      {v: parseInt(fb),f: fb + "\n" + "Rank: " + rank},
      {v: parseInt(tw),f: tw + "\n" + "Rank: " + rank},
      {v: parseInt(lin),f: lin + "\n" + "Rank: " + rank}]);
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
      showTextEvery: 4
    },
    vAxis: {
      slantedText: false
    },
    legend: "bottom",
    pointSize: 5
  });
}

function addCommas(nStr) {
  nStr += "";
  var x = nStr.split("."), x1 = x[0], x2 = x.length > 1 ? "." + x[1] : "", rgx = /(\d+)(\d{3})/;
  while (rgx.test(x1)) {
    x1 = x1.replace(rgx, "$1" + "," + "$2");
  }
  return x1 + x2;
}

function drawViralityChart(stats, chart_area) {
  var data = new google.visualization.DataTable();
  data.addColumn("string");
  $.each(stats, function(name, values) {
    data.addColumn("number", name);
  });
 
  var graph = new Array(); //keep track of points for each date 
  var dates = new Array(); //keep track of dates
  $.each(stats, function(name, values) {
    var i = 0;
    $.each(values, function(date, info)
    {
      var points = info.points, rank = (info.rank == 0) ? 'N/A' : info.rank + '/' + info.max_rank; 
      if(!graph[i])
      {
        graph[i] = new Array();
        dates.push(date);
      }
      graph[i].push({ v: points, f: addCommas(points) + "\n" + "Rank: " + rank });
      i++;
    });
  });
  

  $.each(graph, function(a,b)
  {
    var row = [dates[a]].concat(b);
    data.addRow(row);
  });

  (new google.visualization.LineChart(chart_area.get(0))).draw(data, {
    width: chart_area.width(),
    height: 300,
    gridlineColor: "lightgrey",
    colors:
     [ "#006bb3", "#ffdc00", "#9dd52a", "ec72ab" ],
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
    legend:
    {
      position: "bottom",
      tooltip:
      {
        textStyle: {color: "#fff"}
      }
    },
    pointSize: 5
  });
}
var stats = false;
$(function()
{
  $(".datepicker").each(function(index, element) {
    $(element).datepicker({
      dateFormat: "MM d, yy",
      minDate: new Date($('input[name="min_date"]').val()),
      maxDate: new Date()
    });
  });
  $(".datepicker").change(function(ev) {
    $.getJSON($('input[name="share-analytics-url"]').val(),
    {
      id: $('input[name="contest_id"]').val(),
      start: $('input[name="start_date"]').val(),
      end: $('input[name="end_date"]').val()
    }
    , function(data)
    {
      if(data.length === 0 || data == null)
      {
        $("#sharing-chart-title").hide();
        $("#datepickers").css('float','left');
      }
      else
      {
        drawChart(data, $("div.sharing-chart"));
        stats = true;
      }
    });

    $.getJSON($('input[name="video-analytics-url"]').val(), 
      {
        id: $('input[name="contest_id"]').val(),
        start: $('input[name="start_date"]').val(),
        end: $('input[name="end_date"]').val()
      }, function(data)
      {
        if(data.length === 0 || data == null)
        {
          $("#virality-chart-title").hide();
          $("#datepickers").css('float','left');
        }
        else
        {
          drawViralityChart(data, $("div.virality-chart"));
          stats = true;
        }
      });

      //No stats to show, hide the date pickers
      if(!stats)
      {
        $("#datepickers").hide();
      }
  });
  $(".datepicker:first").change();
});