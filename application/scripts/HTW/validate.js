var i;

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

// jQuery.validator.addMethod("separatedNumber", function(value, element, param) {
  // return !isNaN(Number(value.replace(/[,$]/g, '')));
// }, function(param) {
    // return "Please input a valid number.";
// });

// jQuery.validator.addMethod("min", function(value, element, param) {
  // return Number(value.replace(/[,$]/g, '')) >= param;
// }, function(param) {
    // return "Number must be at least "+param;
// });

// jQuery.validator.addMethod("max", function(value, element, param) {
  // return Number(value.replace(/[,$]/g, '')) <= param;
// }, function(param) {
    // return "Number must be at most "+param;
// });