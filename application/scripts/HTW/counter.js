function updateCounter(num) {
  num = num < 0 ? 0 : num;
  var oldValue = $('input[name="counter"]').val().toString().split("").map(function(t){return parseInt(t)});
  var newValue = num.toString().split("").map(function(t){return parseInt(t)});
  var lengthDiff = oldValue.length - newValue.length;

  //if new number is too short, add some zeros, if too long, make everything a 9
  if(lengthDiff > 0) {
    for(var i = 0; i < lengthDiff; i++) {
      newValue.unshift(0);
    }
  } else if(lengthDiff < 0) {
    newValue = [];
    for(var i = 0; i< (oldValue.length); i++) {
      newValue.push(9);
    }
  }

  $('.counter-number').each(function (index, value) {
    if(oldValue[index] != newValue[index]) {
      var number = $(this);
      number.css('background-color', 'black');
      $(this).flip({
        color:'black',
        speed:150,
        dontChangeColor: true,
        onEnd: function() {
          number.css('background-color', 'transparent');
          number.removeClass();
          number.addClass('counter-number counter-number-' + newValue[index]);
          $('input[name="counter"]').val(newValue.join(''));
        }
      });
    }
  });
}

//The counter can count anything, make more functions like this to count different things
function designCounter() {
  $.get($('#base_url').val() + '/ajax/designCount', function(data) {
    updateCounter(data.count);
  }, "json");
}