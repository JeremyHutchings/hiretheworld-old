function updateCounter(num) {
  num = num < 0 ? 0 : num;
  var i = 0;
  var oldValue = $('input[name="counter"]').val().toString().split("").map(function(t){return parseInt(t, 10);});
  var newValue = num.toString().split("").map(function(t){return parseInt(t, 10);});
  var lengthDiff = oldValue.length - newValue.length;

  // if new number is too short, add some zeros, if too long, make everything a 9
  if(lengthDiff > 0) {
    for(i = 0; i < lengthDiff; i++) {
      newValue.unshift(0);
    }
  } else if(lengthDiff < 0) {
    newValue = [];
    for(i = 0; i< (oldValue.length); i++) {
      newValue.push(9);
    }
  }
  var start = -1;
  $('.counter-number').each(function(index) {
    if(oldValue[index] != newValue[index]) {
      start = index;
      return false;
    }
  });
  $('input[name="counter"]').val(newValue.join(''));
  if(start >= 0) {
    flipNumbers(start, oldValue, newValue, $('.counter-number').length);
  }
}

function flipNumbers(index, oldValue, newValue, total) {
  var number = $('.counter-number')[index];
  $(number).css('background-color', '#475D75');
  $(number).flip({
    color:'#475D75',
    speed:150,
    dontChangeColor: true,
    onAnimation: function() {
      $(number).text(newValue[index]);
      if(index < total) {
        flipNumbers((index+1), oldValue, newValue, total);
      }
    }
  });
}

// The counter can count anything, make more functions like this to count different things
function designCounter() {
  $.get($('#base_url').val() + 'ajax/designCount', function(data) {
    updateCounter(data.count);
  }, "json");
}