
// Push Google Event: _gaq.push(['_trackEvent', category, action, opt_label, opt_value, opt_noninteraction])
// Push Kissmetric: _kmq.push(['record', action, params]);

var logged_in = false;

function pushEvent(event, param)
{
    switch(event)
    {
      // User logged in
      case "Log in":
        if(!logged_in)
        {
          //alert("Logged in");
          _gaq.push(['_setCustomVar', 1, 'Logged in status', 'Yes', 2]);
          logged_in = true;
        }
        break;

      // User logouts
      case "Logout":
          //alert("Logged out");
          _gaq.push(['_setCustomVar', 1, 'Logged in status', 'No', 2]);
        break;

      // Start Design Contest
      case "Start Design Contest":
        //alert(JSON.stringify(param));
        _gaq.push(['_trackEvent', 'Design Contest', "Start", param["Contest Type"], param["Total Value"] ]);
        _kmq.push(['record', 'Start Design Contest', JSON.stringify(param)]);
        break;

      // Post a Project
      case "Post Project":
        //alert(JSON.stringify(param));
        _gaq.push(['_trackEvent', 'Project', 'Start', param["Category"] + " - " + param["Subcategory"] + " - " + param["Job Type"], param["Amount"] ]);
        _kmq.push(['record', 'Post Project', JSON.stringify(param)]);
        break;

      // Shares a Contest
      case "Share a Contest":
        //alert(JSON.stringify(param));
        _gaq.push(['_trackEvent', , ]);
        _kmq.push(['record', '', JSON.stringify(param)]);
        break;

      // Votes on a Contest
      case "Vote for Entry":
        //alert(JSON.stringify("Voted"));
        _gaq.push(['_trackEvent', 'Entries', 'Vote' ]);
        _kmq.push(['record', 'Vote for an Entry']);
        break;

      // Rates an entry
      case "Rate an Entry":
        //alert(JSON.stringify(param));
        _gaq.push(['_trackEvent', 'Entries', 'Rate', '' , param['Amount'] ]);
        _kmq.push(['record', 'Rate an Entry', JSON.stringify(param)]);
        break;

      // Pays us Money
      case "Payment":
        //alert(JSON.stringify(param));
        _gaq.push(['_trackEvent', 'Payment', param['Type'], param['Subtype'], param['Amount']);
        _kmq.push(['record', 'Payment', JSON.stringify(param)]);
        //_kmq.push(['record', 'Billed', JSON.stringify(param)]);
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
