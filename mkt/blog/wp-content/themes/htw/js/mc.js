$(document).ready(function(){
  $.validator.messages.required = "Please enter a valid email address";
  
	$('#newsletter-form').validate({
		errorPlacement: function(error, element) {
			error.appendTo('.submit_bottom');
      $('#signup-wrapper').height( 89 + error.height() );
		}
	});
    
	$('input#subscribe').live('click', function(ev){
		ev.preventDefault();
    if ($('#newsletter-form').valid())
    {
    $('#newsletter-form').ajaxSubmit(
      {
        url: "http://Hiretheworld.us1.list-manage.com/subscribe/post-json?u=3f5323e1463b1586aa35d5c6c&id=4f8bb88951&c=?",
        type: 'GET',
        contentType: "application/json; charset=utf-8",        
        success: function (data) 
        {
          if (data.result === 'success') 
          {
            $('label.error').css('display','block');
            $('label.error').text('Success! Please check your email to confirm!');
          } 
          else 
          {
            $('label.error').css('display','block');
            $('label.error').text('That email already exists!');
          }
        }, dataType: 'json'
      });
    }
  });
   
});

