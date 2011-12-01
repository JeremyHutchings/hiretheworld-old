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
        section.hide();
        section.prev('#body').show();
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
          section.prev('#body').show().html(data.view);
          section.hide();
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

  $('a#add-info').click(function(ev){
    ev.preventDefault();
    closeOther();
    parent = $(this).parent().parent().parent();
    updateSection(parent.find('#body-add'), parent.find('input[name="section_name"]').val());
  });

  $('div#sub-section').find('#body').mouseover(function(){
    $(this).addClass('highlight');
    $(this).css('cursor', 'pointer');
  }).click(function(){
    closeOther();
    updateSection($(this).next('#body-edit'), $(this).parent().find('input[name="section_name"]').val(), $(this).find('input[name="field_id"]').val());
    $(this).hide();
  });

  $('div#sub-section').find('#body').mouseout(function(){
    $(this).removeClass('highlight');
    $(this).css('cursor', 'auto');
  });

  // privacy setting
  $('a#privacy').click(function(ev){
    ev.preventDefault();
    var setting = $(this).parent().find('div.privacy-setting');
    setting.toggle();
    
    // align the current selected item with the arrow
    var current = setting.find('div.current');
    var offset = $(this).position().top - current.position().top;
    current.parent().css('top', offset - 4);
  });

  // About section
  $('#about-sub-section #body').mouseover(function(){
    $(this).addClass('highlight');
    $(this).css('cursor', 'pointer');
  });

  $('#about-sub-section #body').mouseout(function(){
    $(this).removeClass('highlight');
    $(this).css('cursor', 'auto');
  });

  $('#about-sub-section #body, a#about-edit').click(function(ev){
    ev.preventDefault();
    $('div#about-body-edit').show();
    $('#about-sub-section #body').hide();
  });

  $('a.cancel-about').click(function(ev){
    ev.preventDefault();
    $('#about-sub-section #body').show();
    $('div#about-body-edit').hide();
  });

  $('a.btn-submit-about').click(function(ev){
    ev.preventDefault();
    submitForm('about', $('#about-sub-section #about-body-edit'));
  });

  //$('textarea').autoResize();


  var w = $(".progressFill").parent().width()*$("#completeness").val();
  $(".progressFill").width(w).show();
  
})