$(function(){
  $('ul#tabs li#overview').addClass('current');
  $('a.portfolio-detail').click(function(ev){
    ev.preventDefault();
    var id = $(this).parents('#portfolio-box').find('input[name="field_id"]').val();
    var parent = $(this).parents('#section-container');
    $.getJSON($('#base_url').val()+'users/openPortfolioItem/'+id, function(data)
    {
      parent.hide();
      parent.next('#portfolio-detail').html(data.view).show();
      $('a#show-portfolio').click(function(ev){
        ev.preventDefault();
        parent.show();
        parent.next('#portfolio-detail').html('').hide();
      });
    });
  });

  $('ul#tabs li').click(function(ev){
    ev.preventDefault();
    $(this).parent().find('li').removeClass('current');
    $(this).addClass('current');
    $('div.page-container').hide();
    var name = $(this).attr('id');
    $(this).parents('div#page-header').nextAll('div.page-container#'+name).show();
    if(name != 'overview')
     $('div#sidebar-container').hide(); 
    else
      $('div#sidebar-container').show(); 
  });  
})