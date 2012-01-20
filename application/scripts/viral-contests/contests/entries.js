google.load("visualization", "1", {
  packages: [ "corechart" ]
});

var i = 0;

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
    gridlineColor: "lightgrey",
    colors: [ "#ffdc00" ],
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

function nowPlaying() {
  var current = $("iframe#youtube-video-player").attr("now-playing"), entry_id = $('img[alt="' + current + '"]').nextAll('input[name="entry_id"]').val(), url = $("#base_url").val() + "viral-contests/entries/comments/" + entry_id + "/";
  $(".now-playing").hide();
  $.ajaxSetup({ cache: false }); // IE bug
  $.getJSON(url, function(data) {
    $(".comments-div").html("");
    var comments = data.comments;

    if (comments.length === 0) {
      $(".comments-div").append("No comments yet.");
    } else {
      for (i = 0; i < comments.length; i = i + 1) {
        var avatar = 'https://s3.amazonaws.com/' + data.bucket + '/avatars/'  + comments[i].user_id + '.png?' + data.time;
        if(comments[i].avatar_type == '1')
        {
          avatar = 'https://secure.gravatar.com/avatar/' + comments[i].gravatar_identifier + '?d=mm';
        }

        var highlight = ((comments[i].user_id == data.user_id) ? 'class="commenter-highlight"' : 
                          ((comments[i].isAdmin == '1') ? 'class="admin-highlight"' : 
                            ((comments[i].user_id == data.owner) ? 'class="holder-highlight"' : 
                              ''))),
            label = ((comments[i].user_id == data.user_id) ? '<span id="commenter-label">YOU</span>' :
                      ((comments[i].isAdmin == '1') ? '<span id="admin-label">ADMIN</span>' :
                        ((comments[i].user_id == data.owner) ? '<span id="holder-label">CONTEST HOLDER</span>' : 
                          ''))),
            profile_link = $('#base_url').val() + ((comments[i].user_id == data.owner) ? 'employer' : 'freelancer') + '-profile/' + comments[i].commenter + '/',
            comment = $('<div class="span-24 comment clear">'
              +'<div class="comment-avatar">'
              + '<a rel="author" href="' + profile_link + '"><img src="' + avatar + '" alt="Avatar of ' + comments[i].commenter + '"></a>'
              +'</div>'
              +'<div class="span-21 last box">'
                +'<div class="span-19" id="comment-header">'
                  +'<a rel="author" ' + highlight + ' href="' + profile_link + '">' + comments[i].commenter + '</a>'
                    +label
                  +'<p class="comment-time">' + comments[i].formatted_date + '</p>'
                +'</div>'
                +((comments[i].user_id == data.user_id) ?
                  '<div class="span-2 last">'
                    +'<form method="post" action="' + $('#base_url').val() +'viral-contests/entries/deleteComment/" id="delete-form">'
                      +'<input type="hidden" value="' + comments[i].id + '" name="comment_id" />'
                    +'</form>'
                    +'<a href="#" id="delete" class="icon-delete" title="delete">Delete</a>'
                  +'</div>' : '')
                +'<hr>'
                +'<div class="span-21">'
                  +'<p>' + comments[i].body.replace(/\n/g, "<br />") + '</p>'
                +'</div>'
              +'</div>'
            +'</div>');

        $(".comments-div").append(comment);
      }

      //Delete buttons
      $(".icon-delete").each(function()
      {
        $(this).click(function(ev)
        {
          ev.preventDefault();
          $(this).siblings("form").ajaxSubmit({
            success: function(data)
            {
              nowPlaying();
            }
          });
          return false;
        });
      });
    }
  });
  $('.portalContent img[alt="' + current + '"]').prev(".now-playing").show();
}

function adjustHoverInfo(element) {
  if ($(".now-playing", $(element)).is(":visible")) {
    $(".hover-info", $(element)).css("top", "16px");
  }
}

