var input_keyword = '';

var currentForm = {
  name: '',
  section: '',
  close: false,
  submit: false
}

function updateSection(section, name, id) {
  id = id || '';
  var idslash = (id != '') ? id + '/' : '';

  currentForm.name = name;
  currentForm.section = section;
  currentForm.close = false;

  section.parents('div#section-container').find('div#add-message').hide();

  $.get($('#base_url').val()+'users/edit_'+name+'/'+idslash, function(data)
  {
    section.removeClass('hidden').show().html(data);

    addValidate($('form#'+name+'-form'));
    currentForm.submit = true;

    addAutoResize();
    $('input.dateISO').datepicker({dateFormat: 'yy-mm-dd'});
    section.find('#skill').chosen({add_new_options: true});

    if( $('input[name="present"]').is(':checked') )
      $('select[name="end_month"],select[name="end_year"]').parent().hide();

    zenhelp();

    skillEditCSS(true);
    if(section.find("input[type=text]:not(.hidden)").length > 0)
    {
      section.find("input[type=text]:not(.hidden)").first().focus();
      section.find("input[type=text]:not(.hidden)").first().focus();
    }
    else if(section.find("textarea:not(.hidden)").length > 0)
      section.find("textarea:not(.hidden)").first().focus();

    $('a.btn-submit-'+name).click(function(ev){
      ev.preventDefault();
      submitForm();
    });

    $('a.delete-'+name).click(function(ev){
      ev.preventDefault();
      deleteSection(name, section, id);
    });

    $('a.cancel-'+name).click(function(ev){
      ev.preventDefault();
      skillEditCSS(false);
      section.html('').hide();
      if(section.prev('#body').html() != '')
        section.prev('#body').show();
      section.parents('div#section-container').find('a.icon').removeClass('active');
      section.parents('div#section-container').find('div#add-message:not(.hidden)').show();
      currentForm.name = '';
      currentForm.submit = false;
    });
  });
}

function deleteSection(name, section, id) {
  loader();
  var idslash = (id != '') ? id + '/' : '';
  $.getJSON($('#base_url').val()+'users/delete_'+name+'/'+idslash, function(data){
    if(data.success == true)
    {
      if(name == 'skills')
        updateFeaturedSkills();

      section.prev('#body').remove();

      if(section.parents('#sub-section').find('#body').length == 0) {
        section.parents('#sub-section').find('#labels').hide();
        section.parents('#sub-section').find('#add-message').removeClass('hidden');
        section.parents('#sub-section').find('#add-message').show();
        section.parents('#section-container').find('.icon-profile-add').show();
      }

      section.hide();
      skillEditCSS(false);
      section.remove();

      if(currentForm.name == name){
        currentForm.name = "";
        currentForm.submit = false;
      }

      updateChecklist();
      if(name == 'portfolio')
          updateFeaturedPortfolio();

      if(name == 'skills') {
        arrangeSkills();
      }
    }
    $.modal.close();
  });
  currentForm.submit = false;
}

