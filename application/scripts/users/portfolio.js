$(function(){
  // $('div.portfolioBox').tooltip().dynamic();
  $('.enlarge').live('click',function(ev){
    ev.preventDefault();
    var id = $(this).attr('id');
    $('#overlay').css({display: 'block', 'z-index': '1001'});
    
    var left_pos = ($(document).width()/2) - (($('#tooltip-'+id).width()+22)/2); // half of the screen - half of the width of the div centers it   
    $('#tooltip-'+id).css({position:'fixed', top: '30px', left: left_pos, display: 'block', 'z-index': '1002'});

    var left_pos = ($(document).width()/2) - (($('#tooltip-'+id).width()+22)/2); // repeated because sometimes the width is not set correctly until block display
    $('#tooltip-'+id).css({left: left_pos});
  });
  
  $('a.close-tooltip').live('click',function(ev){
    ev.preventDefault();
    $('#overlay').css({display: 'none', 'z-index': '-1'});
    $(this).closest('div.tooltip').css({display: 'none', 'z-index': '-1'});				
  });
  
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