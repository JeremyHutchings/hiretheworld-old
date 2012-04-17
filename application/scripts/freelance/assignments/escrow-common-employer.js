$(function()
{
  $('form#escrow-form').validate({
    onkeyup: false,
    rules: {
      'answer': {remote: $('#base_url').val()+'validate/securityAnswer/'},
      'amount':{
        required: true,
        number: true,
        min: 10,
        max: 50000
      }
    },
    messages: {
      'answer': {remote: 'Wrong answer!'},
      'amount':{
        min: 'Escrow amount request must be at least $10',
        max: 'Escrow amount request must not exceed $50,000'
      }
    }
  });

  $('form#payment-form').validate({
    onkeyup: false,
    rules: {
      'answer': {remote: $('#base_url').val()+'validate/securityAnswer/'},
      'amount':{
        required: true,
        number: true,
        min: 1,
        max: 50000
      }
    },
    messages: {
      'answer': {remote: 'Wrong answer!'},
      'amount':{
        min: 'Amount paid must be at least $1',
        max: 'Amount paid must not exceed $50,000'
      }
    }
  });

  $('form#refund-form').validate({
    onkeyup: false,
    rules: {
      'amount':{
        required: true,
        number: true,
        min: 0.01,
        max: 50000
      }
    },
    messages: {
      'amount':{
        min: 'Escrow amount request must be at least $0.01',
        max: 'Escrow amount request must not exceed $50,000'
      }
    }
  });

});