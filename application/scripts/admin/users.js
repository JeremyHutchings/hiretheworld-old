$(function()
{
  $('input.date').datepicker({dateFormat: 'yy-mm-dd'});
  $('tr.clickable').click(function(ev)
  {
    $(this).next('tr').toggle(); 
  });
  
  $('a#filter-link').click(function(ev)
  {
    $('div#filter-content').toggle(); 
  })

  $('a#submit-date').click(function(ev)
  {
    ev.preventDefault();
    var start_date = $('input[name="start_date"]').val();
    var end_date = $('input[name="end_date"]').val();
    
    location.href = $('#base_url').val()+'admin/users/'+start_date+'/'+end_date+'/'; 
  })
  
  $('a.expand').live('click', function(ev){
		ev.preventDefault();
		$('.users-subcategories').removeClass('hidden');
		$(this).addClass('hidden');
		$('a.collapse').removeClass('hidden');
	});
	
	$('a.collapse').live('click', function(ev){
		ev.preventDefault();
		$('.users-subcategories').addClass('hidden');
		$(this).addClass('hidden');
		$('a.expand').removeClass('hidden');
	});
	
	$('a.collapse-list').live('click', function(ev){
		ev.preventDefault();
		$('.user-list').addClass('hidden');
		$(this).addClass('hidden');
		$('a.expand-list').removeClass('hidden');
	});
	
	$('a.expand-list').live('click', function(ev){
		ev.preventDefault();
		$('.user-list').removeClass('hidden');
		$(this).addClass('hidden');
		$('a.collapse-list').removeClass('hidden');
	});
	
	
});