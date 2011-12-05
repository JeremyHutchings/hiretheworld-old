$(function(){
  var overview = $(this).find('div#overview');

  var updateSection = function(section, name, id) {
    id = typeof(id) == 'undefined' ? '' : id;
    $.get($('#base_url').val()+'users/edit_'+name+'/'+id, function(data)
    {
      section.show().html(data);
      onEditHandler();
        //$('textarea').autoResize();
      $('a.btn-submit-'+name).click(function(ev){
        convertDates();
        ev.preventDefault();
        submitForm(name, section);
      });
      $('a.cancel-'+name).click(function(ev){
        ev.preventDefault();
        section.hide().html('');
        section.prev('#body').show();
        section.parents('div#section-container').find('a.add-info#add-info').show();
      }); 
    });     
  }

  var submitForm = function(name, section) {
    $('#ajax-loader').modal({
      close: false,
      maxHeight: 70,
      maxWidth: 120
    });
    var form = $('form#'+name+'-form');
    form.ajaxSubmit({
      dataType: 'json',
      success: function(data) {
        if(data.success == true) {
          if(name == 'about')
            section.parents('div#sub-section').show().html(data.view);
          else{
            if(section.attr('id') == 'body-edit')
              section.prev('#body').show().html(data.view);
            else if(section.attr('id') == 'body-add') {
              if(section.parents('div#sub-section').find('#body').length > 0)
                section.parents('div#sub-section').show().append('<div class="span-15">&nbsp</div>');
              section.parents('div#sub-section').show().append(data.view);
            }
          }
            
          section.hide();
          section.parents('div#section-container').find('a.add-info#add-info').remove();
          mouseoverAction();
          mouseoutAction();
        }
        else {
          if( data.action == 'login' ) window.location = base_url+'/users/login';
          else {}
        }
        $.modal.close();
      },
      error: function(){$.modal.close();}
    });
    
  }

  var closeOther = function(){
    overview.find('div#body-edit, div#body-add').html('').hide();
    overview.find('div#body').show();
  }

  var onEditHandler = function(){  
    if( $('input[name="present"]').is(':checked') )
      $('select[name="end_month"],select[name="end_year"]').parent().hide();
  
    $('input[name="present"]').click(function(ev)
    {
      $('select[name="end_month"],select[name="end_year"]').parent().toggle();
      if( $(this).is(':checked') )
        $('input[name="end_date"]').val('(NULL)');
    });
  }
  var convertDates = function(){
    var start_date = $('select[name="start_year"]').val()+'-'+$('select[name="start_month"]').val()+'-01';
    if( $('input[name="present"]').is(':checked') )
      var end_date = '(NULL)';
    else
      var end_date = $('select[name="end_year"]').val()+'-'+$('select[name="end_month"]').val()+'-01';
    $('input[name="start_date"]').val(start_date);
    $('input[name="end_date"]').val(end_date);
  };

  var mouseoverAction = function() {
    $('div#sub-section').find('#body').mouseover(function(){
      $(this).addClass('highlight');
      $(this).css('cursor', 'pointer');
      $(this).find('.icon').addClass('active');
    }).click(function(){
      closeOther();
      updateSection($(this).next('#body-edit'), $(this).parent().find('input[name="section_name"]').val(), $(this).find('input[name="field_id"]').val());
      $(this).hide();
    });
  }

  var mouseoutAction = function() {
    $('div#sub-section').find('#body').mouseout(function(){
      $(this).removeClass('highlight');
      $(this).css('cursor', 'auto');
      $(this).find('.icon').removeClass('active');
    });
  }
  
  $('a.icon').mouseover(function(){
    $(this).addClass('active');  
  });

  $('a.icon').mouseout(function(){
    if($(this).hasClass('icon-profile-lock'))
      if($(this).parent().find('.privacy-setting').is(':visible'))
        return;
    $(this).removeClass('active');  
  });

  $('a#edit-info').click(function(ev){
    ev.preventDefault();
    closeOther();
    parent = $(this).parents('div#section-container');
    parent.find('a#add-info.add-info').hide();
    updateSection(parent.find('#body-edit'), parent.find('input[name="section_name"]').val());
    parent.find('#sub-section').find('#body').hide();
  });

  $('a#add-info').click(function(ev){
    ev.preventDefault();
    closeOther();
    parent = $(this).parents('div#section-container');
    parent.find('a#add-info.add-info').hide();
    updateSection(parent.find('#body-add'), parent.find('input[name="section_name"]').val());
  });

  mouseoverAction();
  mouseoutAction();

  // privacy setting
  $('a#privacy').click(function(ev){
    ev.preventDefault();
    var setting = $(this).parent().find('div.privacy-setting');
    setting.toggle();
    $(this).toggle(
      function(){
        $(this).addClass('active');
      },
      function(){
        $(this).removeClass('active');
      }
    )
    // align the current selected item with the arrow
    var current = setting.find('div.current');
    var offset = $(this).position().top - current.position().top;
    current.parent().css('top', offset - 4);
  });

  //$('textarea').autoResize();


  var w = $(".progressFill").parent().width()*$("#completeness").val();
  $(".progressFill").width(w).show();
  
})