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
              if(section.parents('div#sub-section').find('#body').length > 0 && name != 'skills'
              || (section.parents('div#sub-section').find('#body').length >0 && section.parents('div#sub-section').find('#body').length % 2 == 0))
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
    var current = setting.find('div.black');
    var offset = $(this).position().top - current.position().top;
    current.parent().css('top', offset - 5);
  });

  $('div.privacy-setting').find('div').click(function(ev)
  {
    if($(this).hasClass('black')) {
      $(this).parent().hide();
      return;
    }
    $('#ajax-loader').modal({
        close: false,
        maxHeight: 70,
        maxWidth: 120
    });
    var section = $(this).parent().attr('id');
    var level = $(this).attr('value');
    var self = $(this);
    $.get($('#base_url').val()+'users/changePrivacyLevel/'+ section +'/'+level, function(data){
      if(data == 1)
      {
        self.parent().hide().find('div').removeClass('black');
        self.addClass('black');
      }
      else
        alert('There is something wrong changing your privacy level, please try to change again or refresh the page.');
      $.modal.close();
      self.parent().parent().find('a#privacy').removeClass('active');
    });
  });

  // change order of display
  $('a.icon-move-down').click(function(ev){
    ev.preventDefault();
    var size = $('input[name="numberOfSections"]').val();
    var position = $(this).parent().find('input[name="sort_order"]').val();
    if(position == size) return;
    var nextposition = Number(position) + 1;
    var element1 = $(this).parents('div#section-container');
    var element2 = element1.next('div#section-container');
    $.get($('#base_url').val()+'users/changeSectionOrder/'+position+'/'+nextposition, function(data){
      if(data == 1){
        element2.insertBefore(element1);
        element1.find('input[name="sort_order"]').val(nextposition);
        element2.find('input[name="sort_order"]').val(position);
        if(position == 1){
          element1.find('a.icon-move-up').show();
          element2.find('a.icon-move-up').hide();
        }
        if(nextposition == size){
          element1.find('a.icon-move-down').hide();
          element2.find('a.icon-move-down').show();
        }
      }
    });
  });

  $('a.icon-move-up').click(function(ev){
    ev.preventDefault();
    var size = $('input[name="numberOfSections"]').val();
    var position = $(this).parent().find('input[name="sort_order"]').val();
    if(position == 1) return;
    var nextposition = Number(position) - 1;
    var element1 = $(this).parents('div#section-container');
    var element2 = element1.prev('div#section-container');
    $.get($('#base_url').val()+'users/changeSectionOrder/'+position+'/'+nextposition, function(data){
      if(data == 1){
        element1.insertBefore(element2);
        element1.find('input[name="sort_order"]').val(nextposition);
        element2.find('input[name="sort_order"]').val(position);
        if(position == 1){
          element1.find('a.icon-move-up').show();
          element2.find('a.icon-move-up').hide();
        }
        if(nextposition == size){
          element1.find('a.icon-move-down').hide();
          element2.find('a.icon-move-down').show();
        }
      }
    });
  });

  //$('textarea').autoResize();

  var w = $(".progressFill").parent().width()*$("#completeness").val();
  $(".progressFill").width(w).show();

  $('a.btn-update').click(function(ev){
    ev.preventDefault();
    $('#ajax-loader').modal({
      close: false,
      maxHeight: 70,
      maxWidth: 120
    });
    $('form#profileStatus-form').ajaxSubmit({
      success: function(data) {
        $('#page-header .placeholder#status').show().html(data);
        $('textarea#status').val('');
        $('div#update-status').hide();
        $.modal.close();
        $('textarea#status').height($('#page-header .placeholder#status').height()-4);
      },
      error: function(){$.modal.close();}
    });
  });

  $('a.btn-key-save').click(function(ev){
    ev.preventDefault();
    $('#ajax-loader').modal({
      close: false,
      maxHeight: 70,
      maxWidth: 120
    });
    $('input[name="input_keyword"]').val(input_keyword);
    $('form#keywordDescription-form').ajaxSubmit({
      dataType: 'json',
      success: function(data) {
        $('textarea#keyword_description').hide().val(data.keyword_description);
        $('div.placeholder#keyword').show().html(data.keyword_description_html);
        $('input[name="input_keyword"]').val(data.input_keyword);
        $.modal.close();
      },
      error: function(){$.modal.close();}
    });
  });

  // customized placeholder since placeholder doesnt work for IE 8!!!!
  /*********** START ***************/
  $('textarea#status').focus(function(){
    $('#page-header .placeholder#status').hide();
    $('div#update-status').show();
  });

  $('#page-header .placeholder#status').click(function(ev){
    $(this).hide();
    $('textarea#status').focus();
  });
  if($('#page-header .placeholder#status').height() > $('textarea#status').height())
    $('textarea#status').height($('#page-header .placeholder#status').height()-4);

  /********** END *******************/


  // keyword description
  $('textarea#keyword_description').click(function(){
    addAutocomplete();
  });

  $('div.placeholder#keyword').click(function(){
    $(this).hide();
    $('textarea#keyword_description').show();
  }).mouseover(function(){
    $('textarea#keyword_description').show();
  }).mouseout(function(){
    if($(this).is(':visible'))
      $('textarea#keyword_description').hide();
  })

  // get the selected value
  var input_keyword = $('input[name="input_keyword"]').val();
  $('textarea#keyword_description').result(function(event, data, formatted) {
    input_keyword += formatted + '|';
    addSkill(formatted);
  });

  var addAutocomplete = function(){
    var skills = $('input[name="all_skills"]').val();
    skills = eval('(' + skills + ')');
    $('textarea#keyword_description').autocomplete(skills,
    {
      multiple:true,
      matchContains:true,
      minChars: 2,
      formatItem: function(row) 
      {
        return row.name;
      },
      formatResult: function(row)
      {
        return row.name; 
      }
    });
  }

  var addSkill = function(name){
    var parent = $('div.skills-section');
    var length = parent.find('#body').length;
    $.getJSON($('#base_url').val()+'users/addSkill/'+name, function(data)
    {
      if( length > 0 && length % 2 == 0 )
        parent.append('<div class="span-15">&nbsp</div>');
      parent.append(data.view);
    });
  }
})