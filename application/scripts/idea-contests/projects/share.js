$(function()
{
   $('#tweet').click(function(ev)
	{
		var base_url = $('#base_url').val();
		var project_type = $('input[name="project_type"]').val();
		var txt = '<form id="tweet" action="'+base_url+'tweet" method="post"><textarea style="width:330px; height:100px" class="limit" name="tweet" >Win '+$('#prize').text()+' @designtourney. "'+$('#project_name').text()+'" needs a '+project_type+'. Check it out: '+$('#base_url').val()+'idea-contests/'+$('input[name="project_id"]').val()+'</textarea><br /><span class="char">140</span> characters remaining<input type="hidden" value="140" /><input type="hidden" name="project_id" value="'+$('#project_id').val()+'" /></form>';
		ev.preventDefault();
		$.prompt(txt,{ buttons: { Ok: true, Cancel: false},submit: function(v,m,f){ if(v) $('form#tweet').submit(); }});
	
		$('textarea.limit').keyup(function(ev)
		{
		var length = $(this).nextAll('input[type="hidden"]').eq(0).val();
			var text = $(this).val().length;
			var remaining = length - text;
			var chars = $(this).nextAll('span.char').eq(0);
			
			chars.text(remaining);
			if(remaining < 0)
				chars.css('color','red');
			if(remaining >= 0)
				chars.css('color','');
		});	
	
		$('textarea.limit').keyup();
	});
   
   $('#facebook').click(function(ev)
	 {
		ev.preventDefault();
		window.open($(this).attr('href'),'Facebook','toolbar=0,status=0,width=626,height=436'); 
	 });
});