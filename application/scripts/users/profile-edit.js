var input_keyword = '';

var currentForm = {
  name: '',
  section: ''
}

var prevForm = {
  name: '',
  section: ''
}

function loader() {
  $('#ajax-loader').modal({
    close: false,
    maxHeight: 70,
    maxWidth: 120
  });
}

function showPortfolioDetail() {
  $('a.portfolio-detail').click(function(ev){
    ev.preventDefault();
    var id = $(this).parents('#portfolio-box').find('input[name="field_id"]').val();
    var parent = $(this).parents('#section-container');
    $.getJSON($('#base_url').val()+'users/openPortfolioItem/'+id, function(data)
    {
      parent.hide();
      parent.next('#portfolio-detail').html(data.view).show();
      $('a#show-portfolio').click(function(ev){
        ev.preventDefault();
        parent.show();
        parent.next('#portfolio-detail').html('').hide();
      });
    });
  });
}

function updateSection(section, name, id) {
  id = id || '';

  if(name == 'featured_skills') {
    name = 'skills';
  }

  prevForm.name = currentForm.name;
  prevForm.section = currentForm.section;
  currentForm.name = name;
  currentForm.section = section;

  section.parents('div#section-container').find('a.add-info').hide();

  $.get($('#base_url').val()+'users/edit_'+name+'/'+id, function(data)
  {
    section.show().html(data);
    
    $('form#'+name+'-form').validate({
      rules: {
        school: { maxlength: 150 },
        area_of_study: { maxlength: 250 },
        degree: { maxlength: 30 },
        position: { maxlength: 50 },
        company: { maxlength: 150 },
        description: { maxlength: 500 }
      },
      messages: {
        image: { required: 'Please select an image to upload' },
        school: { maxlength: 'Please keep your school name under 150 characters' },
        area_of_study: { maxlength: 'Please keep your area of study under 250 characters' },
        degree: { maxlength: 'Please keep your degree under 30 characters' },
        position: { maxlength: 'Please keep your job position under 50 characters' },
        company: { maxlength: 'Please keep your company name under 150 characters' },
        description: { maxlength: 'Please keep your description under 500 characters' }
      },
      errorPlacement: function(error, element)
      {
        switch (element.attr('name'))
        {
          case 'start_month' :
            feedbackPlacement(error, $('select[name="start_year"]'));
            break;
          case 'end_month' :
            feedbackPlacement(error, $('select[name="end_year"]'));
            break;
          default :
            feedbackPlacement(error, element);
        }
      }
    });

    if(name == 'portfolio')
    {
      $('#portfolio-message').hide();
    }

    if( $('input[name="present"]').is(':checked') )
      $('select[name="end_month"],select[name="end_year"]').parent().hide();

    if(name == 'skills'){
      addAutocomplete(section.find('input[name="skill"]'), 0, false);
    }

    section.find('textarea').autoResize();
    $('input.date').datepicker({dateFormat: 'yy-mm-dd'});

    $('a.btn-submit-'+name).click(function(ev){
      ev.preventDefault();
      submitForm();
    });

    $('a.delete-'+name).click(function(ev){
      deleteSection(name, section, id);
      ev.preventDefault();
    });

    $('a.cancel-'+name).click(function(ev){
      ev.preventDefault();
      section.html('').hide();
      section.prev('#body').show();
      section.parents('div#section-container').find('a.add-info').show();
      section.parents('div#section-container').find('a.icon').removeClass('active');
      if(name == 'portfolio')
      {
        $('#portfolio-message').show();
      }
    });
  });
}

function deleteSection(name, section, id) {
  loader();
  $.getJSON($('#base_url').val()+'users/delete_'+name+'/'+id, function(data){
    if(data.success == true)
    {
      if(name == 'skills'){
        $.get($('#base_url').val()+'users/addFeaturedSkill', function(data){
          $('div#featured-skills-container').html(data);
        });
        if(section.parents('#sub-section').find('#body').length == 1)
          $('div#skill-labels').hide();
      }
      section.prev('#body').remove();
      section.next('div.breaker').remove();
      if(name == 'about')
      {
        section.hide();
        $('a.icon-profile-add#edit-info').show();
        section.parents('div#sub-section').show().html(data.view);
      }
      else
        section.remove();

    if(typeof data.count != undefined && data.count < 1)
    {
      $("#"+name+"-message").removeClass('hidden');
      $("#"+name+"-message a.add-info").show();
    }  
  
    }
    $.modal.close();

    updateChecklist();
  });
}

