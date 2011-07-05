$(function(){
  var ct;
  var counter = function(){
    ct = 2-$("input:checked").length;
    $("#counter").html("You have "+ct+" categories remaining to select");
  }
  $(':checkbox').live('click',function(ev){
    if (ct==0&&$(this).is(":checked")) return false;
    else counter();
    return true;
  });

  $('#edit-categories,#add-category-in-profile-completeness').click(function(ev){
    ev.preventDefault();
    hideAllEdits();
    $("#categoriesEdit").load($('#base_url').val()+'users/editCategories', function(){
      $('html, body').animate({scrollTop: $("#categoriesView").offset().top}, 500);
      counter();
      $("#categoriesEdit").show();
      $("#categoriesView").hide();
      $("a.btn-cancel-categories").click(function(ev){
        ev.preventDefault();
        $("#categoriesEdit").html('').hide();
        $("#categoriesView").show();
      });
      $('a.btn-submit-categories').click(function(ev){
        ev.preventDefault();
        $('form#job-categories-form').submit();
      });
    });
  });
  $('#add-skill,#add-skill-in-profile-completeness').click(function(ev){
    ev.preventDefault();
    hideAllEdits();
    $("#skillsAdd").load($('#base_url').val()+'users/edit_skills', function(){
      $("#skillsAdd").show();
      $("#skillsEditView").hide();
      $("#skillsEditHeader").show();
      $("#skillsSubheader").hide();
      addAutocomplete();
      $('html, body').animate({scrollTop: $("#skillsView").offset().top}, 500);
      $("#cancel-skills").click(function(ev){
        ev.preventDefault();
        $("#skillsAdd").html('').hide();
        $("#skillsEditHeader").hide();
        $("#skillsSubheader").show();
        $("#skillsEditView").show();
      });
      $('a.btn-submit-skills').click(function(ev){
        ev.preventDefault();
        $('form#skills-form').submit();
      });
    });
  });
  $('#add-employment,#add-employment-in-profile-completeness').click(function(ev){
    ev.preventDefault();
    hideAllEdits();
    $("#employmentAdd").load($('#base_url').val()+'users/edit_employment', function(){
      $("#employmentAdd").show();
      $("#employmentEditView").hide();
      $("#employmentEditHeader").show();
      onEdit.employment();
      $('html, body').animate({scrollTop: $("#employmentView").offset().top}, 500);
      $("#cancel-employment, .cancel-employment").click(function(ev){
        ev.preventDefault();
        $("#employmentAdd").html('').hide();
        $("#employmentEditHeader").hide();
        $("#employmentEditView").show();
      });
      
      $('a.btn-submit-employment').click(function(ev){
        ev.preventDefault();

        var formObj = $('form#employment-form');        
        if (formObj.valid())
        {
          // validateDate does a form submit inside an ajax success handler
          validateDate(formObj);
        }
      });
    });
  });
  $('#add-education,#add-education-in-profile-completeness').click(function(ev){
    ev.preventDefault();
    hideAllEdits();
    $("#educationAdd").load($('#base_url').val()+'users/edit_education', function(){
      $("#educationAdd").show();
      $("#educationEditView").hide();
      $("#educationEditHeader").show();
      onEdit.education();
      $('html, body').animate({scrollTop: $("#educationView").offset().top}, 500);
      $("#cancel-education, .cancel-education").click(function(ev){
        ev.preventDefault();
        $("#educationAdd").html('').hide();
        $("#educationEditHeader").hide();
        $("#educationEditView").show();
      });
      $('a.btn-submit-education').click(function(ev){
        ev.preventDefault();

        var formObj = $('form#education-form');        
        if (formObj.valid())
        {
          // validateDate does a form submit inside an ajax success handler
          validateDate(formObj);
        }
      });
    });
  });
  var validateDate = function(formObj) {
    var start_date = $('input[name="start_date"]').val();
    var end_date = $('input[name="end_date"]').val();
    
    $.ajax({
      url: $('#base_url').val()+'users/getDate',
      context: document.body,
      dataType: 'json',
      success: function(data){
        var submit = true;
        var curr_date = data.date;
        
        if ( start_date.length < 1)
        {
          formObj.children('div.date-error-message').text('Sorry, the start date cannot be empty.');
          submit = false;
        }
        else if (curr_date < start_date)
        {
          formObj.children('div.date-error-message').text('Sorry, the start date cannot be set past the current date.');
          submit = false;
        }
        else if ( (end_date != '(NULL)') )
        { // if there is an end_date, it must be smaller than curr_date, and bigger than start_date
          if ( (curr_date < end_date) )
          {
            formObj.children('div.date-error-message').text('Sorry, the end date cannot be set past the current date.');
            submit = false;
          }
          else if ( (end_date < start_date) )
          {
            formObj.children('div.date-error-message').text('Sorry, the start date cannot be set past the end date.');
            submit = false;
          }
        }
        
        if (submit)
        {
          formObj.submit();
        }
        
      }
    });
  };
  var addAutocomplete = function(){
    var skills = $('input[name="all_skills"]').val();
    skills = eval('(' + skills + ')');
    $('input[name="skill"]').autocomplete(skills,
    {
      multiple:false,
      matchContains:true,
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
  var onEditHandler = function(){
      if( $('input[name="present"]').is(':checked') )
        $('select[name="end_month"],select[name="end_year"]').parent().hide();
    
      $('input[name="present"]').click(function(ev)
      {
        $('select[name="end_month"],select[name="end_year"]').parent().toggle();
        if( $(this).is(':checked') )
          $('input[name="end_date"]').val('(NULL)');
      });
      $('select[name="start_month"],select[name="start_year"],select[name="end_month"],select[name="end_year"]').change(function(ev)
      {
        var start_date = $('select[name="start_year"]').val()+'-'+$('select[name="start_month"]').val()+'-01';
        if( $('input[name="present"]').is(':checked') )
          var end_date = '(NULL)';
        else
          var end_date = $('select[name="end_year"]').val()+'-'+$('select[name="end_month"]').val()+'-01';
        $('input[name="start_date"]').val(start_date);
        $('input[name="end_date"]').val(end_date);
      });
  };
  var onEdit = {
    employment: onEditHandler,
    education: onEditHandler
  };
  var showEdit = function (section, key){
    return function(ev){
      $(HTW[section][key].editButton).parent().show().parent().addClass('rowHighlite');
    }
  }
  var hideEdit = function (section, key){
    return function(ev){
      $(HTW[section][key].editButton).parent().hide().parent().removeClass('rowHighlite');
    }
  }
  var openEdit = function (section, key){
    return function(ev){
      ev.preventDefault();
      hideAllEdits();
      var s = HTW[section][key];
      $(s.editDiv).load($('#base_url').val()+'users/edit_'+section+'/'+s.id, function(){
        addAutocomplete();
        $(s.editDiv).show();
        $(s.viewDiv).hide();
        $(".cancel-"+section).click(function(evv){
          evv.preventDefault();
          $(s.editDiv).html('').hide();
          $(s.viewDiv).show();
        });
        $("a.btn-submit-"+section).click(function(ev){
          ev.preventDefault();
          
          var formObj = $("form#"+section+"-form");
          if (formObj.valid())
          {
            // validateDate does a form submit inside an ajax success handler
            validateDate(formObj);
          }
        });
        if (section in onEdit) onEdit[section]();
        $('html, body').animate({scrollTop: $(s.editDiv).offset().top}, 500);
      });
    }
  }
  var hideAllEdits = function(){
    var sections = ['skills','employment','education'];
    var top_sections = ['primary_role', 'availability', 'hourly_rate', 'english_proficiency', 'location'];

    // Hiding categories and the top row of editables
    for (var i in top_sections){
      toggleClose(top_sections[i]);
      $('#edit-'+top_sections[i]).css('display','none');
    }
    $("#categoriesEdit").html('').hide();
    $("#categoriesView").show();

    for (var s in sections){ // Hiding the adds
        $("#"+sections[s]+"Add").html('').hide();
        $("#"+sections[s]+"EditHeader").hide();
        $("#"+sections[s]+"EditView").show();
      for (var key in HTW[sections[s]]){ // Hiding all the edits
        $(HTW[sections[s]][key].editDiv).html('').hide();
        $(HTW[sections[s]][key].viewDiv).show();
      }
    }
  }
  var deleteRow = function (section, key){
    return function(ev){
      ev.preventDefault();
      var a=confirm("Are you sure you want to delete this record?");
      if (a) { 
        var s = HTW[section][key];
        document.location.href = $('#base_url').val()+'users/delete_'+section+'/'+s.id;
      }
    }
  }
  
  $('.profile-provider-editable').hover(
    function(){
      $(this).children('.profile-provider-editable-button').css('display','inline-block');
    },
    function(){
      $(this).children('.profile-provider-editable-button').css('display','none');
    }
  );
  
  function edit_profile_button(ev){
      ev.preventDefault();
      toggleOpen($(this).attr('id').substring(5));
    }
  
  $('#edit-title').click(edit_profile_button);
  $('#edit-primary_role').click(edit_profile_button);
  $('#edit-availability').click(edit_profile_button);
  $('#edit-hourly_rate').click(edit_profile_button);
  $('#edit-english_proficiency').click(edit_profile_button);
  $('#edit-location').click(edit_profile_button);
  $('#edit-objective').click(edit_profile_button);

  $('#add-title-in-profile-completeness').click(function(ev) {
    ev.preventDefault();
    toggleOpen($('#edit-title').attr('id').substring(5));
  });
  $('#add-role-in-profile-completeness').click(function(ev) {
    ev.preventDefault();
    toggleOpen($('#edit-primary_role').attr('id').substring(5));
  });
  $('#add-availability-in-profile-completeness').click(function(ev) {
    ev.preventDefault();
    toggleOpen($('#edit-availability').attr('id').substring(5));
  });
  $('#add-hourlyRate-in-profile-completeness').click(function(ev) {
    ev.preventDefault();
    toggleOpen($('#edit-hourly_rate').attr('id').substring(5));
  });
  $('#add-about-in-profile-completeness').click(function(ev) {
    ev.preventDefault();
    toggleOpen($('#edit-objective').attr('id').substring(5));
  });
  $('#add-english-in-profile-completeness').click(function(ev) {
    ev.preventDefault();
    toggleOpen($('#edit-english_proficiency').attr('id').substring(5));
  });
  
  function cancel_profile_button(ev){
    ev.preventDefault();
    toggleClose($(this).attr('id').substring(7));
    }
  
  $('#cancel-title').click(cancel_profile_button);
  $('#cancel-primary_role').click(cancel_profile_button);
  $('#cancel-availability').click(cancel_profile_button);
  $('#cancel-hourly_rate').click(cancel_profile_button);
  $('#cancel-english_proficiency').click(cancel_profile_button);
  $('#cancel-location').click(cancel_profile_button);
  $('#cancel-objective').click(cancel_profile_button);
  
  $('#save-primary_role').click(
    function(ev){
      ev.preventDefault();
      var data = $("#primary_role_edit_box option:selected").val();
      $.ajax({
        url: $('#base_url').val()+'users/setFreelancerProfile/primary_role/'+data,
        context: document.body,
        success: function(){
          $('#primary_role_text').text($("#primary_role_edit_box option:selected").text());
        }
      });
      toggleClose('primary_role');
    }
  )
  
  $('#save-availability').click(
    function(ev){
      ev.preventDefault();
      var data = $('#availability_edit_box').val();
      $.ajax({
        url: $('#base_url').val()+'users/setFreelancerProfile/availability/'+data,
        context: document.body,
        success: function(){
          if ( (data - 0) == data && data.length > 0 ) // Checks if it's a number
          {
            $('#availability_text').text(''+data+' hrs / week');
          }
        }
      });
      toggleClose('availability');
    }
  )
  
  $('#title_edit_box').click(
    function(ev){
      if ( $('#title_edit_box').val() == "Enter your new position title here..." )
      {
        $('#title_edit_box').text('');
      }
    }
  )
  
  $('#save-title').click(
    function(ev){
      ev.preventDefault();
      var data = $("#title_edit_box").val();
      $.ajax({
        url: $('#base_url').val()+'users/setFreelancerProfile/title/',
        context: document.body,
        type: "POST",
        data: { "data" : data},
        success: function(){
          if ( data.length > 0 ) // Checks that it's set
          {
            $('#title_text').text(data);
          }
        }
      });
      toggleClose('title');    
    }
  )
  
  $('#objective_edit_box').click(
    function(ev){
      if ( $('#objective_edit_box').val() == "Enter your new objective here..." )
      {
        $('#objective_edit_box').text('');
      }
    }
  )
  
  $('#save-objective').click(
    function(ev){
      ev.preventDefault();
      var data = $("#objective_edit_box").val();
      $.ajax({
        url: $('#base_url').val()+'users/setFreelancerProfile/objective/',
        context: document.body,
        type: "POST",
        data: { "data" : data},
        success: function(){
          if ( data.length > 0 ) // Checks that it's set
          {
            $('#objective_text').text(data);
          }
        }
      });
      toggleClose('objective');    
    }
  )
  
  $('#objective_edit_box').keyup(function(ev)
  {
    var current_length = $('#objective_edit_box').val().length;
    var max_length = $('#objective_edit_box').attr('maxlength');
    var length_remaining = max_length - current_length;
    $('#objective_caption').text("You have "+(max_length - current_length)+" characters remaining.");
    if( length_remaining < 10 && !$('#objective_caption').hasClass('') )
      $('#objective_caption').addClass('char-count-error');
    else if( length_remaining > 10 )
      $('#objective_caption').removeClass('char-count-error');
  });
  
  $('#save-hourly_rate').click(
    function(ev){
      ev.preventDefault();
      var data = $("#hourly_rate_edit_box").val();
      $.ajax({
        url: $('#base_url').val()+'users/setFreelancerProfile/hourly_rate/'+data,
        context: document.body,
        success: function(){
          if ( (data - 0) == data && data.length > 0 ) // Checks if it's a number
          {
            $('#hourly_rate_text').text('$'+data+' USD');
          }
        }
      });
      toggleClose('hourly_rate');    
    }
  )
  
  $('#save-english_proficiency').click(
    function(ev){
      ev.preventDefault();
      var data = $("#english_proficiency_edit_box option:selected").val();
      $.ajax({
        url: $('#base_url').val()+'users/setFreelancerProfile/english_proficiency/'+data,
        context: document.body,
        success: function(){
          $('#english_proficiency_text').text($("#english_proficiency_edit_box option:selected").text());
        }
      });
      toggleClose('english_proficiency');
    }
  )
  
  $('#save-location').click(
    function(ev){
      ev.preventDefault();
      var data = $("#location_edit_box option:selected").val();
      $.ajax({
        url: $('#base_url').val()+'users/setFreelancerProfile/location/'+data,
        context: document.body,
        dataType: 'json',
        success: function(data){
          $('#location_country_name').text($("#location_edit_box option:selected").text());
          $('#flag').attr('src', $('#base_url').val()+'application/images/flags/'+data.flag);
          $('#flag').css('display','inline-block');
        }
      });
      toggleClose('location');
    }
  )
  
  var toggleOpen = function(name){
    hideAllEdits();
    $('#'+name+'_text').css('display','none');
    $('#'+name+'_edit_box').css('display','inline-block');
    $('#view_'+name).addClass('profile-provider-editable-highlighted-box');
    $('#view_'+name).removeClass('profile-provider-editable');
    $('#edit-'+name).css('display','none');
    $('#edit-'+name).removeClass('profile-provider-editable-button');
    $('#cancel-'+name).css('display','inline-block');
    $('#save-'+name).css('display','inline-block');
    if (name == 'title' || name == 'availability' || name == 'hourly_rate' || name == 'objective')
    {
      $('#'+name+'_caption').css('display','inline-block');
    }
  }
  
  var toggleClose = function(name){
    $('#'+name+'_text').css('display','inline-block');
    $('#'+name+'_edit_box').css('display','none');
    $('#view_'+name).removeClass('profile-provider-editable-highlighted-box');
    $('#view_'+name).addClass('profile-provider-editable');
    $('#edit-'+name).addClass('profile-provider-editable-button');
    $('#edit-'+name).css('display','inline-block');
    $('#cancel-'+name).css('display','none');
    $('#save-'+name).css('display','none');
    if (name == 'title' || name == 'availability' || name == 'hourly_rate' || name == 'objective')
    {
      $('#'+name+'_caption').css('display','none');
    }
  }
  
  var bindEvents = function(s){
    if (s in HTW)
    for (var i in HTW[s]){
      $(HTW[s][i].editButton).click(openEdit(s,i));
      $(HTW[s][i].deleteButton).click(deleteRow(s,i));
      $(HTW[s][i].viewDiv).hover(showEdit(s,i),hideEdit(s,i));
    };
  }
  bindEvents('skills');
  bindEvents('employment');
  bindEvents('education');
  $(".help").tooltip({position:"center right", offset: [0,10]});
  var w = $(".progressFill").parent().width()*$("#completeness").val();
  $(".progressFill").width(w).show();
  
  // display the 3 most important items at a time for the freelancer to do for profile completeness
  $('li.add-portfolio-item').slice(3).hide();
});
