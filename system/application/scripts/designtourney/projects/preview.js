$(function()
{
  $('a#vote, a.help').tooltip().dynamic();
	$('a#vote, a.help').click(function(ev) {
   		ev.preventDefault();
  });
});
