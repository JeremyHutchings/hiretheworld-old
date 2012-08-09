$(function(){

    $('#expectations-form').validate();

    $('a.agree-btn').click(function(ev)
    {
        ev.preventDefault();
        $('#expectations-form').submit()
    });

    $('a.disagree-btn').click(function(ev)
    {
        ev.preventDefault();
        $('#disagree').submit()
    });

});