google.load("visualization", "1", {packages:["corechart"]});
var i = 0;

function addCommas(nStr)
{
  nStr += '';
  var x = nStr.split('.'), x1 = x[0],  x2 = x.length > 1 ? '.' + x[1] : '', rgx = /(\d+)(\d{3})/;
  while (rgx.test(x1)) {
    x1 = x1.replace(rgx, '$1' + ',' + '$2');
  }
  return x1 + x2;
}

function drawChart(stats,chart_area)
{
  var data = new google.visualization.DataTable();
  data.addColumn('string');
  data.addColumn('number','Points');
  $.each(stats, function(date,values)
  {
    var points = values.points, rank = values.rank, max_rank = values.max_rank;
    data.addRow([date,{v:points,f:addCommas(points)+'\n'+'Rank: '+rank+'/'+max_rank}]);
  });
  new google.visualization.LineChart(chart_area.get(0)).draw(data,
  {
    width: chart_area.width(),
    height: 300,
    gridlineColor: 'lightgrey',
    colors: ['#ffdc00'],
    chartArea:
    {
      width: chart_area.width() - 100
    },
    hAxis:
    {
      slantedText: false,
      showTextEvery: 4
    },
    vAxis:
    {
      slantedText: false
    },
    legend: 'none',
    pointSize: 10 
  });
}
function nowPlaying()
{
  var current = $('iframe#youtube-video-player').attr('now-playing'),
      entry_id = $('img[alt="'+current+'"]').nextAll('input[name="entry_id"]').val(),
      url = $('#base_url').val()+'viral-contests/entries/comments/'+entry_id+'/';
  $('.now-playing').hide();
  $.getJSON(
    url,
    function(comments)
    {
      $('.comments-div').html('');
      if (comments.length === 0)
      {
        $('.comments-div').append('No comments yet.');
      }
      else
      {
        for( i=0; i<comments.length; i=i+1 )
        {
          var profile = '<a href="https://www.hiretheworld.com/profile/'+comments[i].commenter+'/">'+comments[i].commenter+'</a>',
              date = '<span class="smalldate">'+comments[i].formatted_date+'</span>',
              comment = $('<div class="comment-body span-12 last prepend-top">'+comments[i].body.replace(/\n/g,'<br />')+'<br />'+profile+' '+date+'</div>');
          $('.comments-div').append( comment );
        }
      }
    }
  );
  $('.portalContent img[alt="'+current+'"]').prev('.now-playing').show();
}
function adjustHoverInfo(element)
{
  if ($('.now-playing',$(element)).is(':visible'))
  {
    $('.hover-info',$(element)).css('top','16px');
  }
}

