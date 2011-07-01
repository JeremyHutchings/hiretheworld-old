$(function()
{
  var members = $('input[name="member_names"]').val();
  members = eval('(' + members + ')');
  $('textarea[name="to"]').autocomplete(members,
  {
    multiple:true,
    matchContains:true,
    mustMatch:true,
    multipleSeparator: '; ',
    formatItem: function(row) 
    {
			return row.user_name;
		},
    formatResult: function(row)
    {
			return row.user_name;
    }
  });
  $('textarea[name="to"]').result(function(ev,data)
  {
    if( data )
      $('form#message-form').append('<input name="receiver_ids[]" type="hidden" value="'+data.id+'" />'); 
  });
  $('form#message-form').validate(
  {
    submitHandler: function(form)
    {
      $(':input[name="receiver_id"],:input[name="receiver_ids[]"]').remove();
      $('textarea[name="to"]').search();
      $('#message-box').dialog('close');
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      $(form).ajaxSubmit(
      {
        success: function(data)
        {
          if( data == true )
          {
            $.modal.close();
            $('#dialog-message').text('Your message was sent. It is stored in your inbox');
            $('#dialog-message').dialog('open');
            $('form#message-form').clearForm(); 
          }
          else
            alert(data);
        }
      });
    }
  });
  $('#message-box').dialog(
  {
    autoOpen: false,
    height: 500,
    width:420,
    modal: true,
    draggable: true,
    hide: 'slide',
    buttons: 
    {
      'Send': function()
      {
        $('form#message-form').submit();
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
  $('a.message').click(function(ev)
  {
    $(':input[name="receiver_id"],:input[name="receiver_ids[]"]').remove();
    $('form#message-form').clearForm();
    ev.preventDefault();
    if( $(this).hasClass('bulk') )
    {
      var title = 'Send a bulk message'; 
      $('label[for="to"]').show();
      $('textarea[name="to"]').show();
      $('textarea[name="to"]').removeAttr('disabled');
    }
    else
    {
      var receiver_name = $(this).nextAll('input[name="member_name"]').val(); 
      var title = 'Send a message to ' + receiver_name;
      $('label[for="to"]').hide();
      $('textarea[name="to"]').hide();
      $('input[name="receiver_name"],textarea[name="to"]').val(receiver_name);
      $('textarea[name="to"]').attr('disabled','disabled');
    }
    $('#message-box').dialog('option','title',title);
    $('#message-box').dialog('open');
  });
});
