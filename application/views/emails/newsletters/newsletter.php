<table>
  <tr>
    <td>
      <table>
        <tr>
          <td width="600" style="font-family: Arial, sans-serif">
            Hi *|MMERGE4|*,
            <p>A lot of exciting things happen every day at HiretheWorld, so we're planning to use the re-launch of our newsletter to tell you about some of them.</p>

            <p>That said, we don't want to do all the talking. If you've got anything HiretheWorld related on your mind, simply reply to this email and let me know what you're thinking about!</p>

            <p>Evan</p>
          </td>
          <td>
            <table border="0" cellpadding="10" cellspacing="0">
              <tr>
                  <td style="font-family: Arial, sans-serif">
                    <img src="http://d1cfso2aqgdxg0.cloudfront.net/team-pics/evan_five.jpg" width="120" height="120" alt="" style="border: 3px solid #ccc;" />
                    <p style="font-size: 100%; margin: 0.1em 0;">Evan Duxbury</p>
                    <p style="font-size: 70%; line-height: 1.1; margin: 0;">Community Engagement Officer</p>
                  </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  <tr>
    <td bgcolor="#dfdfdf" height="30" style="font-size:18px; font-weight:bold; font-family: Arial, sans-serif; padding: 0 0 0 0.5em; margin: 0;"><h2 style="margin: 0.2em;">New Features</h2></td>
  </tr>
  <tr>
    <td>
      <table cellpadding="10">
        <tr>
          <td>
            <a href="http://www.hiretheworld.com/blog/company/announcements/new-look-profile-pages-are-now-live?c=fnl1" style="border:none"><img src="http://d1cfso2aqgdxg0.cloudfront.net/fnl1/new-profiles-thumbnail-250.png" alt="" width="280" height="250" style="border: 3px solid #ccc;" /></a>
          </td>
          <td style="font-family: Arial, sans-serif">
            <h3>New Profile Pages - Designed to get you Hired!</h3>
            <p>We've completely redesigned our profile pages - so you should check your profile and update things to take <em>maximum</em> advantage of these new features, designed to get you hired:</p>
            <p>We're now displaying <strong>larger, more visually appealing avatars</strong> on our profile pages.</p>
            <p>We now support <strong>featured skills</strong> and highlight these at the top of your profile page, as well as other places on the site.</p>
            <p><a href="http://www.hiretheworld.com/blog/company/announcements/new-look-profile-pages-are-now-live?c=fnl1" style="color:#0978be;">Check out the rest of the new profile features on HiretheWorld!</a></p>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  <tr>
    <td bgcolor="#dfdfdf" height="30" style="font-size:18px; font-weight:bold; font-family: Arial, sans-serif; padding-left: 0.5em;"><h2 style="margin: 0.2em;">We Need Your Newsletter Ideas</h2></td>
  </tr>
  <tr>
    <td>
      <table cellpadding="10">
        <tr>
          <td style="font-family: Arial, sans-serif;">
            <p>We are very fortunate to have extremely talented people like yourself working with us at HiretheWorld. Because many heads are better than one, we'd love to know what you think about our newsletter!</p>

            <p>Tell us what kind of content, design and functionality you'd like to see in the next edition and we'll do our best to deliver it to you. Help us show the world how our community helps to build our site and make it awesome by posting your ideas in the <a href="https://www.hiretheworld.com/forum/?c=<?=$campaignCode?>" style="color:#0978be;" >newsletter discussion on our forum!</a></p>
          </td>
          <td>
            <a href="https://www.hiretheworld.com/forum/?c=<?=$campaignCode?>" style="border:none"><img src="http://i.istockimg.com/file_thumbview_approve/17462623/2/stock-photo-17462623-cheerful-businesspeople-looking-at-the-report.jpg