function submitForm(close, callback) {
  var name = currentForm.name;
  var section = currentForm.section;

  if(name == '' || name == 'undefined') return true;
  if(!currentForm.submit) return false;

  convertDates();
  section.parents('div#section-container').find('a.icon').removeClass('active');

  var form = $('form#'+name+'-form');

  if(!form.valid() && (close == 'cancel' || close == 'force') && (currentForm.close || close == 'force')) {
    section.find('.cancel').click();
    return true;
  }
  else if (!form.valid()) {
    return false;
  }

  loader();

  $('div#overlay').show();
  form.ajaxSubmit({
    dataType: 'json',
    success: function(data) {
       if(data.success == true) {
        section.parents('#sub-section').find('#add-message').addClass('hidden');

        // Hide blank skills message, if ther are none
        if( data.blank_skills == 0) {
          $('#blank-skill-warning').slideUp();
        }

        data.view = $.trim(data.view);

        if(data.empty)
          section.find('a.icon-profile-add#edit-info').show();
        else
          section.find('a.icon-profile-add#edit-info').hide();

        $('div#labels').show();

        if(name == 'skills')
          var new_skill = data.new_skill
        else
          var new_skill = true;

        if(data.view == '') {
          section.parents('#sub-section').find('#labels').hide();
          section.parents('#sub-section').find('#add-message').removeClass('hidden');
          section.parents('#sub-section').find('#add-message').show();
          section.prev('#body').remove();
          if(section.attr('id') != 'body-add')
            section.remove();
        }
        else if(section.attr('id') == 'body-edit')
          section.prev('#body').show().replaceWith(data.view);
        else if(section.attr('id') == 'body-add' && new_skill)
          section.parents('div#sub-section').show().append(data.view);

        section.hide().html('');

        if(currentForm.name == name)
          currentForm.name = "";

        if(name == 'about' && data.view != '')
           section.parents('#section-container').find('.icon-profile-add').hide();
        else if(name == 'skills') {
          updateFeaturedSkills();
          skillEditCSS(false);
          arrangeSkills()
        }
        else if(name == 'portfolio')
          updateFeaturedPortfolio();

        updateChecklist();
      }
      else {
        if( data.action == 'login' )
          window.location = base_url+'/users/login';
        else {
          section.find('div.red.align-right').remove();
          section.append('<div class = "red align-right">'+data.message+'</div>');
          currentForm.submit = true;
        }
      }
      $.modal.close();
      $('div#overlay').hide();

      if(callback && typeof(callback) === "function")
        callback();
    },
    error:function (xhr, textStatus, thrownError){
      $.modal.close();
      $('div#overlay').hide();
      currentForm.submit = true;
    }
  });
  currentForm.submit = false;
  return false;
}

function submitAvatar() {
  loader();
  $('div#overlay').show();
  $('#avatar-form').ajaxSubmit({
    dataType: 'json',
    success: function(data) {
      $.modal.close();
      $('div#overlay').hide();
      $.fallr('hide');
      if(data.avatarlink != "")
        $('#avatar-container a img').attr("src", data.avatarlink);
    },
    error:function (xhr, textStatus, thrownError){
      $.modal.close();
      $('div#overlay').hide();
    }
  });
}

// Display Functions

function loader() {
  $('#ajax-loader').modal({
    close: false,
    maxHeight: 70,
    maxWidth: 120
  });
}

