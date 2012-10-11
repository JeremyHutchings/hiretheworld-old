var i;
var baseURL = $('#base_url').val();


/**
 * This function removes the characters specifed by the regex
 *
 * @param field The input on which to check/change the value
 * @param regex The regex epression matching the characters which are invalid for this field
 */
function validateInputCharacters(field, regex)
{
  $(field).val($(field).val().replace(regex,''));
}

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
  //if( elem.is('input:text, input:password, input:checkbox, select, textarea, input:radio') ) {
  if( elem.is(':input') ) {
    elem.addClass('notok').prev('label').addClass('notok');
  }
  replaceDummyButtons(); //replaces the buttons that were disabled on click
}
function notsuck(element) {
  makeZen(element);
  var elem = $(element);

  var original_element = elem;
  if(elem.attr('aria-labelledby'))
  {
    elem = $('#'+elem.attr('aria-labelledby'));
  }

  // only destroy if the htmlfor matches the field name
  if (typeof(elem.data('qtip')) == 'object')
  {
    var qtip_contents = elem.qtip().elements.content;
    if (qtip_contents)
    {
      var qtip_htmlfor = $('[htmlfor]', qtip_contents).attr('htmlfor');
      var element_name = elem.attr('name');

      // destroy qtip if the current element created it
      if ((typeof(qtip_htmlfor) == 'undefined') ||
          (typeof(element_name) == 'undefined') ||
          (qtip_htmlfor == element_name))
      {
        error_delete_qtip(qtip_htmlfor, elem, original_element);
      }

    }

  }

  // only show checkmark if the field has stuff in it
  if( elem.is('input:text, input:password, input[type="email"], select, textarea') && elem.val() != '' ) {
    elem.addClass('ok').prev('label').addClass('ok');
  }
}

/**
 * create a feedback error in element, or delete the error if the error
 * is empty
 *
 * An element may hold errors from more than one 'htmlfor' source.  In
 * that case, look for an error entry for that source.  The error object
 * that is passed in must have an 'htmlfor' property.
 */
function feedbackPlacement(error, element, style, options) {
  var original_elem = element;

  if( typeof options != 'undefined' && typeof options.original_element != 'undefined' )
  {
    original_elem = options.original_element;
  }
  // if invalid or blank error message, delete it, else populate a qtip
  // with the error
  var error_htmlfor = error.attr('htmlfor');

  // Make it red... the classic error colour!
  style = (typeof style == "undefined") ? 'ui-tooltip-red' : style;

  if (error.is(':empty'))
  {
    error_delete_qtip(error_htmlfor, element);
    return;
  }

  var elem = $(element);

  // Try to use the label for a checkbox
  if(elem.is('input .checkbox') || elem.is('input:checkbox'))
  {
    if(elem.next('label[for="'+elem.attr('name')+'"]').length == 1)
    {
      elem = elem.next('label[for="'+elem.attr('name')+'"]');
    }
    else if(elem.siblings().length == 0 && elem.parent().siblings().find('label[for="'+elem.attr('name')+'"]').length == 1 && !elem.is(".noqtip"))
    {
      elem = elem.parent().siblings().find('label[for="'+elem.attr('name')+'"]');
    }
  }

  // Check for error_placment override
  if(elem.siblings('.error_placement').length == 1)
  {
    elem = elem.siblings('.error_placement');
  }
  else if(elem.siblings().length == 0 && elem.parent().siblings().find('.error_placement').length == 1)
  {
    elem = elem.parent().siblings().find('.error_placement');
  }

  var error_buffer = (typeof(elem.data('error_buffer')) == 'undefined') ? {} : elem.data('error_buffer');

  // buffer this error, and remove it in the 'else' part of this 'if'
  error_buffer[error_htmlfor] = error;

  corners = ['right center', 'left center'],
  flipIt = elem.is('.flipIt');

  // if the element is in a fallr show the error over everything else
  var fallr = elem.parents('#fallr-wrapper').length;
  var simplemodal = elem.parents("#simplemodal-container").length
  var container;
  if(fallr)
  {
    container = elem.parents('#fallr-wrapper').parents('body');
  }
  else if(simplemodal)
  {
    container = elem.parents('#simplemodal-container').parents('body');
  }
  else
  {
    container = elem.closest('.container');
  }

  var defaults = {
    overwrite: false,
    content: error,
    position: {
      my: corners[ flipIt ? 0 : 1 ],
      at: corners[ flipIt ? 1 : 0 ],
      viewport: $(window),
      container: container
    },
    show: {
      event: false,
      ready: true
    },
    hide: false,
    style: {
      classes: style
    }
  };

  options = $.extend({} , defaults, options || {} );

  elem.qtip(options) // no semi-colon here! we'll chain it with the next statement for a slight performance gain

  // If we have a tooltip on this element already, just update its content and style
  .qtip('option', 'content.text', error)
  .qtip('option', 'style.classes', style);

  // writeback
  elem.data('error_buffer', error_buffer);
  if( typeof options != 'undefined' &&  typeof options.original_element != 'undefined' )
  {
    options.original_element.attr('aria-labelledby', $(elem).attr('id'));
  }
}

