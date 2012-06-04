$(function () {
	$('input.rating').rating({
	    callback: function(value, link) {
	      var lastStarRating = $('.star-rating', $(this).siblings('.star-rating-control')).last();
	      notsuck(lastStarRating);
	    }
	  });

	$('.filterHead').click(function (ev) {
		$(this).siblings('.filterOptions').slideToggle();
		$(this).toggleClass('up');
	});

	$('#rate').slider();

	$('#budget-range').data('updateUi', function() {
	  var ui = { values : $('#budget-range').slider('values') };
	  $('input[name="budget_range"]').val(ui.values[0] + ',' + ui.values[1]);

	  minlbl = ui.values[0];
	  maxlbl = ui.values[1];

	  minlbl = (minlbl > 1) ? '$' + minlbl : '$1';
	  maxlbl = (maxlbl < 200) ? '$' + maxlbl : 'unlimited';

	  $('#budget-range-values').html(minlbl + ' - ' + maxlbl);
	});
	$('#budget-range').slider({
	  range: true,
	  min: 0,
	  max: 201,
	  values: [$('#budget-range').attr('minval'), $('#budget-range').attr('maxval')],
	  slide: function(event, ui) {
	    $(this).data('updateUi')();
	  }
	});


	$('.category-list').click(function () {
	  $(this).siblings('.skills-select').toggle(this.checked);
	});

	$('input[name="all_categories"]').click(function () {
		$.each($(".category-list"), function() {
	      $(this).prop("checked", false);
	      $(this).siblings('.skills-select').hide();
	  });
	  $(this).siblings('.skills-select').toggle(this.checked);
	});

	$('.skills-dropdown').chosen();
	$('#countries-list').chosen();
});