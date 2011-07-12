function oldestFirst () {
	$('.pitch_frame').sortElements(function(a,b){
		return $(a).attr('id') < $(b).attr('id') ? 1 : -1;
	});
}

function newestFirst () {
	$('.pitch_frame').sortElements(function(a,b){
		return $(a).attr('id') > $(b).attr('id') ? 1 : -1;
	});
}

function highestRated () {
	$('.pitch_frame').sortElements(function(a,b){
		return $(a).attr('entry-rating') < $(b).attr('entry-rating') ? 1 : -1;
	});
}

function lowestRated () {
	$('.pitch_frame').sortElements(function(a,b){
		return $(a).attr('entry-rating') > $(b).attr('entry-rating') ? 1 : -1;
	});
}

$(function()
{			
	$('a#exp').click(function(ev){
		ev.preventDefault();
		$('.pitch_frame a.expand-link').click();
	});

	$('a#col').click(function(ev){
		ev.preventDefault();
		$('.pitch_frame a.collapse-link').click();
	});
	
	$('a.show-more').click(function(ev){
	ev.preventDefault();
		var pitch_frame = $(this).closest('.pitch_frame');	
		$('a.expand-link', pitch_frame).click();
	});
	
	$('.portalContent.winner-body').each(function(){
		$(this).css('height', function() {
			return $('.full-body', $(this)).height();
		});
	});
			
	$('a.pick-winner').live('click',function(ev){
		ev.preventDefault();
		var winner_body = $(this).closest('.pitch_frame').find('.description-body'),
		pitch_frame = $(this).closest('.pitch_frame');
    $('#winner-candidate').text( $('.entry-user',$(this).closest('.portalHeader')).text() );
		
		$('.portalContent', pitch_frame).addClass('winner-body');
		
		if (!$('.portalContent.winner-form', pitch_frame).length) {
			$('#master-winner-form').clone().removeAttr('id').appendTo(pitch_frame);
			$('input[name$="entry_id"]', pitch_frame).val(pitch_frame.attr('id'));
			$('.rate-freelancer', pitch_frame).empty();
		}
		
		$('input.star-form-rating', pitch_frame).rating({
			required: true
		});
				
		$('.excerpt',winner_body).addClass('hidden');
		$('.full-body',winner_body).removeClass('hidden');
		$('.description-body',winner_body).addClass('add-bottom');
		$('.pitch_right',pitch_frame).removeClass('hidden');
		$('.expand-link',pitch_frame).addClass('hidden');
		$('.collapse-link',pitch_frame).addClass('hidden');
		$('.simplerating',pitch_frame).addClass('hidden');
		$('.entry-discussion-link', pitch_frame).addClass('hidden');
		$('.cancel-winner',pitch_frame).removeClass('hidden');
		$('.confirm-winner',pitch_frame).removeClass('hidden');
		$('.portalHeader', pitch_frame).addClass('winner-header');
		$('.winner-form', pitch_frame).removeClass('hidden');
		pitch_frame.addClass('winner-frame');
		$(this).addClass('hidden');
		$('ul.left-items', pitch_frame).css('color', 'black');
		$('.portalContent', pitch_frame).css('height', function(height) {
			return $('.full-body', pitch_frame).height() + 10;
		});
	});
	
	$('input.star-form-rating', 'form.winner-feedback').rating({
		required: true
	});
	
	$("select.prize_pick").live('change', function(){
		var pitch_frame = $(this).closest('.pitch_frame');	
			if ($(':selected', $(this)).text().split(': $', 2)[1] >= $('input[name="min_prize"]').val() && $('input[name="prevWinner"]', pitch_frame).val() == 0 && !$('rate-freelancer:has(input)', $(this)).length) {
				$('.rate-freelancer', pitch_frame).replaceWith($('#master-winner-form .rate-freelancer').clone());	
				$('input.star-form-rating', pitch_frame).rating({
						required: true
				});			
			} else {
				$('.rate-freelancer', pitch_frame).empty();
			}
	});
	
	$('a.cancel-winner').live('click',function(ev){
		ev.preventDefault();
		var cancel_body = $(this).closest('.pitch_frame').find('.description-body'),
			pitch_frame = $(this).closest('.pitch_frame');
		$('.excerpt',cancel_body).removeClass('hidden');
		$('.full-body',cancel_body).addClass('hidden');
		$('.description-body',cancel_body).removeClass('add-bottom');
		$('.pitch_right',pitch_frame).removeClass('hidden');
		$('.expand-link',pitch_frame).removeClass('hidden');
		$('.star',pitch_frame).addClass('hidden');
		$('.confirm-winner',pitch_frame).addClass('hidden');
		$('.pick-winner',pitch_frame).removeClass('hidden');
		$('.simplerating',pitch_frame).removeClass('hidden');
		$('.winner-form', pitch_frame).addClass('hidden');
		$('.portalHeader', pitch_frame).removeClass('winner-header');
		$('.portalContent', pitch_frame).removeClass('winner-body');
		$('.entry-discussion-link', pitch_frame).removeClass('hidden');
		$('.pitch_frame a.expand-link', pitch_frame).removeClass('hidden');
		$('.pitch_frame a.collapse-link', pitch_frame).removeClass('hidden');
		pitch_frame.removeClass('winner-frame');
		$('.cancel-winner', pitch_frame).addClass('hidden');
		$('ul.left-items', pitch_frame).css('color', 'white');
		$('.portalContent', pitch_frame).css('height', function(height) {
			return $('.excerpt', pitch_frame).height();
		});
	});

	$('.pitch_frame a.expand-link').live('click',function(ev){
		ev.preventDefault();
		var description_body = $(this).closest('.pitch_frame').find('.description-body'),
			pitch_frame = $(this).closest('.pitch_frame');
		$('.excerpt',description_body).addClass('hidden');
		$('.full-body',description_body).removeClass('hidden');
		 pitch_frame = $(this).closest('.pitch_frame');
		$(this).addClass('collapse-link').removeClass('expand-link').html('collapse');
		$('.description-body', pitch_frame).addClass('append-bottom');
	});

	$('.pitch_frame a.collapse-link').live('click',function(ev){
		ev.preventDefault();
		var description_body = $(this).closest('.pitch_frame').find('.description-body'),
			pitch_frame = $(this).closest('.pitch_frame');
		
		$('.excerpt',description_body).removeClass('hidden');
		$('.full-body',description_body).addClass('hidden');
		$(this).removeClass('collapse-link').addClass('expand-link').html('expand');
		pitch_frame.css('border-bottom', 'solid 1px #666');
	});		
		
	$('a.submit-rating').live('click', function(ev){
		ev.preventDefault();
		var this_form = $(this).closest('.pitch_frame').find('form.winner-feedback'),
			pitch_frame = $(this).closest('.pitch_frame');
		if (this_form.validate().form()) {
			$('a.submit-rating:not(.hidden)').block( {message:null} );
			this_form.submit();
		}		
	});
		
	$('a.confirm-winner').live('click', function(ev){
		ev.preventDefault();
		var this_form = $(this).closest('.pitch_frame').find('form.rating-form'),
			pitch_frame = $(this).closest('.pitch_frame');
		if (this_form.validate().form()) {
			$('a.confirm-winner:not(.hidden)').block( {message: null} );
			this_form.submit();		
		}
	});
	
	$('#current_filter').val('all');
	
	$('select[name="entry_filter"]').change(function(ev)
	{
		var filter = $(this).val(),
			entries = $('#text-entries');
		
		if( filter === 'all' ) {
				entries.find('.pitch_frame').show();	
		} else if ( filter === 'ur' && $('#current_filter').val() === "all" ) {
				entries.find('.pitch_frame[entry-rating!="0"]').hide();
		} else if ( filter === 'r' && $('#current_filter').val() === "all") {
				entries.find('.pitch_frame[entry-rating="0"]').hide();
		} else if (filter === 'ur' && $('#current_filter').val() === "r") {
				entries.find('.pitch_frame[entry-rating!="0"]').hide();
				entries.find('.pitch_frame[entry-rating="0"]').show();
		} else if (filter === 'r' && $('#current_filter').val() === "ur") {
				entries.find('.pitch_frame[entry-rating!="0"]').show();
				entries.find('.pitch_frame[entry-rating="0"]').hide();
		}
		$('#current_filter').val(filter);
	});	
	
	
	$('select[name="entry_sorter"]').change(function(ev){
		var order = $(this).val();		
		if (order === "desc") {
			oldestFirst();
		} else if (order === "asc") {
			newestFirst();
		} else if (order === "hr") {
			highestRated();
		} else if (order === "lr") {
			lowestRated();
		}	
	});
});