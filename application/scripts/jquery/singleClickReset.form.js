// Wrap the default ajaxSubmit function so that we can add multiclick reset code in the error handler
$(function()
{
  // Custom error callback to close modal, show a warning fallr, then reset the single click buttons
  $('html').ajaxError(function(ev, request, settings)
  {
    // Don't do anything if it isn't a submit to our site
    if(settings.url.indexOf("http") == 0 && settings.url.indexOf($("#base_url").val()) != 0)
    {
      return;
    }

    // Ignore if the response is empty and the HTTP status code isn't an error code
    if(request.status < 400 && request.responseText == "")
    {
      return;
    }

    replaceDummyButtons();

    if(typeof $.modal != "undefined")
    {
      $.modal.close();
    }

    // if(typeof $.fallr != "undefined")
    // {
    //    $.fallr('show', 
    //      {
    //        content: 'An error has occured. Please try again. If you continue to see this message, please contact us at 1-888-771-9675 or support@hiretheworld.com' 
    //      });
    // }
  });
});
