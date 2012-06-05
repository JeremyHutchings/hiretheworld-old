function update() {
	$('.filter-form').ajaxSubmit({
	    url: $('#base_url').val() + 'ajax/viewPost/',
	    type: 'POST',
	    dataType: 'json',
	    success: function(data)
	    {
	      console.log(data);
	    }
	  });
}

$(function () {
	$('input.rating').rating({
	    callback: function(value, link) {
	      var lastStarRating = $('.star-rating', $(this).siblings('.star-rating-control')).last();
	      notsuck(lastStarRating);
	      update();
	    }
	  });

	$('.filterHead').click(function (ev) {
		$(this).siblings('.filterOptions').slideToggle();
		$(this).toggleClass('up');
	});

	$('#rate').slider();

	$('#hourly-range').data('updateUi', function() {
	  var ui = { values : $('#hourly-range').slider('values') };
	  minlbl = ui.values[0];
	  maxlbl = ui.values[1];

	  minlbl = (minlbl > 0) ? '$' + minlbl : '$0';
	  maxlbl = (maxlbl < 200) ? '$' + maxlbl : 'unlimited';

	  $('input[name="hourly_range"]').val(ui.values[0] + ',' + ui.values[1]);
	  $('#hourly-range-values').html(minlbl + ' - ' + maxlbl);
	});

	$('#hourly-range').slider({
	  range: true,
	  min: 0,
	  max: 201,
	  values: [$('#hourly-range').attr('minval'), $('#hourly-range').attr('maxval')],
	  slide: function(event, ui) {
	    $(this).data('updateUi')();
	  },
	  change: function() {
	  	$('input[name="hourly_range"]').change();
	  }
	});


	$('input[name="categories\\[\\]"]').click(function () {
		$('input[name="all_categories"]').prop("checked", false);
		$('input[name="all_categories"]').siblings('.skills-select').hide();
	  $(this).siblings('.skills-select').toggle(this.checked);
	});

	$('input[name="all_categories"]').click(function () {
		$.each($('input[name="categories\\[\\]"]'), function() {
	      $(this).prop("checked", false);
	      $(this).siblings('.skills-select').hide();
	  });
	  $(this).siblings('.skills-select').toggle(this.checked);
	});

	$('.skills-dropdown').chosen();
	$('#countries-list').chosen();

	$('input, select').live('change', function (ev) {
		update();
	});

});