$(function()
{
  var active_page = 1,
      click_video = false,
      url_identifier = window.location.hash.replace('#', '');
  function loadEntryList(url,page)
  {
    if ( page !== active_page )
    {
      $.get(
        url,
        function(data)
        {
          $('#entry-list').html(data);
          active_page = page;
          if( click_video )
          {
            $('.portalContent img[alt="'+url_identifier+'"]').closest('div.preview').click();
            click_video = false;
          }
          else
          {
            nowPlaying();
          }
        }
      );
    }
    else
    {
      $('.portalContent img[alt="'+url_identifier+'"]').closest('div.preview').click();
      click_video = false;
    }
  }
  
  if( url_identifier.length > 1 )
  {
    click_video = true;
  }
  $('a#join-link').click(function(ev)
  {
    var content = $('div#legal-content').text();
    $.jqDialog.confirm(
      content,
      function()
      {
        location.href = $('#base_url').val()+'viral-contests/contests/join/'+$('#contest-id').val();
      }
    ); 
  });
  
  $('.pagination a').live('click',function(ev)
  {
    ev.preventDefault();
    var page = $(this).attr('href').split('/');
    page = page[ page.length - 2 ];
    loadEntryList( $(this).attr('href'), page );
  });
  
  $('.submitter').live('click', function(ev)
  {
    ev.preventDefault();
    var url = $(this).closest('form').attr('action');
    $('#comment-form').ajaxSubmit({
      success: function(data)
      {
        nowPlaying();
      }
    });
    $('textarea').val('');
  });
  
  $('.portalContent div.preview').live('mouseover',function(ev)
  {
    adjustHoverInfo(this);
    $('.hover-info',this).show();
  });
  
  $('.portalContent div.preview').live('mouseleave',function(ev)
  {
    $('.hover-info',this).removeAttr('style').hide();
  });
  
  function addWidget(service, url, title)
  {
    stWidget.addEntry({
      "service": service,
      "element": $('.video-social-links').get(0),
      "url": url,
      "type": "large",
      "title": title
    });
  }

  $('.datepicker').each(function(index,element)
  {
    $(element).datepicker(
    {
      dateFormat: 'MM d, yy',
      maxDate: new Date()
    });
  });
  
  $('.datepicker').change( function(ev) 
  {
    $.getJSON(
      $('input[name="analytics-url"]').val(),{
        type: 'total',
        id: $('input[name="entry_id"]',$('.now-playing:visible').closest('.preview')).val(),
        start: $('input.datepicker:first').val(),
        end: $('input.datepicker:last').val()
      },
      function(data){
        drawChart(data,$('div.chart-area'));
    });
  });
  
  $('.portalContent div.preview').live('click',function(ev)
  {
    ev.preventDefault();
    var image = $('img',this);
    var identifier = image.attr('alt');
    window.location.hash = identifier;
    $('.video-player iframe').attr('src','https://www.youtube.com/embed/'+identifier+'?wmode=transparent').attr('now-playing',identifier);
    if (image.nextAll('input[name="enable-charts"]').val())
    {
      $('.video-title').html(image.attr('title')+'<a class="action analytics-toggler" href="#">Toggle Analytics</a>');
    }
    else
    {
      $('.video-title').html(image.attr('title'));
    }
    $('.video-social-links').html('');
    
    var facebook_link = image.nextAll('input[name="facebook-share-url"]').val(),
        email_link = image.nextAll('input[name="email-share-url"]').val(),
        other_link = image.nextAll('input[name="other-share-url"]').val(),
        video_title = image.attr('title');

    addWidget('facebook',facebook_link,video_title);
    addWidget('twitter',other_link,video_title);
    addWidget('stumbleupon',other_link,video_title);
    addWidget('reddit',other_link,video_title);
    addWidget('email',email_link,video_title);
    
    $('input','.share-bubble').val(other_link);
    
    var rank = image.nextAll('input[name="rank"]').val();
    $('.video-interact .rank').html('Rank: '+rank);
    
    var username = image.nextAll('input[name="user"]').val();
    $('.video-interact .user').html('<a href="'+$('#base_url').val()+'freelancer-profile/'+username+'/">'+username+'</a>');
    
    var date = image.nextAll('input[name="date"]').val();
    $('.video-interact .date').html(date);
    
    var rating = image.nextAll('input[name="rating"]').val();
    var allow_rating = image.nextAll('input[name="allow_rating"]').val();
    if ( allow_rating === '1' )
    {
      $('.video-interact .rating').html('<input name="client_rating" value="1" type="radio" class="star" /><input name="client_rating" value="2" type="radio" class="star" /><input name="client_rating" value="3" type="radio" class="star" /><input name="client_rating" value="4" type="radio" class="star" /><input name="client_rating" value="5" type="radio" class="star" /><br />');
      $('input[type="radio"][value="'+rating+'"]','.video-interact').attr('checked','checked');
      $('input.star', '#client-rating-form').rating(
      {
        required: true,
        callback: function()
        {
          $('#client-rating-form').ajaxSubmit({
            dataType: 'json',
            success: function(data){
              if ( data.status === true )
              {
                image.nextAll('input[name="rating"]').attr('value', data.vote);
                $('.float-left').css('font-weight','normal').css('color','black');
              }
            }
          });
        }
      });
    }
    else
    {
      $('.video-interact .rating').html('<img src="/application/images/stars/stars-'+rating+'.png"></img>');
    }
    
    var views = image.nextAll('input[name="views"]').val();
    $('.video-interact .views').html(views);
    
    var comments = image.nextAll('input[name="comments"]').val();
    $('.video-interact .comments').html(comments);
    
    var entry_id = image.nextAll('input[name="entry_id"]').val();
    $('input[name="entry_id"]', '#comment-form').val(entry_id);
    $('input[name="entry_id"]', '#public-voting-form').val(entry_id);
    $('input[name="entry_id"]', '#client-rating-form').val(entry_id);
    
    var public_vote = image.nextAll('input[name="public_vote"]').val();
    if (public_vote !== '')
    {
      $('.rate-blurp', '#public-voting-form').html('Thanks for voting!');
      $('.rate-it', '#public-voting-form').html('<span class="star-rating-control star-rating-readonly">');
      for(var count=0; count<public_vote; count++)
      {
        $('.rate-it', '#public-voting-form').append('<div class="star-rating rater-0 star star-rating-applied star-rating-live star-rating-on star-rating-readonly"><a title="'+count+'">'+count+'</a></div>');
      }
      $('.rate-it', '#public-voting-form').append('</span>');
      //$('.rate-it', '#public-voting-form').html('<img src="/application/images/stars/stars-'+public_vote+'.png"></img>');
    }
    else
    {
      $('.rate-blurp', '#public-voting-form').html('Rate this video!');
      $('.rate-it', '#public-voting-form').html('<input name="public_vote" value="1" type="radio" class="star" /><input name="public_vote" value="2" type="radio" class="star" /><input name="public_vote" value="3" type="radio" class="star" /><input name="public_vote" value="4" type="radio" class="star" /><input name="public_vote" value="5" type="radio" class="star" />');
      $('input.star', '#public-voting-form').rating(
      {
        required: true,
        callback: function()
        {
          $('#public-voting-form').ajaxSubmit({
            dataType: 'json',
            success: function(data){
              if ( data.status === true )
              {
                $('input[name="public_vote"]','form#public-voting-form').rating('disable');
                image.nextAll('input[name="public_vote"]').val(data.vote);
                $('.rate-blurp').html('Thanks for voting!');
              }
            }
          });
        }
      });
    }
    $('textarea').val('');
    nowPlaying();
    adjustHoverInfo(this);
    $('.share-bubble').hide();
    
    var chart_area = $('div.chart-area');
    $('.datepicker:first').val(image.nextAll('input[name="date"]').val());
    $('.datepicker').each(function(index,element){
      $(element).datepicker('option','minDate',new Date(image.nextAll('input[name="date"]').val()));
    });
    
    $('.analytics-toggler').unbind();
    if (chart_area.is(':visible'))
    {
      $('.analytics-toggler').click(function(ev){
        ev.preventDefault();
        chart_area.slideToggle('slow');
        $('.datepickers').fadeToggle('slow');
        $('.how-it-works').fadeToggle('slow');
      });
      $.getJSON(
        $('input[name="analytics-url"]').val(),
        {
          type: 'total',
          id: image.nextAll('input[name="entry_id"]').val(),
          start: $('input.datepicker:first').val(),
          end: $('input.datepicker:last').val()
        },
        function(data)
        {
          drawChart(data,chart_area);
        }
      );
    }
    else
    {
      $('.analytics-toggler').one('click',function(ev)
      {
        ev.preventDefault();
        chart_area.slideDown('slow');
        $('.datepickers').fadeIn('slow');
        $('.how-it-works').fadeIn('slow');
        
        $('.analytics-toggler').click(function(ev){
          ev.preventDefault();
          chart_area.slideToggle('slow');
          $('.datepickers').fadeToggle('slow');
          $('.how-it-works').fadeToggle('slow');
        });
        
        $.getJSON(
          $('input[name="analytics-url"]').val(),
          {
            type: 'total',
            id: image.nextAll('input[name="entry_id"]').val(),
            start: $('input.datepicker:first').val(),
            end: $('input.datepicker:last').val()
          },
          function(data)
          {
            drawChart(data,chart_area);
          }
        );
      });
    }
  });
  
  if ( click_video )
  {
    var url = $('#base_url').val()+'viral-contests/entries/pageNumber/'+url_identifier;
    $.getJSON(
      url,
      function(page)
      {
        var url = $('#base_url').val()+'viral-contests/contests/getEntryList/'+$('input#contest-id').val()+'/'+page+'/';
        loadEntryList( url,page );
      }
    );
  }
  else
  {
    $('.portalContent div.preview:first').click();
  }
  
  $('.share-button').live('click', function(ev){
    ev.preventDefault();
    $('.share-bubble').toggle();
  });
});