" alt="" width="298" height="218" style="border: 3px solid #ccc;" /></a>
            <p style="font-size: 70%; line-height: 1.1; margin: 0;">This was the cheesiest stock photo we could find - you have the power to stop this happening again :)</p>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  <tr>
    <td bgcolor="#dfdfdf" height="30" style="font-size:18px; font-weight:bold; font-family: Arial, sans-serif; padding-left: 0.5em;"><h2 style="margin: 0.2em;">Recent Freelance Projects</h2></td>
  </tr>
  <tr>
    <td style="font-family: Arial, sans-serif">
      <p>
        <? if($target=='freelancer'): ?>
           Every day the HiretheWorld community is completing more one-to-one projects. Get involved simply by putting in your application when you see <a href="https://www.hiretheworld.com/browse/OPEN/?c=<?=$campaignCode?>" style="color:#0978be;">open projects on the browse page</a>!
        <? else: ?>
          Check out these recent projects getting done on HiretheWorld:
        <? endif ?>
      </p>
    </td>
  </tr>
  <tr>
    <td>
      <table>
        <tr>
        <?
          $rowColor = 0;
          foreach( $jobs as $job ):
            $jobObject = $this->job->load($job);
            echo '<td width="240" style="font-family: Arial, sans-serif; vertical-align: top; padding: 5px; '.($rowColor ? 'border-left: 1px solid #DFDFDF; border-right: 1px solid #DFDFDF;': '').'">';
              // echo '<td width="240" bgcolor="'.($rowColor ? '#ffffff' : '#b0e0ff').'" style="font-family: Arial, sans-serif; vertical-align: top; padding: 5px;">';
              // echo '<td width="240" style="font-family: Arial, sans-serif; vertical-align: top; padding: 5px;">';
              // $job_link = '<a href="http://www.hiretheworld.com/freelance/jobs/view/'.$jobObject->id.'?c='.$campaignCode.'" style="color:#0978be; text-decoration:none">';
              $job_link = '<a href="http://www.hiretheworld.com/'.pre_ci_run_db_routing_helper_url_segment($job->category_name).'/projects/'.pre_ci_run_db_routing_helper_url_segment($job->title).'/view/'.$job->id.'?c='.$campaignCode.'" style="color:#0978be; text-decoration:none">';
              $profile_link = '<a href="http://www.hiretheworld.com/profile/'.pre_ci_run_db_routing_helper_url_segment($job->user_name).'?c='.$campaignCode.'" style="color:#0978be; text-decoration:none">';

              echo '<table>';
                if ($target=='freelancer') {

                  $this->user->readFromUsername($job->user_name);
                  $freelancer = $this->user;
                  $avatar_type = $freelancer->avatar_type;

                  if( $avatar_type == htw_user::$_AVATAR_TYPES['Hiretheworld']):
                    $pic = get_link('htw', 'avatars/thumbs/'.$freelancer->id.'.png');
                  else:
                    $pic = 'https://secure.gravatar.com/avatar/'.md5( strtolower($freelancer->email_address) ).'?s=50&d=mm';
                  endif;

                  echo '<tr>';
                    echo '<td style="vertical-align: top;">';
                      echo $profile_link;
                      echo '<img src="'.$pic.'" alt="" width="80" height="80" style="border: 0; vertical-align: top;" />';
                      echo '</a>';
                    echo '</td>';
                    echo '<td style="vertical-align: top;">';
                      echo '<h4 style="margin: 0;">'.$profile_link.$freelancer->user_name.'</a></h4>';
                      echo '<p style="margin: 0;">earned</p>';
                      echo '<h5 style="font-weight: bold; font-size: 260%; margin: 0;">'.$job_link.'$'.$job->total_earned.'</a></h5>';
                    echo '</td>';
                  echo '</tr>';
                  echo '<tr>';
                    echo '<td colspan="2">';
                      echo $job_link.$jobObject->subcategory()->name.': '.htmlspecialchars($jobObject->title).'</a>';
                    echo '</td>';
                  echo '</tr>';

                } else {

                  echo 'In '.$jobObject->subcategory()->name.': ';
                  if($jobObject->type() == 'Fixed Budget'):
                    echo '$'.$jobObject->budget;
                  else:
                    echo $jobObject->budget();
                  endif;
                  echo ' Job with '.$jobObject->numberOfCandidates()." applicants";
                  echo $jobObject->title.'</a>';

                };
              echo '</table>';
            echo '</td>';
            $rowColor = 1-$rowColor;
          endforeach;
        ?>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td align="right" style="padding-top:20px; padding-bottom:20px">
      <? if($target=='freelancer'): ?>
        <a href="http://www.hiretheworld.com/browse/FREELANCE/?c=<?=$campaignCode?>"><img src="http://www.hiretheworld.com/application/images/browse-jobs-static.png"style="border:none" alt="Browse Projects" /></a>
      <? else: ?>
        <a href="http://www.hiretheworld.com/freelance/jobs/create?c=<?=$campaignCode?>"><img src="http://www.hiretheworld.com/application/images/post-project-static.png"style="border:none" alt="Post a Project" /></a>
      <? endif ?>
    </td>
  </tr>

  <tr>
    <td bgcolor="#dfdfdf" height="30" style="font-size:18px; font-weight:bold; font-family: Arial, sans-serif; padding-left: 0.5em;"><h2 style="margin: 0.2em;">Recent Design Contests</h2></td>
  </tr>
  <tr>
    <td style="padding-top:20px">
      <table>
        <? $title = '<tr>' ?>
        <? $desc = '<tr>' ?>
        <? $imageTab = '<tr>' ?>
        <? $winnerDesc = '<tr>' ?>
        <? foreach( $contests as $contest ): ?>
          <? $project = $this->project->load($contest) ?>
            <? $title=$title.'<td align="center" style="font-family: Arial, sans-serif">
              <a href="http://www.hiretheworld.com/designtourney/project/' . url_title($project->name) . '/entries/' . $project->id.'?c='.$campaignCode.'" style="color:#0978be; text-decoration:none; font-weight:bold">'.$project->name.'</a></td>' ?>
              <? $desc=$desc.'<td align="center" style="font-family: Arial, sans-serif">$'.$project->combinedPrizeAmounts()." ".$project->type()." Design Contest with ".$project->numberOfEntries()." designs</td>" ?>
              <? $entry = $project->getUniqueEntries(1); ?>
              <? $winner = $entry[0]->user_name; ?>
              <? $entry = $entryObject->load($entry[0]); ?>
               <? $container = $this->config->item('container_bucket'); ?>
               <? $image = get_link('htw', 'dt-contest-entries/thumbs/'.$entry->name()); ?>
               <? $imageTab=$imageTab.'<td align="center" style="font-family: Arial, sans-serif">
               <a class="image_preview" href="http://www.hiretheworld.com/designtourney/project/'.url_title($project->name).'/'.$project->id.'?c='.$campaignCode.'">
                <img src="'.$image.'" width ="200" height ="200" alt="Winner!"style="border:none" />
               </a></td>' ?>
               <? $winnerDesc=$winnerDesc.'<td align="center" style="font-family: Arial, sans-serif">Winning Entry by <a href="http://www.hiretheworld.com/profile/'.$winner .'?c='.$campaignCode.'" style="color:#0978be">'.$winner.'</a></td>' ?>
        <? endforeach ?>
        <?= $title.'</tr>' ?>
        <?= $desc.'</tr>' ?>
        <?= $imageTab.'</tr>' ?>
        <?= $winnerDesc.'</tr>' ?>
      </table>
    </td>
  </tr>
  <tr>
    <td align="right" style="padding-top:20px; padding-bottom:20px">
      <? if($target=='freelancer'): ?>
        <a href='http://www.hiretheworld.com/browse/Design-Contests~(ALL-DESIGN)?c=<?=$campaignCode?>'><img src="http://www.hiretheworld.com/application/images/browse-contests-static.png" style="border:none" alt="Browse Contests" /></a>
      <? else: ?>
        <a href='http://www.hiretheworld.com/designtourney/projects/new?c=<?=$campaignCode?>'><img src="http://www.hiretheworld.com/application/images/design-contest-static.png" style="border:none" alt="Start a Design Contest" />
      <? endif ?>
    </td>
  </tr>

</table>