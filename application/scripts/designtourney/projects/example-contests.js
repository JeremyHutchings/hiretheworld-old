$('document').ready(function() {
  $('.design-contests .desc').hide();
  $('.design-contests table tr').hover(function() {
    $(this).find('.desc').show();
  }, function() {
    $('.design-contests .desc').hide();
  })

  $('.design-contests table tr').find('.thumb').qtip({
    content: {
      /*In implementation, the img src would contain php so its dynamically generated */
      text: '<img src="elements/example-contests/img/winnipeg_jets.png" width="300px" height="300px"/>'
    },
    position: {
      my: 'left bottom',
      at: 'right top'
    },
    style: {
      classes: 'ui-tooltip-blue ui-tooltip-rounded'
    }
  });
})