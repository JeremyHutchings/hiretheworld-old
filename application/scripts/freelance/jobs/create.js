$(function() {
  var skills = $('input[name="all_skills"]').val();
  skills = eval('(' + skills + ')');

  // TODO this is all outdated
  $('form#job').validate( {
    onkeyup: false,
    rules: {
      type: "required",
      duration: {
        required: function(element) {
          return $(element).closest('.dependency').find('input[type="radio"]').is(':checked');
        }
      },
      workload: {
        required: function(element) {
          return $(element).closest('.dependency').find('input[type="radio"]').is(':checked');
        },
        number: true
      },
      budget: {
        required: true,
        parseFloatMin: function(element) {
          if ( $('#job_type_dropdown option:selected').val() == 'h' ) { // if hourly job
            return 1; // minimum budget is 1 dollar
          } else { // if fixed job
            return 5; // minimum budget is 5 dollars
          }
        },
        parseFloatMax: 1000000
      },
      estimated_end_date: {
        required: function(element) {
          return $(element).closest('.dependency').find('input[type="radio"]').is(':checked');
        }
      }
    },
    submitHandler: function(form) {
      form.submit();
    }
  });

  // setting up the smart dropdowns and skills autocomplete
  $('select[name="category_id"]').change(function(ev) {
    var category_id = $(this).val();
    var sub_select  = $('select[name="subcategory_id"]');
    sub_select.html('<option>Select a category first!</option>');
    if (category_id) {
      var url = $('#base_url').val()+'freelance/jobs/subCategories/'+category_id+'/';
      $.getJSON(url,function(data) {
        sub_select.html('');
        for(var i=0; i< data.length; i++) {
          var selected = '';
          var selected_subcategory_id = $('input[name="selected_subcategory_id"]').val();
          if(data[i].id == selected_subcategory_id)
            selected = 'selected="selected"';
          var option = $('<option value="'+data[i].id+'" '+selected+'>'+data[i].name+'</option>');
          sub_select.append(option);
        }
      });

      $('input[name="skills"]').unautocomplete();
      url = $('#base_url').val()+'freelance/jobs/categorySkills/'+category_id+'/';
      $.getJSON(url,function(data) {
          $('input[name="skills"]').autocomplete(data, {
            multiple:true,
            minChars: 0,
            matchContains:true,
            selectFirst: false,
            multipleSeparator: ', ',
            formatItem: function(row) {
              return row.name;
            },
            formatResult: function(row) {
              return row.name;
            }
          });
      });
    } else {
      $('input[name="skills"]').autocomplete(skills, {
        multiple:true,
        minChars: 0,
        matchContains:true,
        selectFirst: false,
        multipleSeparator: ', ',
        formatItem: function(row) {
          return row.name;
        },
        formatResult: function(row) {
          return row.name;
        }
      });
    }
  });

  // hiding advanced options and making it toggle on click
  $('#advanced_options_toggle').click(function(ev) {
    ev.preventDefault();
    $('#advanced_options').toggle();
    $('#advanced_options').parent().next('hr').toggle();
    // TODO add triangle, animate
  });

  // set the publish_date when the submit button is clicked
  $('a.btn-submit').click(function(ev) {
    ev.preventDefault();
    var now = new Date();
    var year = now.getFullYear();
    var month = now.getMonth() + 1;
    if( month < 10 )
      month ='0'+month;
    var day = now.getDate();
    if( day < 10 )
      day ='0'+day;
    var hour = now.getHours();
    if(hour < 10 )
      hour ='0'+hour;
    var minute = now.getMinutes();
    if( minute < 10 )
      minute ='0'+minute;
    var second = now.getSeconds();
    if( second < 10 )
      second ='0'+second;
    var full_date = year+'-'+month+'-'+day+' '+hour+':'+minute+':'+second;
    $('input[name="publish_date"]').val(full_date);
    $('input[name="draft"]').val('0');
    $('form#job').submit();
  });

  // attach datepicker
  $('input.dateISO#estimated_start_date').datepicker({dateFormat: 'yy-mm-dd', minDate: new Date()});
  // attach start date box to radio button, attach start date validator
  $('input.dateISO#estimated_start_date').click(function() {
    $('#choose').click();
  });
  $('input.dateISO#estimated_start_date').change(function(ev) {
    var now = new Date(), v = $(this).val().split('-');
    var d = new Date(v[0], v[1]-1, v[2]);
    now.setFullYear(now.getFullYear(),now.getMonth(),now.getDate()-1,0,0,0);
    if (now>d) {
      alert('The job dates must not be before today');
      $(this).val('');
    }
    $('#choose').click();
  });

  // event for deleting attached file
  $('a#delete-file').click(function(ev) {
    $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
    var container_div = $(this).closest('div#file-container');
    ev.preventDefault();
    $.get($(this).attr('href'),function(data) {
      if( data == true ) {
        container_div.remove();
        $.modal.close();
      }
    })
  });

  // selecting options under job types clicks on appropriate job type radio
  $('div#job_types').find('input.price, select').click(function() {
    $(this).parents('li.job_type').children('input[type="radio"]').click();
  });

  // checking search engine box autoselects public radio button
  $('#no_search').click(function(ev) {
    if( $(this).is(':checked') ) {
      $('#public').click();
    }
  });

  // selecting private unchecks search engine box
  $('#private').click(function(ev) {
    $('#no_search').removeAttr('checked');
  });

  // setting up the page by clicking on "checked" radioboxes and initiating a dummy category dropdown change
  $('select[name="category_id"]').change();
  $('input[type="radio"]:checked').click();

  $('input.required').each(function() {
    $(this).prev('label').append('<span style="color: red;"> *</span>');
    // TODO fix this to be a css rule later, once the style is finalised by michelle/dunc
  });

  // Show tooltip for input fields that need it
  $('.help').each(function(){
    $(this).qtip({
      content: $(this).next('.help-content').html(),
      show: 'focus',
      hide: 'blur',
      position: {
        my: 'left center',
        at: 'right center'
      },
      style: {
        classes: 'ui-tooltip-dark ui-tooltip-tipsy' 
      }
    });
  });

  // Don't allow clicking on tabs in the future
  $('li.future, li.future a').click(function(ev) {
    ev.preventDefault();
  });

  $('#job-desc a.confirm').click(function(ev) {
    ev.preventDefault();
    var url = $('#step2').attr('href');
    window.location.href = url;
  });

});
