var project_type_id;

function ordinal(n) {
    var rem = n % 10, str = "";
    if (rem === 1 && n !== 11) {
        str = n + "st";
    } else if (rem === 2 && n !== 12) {
        str = n + "nd";
    } else if (rem === 3 && n !== 13) {
        str = n + "rd";
    } else {
        str = n + "th";
    }
    return str;
}

function initBrief() {
    $.ajax({
        url: $('#base_url').val() + 'designtourney/projects/createBrief/' + project_type_id,
        success: function (data) {
            $('#create-brief').html(data);
            $('input[name="project_type_id"]').val(project_type_id);
            $('.value-slider:not(#length)').each(function () {
                var id = $(this).attr('id');
                $(this).slider({
                    min: 0,
                    max: 100,
                    step: 1,
                    value: $('input[name="' + id + '"]').val(),
                    slide: function (event, ui) {
                        $('input[name="' + id + '"]').val(ui.value);
                    },
                    stop: function (event, ui) {
                        $('form#brief-form').ajaxSubmit();
                    }
                });
            });
        }
    });
}

function displayTab(newTab) {
    showTab(newTab);
}

$(function () {
    $('.design-item').live('click', function (ev) {
        ev.preventDefault();
        project_type_id = $(this).attr('id');
        initBrief();
        displayTab('create-brief');
        $('input[name="step"]').val(2);
    });

    $('#tab2').click(function (ev) { $('input[name="step"]').val(2); });
    $('#tab3').click(function (ev) { $('input[name="step"]').val(3); });
    $('#tab4').click(function (ev) { $('input[name="step"]').val(4); });
    $('#tab1').click(function (ev) { $('input[name="step"]').val(1); });


    $('#tabs li.past').live('click', function (ev) {
        $('#tabs li.current').removeClass('current').addClass('past');
        $(this).removeClass('past').addClass('current');   
    });

    $('input#pref').live('click', function (ev) {
        $('#all-styles').removeClass('hidden');
    });

    $('input#no-pref').live('click', function (ev) {
        $('#all-styles').addClass('hidden');
    });

    $('a#show-more').live('click', function (ev) {
        ev.preventDefault();
        $('#optional-questions').toggle();
    });
    
    $('#go-back').live('click', function (ev) {
        ev.preventDefault();
        showTab('project-type');
    });

    $("a.clear-file").live("click", function (ev) {
        ev.preventDefault();
        $(this).prev('input[type="file"]').wrap('<span id="temp-form">');
        $("input", "#temp-form").val("");
        $("#temp-form").replaceWith($("#temp-form").contents());
    });
   
    var file_count = 2;
    $(".file_adder").live("click", function (ev) {
        ev.preventDefault();
        $(".files").append('<input type="file" name="file_' + file_count + '"/><a href="#" class="clear-file">(-) Clear</a><br/>');
        file_count++;
    }); 
    
    $('input, textarea').live('change', function (ev) {
        $('form#brief-form').ajaxSubmit({
            success: function (data) {
                if (data.file.link) {
                    $('input[type="file"]:first').before('<a class="file" href="' + data.file.link + '">' + data.file.name + '</a><a class="file-remover" href="#">( - ) Remove file</a><br />');
                }
                $('input[type="file"]').each(function (index, element) {
                    $(element).wrap('<span id="temp-form">');
                    $("input", "#temp-form").val("");
                    $("#temp-form").replaceWith($("#temp-form").contents());
                });
            }, 
            dataType: 'json'
        }); 
    });
      
    $('a.save').live('click', function (ev) {
        ev.preventDefault();
        alert('Congratulations! Your contest has been saved.  Remember that without a username you can only retrieve your contest by using the same computer with the same cookies!');
    });
  
    $(".file-remover").live("click", function (ev) {
        ev.preventDefault();
        var link = $(this), url = $("#base_url").val() + "designtourney/ajax/removeFile/" + $(this).attr("name") + "/";
        $.getJSON(url, function (data) {
            if (data.response === true) {
                link.next("br").remove();
                $('a[name="' + link.attr("name") + '"]', ".files").remove();
            }
        });
    });
  
    $('a.edit-contest-name').live('click', function (ev) {
        ev.preventDefault();
        $('span.contest-name').replaceWith('<input type="text" name="name" value="' + $('span.contest-name').html() + '" id="name" class="required project_field">');
    });
    
    $('input[name="feature[4]"]').live('click', function (ev) {
        $('input[name="feature[3]"]').attr("checked", $(this).attr("checked"));
        $('input[name="feature[3]"]').attr("disabled", $(this).attr("checked"));
    });

    $('input[name="name"]').live('blur', function (ev) {
        var string = $(this).val();
        if (string.indexOf($('input[name="project_type_name"]').val() + " Design") > -1) {
            alert("Please include the term '" + $('input[name="project_type_name"]').val() + " Design'.");
        } else {
            alert('wtf'); 
        }
    });

    $('#contest-details a.confirm').live('click', function (ev) {
        ev.preventDefault();
        $.ajax({
            url: $('#base_url').val() + 'designtourney/projects/createBrief/' + project_type_id + '/start-contest',
            success: function (data) {
                $('#start-contest').html(data);
                displayTab('start-contest');
                $('input[name="step"]').val(4);
                $('html,body').animate({scrollTop: 0}, 1000);
            }
        });
    });

    $('#add-prizes').live('click', function (ev) {
        ev.preventDefault();
        var prize_count = $('input[name="prize[]"]').length + 1;
        $('input[name="prize[]"]:last').next('br').after('<label for="prize_' + prize_count + '"> ' + ordinal(prize_count) + ' Place Prize $<input type="text" name="prize[]" value><br />');
    });

    $('input[name="budget_type_id"]').live('change', function (ev) {
        var prize_amount = $(this).next('input[name="prize_amount"]').val();

        $('input[name="prize[]"]:first').val(prize_amount);
    });
    
    $('#create-brief a.confirm').live('click', function (ev) {
        ev.preventDefault();
        $('form#brief-form').validate();
        if ($('form#brief-form').valid()) {
            $.ajax({
                url: $('#base_url').val() + 'designtourney/projects/createBrief/' + project_type_id + '/contest-details',
                success: function (data) {
                    $('#contest-details').html(data);
                    if ($('input[name="budget_type_id"]:checked').length === 0) {
                        $('#standard').attr('checked', 'checked').change(); 
                    }
                    $('input[name="project_type_id"]').val(project_type_id);
                    $('#length.ui-slider').slider({
                        min: 3,
                        max: 11,
                        step: 1,
                        value: $('input[name="length"]').val(),
                        slide: function (event, ui) {
                            $('input[name="length"]').val(ui.value);
                        },
                        stop: function (event, ui) {
                            $('form#brief-form').ajaxSubmit();
                        }
                    });
                    var new_project_name = $('input[name="project_generated_name"]').val().replace('project_type_name', $('input[name="project_type_name"]').val()).replace('company_name', $('input[name="organization_name"]').val());
                    displayTab('contest-details');
                    $('input[name="step"]').val(3);
                    $('html,body').animate({scrollTop: 0}, 1000);
                }
            });
        }
    }); 
  
 
});

