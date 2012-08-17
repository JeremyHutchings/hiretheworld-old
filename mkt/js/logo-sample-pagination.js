$(function () {
    $('.pagination span').click(function (ev) {
        $('.pagination span').each(function () {
            $(this).removeClass('current');
        });
        var color = $(this).attr('class');
        $(this).addClass('current');
        $('.logo-sample').css('background-image', $(this).attr('name'));
        if ($('.logo-sample').hasClass('white-slide')) {
            $('.logo-sample').removeClass('white-slide');
        }
        if ($('.logo-sample').hasClass('black-slide')) {
            $('.logo-sample').removeClass('black-slide');
        }
        if ($('.logo-sample').hasClass('yellow-slide')) {
            $('.logo-sample').removeClass('yellow-slide');
        }
        $('.logo-sample').addClass(color);
    });
  
    $('.logo-sample').click(function (ev) {
        var cur = parseInt($('.pagination span.current').html(), 10);
        if ($($('.pagination span')[cur]).length) {
            $($('.pagination span')[cur]).click();
        } else {
            $($('.pagination span')[0]).click();
        }
    });
});
