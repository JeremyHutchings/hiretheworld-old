$(function(){

  // Load the YouTube IFrame Player API code asynchronously.
  var tag = document.createElement('script');
  tag.src = "https://www.youtube.com/player_api";
  var firstScriptTag = document.getElementsByTagName('script')[0];
  firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
  var player;

  var hello = $('form#quicknote').validate();
  console.log(hello);

  $('.btn-submit').click(function(ev) {
    ev.preventDefault();

    $('#quicknote').ajaxSubmit({
      dataType: 'json',
      beforeSubmit: function()
      {
      $('form#quicknote').validate();
      return $('form#quicknote').valid();
    },
      success: function(data)
      {
        $('.form').hide();
        $('.hidden').show();
      },
    });
  });
});

function onYouTubePlayerAPIReady() {
  player = new YT.Player('ytplayer', {
    height: '264',
    width: '469',
    videoId: 'a6Gx0nBIxzA',
    events: {
      'onReady': onPlayerReady,
      'onStateChange': onPlayerStateChange
    }
  });
}


function onPlayerReady(evt) {
  if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
    _gaq.push(['_trackEvent', 'Video', 'Loaded', 'how-it-works:'+window.location.pathname ]);
    _kmq.push(['record', 'Video Loaded', {'video':'how-it-works', 'location':window.location.pathname}]);
  }
}

function onPlayerStateChange(evt) {
switch (evt.data){
  case YT.PlayerState.ENDED:
    if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
      _gaq.push(['_trackEvent', 'Video', 'Ended', 'how-it-works:'+window.location.pathname ]);
      _kmq.push(['record', 'Video Ended',  {'video':'how-it-works', 'location':window.location.pathname}]);
    }
    break;
  case YT.PlayerState.PLAYING:
    if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
      _gaq.push(['_trackEvent', 'Video', 'Playing', 'how-it-works:'+window.location.pathname ]);
      _kmq.push(['record', 'Video Ended',  {'video':'how-it-works', 'location':window.location.pathname}]);
    }
    break;
  case YT.PlayerState.PAUSED:
    if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
      _gaq.push(['_trackEvent', 'Video', 'Paused', 'how-it-works:'+window.location.pathname, player.getCurrentTime()]);
      _kmq.push(['record', 'Video Paused', {'video':'how-it-works', 'location':window.location.pathname, 'time':player.getCurrentTime().toString()}]);
    }
    break;
  case YT.PlayerState.BUFFERING:
    if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
      _gaq.push(['_trackEvent', 'Video', 'Buffering', 'how-it-works:'+window.location.pathname ]);
      _kmq.push(['record', 'Video Buffering',  {'video':'how-it-works', 'location':window.location.pathname}]);
    }
    break;
  case YT.PlayerState.CUED:
    if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
      _gaq.push(['_trackEvent', 'Video', 'Cued', 'how-it-works:'+window.location.pathname ]);
      _kmq.push(['record', 'Video Cued',  {'video':'how-it-works', 'location':window.location.pathname}]);
    }
    break;
  }
}