$('input.rating').rating({
    required: true,
    callback: function(value, link) {
      var lastStarRating = $('.star-rating', $(this).siblings('.star-rating-control')).last();
      notsuck(lastStarRating);
    }
  });

$('.ratingsHead .expand').live('click', function (ev) {
	ev.preventDefault();
	if($('.detailRatings').is(':hidden')) {
		$('.detailRatings').slideDown();
		$('.ratingsHead .stars').hide();
		$('.ratingsHead .expand').html('(less)');
	} else {
		$('.detailRatings').slideUp();
		$('.ratingsHead .stars').show();
		$('.ratingsHead .expand').html('(more)');
	}
});

$('.filterHead').live('click', function (ev) {
	$(this).siblings('.filterOptions').slideToggle();
	$(this).toggleClass('up');
});

$('#social').slider();
$('#earned').slider();
$('#rate').slider();
$('#hired').slider();
$('#won').slider();

$('.graphic-design').click(function () {
    $(".graphic-skills").toggle(this.checked);
});

$('.websites').click(function () {
    $(".website-skills").toggle(this.checked);
});

$('#graphicSkills').chosen();

$('#webSkills').chosen();