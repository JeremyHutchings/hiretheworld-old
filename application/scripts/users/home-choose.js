$(function(){

  function hideFrames() {
    $('#freelance-frame').hide();
    $('#employer-frame').hide();
    $('#both-frame').hide();
  };

  $('#employer-select').click(function(ev){
    ev.preventDefault();
    $('.selector').removeClass('selected-button');
    $(this).addClass('selected-button');
    $.when(hideFrames()).done(function(){
      $('#employer-frame').fadeIn('slow');
    });
  });

  $('#designer-select').click(function(ev){
    ev.preventDefault();
    $('.selector').removeClass('selected-button');
    $(this).addClass('selected-button');
    $.when(hideFrames()).done(function(){
      $('#freelance-frame').fadeIn('slow');
    });
  });

  $('#both-select').click(function(ev){
    ev.preventDefault();
    $('.selector').removeClass('selected-button');
    $(this).addClass('selected-button');
    $.when(hideFrames()).done(function(){
      $('#both-frame').fadeIn('slow');
    });
  });

  $('.day').click(function(ev){
    ev.preventDefault();
    if($(this).hasClass('selected-button')) {
      $(this).removeClass('selected-button');
    }
    else {
      $(this).addClass('selected-button');
    }
  });

  $('.taglink').click(function(ev){
    ev.preventDefault();
    if($(this).hasClass('selected-button')) {
      $(this).removeClass('selected-button');
    }
    else {
      $(this).addClass('selected-button');
    }
  });


});

