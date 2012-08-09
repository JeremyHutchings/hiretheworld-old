var done = false;
var player;

function createPlayer(video_id) {
  player = new YT.Player('player', {
    height: '360',
    width: '640',
    videoId: video_id,
    playerVars: {'rel': 0, 'autoplay': 1, wmode:'opaque'},
    events: {
      'onReady': onPlayerReady,
      'onStateChange': onPlayerStateChange
    }
  });
}

function onPlayerReady(evt) {
  if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
    _gaq.push(['_trackEvent', 'Video', 'Loaded', 'screencast2'+window.location.pathname ]);
    _kmq.push(['record', 'Video Loaded', {'video':'screencast2', 'location':window.location.pathname}]);
  }
}

function onPlayerStateChange(evt) {
  switch (evt.data){
    case YT.PlayerState.ENDED:
      if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
        _gaq.push(['_trackEvent', 'Video', 'Ended', 'screencast2'+window.location.pathname ]);
        _kmq.push(['record', 'Video Ended',  {'video':'screencast2', 'location':window.location.pathname}]);
      }
      break;
    case YT.PlayerState.PLAYING:
      if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
        _gaq.push(['_trackEvent', 'Video', 'Playing', 'screencast2'+window.location.pathname ]);
        _kmq.push(['record', 'Video Ended',  {'video':'screencast2', 'location':window.location.pathname}]);
      }
      break;
    case YT.PlayerState.PAUSED:
      if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
        _gaq.push(['_trackEvent', 'Video', 'Paused', 'screencast2'+window.location.pathname, player.getCurrentTime()]);
        _kmq.push(['record', 'Video Paused', {'video':'screencast2', 'location':window.location.pathname, 'time':player.getCurrentTime().toString()}]);
      }
      break;
    case YT.PlayerState.BUFFERING:
      if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
        _gaq.push(['_trackEvent', 'Video', 'Buffering', 'screencast2'+window.location.pathname ]);
        _kmq.push(['record', 'Video Buffering',  {'video':'screencast2', 'location':window.location.pathname}]);
      }
      break;
    case YT.PlayerState.CUED:
      if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
        _gaq.push(['_trackEvent', 'Video', 'Cued', 'screencast2'+window.location.pathname ]);
        _kmq.push(['record', 'Video Cued',  {'video':'screencast2', 'location':window.location.pathname}]);
      }
      break;
  }
}

$('.play-video').click(function (ev) {
  ev.preventDefault();
  var video_id = $(this).attr('video-id');

  $.fancybox({
    'autoScale' : true,
    'content' : '<div id="player"></div>',
    'overlayColor' : '#000',
    'overlayOpacity' : 0.8,
    'padding' : 0,
    'showNavArrows' : false,
    'title' : this.title,
    'transitionIn' : 'fade',
    'transitionOut' : 'none',
    'width' : '640',
    'height' : '360',
    'onComplete' : function() {
        createPlayer(video_id);
    },
    'onClosed' : function() {
        if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
          _gaq.push(['_trackEvent', 'Video', 'Closed', 'screencast2'+window.location.pathname ]);
          _kmq.push(['record', 'Video Closed', {'video':'screencast2', 'location':window.location.pathname}]);
        }
    }
  });
});