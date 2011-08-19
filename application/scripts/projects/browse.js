$(function(){
  $('.save').click(function(ev){
    ev.preventDefault();
    $('#filter').ajaxSubmit({
      success: function(data){
        console.log(data);
      }
    });
  });
  $('h1', '.portalContent').click(function(ev){
    $('label', $(this).closest('.options')).slideToggle();
  });
});