function submitForm(prev) {
  var name;
  var section;
  if (!prev) {
    section = currentForm.section;
    name = currentForm.name
  } else {
    section = prevForm.section;
    name = prevForm.name  
  }
  convertDates();
  section.parents('div#section-container').find('a.icon').removeClass('active');
  var form = $('form#'+name+'-form');

  if(!form.valid()) return;
  loader();

  $('div#overlay').show();
  form.ajaxSubmit({
    dataType: 'json',
    success: function(data) {
      if(data.success == true) {
        $('#'+name+'-message').addClass('hidden');
        if(name == 'about') {
          section.parents('div#sub-section').show().html(data.view);
          if(data.empty == true)
            $('a.icon-profile-add#edit-info').show();
          else
            $('a.icon-profile-add#edit-info').hide();
        }
        else if(name == 'hourly-rate')
        {
          $('#hourly-rate').html(data.view);
        }
        else{
          if(section.attr('id') == 'body-edit')
          {
            if(name == 'portfolio')
              section.prev('#portfolio-box').replaceWith(data.view);
            else
              section.prev('#body').show().replaceWith(data.view);
          }
          else if(section.attr('id') == 'body-add') {
            if(name == 'skills'){
              if( data.new_skill )
                section.parents('div#sub-section').show().append(data.view);
              else {
                var replace = section.parents('div#sub-section').find('div#body input[name="field_id"][value="'+data.id+'"]');
                replace.parent().html(data.view);
              }
              $('div#skill-labels').show();
            }
            else if(name == 'portfolio'){
              section.parents('div#sub-section').find('div#portfolio-item-container').prepend(data.view);
              $('div#portfolio-text').remove();
            }
            else{
              if( section.parents('div#sub-section').find('#body').length > 0 )
                section.parents('div#sub-section').show().append('<div class="span-15">&nbsp</div>');
              section.parents('div#sub-section').show().append(data.view);
            }
          }

          // update the featured skill section
          if( name == 'skills'){
            $.get($('#base_url').val()+'users/addFeaturedSkill', function(data){
              $('div#featured-skills-container').html(data);
            });
          }
        }

        updateChecklist();

        section.hide().html('');
        section.parents('div#section-container').find('a.add-info#add-info').hide();
        showPortfolioDetail();
        portfolioAction();
        
        prevForm.name = '';
        currentForm.name = '';
      }
      else {
        if( data.action == 'login' ) window.location = base_url+'/users/login';
        else {
          section.find('div.red.align-right').remove();
          section.append('<div class = "red align-right">'+data.message+'</div>');
        }
      }
      $.modal.close();
      $('div#overlay').hide();
    },
    // error: function(err){alert(err.StatusCode);$.modal.close();}
    error:function (xhr, textStatus, thrownError){
      console.log(arguments);
      $.modal.close();
      $('div#overlay').hide();
    }
  });
}

function closeOther(){
  $('.cancel').click();
  $(this).find('div#overview').find('div.privacy-setting').each(function(){
    $(this).hide();
    $(this).next('a#privacy').removeClass('active');
    $(this).prev('div.arrow-right').hide();
  });
}

function convertDates(){
  var start_date = $('select[name="start_year"]').val()+'-'+$('select[name="start_month"]').val()+'-01';
  if( $('input[name="present"]').is(':checked') )
    var end_date = '(NULL)';
  else
    var end_date = $('select[name="end_year"]').val()+'-'+$('select[name="end_month"]').val()+'-01';
  $('input[name="start_date"]').val(start_date);
  $('input[name="end_date"]').val(end_date);
};

function portfolioAction () {
  $('a.delete-portfolio').click(function(ev){
    ev.preventDefault();
    var id = $(this).parent().find('input[name="field_id"]').val();
    var parent = $(this).parent();
    loader();
    $.getJSON($('#base_url').val()+'users/delete_portfolioItem/'+id, function(data)
    {
      if(data.success)
        parent.remove();
      $.modal.close();
    });
  });

  $('a.edit-portfolio').click(function(ev){
    ev.preventDefault();
    var id = $(this).parent().find('input[name="field_id"]').val();
    var parent = $(this).parent();
    var section = parent.next('div#body-edit');
    updateSection(section, 'portfolio', id);
  });
}

