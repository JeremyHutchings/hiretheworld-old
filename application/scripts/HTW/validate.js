var i;

/**
 * functions for the default validator callbacks.  See the style guide for 
 * more detailed comments on how to use/when they're fired.
 */
function suck(element) {
  $(element).removeClass('ok').addClass('notok')
  .prev('label').removeClass('ok').addClass('notok');
}
function notsuck(element) {
  $(element).removeClass('notok').addClass('ok')
  .prev('label').removeClass('notok').addClass('ok');
}
function feedbackPlacement(error, element) {
  var elem = $(element);

  // check for valid error message
  if(!error.is(':empty')) {
    elem.qtip({
      overwrite: false,
      content: error,
      position: {
        my: 'left center',
        at: 'right center',
        viewport: $(window)
      },
      show: {
        event: false,
        ready: true
      },
      hide: false,
      style: {
        classes: 'ui-tooltip-red' // Make it red... the classic error colour!
      }
    }) // no semi-colon here! we'll chain it with the next statement for a slight performance gain

    // If we have a tooltip on this element already, just update its content
    .qtip('option', 'content.text', error);

  } else {
    // if the error is empty, the field is ok so destroy the qTip
    elem.qtip('destroy');
  }
}
// End callback functions

jQuery.validator.addMethod("parseFloatMin", function(value, element, params) {
  value = value.replace(/,/g, "");
  return this.optional(element) || value >= params;
}, function(params) {
  return "Please enter a value greater than or equal to " + params;
});

jQuery.validator.addMethod("parseFloatMax", function(value, element, params) {
  value = value.replace(/,/g, "");
  return this.optional(element) || value <= params;
}, function(params) {
  return "Please enter a value less than or equal to " + params;
});

jQuery.validator.addMethod("csvMaxLength", function(value, element, params) {
  var data = value.split(",");
  for (i = 0; i < data.length; i++) {
    if (jQuery.trim(data[i]).length > params) {
      return false;
    }
  }
  return true;
}, function(params) {
  return "The max length is " + params + " between commas.";
});

jQuery.validator.addMethod("alphanumericTags", function(value, element, params) {
  var tags = value.split(",");
  var regex=/^[0-9A-Za-z]*$/;
  for (i = 0; i < tags.length; i++) {
    var words = jQuery.trim(tags[i]).split(' ');
    for (w in words ) {
      if ( ! ( regex.test(jQuery.trim(words[w])) ) ) {
        return false;
      }
    }
  }
  return true;
}, function(params) {
  return "Tags need to be alphanumeric.";
});

jQuery.validator.addMethod("accept", function(value, element, param) {
  return value.match(new RegExp("." + param + "$"));
}, function(params) {
  if( params == '[a-zA-Z]+')
    return "Please enter letters only.";
});

// Return true if the string contains a specific value
jQuery.validator.addMethod("has", function(value, element, param) {
  return value.toLowerCase().indexOf( param.toLowerCase() ) !== -1;
}, function(param) {
  return "Your input must contain "+param;
});

// setting defaults for le validator
jQuery.validator.setDefaults({
  errorClass: 'error-message',
  errorElement: 'span',

  highlight: function(element, errorClass) { suck(element); },

  unhighlight: function(element, errorClass) { notsuck(element); },

  errorPlacement: function(error, element) { feedbackPlacement(error, element); },

  success: $.noop, // Odd workaround for errorPlacement not firing!
});
