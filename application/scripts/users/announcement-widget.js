$(function () {
	var seenAds = new Array();
	var currentAd;

	if ($('.announcement-widget').length) {
		$('.announcement-widget').after('<div id="announce-nav" class="span-5 align-center">')
		.cycle({
		    fx:     'fade',
		    speed:  'fast',
		    timeout: 5000,
		    pager:  '#announce-nav',
		    pause:   1,
		    after:  processImpression,
		    pagerAnchorBuilder: function(idx, slide) {
			    return '<a href="#">●</a>'
	      }
		});

		$('#announce-nav a:only-child' ).hide();

		function processImpression(curr, next, opts) {
			currentAd = this.id;
			if ($.inArray(this.id, seenAds) < 0 ) {
				seenAds.push(this.id);
				$(this).children('form').ajaxSubmit({url: $('#base_url').val()+'ajax/processAdImpression/', type: 'post'});
			}
		}

		$('.announcement-widget .announcement a').click(function (ev){
			ev.preventDefault();
			var href = $(this).attr('href');
			$(this).parents('.announcement').children('form').ajaxSubmit({url: $('#base_url').val()+'ajax/processAdClick/', type: 'post', success: function (){ window.location = href }});
		});
	}

});