$(function() {
  var active_page = 1, click_video = false, url_identifier = window.location.hash.replace("#", "");
  if ( url_identifier !== '' ) {
    $.post($('input[name="valid-identifier"]').val(), {
      identifier: url_identifier,
      contest_id: $('#contest-id').val()
    }, function(data) {
      if ( data.response === false ) {
        window.location = $('input[name="entries-home"]').val();
      }
    }, 'json');
  }
  function loadEntryList(url, page) { 
    if (page !== active_page) {
      var ajax_loader = $('img','#ajax-loader').clone();
      ajax_loader.addClass('ajax_loader');
      $('.portalContent','#entry-list').html( ajax_loader );
      $.get(url, function(data) {
        $("#entry-list").html(data);
        active_page = page;
        if (click_video) {
          $('.portalContent img[alt="' + url_identifier + '"]').closest("div.preview").click();
          click_video = false;
        }
      });
    } else {
      $('.portalContent img[alt="' + url_identifier + '"]').closest("div.preview").click();
      click_video = false;
    }
  }
  if (url_identifier.length > 1) {
    click_video = true;
  }
  $("a#join-link").click(function(ev) {
    var content = $("div#legal-content").text();
    $.jqDialog.confirm(content, function() {
      location.href = $("#base_url").val() + "viral-contests/contests/join/" + $("#contest-id").val();
    });
  });
  $(".pagination a").live("click", function(ev) {
    ev.preventDefault();
    var page = $(this).attr("href").split("/");
    page = page[page.length - 2];
    loadEntryList($(this).attr("href"), page);
  });
  $(".submitter").live("click", function(ev) {
    ev.preventDefault();
    var url = $(this).closest("form").attr("action");
    $("#comment-form").ajaxSubmit({
      beforeSubmit: function() {
        $('#comment-form').validate();
        return $('#comment-form').valid();
      },
      success: function(data) {
        nowPlaying();
      }
    });
    $("textarea").val("");
  });
  $(".portalContent div.preview").live("mouseover", function(ev) {
    adjustHoverInfo(this);
    $(".hover-info", this).show();
  });
  $(".portalContent div.preview").live("mouseleave", function(ev) {
    $(".hover-info", this).removeAttr("style").hide();
  });
  function addWidget(service, url, title) {
    stWidget.addEntry({
      service: service,
      element: $(".video-social-links").get(0),
      url: url,
      type: "large",
      title: title
    });
  }
  $(".datepicker").each(function(index, element) {
    $(element).datepicker({
      dateFormat: "MM d, yy",
      maxDate: new Date()
    });
  });
  $(".datepicker").change(function(ev) {
    $.getJSON($('input[name="analytics-url"]').val(), {
      type: "total",
      id: $('input[name="entry_id"]', $(".now-playing:visible").closest(".preview")).val(),
      start: $("input.datepicker:first").val(),
      end: $("input.datepicker:last").val()
    }, function(data) {
      drawChart(data, $("div.chart-area"));
    });
  });
  $(".portalContent div.preview").live("click", function(ev) {
    ev.preventDefault();
    var image = $("img", this);
    var identifier = image.attr("alt");
    var enable_chart = image.nextAll('input[name="enable-charts"]').val();
    window.location.hash = identifier;
    $(".video-player iframe").attr("src", "https://www.youtube.com/embed/" + identifier + "?wmode=transparent").attr("now-playing", identifier);
    if ( enable_chart ) {
      $(".video-title").html(image.attr("title") + '<a class="action analytics-toggler" href="#">Toggle Analytics</a>');
    } else {
      $(".video-title").html(image.attr("title"));
    }
    $(".video-social-links").html("");
    var facebook_link = image.nextAll('input[name="facebook-share-url"]').val(), other_link = image.nextAll('input[name="other-share-url"]').val(), video_title = image.attr("title");
    addWidget("facebook", facebook_link, video_title);
    addWidget("twitter", other_link, video_title);
    addWidget("stumbleupon", other_link, video_title);
    addWidget("reddit", other_link, video_title);
    addWidget("email", other_link, video_title);
    $("input", ".share-bubble").val(other_link);
    var rank = image.nextAll('input[name="rank"]').val();
    $(".video-interact .rank").html("Rank: " + rank);
    var username = image.nextAll('input[name="user"]').val();
    $(".video-interact .user").html('<a href="' + $("#base_url").val() + "freelancer-profile/" + username + '/">' + username + "</a>");
    var date = image.nextAll('input[name="date"]').val();
    $(".video-interact .date").html(date);
    var rating = image.nextAll('input[name="rating"]').val();
    var allow_rating = image.nextAll('input[name="allow_rating"]').val();
    if (allow_rating === "1") {
      $(".video-interact .rating").html('<input name="client_rating" value="1" type="radio" class="star" /><input name="client_rating" value="2" type="radio" class="star" /><input name="client_rating" value="3" type="radio" class="star" /><input name="client_rating" value="4" type="radio" class="star" /><input name="client_rating" value="5" type="radio" class="star" /><br />');
      $('input[type="radio"][value="' + rating + '"]', ".video-interact").attr("checked", "checked");
      $("input.star", "#client-rating-form").rating({
        required: true,
        callback: function() {
          $("#client-rating-form").ajaxSubmit({
            dataType: "json",
            success: function(data) {
              if (data.response === true) {
                image.nextAll('input[name="rating"]').attr("value", data.vote);
                $(".float-left").css("font-weight", "normal").css("color", "black");
              }
            }
          });
        }
      });
    } else {
      $(".video-interact .rating").html('<img src="/application/images/stars/stars-' + rating + '.png"></img>');
    }
    var views = image.nextAll('input[name="views"]').val();
    $(".video-interact .views").html(views);
    var comments = image.nextAll('input[name="comments"]').val();
    $(".video-interact .comments").html(comments);
    var entry_id = image.nextAll('input[name="entry_id"]').val();
    $('input[name="entry_id"]', "#comment-form").val(entry_id);
    $('input[name="entry_id"]', "#public-voting-form").val(entry_id);
    $('input[name="entry_id"]', "#client-rating-form").val(entry_id);
    var public_vote = image.nextAll('input[name="public_vote"]').val();
    $(".rate-it", "#public-voting-form").html('<input name="public_vote" value="1" type="radio" class="star" /><input name="public_vote" value="2" type="radio" class="star" /><input name="public_vote" value="3" type="radio" class="star" /><input name="public_vote" value="4" type="radio" class="star" /><input name="public_vote" value="5" type="radio" class="star" />');
    if (public_vote !== "") 
    {
      $(".rate-blurp", "#public-voting-form").html("Thanks for voting!");
      $('input[type="radio"][value="' + public_vote+ '"]', "#public-voting-form").attr("checked", "checked");
      $('input.star','#public-voting-form').rating(
      {
        required: true,
        readOnly: true
      });
    } 
    else 
    {
      $(".rate-blurp", "#public-voting-form").html("Rate this video!");
      $("input.star", "#public-voting-form").rating({
        required: true,
        callback: function() {
          $("#public-voting-form").ajaxSubmit({
            dataType: "json",
            success: function(data) {
              if (data.response === true) {
                $('input[name="public_vote"]', "form#public-voting-form").rating("disable");
                image.nextAll('input[name="public_vote"]').val(data.vote);
                $(".rate-blurp").html("Thanks for voting!");
              }
            }
          });
        }
      });
    }
    $("textarea").val("");
    nowPlaying();
    adjustHoverInfo(this);
    $(".share-bubble").hide();
    var chart_area = $("div.chart-area");
    var video_date = new Date(date);
    $(".datepicker").each(function(index, element) {
      $(element).datepicker("option", "minDate", video_date);
    });
    $(".datepicker:first").val(date);
    $(".analytics-toggler").unbind();
    if (chart_area.is(":visible")) {
      $(".analytics-toggler").click(function(ev) {
        ev.preventDefault();
        chart_area.slideToggle("slow");
        $(".datepickers").fadeToggle("slow");
        $(".how-it-works").fadeToggle("slow");
      });
      if( enable_chart )
      {
        $.getJSON($('input[name="analytics-url"]').val(), {
          type: "total",
          id: image.nextAll('input[name="entry_id"]').val(),
          start: $("input.datepicker:first").val(),
          end: $("input.datepicker:last").val()
        }, 
        function(data) 
        {
          drawChart(data, chart_area);
        });
      }
      else
      {
        chart_area.slideToggle("slow");
        $(".datepickers").fadeToggle("slow");
        $(".how-it-works").fadeToggle("slow");
      }
    } else {
      $(".analytics-toggler").one("click", function(ev) {
        ev.preventDefault();
        chart_area.slideDown("slow");
        $(".datepickers").fadeIn("slow");
        $(".how-it-works").fadeIn("slow");
        $(".analytics-toggler").click(function(ev) {
          ev.preventDefault();
          chart_area.slideToggle("slow");
          $(".datepickers").fadeToggle("slow");
          $(".how-it-works").fadeToggle("slow");
        });
        $.getJSON($('input[name="analytics-url"]').val(), {
          type: "total",
          id: image.nextAll('input[name="entry_id"]').val(),
          start: $("input.datepicker:first").val(),
          end: $("input.datepicker:last").val()
        }, function(data) {
          drawChart(data, chart_area);
        });
      });
    }
  });
  if (click_video) {
    var url = $("#base_url").val() + "viral-contests/entries/pageNumber/" + url_identifier;
    $.getJSON(url, function(page) {
      var url = $("#base_url").val() + "viral-contests/contests/getEntryList/" + $("input#contest-id").val() + "/" + page + "/";
      loadEntryList(url, page);
    });
  } else {
    $(".portalContent div.preview:first").click();
  }
  $(".share-button").live("click", function(ev) {
    ev.preventDefault();
    $(".share-bubble").toggle();
  });
});
