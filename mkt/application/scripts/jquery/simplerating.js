function ShowRating($element, rating){
    $stars = $element.find('div');
    $stars.removeClass('selected highlighted');
    rating = parseInt(rating);
    if(rating < 1 || rating > $stars.length) return false;

    $stars.eq(rating-1).addClass('selected')
        .prevAll().addClass('highlighted');
    return true;
}

$('.simplerating').each(function(){
			$(this).closest('.pitch_frame').attr("entry-rating", $(this).data('rating'));
	    var $this = $(this);
	    ShowRating($this, $this.data('rating'));
	}).bind({
	    mouseleave: function(){
	        var $this = $(this);
	        ShowRating($this, $this.data('rating'));
	    }
	}).find('div').bind({
	    mouseenter: function(){
	        var $this = $(this);
	        ShowRating($this.parent(), $this.index() + 1);
	    },
	    click: function(){
	        var $this = $(this);
	        var $parent = $this.parent();
	        var idx = $this.index() + 1;
	        if($parent.data('rating') == idx){
	            // Remove rating
	            ShowRating($parent, 0);
	            $parent.data('rating', 0);
	        } else {
	            // Set rating
	            ShowRating($parent, idx);
	            $parent.data('rating', idx);
	        }
	        
	        $(this).closest('.pitch_frame').attr("entry-rating", $parent.data('rating'));
	        var base_url = $('#base_url').val();
	        
	        $.post(
	        	base_url + 'idea-contests/entries/saveRating',
	        	{
	        		entry_id: $this.closest('.pitch_frame').attr('id'),
	        		rating: $parent.data('rating')	
	        	},
	        	function(data) {
					});      
	    }
});
