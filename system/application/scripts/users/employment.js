$(function()
{
  var refresh_on_submit = false;
  $('form#employment-form').validate(
  {
    rules:
    {
      end_month: 
      {
        required: function(element)
        {
          return $(element).parent().prevAll('.dependancy').find('input[name="present"]:checked').length == 0;
        }
      },
      end_year:
      {
        required: function(element)
        {
          return $(element).parent().prevAll('.dependancy').find('input[name="present"]:checked').length == 0;
        }
      }
    },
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
              $('div#employment-box').dialog('option','close',function()
              {
                location.reload();
              });
              $(form).clearForm();
              $('#dialog-message').text('Saved');
              $('#dialog-message').dialog('open');
            }
          }
        });
      }
    }
  });
  $('div#employment-box').dialog(
  {
    autoOpen: true,
    height: 550,
    width:780,
    modal: true,
    draggable: true,
    hide: 'slide',
    title: 'Edit your Employment History',
    buttons:
    {
      
      'Save & Close': function()
      {
        refresh_on_submit = true;
        $('form#employment-form').submit();
      },
      'Save & Add more': function()
      {
        $('form#employment-form').append('<input type="hidden" name="ajax" value="1" />');
        $('form#employment-form').submit(); 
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
});
