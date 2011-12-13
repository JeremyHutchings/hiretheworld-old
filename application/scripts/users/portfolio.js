$(function(){
  $('a.portfolio-detail').click(function(ev){
    ev.preventDefault();
    var id = $(this).attr('id');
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
})