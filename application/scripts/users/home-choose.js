$(function(){

  function hideFrames() {
    $('#freelance-frame').hide();
    $('#employer-frame').hide();
  };

  $('#info-form').validate();

  $('#employer-select').click(function(ev){
    ev.preventDefault();
    $('.selector').removeClass('selected-button');
    $(this).addClass('selected-button');
    $.when(hideFrames()).then(function(){
      $('#employer-frame').fadeIn('slow');
    });
    $('input[name="type"]').val('employer');
  });

  $('#designer-select').click(function(ev){
    ev.preventDefault();
    $('.selector').removeClass('selected-button');
    $(this).addClass('selected-button');
    $.when(hideFrames()).then(function(){
      $('#freelance-frame').fadeIn('slow');
    });
    $('input[name="type"]').val('designer');
  });

  $('#both-select').click(function(ev){
    ev.preventDefault();
    $('.selector').removeClass('selected-button');
    $(this).addClass('selected-button');
    $.when(hideFrames()).then(function(){
      $('#freelance-frame').fadeIn('slow');
    });
    $('input[name="type"]').val('both');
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

  $('#next').click(function(ev){
    $.when( $('#step-1').hide() ).then( $('#step-2').fadeIn('slow') );
  })

  $('#return-to-step-1').click(function(ev) {
    ev.preventDefault();
    $.when( $('#step-2').hide() ).then( $('#step-1').fadeIn('slow') );
  });

  $('.selector').click(function(ev){
    if($('#display-frame').is(':hidden'))
    {
      $('#display-frame').show('fast');
    }
  });

  $('input:checkbox').change(function() {
    if((!$('input[name="projects"]').is(':checked')) && (!$('input[name="contests"]').is(':checked'))) {
      $('#days-list').fadeOut('slow');
      $('#days-title').fadeOut('slow');
    }
    else {
      $('#days-list').fadeIn('slow');
      $('#days-title').fadeIn('slow');
    }
  });

  $('#agree-btn').click(function(ev) {
    ev.preventDefault();
    if( $('#info-form').valid() ) {

    }
  });
});

