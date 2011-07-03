$(function()
{
  $('input.rating').rating({required:true});
  $('a.upload-file').click(function(ev)
  {
    ev.preventDefault();
    var this_form = $(this).closest('form.upload-form');
    this_form.validate(
    {
      rules:
      {
        file: 
        {
          remote: $('#base_url').val()+'designtourney/validate/zipFile/' 
        } 
      },
      messages:
      {
        file:
        {
          remote: 'Please upload a zip file' 
        }
      } 
    })
    this_form.submit();
  })	

  $('a.submit-comment').click(function(ev)
  {
    ev.preventDefault();
    var this_form = $(this).closest('form.comment-form');
    this_form.validate();
    this_form.submit();
  })

  $('a.confirm-files').click(function(ev)
  {
    ev.preventDefault();
    var this_form = $(this).closest('form.confirm-form');
    this_form.validate();
    this_form.submit();
  })
  
  $('a.submit-rating').click(function(ev)
  {
    ev.preventDefault();
    var this_form = $(this).closest('form.rating-form');
    this_form.validate();
    this_form.submit();
  })

  $('a.delete').click(function(ev)
  {
    ev.preventDefault();
    if( confirmDelete() )
    {
      var url = $(this).attr('href');
      var parent_div = $(this).parent();
      $.getJSON(url,function(data)
      {
        if( data == true )
          parent_div.remove();  
        else
          alert('Unable to remove file. You may try again');
      });
    }
  });
});
