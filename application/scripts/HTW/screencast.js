var done = false;
var player;

function createPlayer() {
  player = new YT.Player('player', {
    height: '360',
    width: '640',
    videoId: 'BfABlSrsyWE',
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

$('.play-video').click(function (ev){
  ev.preventDefault();
  $.modal('<div id="player"></div>', {
      closeHTML:"<a class='modalCloseImg' href='#'></a>",
      escClose:true,
      minHeight:360,
      minWidth:640,
      overlayClose:false,
      overlayCss: {backgroundColor:"#000",cursor:"default"},
      opacity:80,
      position:["30%","30%"],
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
          _gaq.push(['_trackEvent', 'Video', 'Closed', 'screencast2'+window.location.pathname ]);
          _kmq.push(['record', 'Video Closed', {'video':'screencast2', 'location':window.location.pathname}]);
        }
      }
  });
});