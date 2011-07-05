$(function(){
  $('div.portfolioBox').tooltip().dynamic();
  $('a.save-portfolio').live('click',function(ev){
    ev.preventDefault();
    $('form#portfolio-item-form').submit();
  });

  $('a#add-portfolio-item').click(function(ev){
    ev.preventDefault();
    $("#projectEdit").load($('#base_url').val()+'users/editPortfolioItem', function(){
      $('html, body').animate({scrollTop: $("#portfolioView").offset().top}, 500);
      $("#projectEdit").show();
      $("div.profileAdd").hide();
      $('input.date').datepicker({dateFormat: 'yy-mm-dd'});
    });
  });
  
  $('a.edit-portfolio-item').click(function(ev){
    ev.preventDefault();
    var id = $(this).attr('id'), view = $(this).parent().parent().parent();
    $(view).load($('#base_url').val()+'users/editPortfolioItem/'+id, function(){
      $('html, body').animate({scrollTop: $("#portfolioView").offset().top}, 500);
      $('input.date').datepicker({dateFormat: 'yy-mm-dd'});
    });
  });
  
  $('a.delete-portfolio-item').click(function(ev){
    if (!confirm('Are you sure you want to delete this item?')) ev.preventDefault();
  });

  var w = $(".progressFill").parent().width()*$("#completeness").val();
  $(".progressFill").width(w).show();
  
  // get the hash using Jquery
  var auto_open_id = window.location.hash;
  if( auto_open_id )
  {
    $(auto_open_id).click();
  }
});