/**
 * delete feedback error in element
 *
 * error_htmlfor is a string
 */
function error_delete_qtip(error_htmlfor, element, original_element)
{
  var elem = $(element);

  // Try to use the label for a checkbox
  if(elem.is('input:checkbox') && typeof(elem.data('qtip')) != 'object')
  {
    if(elem.next('label[for="'+elem.attr('name')+'"]').length == 1)
    {
        elem = elem.next('label[for="'+elem.attr('name')+'"]');
    }
    else if(elem.siblings().length == 0 && elem.parent().siblings().find('label[for="'+elem.attr('name')+'"]').length == 1 && !elem.is(".noqtip"))
    {
        elem = elem.parent().siblings().find('label[for="'+elem.attr('name')+'"]');
    }
  }

  // Check for error_placment override
  if(elem.siblings('.error_placement').length == 1)
  {
    elem = elem.siblings('.error_placement');
  }
  else if(elem.siblings().length == 0 && elem.parent().siblings().find('.error_placement').length == 1)
  {
    elem = elem.parent().siblings().find('.error_placement');
  }

  var error_buffer = (typeof(elem.data('error_buffer')) == 'undefined') ? {} : elem.data('error_buffer');
  if (error_buffer[error_htmlfor])
  {
    // If the error is empty, the field is ok so remove the 'htmlfor'
    // entry for that error from the buffer and destroy the qTip only
    // if there are no more errors left.
    delete error_buffer[error_htmlfor];

    // only need to change the qtip if there is a pre-existing qtip of
    // the same error_htmlfor
    if (typeof(elem.data('qtip')) == 'object')
    {
      var qtip_contents = elem.qtip().elements.content;
      if (qtip_contents)
      {
        var qtip_htmlfor = $('[htmlfor]', qtip_contents).attr('htmlfor');
        if (qtip_htmlfor == error_htmlfor)
        {
          // qtip exists, and should be deleted so try to populate with
          // another error in the error buffer
          var found = false;
          for (error_key in error_buffer)
          {
            // use the first error for now
            elem.qtip('option', 'content.text', error_buffer[error_key]);
            found = true;
            break;
          }

          if (!found)
          {
            elem.qtip('destroy');
          }
        }
      }
    }
  }

  // writeback
  elem.data('error_buffer', error_buffer);
  if(typeof original_elem != 'undefined')
  {
    original_elem.removeAttr('aria-labelledby');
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
  else if( params == '[0-9 -]+')
    return "Please enter numbers, spaces or dashes only.";
});

// Return true if the string contains a specific value
jQuery.validator.addMethod("has", function(value, element, param) {
  return value.toLowerCase().search( param.toLowerCase() ) > -1;
}, function(param) {
  return "Your input must contain "+param;
});

