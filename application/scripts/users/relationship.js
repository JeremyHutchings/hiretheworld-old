  $('.provider-relationship-counter').live({
    mouseover: function(){
      $(this).parent().children('.provider-content-tooltip').show();
    },
    mouseout: function(){
      $(this).parent().children('.provider-content-tooltip').hide();
    }
  });

  $('.provider-content-tooltip').live({
    mouseover: function(){
      $(this).show();
    },
    mouseout: function(){
      $(this).hide();
    }
  });