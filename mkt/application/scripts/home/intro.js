$(function()
{
	$('#sorry').tooltip().dynamic();
  var href = $('a.registration-link').attr('href');
  $('li.register a').attr('href',href);

  $('img.bottle:first').mouseover(function(ev)
  {
    var next_image = $('img.bottle:last');
    $(this).hide();
    next_image.css('display','block');
  });

  $('img.bottle:last').mouseleave(function(ev)
  {
    $(this).hide();
    var next_image = $('img.bottle:first');
    next_image.show();
  })
	
	$('.button-yellow').click(function(ev){
		ev.preventDefault();
	});
	
	$('.button-yellow').tooltip().dynamic();
});