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
      }
    },
    messages: {
      'password': {remote: 'Invalid password'},
      'amount':{
        min: 'Amount paid must be greater than $0',
        max: 'Amount paid must not exceed $1,000,000'
      }
    }
  });

  $('a#btn-submit').live('click',function(ev) {
    ev.preventDefault();
    $('form#payment-form').submit();
  });

});