jQuery.validator.addMethod('currencyMin', function(value, element, param) {
  value = value.replace(/\,/g,'');
  return parseFloat(value) >= param;
}, function(param) {
  return "Value must be at least "+param;
});

jQuery.validator.addMethod('currencyMax', function(value, element, param) {
  value = value.replace(/\,/g,'');
  return parseFloat(value) <= param;
}, function(param) {
  return "Value must be at most "+param;
});

jQuery.validator.addMethod("currency", function(value, element) {
  return this.optional(element) || /^\$?((\d{1,6})\,?)+(\.\d{1,2})?$/.test(value);
}, "Please enter a valid amount"
);

jQuery.validator.addMethod("alphanumeric", function(value, element) {
  return this.optional(element) || /^[0-9A-Za-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*$/.test(value);
}, "Please use letters and numbers only"
);

jQuery.validator.addMethod("alpha", function(value, element) {
  return this.optional(element) || /^[A-Za-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*$/.test(value);
}, "Please use letters only"
);

/**
 * Allows space,dash,alpha,unicode
 */
jQuery.validator.addMethod("names", function(value, element) {
  return this.optional(element) || /^[A-Za-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF \-]*$/.test(value);
}, "Please use letters only"
);

jQuery.validator.addMethod("notEqual", function(value, element, param) {
  return this.optional(element) || value != $(param).val();
}, "These values must not be equal."
);



// Beanstream accepts MasterCard (International Diners?), Visa (Visa Electron?), American Express, Discover
// We accept MasterCard, Visa ?
// MasterCard /5[1-5]\d{14}/, 54* and 55* are Canada/US Diners Club cards and are treated as MasterCards Worldwide
// 36* might be treated as a MasterCard in Canada and US or a Discovery (Look this up if its important)
// Visa /4\d{15}/ Visa had 13 digit cards but they stoped issueing them in 2005 and have since reissued all of them
// Visa Electron 4026, 417500, 4508, 4844, 4913, 4917
// American Express /3[47]\d{13}/
// Discover /6(011\d{2}|22{3}|4[4-9]{3}|5{4})[0-9]{10}/

jQuery.validator.addMethod("limitedcreditcard", function(value, element) {
  value = value.replace(/(\s|-)*/g, '');
  return this.optional(element) || /5[1-5]\d{14}/.test(value) || /4\d{1}/.test(value);
}, "Please enter a valid Visa or MasterCard number"
);

// Ensure the maximum length of the phone number is 15 digits
jQuery.validator.addMethod("partialphone", function(value, element)
{
  var phone = $(element).val();
  $(element).siblings('.partialphone').each(function() { phone += $(this).val(); } );
  return this.optional(element) || phone.length <= 15;
}, "Your Phone Number May Not Be Longer Than 15 Digits"
);

// validate url on google plus social tabs
jQuery.validator.addMethod("gplus", function(value, element) {
  return this.optional(element) ||  /^https:\/\/plus.google.com\/\d+/.test(value);
}, "The address should look something like this: https://plus.google.com/1234567890/");

// setting defaults for le validator
jQuery.validator.setDefaults({
  errorClass: 'error-message',
  errorElement: 'span',
  ignore: ':hidden:not(.validate-hidden)',

  highlight: function(element, errorClass) { suck(element); },

  unhighlight: function(element, errorClass) { notsuck(element); },

  errorPlacement: function(error, element) { feedbackPlacement(error, element); },

  success: $.noop // Odd workaround for errorPlacement not firing!
});


// If a field has the class placeholder, ithas not been filled in thus the required check should fail
jQuery.validator.addMethod("placeholder", function(value, element)
{
   return (this.optional(element) || !($(element).hasClass('required') || $(element).hasClass('needed')) || (($(element).hasClass('required') || $(element).hasClass('needed')) && !$(element).hasClass('placeholder')));
}, "This field is required.");

// Clear placeholders on form submit
$(function()
{
  $('form').live('submit', function() {
    $('.placeholder').val('');
  });
});
