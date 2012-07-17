$(function(){

  function hideFrames() {
    $('#freelance-frame').hide();
    $('#employer-frame').hide();
  };

  $('#employer-select').click(function(ev){
    ev.preventDefault();
    $('.selector').removeClass('selected-button');
    $(this).addClass('selected-button');
    $.when(hideFrames()).done(function(){
      $('#employer-frame').fadeIn('slow');
    });
    $('input[name="type"]').val('employer');
  });

  $('#designer-select').click(function(ev){
    ev.preventDefault();
    $('.selector').removeClass('selected-button');
    $(this).addClass('selected-button');
    $.when(hideFrames()).done(function(){
      $('#freelance-frame').fadeIn('slow');
    });
    $('input[name="type"]').val('designer');
  });

  $('#both-select').click(function(ev){
    ev.preventDefault();
    $('.selector').removeClass('selected-button');
    $(this).addClass('selected-button');
    $.when(hideFrames()).done(function(){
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
    $('#step-1').hide();
    $('#step-2').fadeIn('slow');
  })

  $('.selector').click(function(ev){
    if($('#display-frame').is(':hidden'))
    {
      $('#display-frame').show('fast');
    }
  });

  $('input[name="projects"]').click(function(ev){
    console.log('woo');
    if((!$('input[name="projects"]').is(':checked')) && (!$('input[name="contests"]').is(':checked')))
    {
      $('#skills').fadeOut('slow');
      $('#days-list').fadeOut('slow');
      $('#days-title').fadeOut('slow');
    }

    else
    {
      if ($('#skills').is(':hidden'))
      {
        $('#skills').fadeIn('slow');
        $('#days-list').fadeIn('slow');
        $('#days-title').fadeIn('slow');
      }
    }
  });
  $('input[name="contests"]').click(function(ev){
        console.log('woo');
    if((!$('input[name="projects"]').is(':checked')) && (!$('input[name="contests"]').is(':checked')))
    {
      $('#skills').fadeOut('slow');
      $('#days-list').fadeOut('slow');
      $('#days-title').fadeOut('slow');
    }

    else
    {
      if ($('#skills').is(':hidden'))
      {
        $('#skills').fadeIn('slow');
        $('#days-list').fadeIn('slow');
        $('#days-title').fadeIn('slow');
      }
    }
  });

  $("input[name="projects"][@checked]").each(function() {
    console.log('woo');
    if((!$('input[name="projects"]').is(':checked')) && (!$('input[name="contests"]').is(':checked')))
    {
      $('#skills').fadeOut('slow');
      $('#days-list').fadeOut('slow');
      $('#days-title').fadeOut('slow');
    }

    else
    {
      if ($('#skills').is(':hidden'))
      {
        $('#skills').fadeIn('slow');
        $('#days-list').fadeIn('slow');
        $('#days-title').fadeIn('slow');
      }
    }
    }
  );
});

