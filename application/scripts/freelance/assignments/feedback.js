$(function(){
  $('input.rating').rating({
    required: true,
    callback: function(value, link) {
      var lastStarRating = $('.star-rating', $(this).siblings('.star-rating-control')).last();
      notsuck(lastStarRating);
    }
  });

  $('form#form').validate();
  
  $('a.btn-submit').live('click',function(ev)
  {
    ev.preventDefault();
    $('form#form').submit();
  });
});
