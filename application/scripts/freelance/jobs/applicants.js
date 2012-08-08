$(function()
{
  $('.view-older-btn').click(function(ev)
  {
    ev.preventDefault();

    $(this).siblings('.revision-list').toggle();
    if( $(this).hasClass('open') )
    {
      $(this).removeClass('open');
    }
    else
    {
      $(this).addClass('open');
    }
  });

  $('.load-revision').click(function(ev)
  {
    ev.preventDefault();
    var terms_id = $(this).siblings('input[name="terms_id"]').val();
    var contract = $(this).parents('.right-col');
    var header = $(this).parents('.candidate').find('.candidate-header');

    // Load the contract term
    $.ajax(
    {
      url: '/freelance/jobs/load_terms/',
      dataType: 'json',
      data: {term_id: terms_id},
      type: 'POST',
      success: function(data)
      {
        if( data.success )
        {
          // Construct the contract
          contract_html = '';
          var job = '';
          if ( data.job_type == 'f' )
          {
            job = '<div class="term">'
                    + '<div class="term-title">Budget:</div>'
                    + '<div class="term-value">' + data.bid +'</div>'
                  + '</div>';
          }
          else if( data.job_type == 'h' )
          {
            job = '<div class="term">'
                    + '<div class="term-title">Rate:</div>'
                    + '<div class="term-value">' + data.bid +'<span class="small">/hr</span></div>'
                  + '</div>'
                  + '<div class="term">'
                    + '<div class="term-title">Hours/Week:</div>'
                    + '<div class="term-value">' + data.workload +'</div>'
                  + '</div>';
          }
          else
          {
            job = '<div class="term">'
                    + '<div class="term-title">Rate:</div>'
                    + '<div class="term-value">' + data.bid +'<span class="small">/' + data.unit_name + '</span></div>'
                  + '</div>';
          }

          var bid = '<div class="offer-row clearfix ">'
                      + '<div class="job-icon ' + data.icon + '"></div>'
                      + job
                    +'</div>';

          var escrow = '';
          if( data.job_type != 'h' )
          {
            escrow = '<div class="offer-row clearfix ">'
                          + '<div class="term">'
                            + '<div class="term-title">Escrow:</div>'
                            + '<div class="term-value">' + data.upfront + '</div>'
                          + '</div>'
                        +'</div>';
          }

          var deadline = '<div class="offer-row clearfix ">'
                        + '<div class="term">'
                          + '<div class="term-title">Deadline:</div>'
                          + '<div class="term-value">' + data.deadline + '</div>'
                        + '</div>'
                      +'</div>';

          if( data.job_type == 'h' )
          {
            var timeline = '<div class="offer-row clearfix ">'
                          + '<div class="term">'
                           + '<div class="term-title">Project Timeline Settings:</div>'
                           + '<div class="term-value">' + data.timeline + (data.timeline != 'None' ? ' every ' + Math.round(data.interval / 60000) + ' minutes</div>' : '' )
                         + '</div>'
                       +'</div>';
          }
          else
          {
            timeline = '';
          }

          contract_html += bid;
          contract_html += escrow;
          contract_html += deadline;
          contract_html += timeline;

          var contract_header_html =  '<div class="header-term-side">' + data.side + ' offer</div>'
                                   + '<div class="header-term-date">' + data.date + '</div>';

          // Animate the old contract
          contract.find('.current-version').slideUp(350);
          contract.find('.older-version').html(contract_html).slideDown(350);

          header.find('.offer-status').show();
          header.find('.current-status').hide();
          header.find('.older-status').html(contract_header_html).show();


          // Close the popup and hide the actions
          contract.find('.view-older-btn').trigger('click');
          contract.find('.action-list').hide();

          // Show the back button
          if( !contract.find('.back-to-contract').length )
            contract.find('.contract-actions').append('<a href="#" class="back-to-contract">Back to Current Offer</a>');

          // hide action buttons
          contract.find('.accept-btn').hide();
          contract.find('.resend-btn').hide();
        }
      }
    });
  });

  $('.back-to-contract').live('click', function(ev)
  {
    ev.preventDefault();

    var contract = $(this).parents('.right-col');
    var header = $(this).parents('.candidate').find('.candidate-header');

    contract.find('.older-version').slideUp(350);
    contract.find('.current-version').slideDown(350);
    header.find('.offer-status').hide();
    header.find('.older-status').hide();
    header.find('.current-status').show();
    contract.find('.action-list').show();
    contract.find('.accept-btn').show();
    contract.find('.resend-btn').show();

    // Remove the back button
    $(this).remove();
  });

  $('form[name="message-box"]').each(function(index, element)
  {
    var project_id = $(element).find('input[name="system_project_id"]').val();
    var employer_id = $(element).find('input[name="employer_id"]').val();
    var freelancer_id = $(element).find('input[name="freelancer_id"]').val();

    XMPPJoinRoom(project_id+"-"+employer_id+"-"+freelancer_id, function(message)
      {
        var from = $(message).attr('from');
        var matches =/\d+-(\d+)@[^\/]+\/(.*)/.exec(from);
        if(matches.length == 0)
        {
          return;
        }
        var freelancer = matches[1];
        var user = matches[2];
        var time = $(message).find('time').text();
        var body = $(message).find('body').text();

        var displayName = $(message).find('user_display_name').text();
        var classes = new Array();
        
        if($('input#auth-is-admin').val() == 1)
        {
          if($(message).find('employer').length > 0)
          {
            classes.push("employer");
          }
          else if($(message).find('freelancer').length > 0)
          {
            classes.push("contractor");
          } 
          else if($(message).find('admin').length > 0)
          {
            classes.push("admin");
            displayName = displayName+' (Administrator)';
          }
        }
        else
        {
          if(user == $('input#username').val())
          {
            classes.push('owner');
            displayName = 'You';
          }
          else if($(message).find('admin').length > 0)
          {
            classes.push("admin");
            displayName = displayName+' (Administrator)';
          }
          else
          {
            classes.push('respondent');
          }
        }

        var commentDiv = '<div class="comment append-bottom"><div class="'+classes.join(' ')+'">'+displayName+' said ('+time+'):</div><div>'+body+'</div>';
        $(message).find("file").each(function(key, file)
        {
          file = $(file);
          var link = file.text();
          var filename = file.attr('filename');
          commentDiv += '<a href="'+link+'" title="Download '+filename+'" id="comment-file" class="icon-download" target="_blank">Download '+filename+'</a>';
        });
        commentDiv += '</div>';

        $('input[name="freelancer_id"][value="'+freelancer+'"]').parents('form#message-box').siblings('.interview').find('.comment').parent().append(commentDiv);
        $('.interview-thread').scrollToEnd();
        return true;
      });
  });
});