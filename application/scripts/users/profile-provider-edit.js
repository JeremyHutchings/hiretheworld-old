$(function(){
  var overview = $(this).find('div#overview');

  var w = $(".progressFill").parent().width()*$("#completeness").val();
  $(".progressFill").width(w).show();

  var loader = function(){
    $('#ajax-loader').modal({
      close: false,
      maxHeight: 70,
      maxWidth: 120
    });
  }
  var updateSection = function(section, name, id) {
    id = typeof(id) == 'undefined' ? '' : id;
    $.get($('#base_url').val()+'users/edit_'+name+'/'+id, function(data)
    {
      section.show().html(data);
      onEditHandler();
      if(name == 'skills') addAutocomplete(section.find('input[name="skill"]'), 0, false);
        //$('textarea').autoResize();
      $('a.btn-submit-'+name).click(function(ev){
        ev.preventDefault();
        submitForm(name, section);
      });

      $('body').bind('click', function(e){
        if(section.is(':visible') && $(e.target).closest('#body-edit').length == 0 && $(e.target).closest('#body-add').length == 0 ){
          submitForm(name, section);
          return;
        }
      })

      $('a.delete-'+name).click(function(ev){
        deleteSection(name, section, id);
        ev.preventDefault();
      });

      $('a.cancel-'+name).click(function(ev){
        ev.preventDefault();
        section.hide().html('');
        section.prev('#body').show();
        section.parents('div#section-container').find('a.add-info#add-info').show();
        section.parents('div#section-container').find('a.icon').removeClass('active');
      }); 
    });     
  }

  var deleteSection = function(name, section, id) {
    loader();
    $.getJSON($('#base_url').val()+'users/delete_'+name+'/'+id, function(data){
      if(data.success == true)
      {
        section.prev('#body').remove();
        section.next('div.span-15').remove();
        section.remove();
      }
       $.modal.close();
    });
  }

  var submitForm = function(name, section) {
    convertDates();
    var form = $('form#'+name+'-form');
    if(!form.valid()) return;
    loader();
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
              if(name == 'skills'){
                if( data.new_skill ){
                  if(section.parents('div#sub-section').find('#body').length >0 
                    && section.parents('div#sub-section').find('#body').length % 2 == 0)
                    section.parents('div#sub-section').show().append('<div class="span-15">&nbsp</div>');
                  section.parents('div#sub-section').show().append(data.view);
                }
                else {
                  var replace = section.parents('div#sub-section').find('div#body input[name="field_id"][value="'+data.id+'"]');
                  replace.parent().html(data.view);
                }
              }
              else{
                if( section.parents('div#sub-section').find('#body').length > 0 )
                  section.parents('div#sub-section').show().append('<div class="span-15">&nbsp</div>');
                section.parents('div#sub-section').show().append(data.view);
              }
            }
          }
          section.hide();
          section.parents('div#section-container').find('a.add-info#add-info').remove();
          mouseoverAction();
          mouseoutAction();
        }
        else {
          if( data.action == 'login' ) window.location = base_url+'/users/login';
          // @todo: do something with other erros
          else { }
        }
        $.modal.close();
      },
      error: function(){$.modal.close();}
    });
    
  }

  var closeOther = function(){
    overview.find('div#body-edit, div#body-add').html('').hide();
    overview.find('div#body').show();
    overview.find('div.privacy-setting').each(function(){
      $(this).hide();
      $(this).next('a#privacy').removeClass('active');
    })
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
  mouseoverAction();
  mouseoutAction();
  
  $('a.icon').mouseover(function(){
    $(this).addClass('active');  
  });

  $('a.icon').mouseout(function(){
    if($(this).hasClass('icon-profile-lock'))
      if($(this).parent().find('.privacy-setting').is(':visible'))
        return;
    if($(this).hasClass('icon-profile-add'))
      if($(this).parents('div#section-container').find('div#body-add').is(':visible'))
        return;
    if($(this).hasClass('icon-profile-edit'))
      if($(this).parents('div#section-container').find('div#body-edit').is(':visible'))
        return;
    $(this).removeClass('active');  
  });

  $('a#edit-info').click(function(ev){
    ev.preventDefault();
    closeOther();
    parent = $(this).parents('div#section-container');
    parent.find('a#edit-info.add-info').hide();
    updateSection(parent.find('#body-edit'), parent.find('input[name="section_name"]').val());
    parent.find('#sub-section').find('#body').hide();
  });

  $('a#add-info').click(function(ev){
    ev.preventDefault();
    $(this).addClass('active');
    closeOther();
    parent = $(this).parents('div#section-container');
    parent.find('a#add-info.add-info').hide();
    updateSection(parent.find('#body-add'), parent.find('input[name="section_name"]').val());
  });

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
    loader();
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
          element1.find('a.icon-move-down').show();
          element2.find('a.icon-move-down').hide();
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
        if(position == 2){
          element1.find('a.icon-move-up').hide();
          element2.find('a.icon-move-up').show();
        }
        if(nextposition == size-1){
          element1.find('a.icon-move-down').show();
          element2.find('a.icon-move-down').hide();
        }
      }
    });
  });

  $('textarea').autoResize({
  });

  // have to have it here or the height will get overwrite
  $('textarea#status').height($('div#status-box').height()-6);
  
  var update_status = function() {
    loader();
    $('form#profileStatus-form').ajaxSubmit({
      success: function(data) {
        console.log(data);
        $('textarea#status').val(data);
        $('div#status-box').html(data);
        $('textarea#status').height($('div#status-box').height()-6);
        $.modal.close();
      },
      error: function(){$.modal.close();}
    });
  }

  $('textarea#status').focusout(function(){
    update_status();
  });
  
  // keyword description

  $('textarea#keyword_description').height($('div.placeholder#keyword').height());
  var save_keyword = function(){
    loader();
    $('input[name="input_keyword"]').val(input_keyword);
    $('form#keywordDescription-form').ajaxSubmit({
      dataType: 'json',
      success: function(data) {
        $('textarea#keyword_description').hide().val(data.keyword_description);
        $('div.placeholder#keyword').show().html(data.keyword_description_html);
        $('input[name="input_keyword"]').val(data.input_keyword);
        $.modal.close();
        $('div#keyword-container').height($('div.placeholder#keyword').height()+16);
        $('textarea#keyword_description').height($('div.placeholder#keyword').height());
      },
      error: function(){$.modal.close();}
    });
  }

  $('textarea#keyword_description').focusin(function(){
    addAutocomplete($(this), 2, true);
  });

  $('textarea#keyword_description').focusout(function(){
    save_keyword();
  });

  $('div.placeholder#keyword').click(function(){
    $(this).hide();
    $('textarea#keyword_description').show();
    $('textarea#keyword_description').focus();
  }).mouseover(function(){
    $(this).css('border', 'solid 2px #8A8A8A');
    $(this).css('cursor', 'pointer');
    $(this).css('background', 'white');
  }).mouseout(function(){
    $(this).css('border', 'solid 2px transparent');
    $(this).css('background', 'transparent');
    $(this).css('cursor', 'default');
  })

  // get the selected value
  var input_keyword = $('input[name="input_keyword"]').val();
  $('textarea#keyword_description').result(function(event, data, formatted) {
    input_keyword += formatted + '|';
    addSkill(formatted);
  });

  var addAutocomplete = function(section, minChars, multiple){
    var skills = $('input[name="all_skills"]').val();
    skills = eval('(' + skills + ')');
    section.autocomplete(skills,
    {
      multiple:multiple,
      matchContains:true,
      minChars: minChars,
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
      if(data.success){
        if( length > 0 && length % 2 == 0 )
          parent.append('<div class="span-15">&nbsp</div>');
        parent.find('a.add-info#add-info').remove();
        parent.append(data.view);
      }
    });
  }
})