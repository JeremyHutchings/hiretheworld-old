function countChars() {
  var current_length = $(this).val().length;
  var max_length = $(this).attr('maxlength');
  var length_remaining = max_length - current_length;
  var name = $(this).attr('name');
  var span = $('.char-count', 'label[for="'+name+'"]');
  span.text(max_length - current_length);
  
  if( length_remaining < 10 && !span.hasClass('error') )
    $(this).val() = field.val().substring(0,maxlen);
  else if( length_remaining > 10 )
    span.removeClass('error');
}

function fillCountryCode(oSel) {
  var url = $('#base_url').val() + 'ajax/countryCode/' + oSel;
  $.getJSON(url, function(country){
    $('input[name="country_code"]').val(country.country_code).change();
  });
}

function changeCountry(ev) {
  var state_div = $('#state-div'),
      url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
  $.getJSON(url, function(data) {
    if ( data.length > 0 ) {
      var options = '<select name="state" class="required account-info cc-info"><option value="">Select One ...</option>';
      for ( i = 0; i < data.length; i++ ) {
        options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
      }
      options += '</select><span style = "color: red;"> *</span>';
      state_div.html(options);
    } else {
      var input = $('<input type="text" name="state" class="account-info cc-info" maxlength = "50" />');
      state_div.html('');
      $('#state-div').append(input);
    }
  });
}
