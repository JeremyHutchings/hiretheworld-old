var player;
function createPlayer() {
  player = new YT.Player('player', {
    // height: '576',
    // width: '512',
    // height: '400',
    videoId: '4VYFB1LUQuM',
    playerVars: {
      'rel': 0,
      'autoplay': 1,
      'wmode': 'opaque',
      'modestbranding': 1
      // 'suggestedQuality': 'hd720'
    },
    events: {
      'onReady': onPlayerReady,
      'onStateChange': onPlayerStateChange
    }
  });
}

function onPlayerReady(evt) {
  evt.target.setPlaybackQuality('hd720');
  if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
    _gaq.push(['_trackEvent', 'Video', 'Loaded', 'how-it-works:'+window.location.pathname ]);
    _kmq.push(['record', 'Video Loaded', {'video':'how-it-works', 'location':window.location.pathname}]);
  }
}

function onPlayerStateChange(evt) {
  if (evt.data == YT.PlayerState.BUFFERING) {
    evt.target.setPlaybackQuality('hd720');
  }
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

$(function(){

  $('.play-video').click(function (ev){
    ev.preventDefault();

    $.fancybox({
    'autoScale' : true,
    'content' : '<div id="player" style="width: 720px"></div>',
    'overlayColor' : '#000',
    'overlayOpacity' : 0.8,
    'padding' : 0,
    'showNavArrows' : false,
    'title' : this.title,
    'transitionIn' : 'fade',
    'transitionOut' : 'none',
    // 'width' : '512',
    // 'height' : '576',
    // 'height' : '720',
    'onComplete' : function() {
        createPlayer();
    },
    'onClosed' : function() {
        if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
            _gaq.push(['_trackEvent', 'Video', 'Closed', 'how-it-works:'+window.location.pathname ]);
            _kmq.push(['record', 'Video Closed', {'video':'how-it-works', 'location':window.location.pathname}]);
          }
        }
    });
  });
});
