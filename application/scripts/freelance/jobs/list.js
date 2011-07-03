$(function(){
  $('a.confirm-delete').click(function(ev){
    if( !confirm('Are you sure you want to delete this job posting?') )
      ev.preventDefault();  
  });
});
