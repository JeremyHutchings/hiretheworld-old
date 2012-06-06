$(function(){
    $('form#expectations-form').validate();

    $('a.agree-btn').click(function(ev)
    {
        ev.preventDefault();
        $('form#expectations-form').ajaxSubmit(
            {
                dataType: 'json',
                beforeSubmit: function()
                {
                    $('form#expectations-form').validate();
                    return $('form#expectations-form').valid();
                },
            });

    });
});