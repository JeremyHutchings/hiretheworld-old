$(function () {
	var seenAds = new Array();
	var currentAd;
	$('.announcement-widget').after('<div id="nav" class="span-5 align-center">') 
	.cycle({ 
	    fx:     'fade', 
	    speed:  'fast', 
	    timeout: 5000, 
	    pager:  '#nav',
	    pause:   1,
	    after:  processImpression,
	    pagerAnchorBuilder: function(idx, slide) {
	    	if (idx == 1) { 
        	return '<a href="#" class="activeSlide">●</a><a href="#">●</a>' 
		    }
		    else if (idx > 1) { 
		      return '<a href="#">●</a>' 
		    }
      }  
	});

	function processImpression(curr, next, opts) {
		currentAd = this.id;
		if ($.inArray(this.id, seenAds) < 0 ) {
			seenAds.push(this.id);
			$(this).children('form').ajaxSubmit({url: $('#base_url').val()+'tasks/processAdImpression/', type: 'post'});
		}
	}

	$('.announcement-widget .announcement a').click(function (ev){
		ev.preventDefault();
		var href = $(this).attr('href');
		$(this).parents('.announcement').children('form').ajaxSubmit({url: $('#base_url').val()+'tasks/processAdClick/', type: 'post', success: function (){ window.location = href }});
	});
});