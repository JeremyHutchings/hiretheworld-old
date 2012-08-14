/*
 * additional methods for jQuery.validator
 */

jQuery.validator.addMethod(
  "parseFloatMin",
  function(value, element, params) {
    value = value.replace(/,/g,'');
    return this.optional(element) || value >= params;
  },
  function(params) {
    return "Please enter a value greater than or equal to " + params;
  }
);

jQuery.validator.addMethod(
  "parseFloatMax",
  function(value, element, params) {
    value = value.replace(/,/g,'');
    return this.optional(element) || value <= params;
  },
  function(params) {
    return "Please enter a value less than or equal to " + params;
  }
);
