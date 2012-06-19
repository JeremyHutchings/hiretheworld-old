var done = false;
var player;

function createPlayer() {
  player = new YT.Player('player', {
    height: '576',
    width: '1024',
    videoId: 'a6Gx0nBIxzA',
    playerVars: {'rel': 0, 'autoplay': 1,wmode:'opaque'},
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

$(function(){
    // JS for the how it works video in the credibility bar
  $('.play-video').click(function (ev){
    ev.preventDefault();
    $.modal('<div id="player"></div>', {
        closeHTML:"<a class='modalCloseImg' href='#'></a>",
        escClose:true,
        minHeight:576,
        minWidth:1024,
        overlayClose:false,
        overlayCss: {cursor:"default"},
        opacity:90,
        onOpen: function (dialog) {
          dialog.data.show();
          dialog.container.show();
          dialog.overlay.fadeIn('fast');
          createPlayer();
        },
        onClose: function (dialog) {
          player.pauseVideo();
          $.modal.close();
          if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
            _gaq.push(['_trackEvent', 'Video', 'Closed', 'how-it-works:'+window.location.pathname ]);
            _kmq.push(['record', 'Video Closed', {'video':'how-it-works', 'location':window.location.pathname}]);
          }
        }
    });
  });
});
