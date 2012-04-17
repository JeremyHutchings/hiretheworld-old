$(function(){
  $('input.rating').rating({
    required: true,
    callback: function(value, link) {
      var lastStarRating = $('.star-rating', $(this).siblings('.star-rating-control')).last();
      notsuck(lastStarRating);
    }
  });

  $('form#form').validate({
    ignore: "",
    errorPlacement: function(error, element) {
      // custom error placement for star rating fields
      if (element.hasClass('star-rating-applied'))
      {
        var lastStarRating = $('.star-rating', element.siblings('.star-rating-control')).last();
        feedbackPlacement(error, lastStarRating);
      }
      else if (element.attr('name') == 'amount')
      {
        feedbackPlacement(error, $('input[name=amount_number]'));
      }
      else
      {
        feedbackPlacement(error, element);
      }
    },
    invalidHandler: function(form) {
      setTimeout(function() {
        var top = $('input.error:first').offset().top;
        $(document).scrollTop(top - 20);
      }, 0);
    }
  });

  $('a#btn-submit').live('click',function(ev) {
    ev.preventDefault();
    $(this).closest('form').submit();
  });

});
