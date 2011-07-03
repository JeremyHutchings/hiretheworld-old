/*
 * Image preview script 
 * powered by jQuery (http://www.jquery.com)
 * 
 * written by Alen Grakalic (http://cssglobe.com)
 * 
 * for more info visit http://cssglobe.com/post/1695/easiest-tooltip-and-image-preview-using-jquery
 *
 */
 
this.imagePreview = function(){	
	/* CONFIG */
		
		yOffset = 320;
		xOffset = 170;
		
		// these 2 variable determine popup's distance from the cursor
		// you might want to adjust to get the right result
		
	/* END CONFIG */
	$("a.preview").hover(function(e){
		
		var width = $('body').width();
		this.t = this.title;
		this.t.replace('&amp;','&');
		this.t.replace('&quot;','"');
		this.title = "";	
		var c = (this.t != "") ? "<br/>" + this.t : "";
		$("body").append("<p id='preview' class='span-9' style='z-index:10'><img src='"+ this.rel +"' alt='Image preview' />"+ c +"</p>");
		yOffset = $('#preview').height() + 40;
		left = e.pageX - xOffset
		if( (left + 400) > width)
		{
			left = left - 200;
		}
		else if( (left) < 0)
		{
			left = left + 200;
		}
		$("#preview")
			.css("top",(e.pageY - yOffset) + "px")
			.css("left",left + "px")
			.fadeIn();						
    },
	function(){
		this.title = this.t;	
		$("#preview").remove();
    });	
	$("a.preview").mousemove(function(e){
		var width = $('body').width();
		left = e.pageX - xOffset
		if( (left + 400) > width)
		{
			left = left - 200;
		}
		else if( (left) < 0)
		{
			left = left + 200;
		}
		$("#preview")
			.css("top",(e.pageY - yOffset) + "px")
			.css("left",left + "px");
	});			
};
