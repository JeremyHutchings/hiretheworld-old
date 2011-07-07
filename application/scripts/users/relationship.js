  $('.provider-relationship-counter').live({
    mouseover: function(){
      $(this).parent().children('.provider-content-tooltip').css('display','inline');
    },
    mouseout: function(){
      $(this).parent().children('.provider-content-tooltip').css('display','none');
    }
  });

  $('.provider-content-tooltip').live({
    mouseover: function(){
      $(this).css('display','inline');
    },
    mouseout: function(){
      $(this).css('display','none');
    }
  });