function addAutocomplete(section, minChars, multiple){
  var skills = $('input[name="all_skills"]').val();
  skills = eval('(' + skills + ')');
  section.autocomplete(skills,
  {
    multiple:multiple,
    matchContains:true,
    minChars: minChars,
    multipleSeparator: ' ',
    selectFirst: false,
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

function addSkill(name){
  var parent = $('div.skills-section');
  var length = parent.find('#body').length;
  $.getJSON($('#base_url').val()+'users/addSkill/'+name, function(data)
  {
    if(data.success){
      parent.find('a.add-info#add-info').remove();
      parent.append(data.view);
    }
  });
}

function updateKeywords(e) {
  loader();
  $('input[name="input_keyword"]').val(input_keyword);
  $('form#keywordDescription-form').ajaxSubmit({
    dataType: 'json',
    success: function(data) {
      $('textarea#keyword_description').hide().val(data.keyword_description);
      $('div#update-btn-container').hide();
      if(data.keyword_description_html == '')
        $('div.placeholder#keyword').show().html('<i>Tell the world what skills you have...</i>');
      else
        $('div.placeholder#keyword').show().html(data.keyword_description_html);
      $('input[name="input_keyword"]').val(data.input_keyword);
     
      $.modal.close();
     
      $('div#keyword-container').height($('div.placeholder#keyword').height()+16);
      $('textarea#keyword_description').height($('div.placeholder#keyword').height());

      if( 'view' in data )
      {
        $('div#skills-message').hide();
        $('div#skill-labels').show();
        $('div.skills-section').show().append(data.view);
      }
     
      // update the featured skill section
      $.get($('#base_url').val()+'users/addFeaturedSkill', function(data){
        $('div#featured-skills-container').html(data);
      });

      updateChecklist();
    },
    error: function(){$.modal.close();}
  });
}

function updateChecklist()
{
  // update the checklist
  $.get($('#base_url').val()+'users/updateChecklist', function(data){
    $('div#checklist').html(data);
    $('li.add-portfolio-item').slice(4).hide();
    var w = $(".progressFill").parent().width()*$("#completeness").val()/100.0;
    $(".progressFill").width(w).show();
  });
}

$(function(){
  $.ajaxSetup({ cache: false }); // Fix IE Bug
  
  $('form#keywordDescription-form').validate({
    rules: {
      keyword_description: { maxlength: 400 },
    },
    messages: {
      keyword_description: { maxlength: 'Please keep your keyword description under 400 characters' },
    }
  });
  
  
  $('li.add-portfolio-item').slice(4).hide();

  // Show profile completeness bar
  var w = $(".progressFill").parent().width()*$("#completeness").val()/100.0;
  $(".progressFill").width(w).show();

  // Highlight profile sections when hovering the mouse over them
  $('div#sub-section #body').live('mouseover', function(){
    $(this).addClass('highlight');
    $(this).css('cursor', 'pointer');
    $(this).find('.icon').addClass('active');
  });

  $('div#sub-section #body').live('click', function(){
    closeOther();
    updateSection($(this).next('#body-edit'), $(this).parent().find('input[name="section_name"]').val(), $(this).find('input[name="field_id"]').val());
    $(this).hide();
  });

  $('div#sub-section #body').live('mouseout', function(){
    $(this).removeClass('highlight');
    $(this).css('cursor', 'auto');
    $(this).find('.icon').removeClass('active');
  });

  $('.featured-skill').live('click', function(){
    var skill = $(this).find('input[name="skill_id"]').val();
      window.location.href = "#add-new-featured-skill";
    var test = $('input[name="field_id"][value="'+skill+'"]').parent().mouseover().click();
  });

  $('a.icon').live('mouseover', function(){
    $(this).addClass('active');
  });

  $('a.icon').live('mouseout', function(){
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

  $('a#edit-info').live('click', function(ev){
    ev.preventDefault();
    closeOther();
    var parent = $(this).parents('div#section-container');
    updateSection(parent.find('#body-edit'), parent.find('input[name="section_name"]').val());
    parent.find('#sub-section').find('#body').hide();
  });

  $('a#add-info').live('click', function(ev){
    ev.preventDefault();
    $(this).addClass('active');
    closeOther();
    var parent = $(this).parents('div#section-container');
    updateSection(parent.find('#body-add'), parent.find('input[name="section_name"]').val());
  });

  /**************PRIVACY SETTING************/
  // hide the privacy setting menu when click outside
  $('body').live('click', function(ev){
    if($(ev.target).hasClass('icon-profile-lock')) return;
    if($(ev.target).closest('div').hasClass('ui-datepicker') || $(ev.target).parents('div.ui-datepicker').length > 0) return;

    $('div.privacy-setting:visible').hide().prev('div.arrow-right').hide().nextAll('a.icon-profile-lock').removeClass('active');

    // Update 'about' section when click outside of it
    if( !$(ev.target).is("textarea#keyword_description")
    && !$(ev.target).parent().is("div#keyword")
    && !$(ev.target).is("div#keyword")
    && $("textarea#keyword_description").is(':visible')
    && !$(ev.target).is("a.#add-keyword"))
      updateKeywords();

    // Update hourly-rate when clicked outside
    if( !$(ev.target).is("hourly_rate")
    && !$(ev.target).parent().is("div#set-a-rate")
    && !$(ev.target).parent().is("div#hourly-rate-edit")) {
      if(currentForm.name == 'hourly-rate') {
        submitForm();
        return;
      } else if(prevForm.name == 'hourly-rate') {
        submitForm('true');
        return;
      }
    }

    // do we want portfolio to be submitted as well when click away?
    if(typeof currentForm.section === 'object' && currentForm.section.is(':visible')
    && $(ev.target).closest('#body-edit').length == 0
    && $(ev.target).closest('#body-add').length == 0
    && currentForm.name != 'hourly-rate') {
      submitForm();
      return;
    }
  });

  $('a#privacy').live('click', function(ev){
    ev.preventDefault();
    $('div.privacy-setting').not($(this).prev()).hide().prev('div.arrow-right').hide();
    $('a#privacy').not(this).removeClass('active');
    var setting = $(this).parent().find('div.privacy-setting');
    setting.prev('div.arrow-right').toggle();
    setting.toggle();
    // align the current selected item with the arrow
    var current = setting.find('div.black');
    var offset = $(this).position().top - current.position().top;
    current.parent().css('top', offset - 5);
  });

  $('div.privacy-setting div').live('click', function(ev) {
    if($(this).hasClass('black')) {
      $(this).parent().hide();
      $(this).parent().prev('div.arrow-right').hide();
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
        self.parent().prev('div.arrow-right').hide();
        self.addClass('black');
      }
      else
        alert('There is something wrong changing your privacy level, please try to change again or refresh the page.');
      $.modal.close();
      self.parent().parent().find('a#privacy').removeClass('active');
    });
  });

  // change order of display
  $('a.icon-move-down').live('click', function(ev){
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
          element2.find('a.icon-move-down').show();
          element1.find('a.icon-move-down').hide();
        }
      }
    });
  });

  $('a.icon-move-up').live('click', function(ev){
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

  $('textarea').autoResize();

  // have to have it here or the height will get overwrite
  $('textarea#status').height($('div#status-box').height()-6);
  $('textarea#status').live('focus', function(){
    $('div#status-placeholder').hide();
  });

  $('textarea#status').live('focusout', function(){
    if($(this).val() == '') $('div#status-placeholder').show();
    loader();
    $('form#profileStatus-form').ajaxSubmit({
      success: function(data) {
        $('textarea#status').val(data);
        $('div#status-box').html(data);
        $('textarea#status').height($('div#status-box').height()-6);
        $.modal.close();
        updateChecklist();
      },
      error: function(){$.modal.close();}
    });
  });

  // keyword description
  $('textarea#keyword_description').height($('div.placeholder#keyword').height());

  $('textarea#keyword_description').live('focusin', function(){
    //addAutocomplete($(this), 1, true);
    $('div#update-btn-container').show();
  });

  $('div.placeholder#keyword').live('click', function(){
    closeOther();
    
    prevForm.name = currentForm.name;
    prevForm.section = currentForm.section;
    currentForm.name = 'keyword';
    currentForm.section = $('div#keyword-container');
    
    $(this).hide();
    $('textarea#keyword_description').show();
    $('textarea#keyword_description').focus();
  });

 $('div.placeholder#keyword').live('mouseover', function(){
    $(this).css('border', 'solid 2px #8A8A8A');
    $(this).css('cursor', 'pointer');
    $(this).css('background', 'white');
  });
 $('div.placeholder#keyword').live('mouseout', function(){
    $(this).css('border', 'solid 2px transparent');
    $(this).css('background', 'transparent');
    $(this).css('cursor', 'default');
  });

  $('div#status-placeholder').live('click', function(){
    closeOther();
    $(this).hide();
    $('textarea#status').show().focus();
  });

  portfolioAction();
  // get the selected value
  var input_keyword = $('input[name="input_keyword"]').val();
  $('textarea#keyword_description').result(function(event, data, formatted) {
    input_keyword += formatted + '|';
    addSkill(formatted);
  });

  $('li.add-portfolio-item a.add').live('click', function(ev){
    ev.preventDefault();
    closeOther();
    var section_name = $(this).attr('id');
    var section = $('div#section-container.'+section_name);
    var tab = section.parents('div.page-container');

    // hide other tabs, and show this tab
    $('div.page-container').hide();
    tab.show();

    $('ul#tabs li').removeClass('current');
    $('ul#tabs li#'+tab.attr('id')).addClass('current');

    if(tab.attr('id') != 'overview')
      $('div#sidebar-container').hide();
    else
      $('div#sidebar-container').show();

    var body = section.find('div#body-add');
    if(section_name == 'about')
      body = section.find('div#body-edit');
    var top = section.offset().top;
    $('html,body').scrollTop(top);
    updateSection(body, section_name);
  });

  $('li.add-portfolio-item a#add-status').live('click', function(ev){
    closeOther();
    $('textarea[name="status"]').focus();
  });

  $('li.add-portfolio-item a#add-keyword').live('click', function(ev){
    $('div.placeholder#keyword').click();
  });

  $('li.add-portfolio-item a#featured-skills').live('click', function(ev){
    $('ul#tabs li#overview').click();
  });

  $('li.add-portfolio-item a#add-portfolio').live('click', function(ev){
    closeOther();
    $('div.page-container').hide();
    $('div.page-container#portfolio').show();
    $('ul#tabs li').removeClass('current');
    $('ul#tabs li#portfolio').addClass('current');
    $('div.portfolio#section-container a#add-info').click();
    $('div#sidebar-container').hide();
  });

  $('input[name="present"]').live('click', function(ev)
  {
    $('select[name="end_month"],select[name="end_year"]').parent().toggle();
    if( $(this).is(':checked') )
      $('input[name="end_date"]').val('(NULL)');
  });

  $('div.placeholder#hourly_rate').live('click', function(){
    closeOther();

    prevForm.name = currentForm.name;
    prevForm.section = currentForm.section;
    currentForm.name = 'hourly-rate';
    currentForm.section = $('div#hourly_rate');

    $(this).hide();
    $('input#hourly_rate').show();
    $('input#hourly_rate').focus();
  });

 $('div.placeholder#hourly_rate').live('mouseover', function(){
    $(this).css('border', 'solid 2px #8A8A8A');
    $(this).css('cursor', 'pointer');
    $(this).css('background', 'white');
  });
 $('div.placeholder#hourly_rate').live('mouseout', function(){
    $(this).css('border', 'solid 2px transparent');
    $(this).css('background', 'transparent');
    $(this).css('cursor', 'default');
  });

  $('#hourly-rate-form').live('submit', function(ev) {
    ev.preventDefault();
  });
  
  $('a#set-a-rate').live('click', function() {
    $('div#set-a-rate').addClass('hidden');
    $('div#hourly-rate-edit').removeClass('hidden');
    $('div.placeholder#hourly_rate').click();
  });
   
  $('a.icon-profile-edit').live('click', function(ev) {
    ev.preventDefault();
  });
  
  $('#featured-skills-container a.add-info').live('click', function() {
    $('ul#tabs li#overview').click();
  });
  
  $('#portfolio-message').live('click', function(ev) {
    ev.preventDefault();
    $('a#add-info.portfolio-upload').click();
  });
})
