$(function()
{
  $('form#escrow-form').validate({
    onkeyup: false,
    rules: {
      'password': {remote: $('#base_url').val()+'validate/password/'},
      'amount':{
        required: true,
        number: true,
        min: 10,
        max: 1000000
      }
    },
    messages: {
      'password': {remote: 'Invalid password'},
      'amount':{
        min: 'Escrow amount request must be at least $10',
        max: 'Escrow amount request must not exceed $1,000,000'
      }
    }
  });

  $('form#payment-form').validate({
    onkeyup: false,
    rules: {
      'password': {remote: $('#base_url').val()+'validate/password/'},
      'amount':{
        required: true,
        number: true,
        min: 1,
        max: 1000000
      }
    },
    messages: {
      'password': {remote: 'Invalid password'},
      'amount':{
        min: 'Amount paid must be at least $1',
        max: 'Amount paid must not exceed $1,000,000'
      }
    }
  });

  $('a#btn-submit').live('click',function(ev) {
    ev.preventDefault();
    $(this).closest('form').submit();
  });

});