var i;

/**
 * functions for the default validator callbacks.  See the style guide for
 * more detailed comments on how to use/when they're fired.
 */
function makeZen(element) {
  $(element).removeClass('ok notok').prev('label').removeClass('ok notok');
}
function suck(element) {
  makeZen(element);
  var elem = $(element);
  if( elem.is('input:text, input:password, select, textarea') ) {
    elem.addClass('notok').prev('label').addClass('notok');
  }
}
function notsuck(element) {
  var elem = $(element);
  makeZen(element);

  // only destroy if the htmlfor matches the field name
  if (typeof(elem.data('qtip')) == 'object')
  {
    var qtip_contents = elem.qtip().elements.content;
    if (qtip_contents)
    {
      qtip_contents = $('[htmlfor]', qtip_contents);

      var htmlfor = qtip_contents.attr('htmlfor');
      var element_name = elem.attr('name');

      // destroy qtip if the current element created it
      if ((typeof(htmlfor) == 'undefined') ||
          (typeof(element_name) == 'undefined') ||
          (htmlfor == element_name))
      {
        elem.qtip('destroy');
      }
      // validate source element
      else if (htmlfor == element_name)
      {
      }

    }

  }

  // only show checkmark if the field has stuff in it
  if( elem.is('input:text, input:password, select, textarea') && elem.val() != '' ) {
    elem.addClass('ok').prev('label').addClass('ok');
  }
}
function feedbackPlacement(error, element) {
  var elem = $(element),
  corners = ['right center', 'left center'],
  flipIt = elem.is('.flipIt');

  // check for valid error message
  if(!error.is(':empty')) {
    elem.qtip({
      overwrite: false,
      content: error,
      position: {
        my: corners[ flipIt ? 0 : 1 ],
        at: corners[ flipIt ? 1 : 0 ],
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
    // - only destroy if the htmlfor matches the field name
    if (typeof(element.data('qtip')) == 'object')
    {
      var qtip_contents = element.qtip().elements.content;
      if (qtip_contents)
      {
        qtip_contents = $('[htmlfor]', qtip_contents);

        var qtip_htmlfor = qtip_contents.attr('htmlfor');
        var error_htmlfor = error.attr('htmlfor');

        if ((typeof(qtip_htmlfor) == 'undefined') ||
            (typeof(error_htmlfor) == 'undefined') ||
            (qtip_htmlfor == error_htmlfor))
        {
          elem.qtip('destroy');
        }

      }

    }

  }
}
// End validator callback functions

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
  return value.toLowerCase().search( param.toLowerCase() ) > -1;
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
