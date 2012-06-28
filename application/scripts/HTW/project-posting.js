function expandDescription(toggler)
{
  $(toggler).siblings('.public-description').slideDown('fast', function(){
    $(toggler).attr('src', $('input[name="collapse-img"]').val());
  });
}

function collapseDescription(toggler)
{
  $(toggler).siblings('.public-description').slideUp('fast', function(){
    $(toggler).attr('src', $('input[name="expand-img"]').val());
  });
}

$(function()
{ 
  $('.description-toggler').live('click', function(ev){
    if($(this).siblings('.public-description').is(':visible')) {
      collapseDescription(this);
    } else {
      expandDescription(this);
    }
  });
});