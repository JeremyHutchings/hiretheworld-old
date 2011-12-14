$(function()
{
  $('form#message-form').validate();
  $('div.full-comment').not(':last').hide();
  $('div.excerpt:last').hide();
  $('div.filler:last').show();
  $('div.short-comment:last').hide();

  $('div.sender').click(function(ev)
  {
    ev.preventDefault();
    $(this).nextAll('div.excerpt').toggle();
    $(this).nextAll('div.filler').toggle();
    $(this).nextAll('div.full-comment').toggle();
  });

  $('div.excerpt').click(function(ev)
  {
    ev.preventDefault();
    $(this).toggle();
    $(this).nextAll('div.filler').toggle();
    $(this).nextAll('div.full-comment').toggle();
  });

  $('a.interview:not(".preface")').live('click',function(ev)
  {
    ev.preventDefault();
    $('textarea[name="body"]').focus();
    var top = $('textarea[name="body"]').offset().top - 50;
    $('html,body').animate({'scrollTop' :top}, 500);
  });

  $('a.btn-send').click(function(ev)
  {
    ev.preventDefault();
    $('form#message-form').submit();
  });

  $('a.btn-submit').live('click',function(ev)
  {
    ev.preventDefault();
    $('form#form').validate(
        {
          onkeyup: false,
          rules:
          {
            'password':
            {
              remote: $('#base_url').val()+'freelance/validate/password/'
            },
            'amount':
            {
              required: true,
              number: true,
              min: 0.01,
              max: 1000000
            }
          },
          messages:
          {
            'password':
            {
              remote: 'Invalid password'
            },
            'amount':
            {
              min: 'Amount paid must be greater than $0',
              max: 'Amount paid must not exceed $1,000,000'
            }
          }
        }
      );
    $('form#form').submit();
  });

  var url = $('a#pay-link').attr('href');
  var buttons = '';
  var form = '';

  $.get(url, function(data)
  {
    form = data;
    $('div#actions').show();
  })
  $('a#pay-link').live('click',function(ev)
  {
    ev.preventDefault();
    buttons = $('div#actions').html();
    $('div#actions').hide();
    $('div#pay-outerbox').html(form).fadeIn();
  })
  $('a.btn-back').live('click',function(ev)
  {
    ev.preventDefault();
    form = $('div#pay-outerbox').html()
    $('div#pay-outerbox').hide();
    $('div#actions').show();
  });

  $('div.interview').change(function(ev){
    $(this).scrollTop($(this).find('div.interview-thread').height()+30);
  }).change();
});
