// Youtube Playback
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


// Push Google Event: _gaq.push(['_trackEvent', category, action, opt_label, opt_value, opt_noninteraction])
// Push Kissmetric: _kmq.push(['record', action, params]);

var logged_in = false;
var google = true;
var kiss = true;

function pushEvent(event, param)
{
  if(typeof _gaq == 'undefined'){
    google = false;
  }


  if(typeof _kmq == 'undefined'){
    kiss = false;
  }

  switch(event)
  {
    // User logged in
    case 'Log in':
      if(!logged_in)
      {
        //alert('Logged in');
        if(google) {
          _gaq.push(['_setCustomVar', 1, 'Logged in status', 'Yes', 2]);
          logged_in = true;
        }
      }
      break;

    // User logouts
    case 'Logout':
        //alert('Logged out');
        if(google) {
          _gaq.push(['_setCustomVar', 1, 'Logged in status', 'No', 2]);
        }
      break;

    // Start Design Contest
    case 'Start Design Contest':
      //alert(JSON.stringify(param));
      if(google) {
        _gaq.push(['_trackEvent', 'Design Contest', 'Start', param['Contest Type'], param['Total Value'] ]);
      }
      if(kiss) {
        _kmq.push(['record', 'Start Design Contest', JSON.stringify(param)]);
      }
      break;

    // Post a Project
    case 'Post Project':
      //alert(JSON.stringify(param));
      if(google) {
        _gaq.push(['_trackEvent', 'Project', 'Start', param['Category'] + ' - ' + param['Job Type'], param['Amount'] ]);
      }
      if(kiss) {
        _kmq.push(['record', 'Post Project', JSON.stringify(param)]);
      }
      break;

    // Votes on a Contest
    case 'Vote for Entry':
      //alert(JSON.stringify('Voted'));
      if(google) {
        _gaq.push(['_trackEvent', 'Entries', 'Vote', param['Rating'] ]);
      }
      if(kiss) {
        _kmq.push(['record', 'Vote for an Entry', JSON.stringify(param)]);
      }
      break;

    // Rates an entry
    case 'Rate an Entry':
      //alert(JSON.stringify(param));
      if(google) {
        _gaq.push(['_trackEvent', 'Entries', 'Rate', '' , param['Amount'] ]);
      }
      if(kiss) {
        _kmq.push(['record', 'Rate an Entry', JSON.stringify(param)]);
      }
      break;

    // Visited Path to Hired, Step 1
    case 'Path to Hired':
      if(kiss) {
        _kmq.push(['record', 'Visited Path to Hired - Step 1', JSON.stringify(param)]);
      }
      break;

    // Visited a Contest Page
    case 'Visited a Contest Page':
      if(kiss) {
        _kmq.push(['record', 'Visited Contest Page', JSON.stringify(param)]);
      }
      break;

    // Visited Path to Payment, Step 1
    case 'Path to Payment':
      if(kiss) {
        _kmq.push(['record', 'Start Path to Payment', JSON.stringify(param)]);
      }
      break;

    // Visited a Profile (Hire Me)
    case 'Hire Me':
      if(kiss) {
        _kmq.push(['record', 'Visited a Profile - Hire Me', JSON.stringify(param)]);
      }
      break;

    // Visited a Profile (Hire Me)
    case 'Visited a Contest Page MKT Banner':
      if(kiss) {
        _kmq.push(['record', 'Visited Contest Page (with a MKT Banner)', JSON.stringify(param)]);
      }
      break;

    // Visited a Profile (Hire Me)
    case 'Visited a Job Page MKT Banner':
      if(kiss) {
        _kmq.push(['record', 'Visited Job Page (with a MKT Banner)', JSON.stringify(param)]);
      }
      break;

    // Clicked a Header or Footer Link on the Blog
    case 'Clicked a Blog Link':
      if(kiss) {
        _kmq.push(['record', 'Clicked a Link on the Blog (Any Link)', JSON.stringify(param)]);
      }
      break;

    // Clicked a Call to Action Link on the Blog
    case 'Clicked a Blog Link CTA':
      if(kiss) {
        _kmq.push(['record', 'Clicked a Link on the Blog (Call to Action)', JSON.stringify(param)]);
      }
      break;

    // Pays us Money
    case 'Payment':
      //alert(JSON.stringify(param));
      if(google) {
        _gaq.push(['_trackEvent', 'Payment', param['Type'], param['Subtype'], param['Amount']]);
      }
      if(kiss) {
        _kmq.push(['record', 'Payment', JSON.stringify(param)]);
      //_kmq.push(['record', 'Billed', JSON.stringify(param)]);
      }
      break;

    //
    // New Contest Funnel Analytics push events
    //
    case 'New Contest Funnel: Step 1a: Project Type':
      if(kiss) {
        _kmq.push(['record', 'New Contest Funnel: Step 1a: Project Type', JSON.stringify(param)]);
      }
      break;
    case 'New Contest Funnel: Step 1b: Organisation Name':
      if(kiss) {
        _kmq.push(['record', 'New Contest Funnel: Step 1b: Organisation Name', JSON.stringify(param)]);
      }
      break;
    case 'New Contest Funnel: Step 2: Design Brief':
      if(kiss) {
        _kmq.push(['record', 'New Contest Funnel: Step 2: Design Brief', JSON.stringify(param)]);
      }
      break;
    case 'New Contest Funnel: Step 3: Review and Finalize':
      if(kiss) {
        _kmq.push(['record', 'New Contest Funnel: Step 3: Review and Finalize', JSON.stringify(param)]);
      }
      break;
  }
}

$(function()
{
  $('#user-events').find('div').each(function()
  {
     var event = JSON.parse($(this).html());
     pushEvent(event[0], event[1]);
  });
});
