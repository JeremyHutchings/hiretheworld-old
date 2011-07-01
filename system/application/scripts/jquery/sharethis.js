$(function()
{
  stLight.options(
  {
    publisher:'e22931b2-90d7-4219-958a-9d13938256e9',
    onhover:false
  }); 
  $('div.social-links span').attr('st_url',$('#share-url').val());
});