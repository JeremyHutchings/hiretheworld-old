$(function()
{
  var skills = $('input[name="all_skills"]').val();
  skills = eval('(' + skills + ')');
  $('form#job').validate(
  {
    onkeyup: false,
    rules:
    {
      type: "required",
      duration:
      {
        required: function(element)
        {
          return $(element).closest('.dependancy').find('input[type="radio"]').is(':checked');
        }
      },
      workload:
      {
        required: function(element)
        {
          return $(element).closest('.dependancy').find('input[type="radio"]').is(':checked');
        },
        number: true
      },
      budget:
      {
        /* commenting out until other job types are implemented
        required: function(element)
        {
          return $(element).closest('.dependancy').find('input[type="radio"]').is(':checked');
        },
        number: function(element)
        {
          return $(element).closest('.dependancy').find('input[type="radio"]').is(':checked');
        }
        */
        required: true,
        parseFloatMin: function(element)
        {
          if ( $('#job_type_dropdown option:selected').val() == 'h' ) // if hourly job
          {
            return 1; // minimum budget is 1 dollar
          }
          else if ( $('#job_type_dropdown option:selected').val() == 'f' ) // if fixed job
          {
            return 5; // minimum budget is 5 dollars
          }
        },
        parseFloatMax: 1000000
      },
      estimated_end_date:
      {
        required: function(element)
        {
          return $(element).closest('.dependancy').find('input[type="radio"]').is(':checked');
        }
      }
    },
    submitHandler: function(form)
    {
      form.submit();
    }
  });
  $('select[name="category_id"]').change(function(ev)
  {
    var category_id = $(this).val();
    var sub_select = $('select[name="subcategory_id"]');
    sub_select.html('');
    if (category_id){
      var url = $('#base_url').val()+'freelance/jobs/subCategories/'+category_id+'/';
      $.getJSON(url,function(data)
      {
        for(var i=0; i< data.length; i++)
        {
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
      $.getJSON(url,function(data)
      { 
          $('input[name="skills"]').autocomplete(data,
          {
            multiple:true,
            minChars: 0,
            matchContains:true,
            selectFirst: false,
            multipleSeparator: ', ',
            formatItem: function(row)
            {
              return row.name;
            },
            formatResult: function(row)
            {
              return row.name;
            }
          });
      });
    }
    else
    {
      $('input[name="skills"]').autocomplete(skills,
      {
        multiple:true,
        minChars: 0,
        matchContains:true,
        selectFirst: false,
        multipleSeparator: ', ',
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
  });
  $('input[type="radio"]').click(function(ev)
  {
    $('div.hidden').hide();
    $(this).nextAll('div.hidden').show();
  });
  $('a.btn-submit').click(function(ev)
  {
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
  $('a.btn-save').click(function(ev)
  {
    ev.preventDefault();
    $('input[name="publish_date"]').val('(null)');
    $('input[name="draft"]').val('1');
    $('form#job').validate().cancelSubmit = true;
    if ($('input[name="budget"]').val() == "")
      $('input[name="budget"]').val("0");

    if( $.trim( $('input[name="title"]').val() ) == '' )
    {
      alert('Please enter a title for your job posting first');
      $('input[name="title"]').focus().focus();
    }
    else
    {
      $('form#job').submit();
    }
  });
  
  $('input.dateISO.estimated_start_date').datepicker({dateFormat: 'yy-mm-dd', minDate: new Date()});
  $.ajax({
    url: $('#base_url').val()+'users/getDate',
    context: document.body,
    dataType: 'json',
    success: function(data){
     $('input.dateISO.estimated_end_date').datepicker('option', 'minDate', new Date(data.date));
    }
  });
  
  $('input.dateISO.estimated_end_date').datepicker({dateFormat: 'yy-mm-dd', minDate: new Date($('input.dateISO.estimated_start_date').val()) });
  
  $('input.dateISO.estimated_start_date').change(function(ev){
    var now = new Date(), v = $(this).val().split('-');
    var d = new Date(v[0], v[1]-1, v[2]);
    now.setFullYear(now.getFullYear(),now.getMonth(),now.getDate()-1,0,0,0);
    if (now>d) {
      alert('The job dates must not be before today');
      $(this).val('');
    }
    $('input.dateISO.estimated_end_date').datepicker('option', 'minDate', new Date($('input.dateISO.estimated_start_date').val()));
  });
  $('input.dateISO.estimated_end_date').change(function(ev){
    var now = new Date(), v = $(this).val().split('-');
    var d = new Date(v[0], v[1]-1, v[2]);
    now.setFullYear(now.getFullYear(),now.getMonth(),now.getDate()-1,0,0,0);
    
    var start_date = $('input.dateISO.estimated_start_date').val().split('-');
    var end_date = $(this).val().split('-');
    
    if (now>d) {
      alert('The job dates must not be before today');
      $(this).val('');
    }
    else if (start_date>end_date) {
      alert('The end date must not be before the start date');
      $(this).val( $('input.dateISO.estimated_start_date').val() );
    }
  });

  $('select[name="category_id"]').change();
  $('input[type="radio"]:checked').click();

  $('a#delete-file').click(function(ev)
  {
    $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
    var container_div = $(this).closest('div#file-container');
    ev.preventDefault();
    $.get($(this).attr('href'),function(data)
    {
      if( data == true )
      {
        container_div.remove();
        $.modal.close();
      }
    })
  });
  
  var switch_job_type = function(validate) // the function used to determine whether to show the hourly or fixed budget forms
  {
    if ( $('#job_type_dropdown option:selected').val() == 'h' )
    {
      $('.hourly_form').removeClass('hidden');
      $('.fixed_form').addClass('hidden');
      $('#budget_label').html('Estimated Rate:');
    }
    else if ( $('#job_type_dropdown option:selected').val() == 'f' )
    {
      $('.hourly_form').addClass('hidden');
      $('.fixed_form').removeClass('hidden');
      $('#budget_label').html('Estimated Budget:');
    }
    if (validate !== false) // when true, will validate the budget input. should only be set to false on page load
    {
      $('form#job').validate().element('#budget_input');
    }
  };

  $('select[name="heard-about-us"]').change( function(ev){
    if ( $('option:last',this).val() == $(this).val() ){
     $('div.heard-about-us').after('<input type="text" name="heard-elsewhere" id="other-input" class="span-5 last">'); 
    } else {
      $('#other-input').remove();
    }
  });

  switch_job_type(false); // this is used to show the correct form when editing an existing job
  $('#job_type_dropdown').change(switch_job_type); // this is used when changing the dropdown for payment type
  
  $('input.help').tooltip({position:"center right", offset: [0,10]});
  $('textarea.help').tooltip({position:"center right", offset: [0,10]});
});
