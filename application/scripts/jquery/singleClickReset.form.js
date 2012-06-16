// Wrap the default ajaxSubmit function so that we can add multiclick reset code in the error handler
(function($)
{
  // Check that the form plugin has been loaded otherwise we don't want to expose a ajaxSubmit function which can't submit a form
  if(typeof $.fn.ajaxSubmit == 'function')
  {
    $.fn.baseAjaxSubmit = $.fn.ajaxSubmit;
    $.fn.ajaxSubmit = function(options)
    {
      var error_callback = options.error;
      options.error = error;

      return this.baseAjaxSubmit(options);

      // Custom error callback to close modal, show a warning fallr, then reset the single click buttons
      function error(callback)
      {
        replaceDummyButtons();

        if(typeof $.modal != "undefined")
        {
          $.modal.close();
        }

        if(typeof $.fallr != "undefined")
        {
          $.fallr('show', { content:"A error has occured. Please try again. If you continue to see this message, please contact us at 1-888-771-9675 or support@hiretheworld.com" });
        }

        if(typeof callback == "funtion")
        {
          callback();
        }
      }
    }
  }
})(jQuery);
