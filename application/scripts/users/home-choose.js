$(function(){

  $('#info-form').validate();

  // Hides frames on selection change.
  function hideFrames() {
    $('#freelance-frame').hide();
    $('#employer-frame').hide();
  };

  // Gathers the data for the json call.  This includes the skills selected and the days.
  function gatherData() {
    var json = { };
    json.skills = [];
    json.days = [];


    $('.selected-button.taglink').each(function(){
      json.skills.push($(this).text());
    });

    $('.selected-button.day').each(function(){
      json.days.push($(this).text());
    });

    return json;
  }


  // Display and value changes on different selections.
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

  $('.emailSelector').change(function() {
    console.log('woo');
    if((!$('input[name="projects"]').is(':checked')) && (!$('input[name="contests"]').is(':checked')))
    {
      $('#days-list').fadeOut('fast');
      $('#days-title').fadeOut('fast');
    }

    else
    {
      if ($('#days-list').is(':hidden'))
      {
        $('#days-list').fadeIn('fast');
        $('#days-title').fadeIn('fast');
      }
    }
  });

  // When a final button is clicked, check which button it is, and submit the form.
  $('.passthrough').click(function(ev){
    ev.preventDefault();
    var button;

    switch($(this).attr("id"))
    {
      case 'button-1': //Contest Link on Employer Page
        button = 1;
        break;
      case 'button-2': //Project Link on Employer Page
        button = 2;
        break;
      case 'button-3': //Dashboard Link on Employer Page
        button = 3;
        break;
      case 'button-4': //Expectations YES on Freelancer Page
        button = 4;
        break;
      case 'button-5': //Expectations NO on Freelancer Page
        button = 5;
        break;
    }

    var json = gatherData();

    $('form#info-form').ajaxSubmit({
      url: '/users/infoSubmit/'+button,
      type: 'POST',
      data: json,
      dataType: 'json',
      beforeSubmit: function() {
        // If the expectations page is showing, validate it if you click yes.
        if(!$('#step-2').is(':hidden') && button != '5') {
          $('form#info-form').validate();
          return $('form#info-form').valid();
        }
      },
      success: function(data)
        {
          if( data.success )
          {
            console.log(button);

            if( button == '1' )
            {
              document.location.href = $('#base_url').val()+'designtourney/projects/new/'
            }

            else if( button == '2' )
            {
              document.location.href = $('#base_url').val()+'start-a-design-project/'
            }

            else
            {
              document.location.href = $('#base_url').val()+'home/dashboard/'
            }
          }
        }
    });
  });

});

