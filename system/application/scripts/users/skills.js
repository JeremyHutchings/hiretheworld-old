$(function()
{
  var refresh_on_submit = false;
  $('div#skill-box').dialog({
    autoOpen: true,
    height: 300,
    width:370,
    modal: true,
    draggable: true,
    hide: 'slide',
    title: 'Edit your skills',
    buttons:
    {
      'Save & Close': function()
      {
        refresh_on_submit = true;
        $('form#skills-form').append('<input type="hidden" name="redirect" value="'+$(location).attr('href')+'" />');
        $('form#skills-form').submit(); 
      },
      'Save & Add more': function()
      {
        $('form#skills-form').append('<input type="hidden" name="ajax" value="1" />');
        $('form#skills-form').submit(); 
      }
    }
  });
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
  $('input.rating').rating({required:true});
  $('form#skills-form').validate(
  {
    submitHandler: function(form)
    {
      if( refresh_on_submit )
      {
        $('input[name="ajax"]',form).remove();
        form.submit();
      }
      else
      {
        $(form).ajaxSubmit(
        {
          success: function(data)
          {
            if( data == true )
            {
              $('div#skill-box').dialog('option','close',function()
              {
                location.reload();
              });
              $(form).clearForm();
              $('div.rating-cancel a',form).click();
              $('#dialog-message').text('Saved');
              $('#dialog-message').dialog('open');
            }
          }
        }); 
      }
    }
  });
  $('#dialog-message').dialog(
  {
    title: 'Success',
    autoOpen: false,
    height: 50,
    width: 400,
    modal: true,
    draggable: true,
    buttons:
    {
      'Ok': function()
      {
        $('#dialog-message').dialog('close');
      }
    }
  });
});
