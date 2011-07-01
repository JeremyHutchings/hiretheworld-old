$(document).ready(function(){
  var project_id = $('input[name="project_id"]').val();
  var page = parseInt($('#page_number').val());
  var filter = $('#show').val();
  var designer_id = $('input[name="designer_id"]');
  var token = String((new Date()).getTime()).replace(/\D/gi,'');
  var rating = $('input[name="rating"]').val();
	url = $('#base_url').val()+'/system/application/scripts/jquery/validate.js';
	$.getScript(url+='?'+token);
  if( rating )
	{
    var url = $('#base_url').val()+'designtourney/projects/entries_ajax/'+project_id+'/'+filter+'/NULL/';
		var is_rating = 'yes';
	}
  else
	{
    var url = $('#base_url').val()+'designtourney/projects/entries_ajax/'+project_id+'/'+filter+'/'+page+'/';
		var is_rating = 'no';
	}

  if( designer_id.length > 0)
    url +=designer_id.val()+'/';
  url += '?'+token;

  $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
  $.get(url+'&rating='+is_rating,function(data)
  {
    $.modal.close();
    $('div#entries').append(data);
    $('input.star').rating(
    {
      required:true,
      callback: function()
      {
				var rating = $(this).val();
				if(rating)
				{
					var url = base_url+'designtourney/entries/processMove/';
					var id = $(this).attr('name').split('_')[1];
					var rating = $(this).val();
					$('#li-'+id).find('.list-items').hide();
					$('#list'+rating).prepend($('#li-'+id));
					$.get(url+id+'/list'+rating+'/0/?'+token, function(data)
					{
						var comma_position = data.indexOf(' , ');
						var large_image = data.substr(0, comma_position);
						var small_image = data.substr(comma_position+3);
						if(data != 1 && data != 0)
						{
							$('#li-'+id).find('img.image_preview').attr('src', small_image);
							$('#li-'+id).find('div.tooltip img').attr('src', large_image);
						}
						if( !data )
							window.location.href = $('#base_url').val()+response;
					});
				}
      }
    });
	  $('form#winner-form').validate(
    {
      submitHandler: function(form)
      {
        $('#winner_selection').dialog('close');
				$('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
        form.submit();
      } 
    });	
		$('#winner_selection').dialog(
		{
			autoOpen: false,
			height: 250,
			width:400,
			modal: true,
			draggable: true,
			hide: 'slide',
			title: 'Select a winner',
			buttons: 
			{
				'Award this entry': function()
				{
				  $('form#winner-form').submit();
				}
			}
		});
		$('a.winner').click(function(ev) 
    {
  		ev.preventDefault();
      if( $(this).hasClass('non-guaranteed') )
        alert('You must guarantee the prizes before you can select winners');
      else
			  $('#winner_selection').dialog('open').find('input[name="id"]').val($(this).siblings('input[name="entry_id"]').val());
		});
		
    $('a.thumb-up').click(function(ev)
	  {
  		ev.preventDefault();
  		var entry_id = $(this).attr('id');
  		var designer_id = $('input[name="designer_id"]').val();
  		var element = this;
  		var name = '';
  		name = prompt('Enter your name please!');
  		if( name )
  		{
  			$(element).fadeOut();
  			$.post(base_url+'designtourney/entries/voteUp', { "id": entry_id, "name": name}, function(response){
  				if(response == '')																	
						voteUp(element);	
			  });
		  }
  	  });
  	  $('a.owner').tooltip().dynamic();
  	  $('a.owner').click(function(ev)
	    {
		    ev.preventDefault();
	  });
	  $('li.owner').click(function(ev)
	  {
      $(this).children('a.owner').focus();
	  });
		url = $('#base_url').val()+'/system/application/scripts/entries/rate.js';
		$.getScript(url+='?'+token);
  });
});

function voteUp(element)
{
	var total = parseInt($(element).parent().next().text()) + 1;
	var up_image = $('#base_url').val()+'system/application/images/projects/thumb_up.jpg';
	$(element).parent().next().text(total);
	$(element).parent().prepend('<img src='+up_image+' />');
	$(element).parent().fadeIn('slow');
	$(element).remove();
}
