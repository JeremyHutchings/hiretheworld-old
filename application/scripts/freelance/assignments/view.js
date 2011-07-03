$(function()
{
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
  })
});
