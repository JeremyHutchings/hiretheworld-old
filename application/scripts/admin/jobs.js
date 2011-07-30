$(function()
{
  $('.delete').click(function(ev)
  {
    if( !confirmDelete() )
      ev.preventDefault(); 
  })

  var submit = function() 
  {
    $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
    $("form#filter-form").ajaxSubmit(
    {
      success: function(data){
        $.modal.close();
        $('#jobs_list').html(data);
      }
    });
  };
  
  $(':checkbox').live('change',function(ev){
    
    var context = $(this).parents('div#filter_options');
    if ($(this).is('#all')) 
    {
      var name = $(this).attr('name').split('[');
      name = name[0];
      $(':checkbox',context).not(this).attr('checked',!$(this).attr('checked'));
      $(':checkbox',context).not('live').attr('checked',true);
      $(':checkbox',context).not('deleted').attr('checked',true);
      $(':checkbox[parent="'+name+'"]').attr('checked','checked').change();
    }
    else
    {
      if ( $(this).attr('name') != 'live' && $(this).attr('name') != 'deleted' )
      {
        $(':checkbox#all',context).attr('checked',false);
      }
		}
    if (typeof timeOut !== 'undefined') {
      clearTimeout(timeOut);
		}
    timeOut = setTimeout(submit, 600);
  });
  
  $('#update_date').live('click',function(ev){
    if (typeof timeOut !== 'undefined') {
      clearTimeout(timeOut);
		}
    timeOut = setTimeout(submit, 600);
  });
  
  $('input.dateISO').datepicker({dateFormat: 'yy-mm-dd'});
  // $('form#filter-form').validate();
});