function closeOther(submitCallback){
  $(this).find('div#overview').find('div.privacy-setting').each(function(){
    $(this).hide();
    $(this).next('a#privacy').removeClass('active');
    $(this).prev('div.arrow-right').hide();
  });
  return submitForm('cancel', submitCallback);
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
    max: 100000,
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

function addValidate(form)
{
  form.validate({
    ignore: "form:visible :not(:visible)",
    rules: {
      school: { maxlength: 150 },
      area_of_study: { maxlength: 250 },
      degree: { maxlength: 30 },
      position: { maxlength: 50 },
      company: { maxlength: 150 },
      description: { maxlength: 500 },
      keyword_description: { maxlength: 200 },
      url: { maxlength: 250, url: true }
    },
    messages: {
      image: { required: 'Please select an image to upload' },
      school: { maxlength: 'Please keep your school name under 150 characters' },
      area_of_study: { maxlength: 'Please keep your area of study under 250 characters' },
      degree: { maxlength: 'Please keep your degree under 30 characters' },
      position: { maxlength: 'Please keep your job position under 50 characters' },
      company: { maxlength: 'Please keep your company name under 150 characters' },
      description: { maxlength: 'Please keep your description under 500 characters' },
      keyword_description: { maxlength: 'Please keep your keyword description under 200 characters' }
    },
    errorPlacement: function(error, element) {
      switch (element.attr('name')) {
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
}

function addAutoResize() {
  currentForm.section.find('textarea').autoResize();
  $('textarea#keyword_description').height($('div#section-container.keywords #body').height());
}

function arrangeSkills() {
  $('.skills-section').find('div#skills-table-row').each(function(){
    if($(this).find('#skills-holder').length == 1)
      $(this).append('<div id="skills-holder"></div>');
     else if($(this).find('#skills-holder').length == 0)
       $(this).remove();
  });

  var prev = null;
  $('.skills-section').find('div#skills-holder').each(function(){
    if(prev == null) { prev = this; return; }
    var temp = $.trim($(prev).html());
    if($.trim($(prev).html()) == '') {
      $(prev).html($(this).html());
      $(this).html('');
    }
    prev = this;
  });

  $('.skills-section').find('div#skills-table-row').each(function(){
    if($(this).find('#skills-holder').length == 0)
      $(this).remove();
  });

  $('.skills-section').find('div#skills-holder').each(function(){
    if(prev == null) return;
    if(!$(prev) instanceof jQuery) return;
    if($.trim($(this).html()) == '')
      $(this).remove();
  });
}

function skillEditCSS(add) {
  if(!currentForm.section.parent().is("#skills-holder")) return;
  if(add) {
    currentForm.section.parent().prev().css('display', 'block');
    currentForm.section.parent().prev().css('width', '300px')
    currentForm.section.parent().css('display', 'block');
    currentForm.section.parent().css('width', '600px');
    currentForm.section.parent().next().css('display', 'block');
    currentForm.section.parent().next().css('width', '300px');
    currentForm.section.parent().parent().css('display', 'block');
  } else {
    currentForm.section.parent().prev().css('display', 'table-cell');
    currentForm.section.parent().prev().css('width', '300px');
    currentForm.section.parent().css('display', 'table-cell');
    currentForm.section.parent().css('width', '300px');
    currentForm.section.parent().next().css('display', 'table-cell');
    currentForm.section.parent().next().css('width', '300px');
    currentForm.section.parent().parent().css('display', 'table-row');
  }
}

// Update Functions
function updateChecklist() {
  $.get($('#base_url').val()+'users/updateChecklist/', function(data) {
    $('div#checklist').html(data);
    $('li.checklist-item').slice(4).hide();
    var w = $(".progressFill").parent().width()*$("#completeness").val()/100.0;
    $(".progressFill").width(w).show();
  });
}

function updateFeaturedPortfolio() {
  $.get($('#base_url').val()+'users/updateFeaturedPortfolio/', function(data) {
    $('div#portfolio-sidebar-container').html(data);
  });
}

function convertDates() {
  var start_date = $('select[name="start_year"]').val()+'-'+$('select[name="start_month"]').val()+'-01';
  if( $('input[name="present"]').is(':checked') )
    var end_date = '(NULL)';
  else
    var end_date = $('select[name="end_year"]').val()+'-'+$('select[name="end_month"]').val()+'-01';
  $('input[name="start_date"]').val(start_date);
  $('input[name="end_date"]').val(end_date);
};

function updateFeaturedSkills() {
  $.get($('#base_url').val()+'users/addFeaturedSkill/', function(data){
    $('div#featured-skills-container').html(data);
  });
}

/////////////////////////////////////////////////////////////////
// Document Ready
////////////////////////////////////////////////////////////////

$(function(){

  // Setup character counting
  $('.char-limit').live('keyup', countChars);
  $.ajaxSetup({ cache: false }); // Fix IE Bug

  $('input[name="present"]').live('click', function(ev)
  {
    $('select[name="end_month"],select[name="end_year"]').parent().toggle();
    if( $(this).is(':checked') )
      $('input[name="end_date"]').val('(NULL)');
  });

  // Featured Skill Link
  $('#add-featured-skill').live('click', function(ev){
    ev.preventDefault();
    ev.stopPropagation();

    var count = $('#sub-section.skills-section').find('#body').length;
    var top = $('div#section-container.skills').offset().top;

    if(count > 0)
      var body = $('#sub-section.skills-section').find('#body')[0];
    else
      var body = $('div#section-container.skills').find('#add-info')[0];

    $('html,body').scrollTop(top);
    $(body).click();

    $('ul#tabs li#overview').click();
  });

  // Avatar
  $('#avatar-container a').live('click', function(ev){
    ev.preventDefault();
    $.get('/users/avatarUpload/', function(data) {
      $.fallr('show', {
        icon    : 'none',
        position: 'center',
        width   : '350px',
        content : data,
        buttons : {
          'avatar-upload' : { text : 'Upload', onclick : submitAvatar },
          'avatar-cancel' : { text : 'Close' }
        }
      });
    });
  });

  // Checklist
  $('li.checklist-item').slice(4).hide();
  var w = $(".progressFill").parent().width()*$("#completeness").val()/100.0;
  $(".progressFill").width(w).show();

  // Highlight profile sections when hovering the mouse over them
  $('div#sub-section #body').live('mouseover', function(){
    $(this).addClass('highlight');
    $(this).css('cursor', 'pointer');
    $(this).find('.icon').addClass('active');
  });

  $('div#sub-section #body').live('mouseout', function(){
    $(this).removeClass('highlight');
    $(this).css('cursor', 'auto');
    $(this).find('.icon').removeClass('active');
  });

  $('.keywords div#add-message, .hourly-rate div#add-message').live('mouseover', function(){
    $(this).addClass('highlight');
    $(this).css('cursor', 'pointer');
  });

  $('.keywords div#add-message, .hourly-rate div#add-message').live('mouseout', function(){
    $(this).removeClass('highlight');
    $(this).css('cursor', 'auto');
  });

  // Open the edit box when you click on an item
  $('div#section-container:not(.portfolio) div#sub-section #body').live('click', function(ev){
    ev.preventDefault();
    ev.stopPropagation();
    var item = $(this);
    if(!closeOther( function() {
      updateSection($(item).next('#body-edit'), $(item).parents().find('input[name="section_name"]').val(), $(item).find('input[name="field_id"]').val());
      $(item).hide();
    })) { return };
    updateSection($(item).next('#body-edit'), $(item).parents().find('input[name="section_name"]').val(), $(item).find('input[name="field_id"]').val());
    $(item).hide();
  });

  // Open the add box
  $('a#add-info, .add-info').live('click', function(ev){
    ev.preventDefault();
    ev.stopPropagation();
    var item = $(this);
    var parent = $(this).parents('div#section-container');
    if(!closeOther( function() {
      $(item).addClass('active');
      updateSection(parent.find('#body-add'), parent.find('input[name="section_name"]').val());
    })) { return };
    $(this).addClass('active');
    updateSection(parent.find('#body-add'), parent.find('input[name="section_name"]').val());
  });

  $('a#edit-info, .edit-info').live('click', function(ev){
    ev.preventDefault();
    ev.stopPropagation();
    var item = $(this);
    var parent = $(this).parents('div#section-container');
    $(this).parents('#body').hide();
    if(!closeOther( function() {
      $(item).addClass('active');
      updateSection(parent.find('#body-edit'), parent.find('input[name="section_name"]').val());
    })) { return };
    $(this).addClass('active');
    updateSection(parent.find('#body-edit'), parent.find('input[name="section_name"]').val());
  });

  // Jump to skill when you click on a featured skill
  $('.featured-skill').live('click', function(){
    $('ul#tabs li#overview').click();
    var skill = $(this).find('input[name="skill_id"]').val();
    window.location.href = "#add-new-featured-skill";
    $('input[name="field_id"][value="'+skill+'"]').parent().click();
  });

  // Show coloured icons when hovering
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

  $('body').live('click', function(ev){
    var target = $(ev.target);
    if(target.hasClass('icon-profile-lock')) return;
    if(target.closest('div').hasClass('ui-datepicker') || $(ev.target).parents('div.ui-datepicker').length > 0) return;

    $('div.privacy-setting:visible').hide().prev('div.arrow-right').hide().nextAll('a.icon-profile-lock').removeClass('active');

    if(currentForm.name != '' && currentForm.name != undefined && target.parents('form#'+currentForm.name+'-form').length == 0 && currentForm.submit)
        submitForm('cancel');
  });

  // Show privacy menu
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

  // Change privacy level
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
    $.get($('#base_url').val()+'users/changePrivacyLevel/'+ section +'/'+level+'/', function(data){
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
    $.get($('#base_url').val()+'users/changeSectionOrder/'+position+'/'+nextposition+'/', function(data){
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
    $.get($('#base_url').val()+'users/changeSectionOrder/'+position+'/'+nextposition+'/', function(data){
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

  ///////////////////////////////////////////////////////////////
  // Checklist Links
  ///////////////////////////////////////////////////////////////
  $('li.checklist-item a.add').live('click', function(ev){
    ev.preventDefault();
    ev.stopPropagation();
    var section_name = $(this).attr('id');
    var section = $('div#section-container.'+section_name);
    var body = section.find('div#body-add');
    var top = section.offset().top;
    var tab = section.parents('div.page-container').attr('id');

    $('#tabs-container li#'+tab).click();

    if(!closeOther( function() {
      $('html,body').scrollTop(top);
      updateSection(body, section_name);
    })) { return };

    $('html,body').scrollTop(top);
    updateSection(body, section_name);
  });

  $('li.checklist-item a#add-keyword').live('click', function(ev){
    $('#section-container.keywords #edit-info').click();
  });

  $('li.checklist-item a#add-hourly-wage').live('click', function(ev){
    $('#section-container.hourly-rate #add-info').click();
  });

  $('li.checklist-item a#add-avatar').live('click', function(ev){
    $('#avatar-container a').click();
  });

  $('li.checklist-item a#featured-skills').live('click', function(ev){
    $('ul#tabs li#overview').click();
  });

  $('#hourlyRate-form').live('submit', function(ev) {
    ev.preventDefault();
  });

  $('a.icon-profile-edit').live('click', function(ev) {
    ev.preventDefault();
  });

  $('#import-linkedin').live('click', function(ev) {
    ev.preventDefault();
    var url = $(this).attr('href');
    var size = "width=800, height=600, scrollbars=yes";

    var popup = window.open(url, 'Import LinkedIn Profile', size);
    setTimeout(function(){ checkLoginStatus(popup, window); }, 500);
  });
  ///////////////////////////////////////////////////////////////
  // Portfolio
  //////////////////////////////////////////////////////////////
  $('a.portfolio-upload.action-tab').live('click', function(ev){
    ev.preventDefault();
    $('a#show-portfolio').click();
    $('a#add-info.portfolio-upload').click();
  });

  $('a.delete-portfolio-item').live('click', function(ev){
    ev.preventDefault();
    closeOther();
    var id = $(this).parent().find('input[name="field_id"]').val();
    currentForm.name = "portfolio";
    currentForm.section = $(this).parent().next('div#body-edit');
    deleteSection(currentForm.name, currentForm.section, id);
  });

  $('a.edit-portfolio').live('click', function(ev){
    ev.preventDefault();
    $(this).parent().hide();
    var id = $(this).parent().find('input[name="field_id"]').val();
    var parent = $(this).parent();
    var section = parent.next('div#body-edit');
    updateSection(section, 'portfolio', id);
  });

  $('a.portfolio-detail').live('click', function(ev){
    closeOther();
  });

  // Page Change
  $(window).bind('statechange',
    function()
    {
      submitForm('force');
      var name = History.getState().data.state;

      if(name == "portfolio")
        $('#sidebar .portfolio-upload').show();
      else
        $('#sidebar .portfolio-upload').hide();
    }
  );
})
