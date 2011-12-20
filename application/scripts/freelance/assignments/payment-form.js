function setRequired() {
  $('input.required, select.required, textarea.required, input.needed, select.needed, textarea.needed').each(function() {
    $(this).prev('label').append('<span style="color: red;"> *</span>');
    // TODO fix this to be a css rule later, once the style is finalised by michelle/dunc
  });
}

function unsetRequired() {
  $('input.required, select.required, textarea.required, input.needed, select.needed, textarea.needed').each(function() {
    $('span', $(this).prev('label')).remove();
    // TODO fix this to be a css rule later, once the style is finalised by michelle/dunc
  });
}

$(function()
{
  $('form#payment-form').validate({
    onkeyup: false,
    rules: {
      'password': {remote: $('#base_url').val()+'validate/password/'},
      'amount':{
        required: true,
        number: true,
        min: 0.01,
        max: 1000000
      },
      number: {
        minlength: 4,
        maxlength: 15
      },
      country_code: {
        maxlength: 6
      },
      area_code: {
        maxlength: 6
      }
    },
    messages: {
      'password': {remote: 'Invalid password'},
      'amount':{
        min: 'Amount paid must be greater than $0',
        max: 'Amount paid must not exceed $1,000,000'
      },
      country_code: {
        required: 'Please enter a country code',
        maxlength: 'Please enter a valid country code'
      },
      area_code: {
        required: 'Please enter an area code',
        maxlength: 'Please enter a valid area code'
      },
      number: {
        required: 'Please enter a local number',
        minlength: 'This is not a valid phone number',
        maxlength: 'This phone number is too long'
      }
    },
    errorPlacement: function(error, element) {
      // custom error placement only for phone number fields
      switch (element.attr('name'))
      {
        case 'country_code' :
        case 'area_code' :
        case 'number' :
          feedbackPlacement(error, $('input[name=number]'));
        break;
        case 'expMonth' :
          feedbackPlacement(error, $('select[name=expYear]'));
        break;
        default :
          feedbackPlacement(error, element);
      }
    }
  });

  setRequired();

  $('input#pay-with-paypal').click(function(ev){
    $('div#paypal-section').show();
    $('div#cc-section').hide();
  });

  $('input#pay-with-cc').click(function(ev){
    $('div#cc-section').show();
    $('div#paypal-section').hide();
  });

  $('a#btn-submit').live('click',function(ev){
    ev.preventDefault();
    $('form#payment-form').submit();
  });

  $('input[name="amount"]').keyup(function(ev)
  {
    var amount = $(this).val().replace(/,/g, '');
    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var tax = tax_rate * fee_rate * amount;
    var total_charge = amount * 1 + tax;
    $('span#tax').html('$' + tax.toFixed(2));
    $('span#total-charge').html('$' + total_charge.toFixed(2));
  });

  $('select[name="countryCode"], select[name="paypal-country"]').change(function(ev) {
    $('select[name="countryCode"], select[name="paypal-country"]').val( $(this).val() );
    var i, url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $('.province').html('');
    $.getJSON(url,function(data) {
      var options = '<option value="">Select One ...</option>';
      if ( data.length > 0 ) {
        for ( i = 0; i < data.length; i++ ) {
          options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
        }
        var label = '<label for="provinceCode">State / Province</label>';
        var select = $('<select name="provinceCode" class="required cc-info account-info"></select>');
        var select_paypal = $('<select name="paypal-province" class="required account-info"></select>');
        select.append(options);
        select_paypal.append(options);
        $('.province').append(label);
        $('.province').find('label').append('<span style="color: red;"> *</span>');
        $('.province', '#cc-section').append(select);
        $('.province', '#paypal-section').append(select_paypal);
        $('.province').show();
      } else {
        var label = '<label for="state">State / Province</label>';
        var input = $('<input type="text" name="state" class="account-info" />');
        // If the country is not CA or US, then we need to add a provinceCode
        // With the value of -- for beanstream
        var provinceCode = $('<input type="hidden" name="provinceCode" value="--" class="cc-info" />');
        $('.province').append(label);
        $('.province').append(input);
        $('.province').append(provinceCode);
      }
      $('.province').show();
    });
  });
});