<table>
    <tr>
      <td style="padding-bottom:20px">
      <table><tr>
      <td width="500" style=" font-family: Arial, sans-serif">
        Hi *|MMERGE4|*,
        <p>
          It's been a while, but we're back this month with amazing new features, highlighting recent contests and projects, and our hottest freelancers!
        </p>
        <p>Thanks,<br/>
          HiretheWorld team</p>
      </td>
      <td bgcolor="#dfdfdf">
      <table border="0" cellpadding="10" cellspacing="0"> <tr><td bgcolor="#fafafa" height="130" style=" font-family: Arial, sans-serif">
      <p style="font-weight:bold; margin-top:20; line-height:0%;">In This Newsletter:</p>
      <p>New Features</p>
      <p>Recent Design Contests</p>
      <p>Recent Projects</p>
      </td></tr></table></td>
      </tr></table>
      </td>
    </tr>
      <tr>
        <td bgcolor="#dfdfdf" height="30" style="font-size:18px; font-weight:bold; font-family: Arial, sans-serif" >New Features</td>
      </tr>
      <tr><td>
        <table cellpadding="10"><tr>
          <td>
            <a href="#?c=<?=$campaignCode?>" style="border:none"><img src="http://www.hiretheworld.com/application/images/activate-contractor-images-1-short.png" alt="" width="280" height="170" /></a>
          </td>
            <td style=" font-family: Arial, sans-serif">
              <h3>Manage Applicants Even Easier</h3>
              <p>
                With completely revamping our process for hiring freelancers, we've made some major improvements in our goal to make using HiretheWorld as easy and efficent as possible.
              </p>
              <p><a href="#?c=<?=$campaignCode?>" style="color:#0978be; text-decoration:none">Learn More</a></p>
            </td></tr>
        </table>
      </td></tr>
      <tr>
        <td bgcolor="#dfdfdf" height="30" style="font-size:18px; font-weight:bold; font-family: Arial, sans-serif"> Recent Design Contests</td>
      </tr><tr><td style="padding-top:20px">
      <table>
      <? $title = '<tr>' ?>
      <? $desc = '<tr>' ?>
      <? $imageTab = '<tr>' ?>
      <? $winnerDesc = '<tr>' ?>
      <? foreach( $contests as $contest ): ?>
        <? $project = $this->project->load($contest) ?>
          <? $title=$title.'<td align="center" style=" font-family: Arial, sans-serif">
            <a href="http://www.hiretheworld.com/designtourney/project/' . url_title($project->name) . '/entries/' . $project->id.'?c='.$campaignCode.'" style="color:#0978be; text-decoration:none; font-weight:bold">'.$project->name.'</a></td>' ?>
            <? $desc=$desc.'<td align="center" style=" font-family: Arial, sans-serif">$'.$project->combinedPrizeAmounts()." ".$project->type()." Design Contest with ".$project->numberOfEntries()." designs</td>" ?>
            <? $entry = $project->getUniqueEntries(1); ?>
            <? $winner = $entry[0]->user_name; ?>
            <? $entry = $entryObject->load($entry[0]); ?>
             <? $container = $this->config->item('container_bucket'); ?>
             <? $image = get_link('htw', 'dt-contest-entries/thumbs/'.$entry->name()); ?>
             <? $imageTab=$imageTab.'<td align="center" style=" font-family: Arial, sans-serif">
             <a class="image_preview" href="http://www.hiretheworld.com/designtourney/project/'.url_title($project->name).'/'.$project->id.'?c='.$campaignCode.'">
              <img src="'.$image.'" width ="200" height ="200" alt="Winner!"style="border:none"/>
             </a></td>' ?>
             <? $winnerDesc=$winnerDesc.'<td align="center" style=" font-family: Arial, sans-serif">Winning Entry by <a href="http://www.hiretheworld.com/profile/'.$winner .'?c='.$campaignCode.'" style="color:#0978be">'.$winner.'</a></td>' ?>
      <? endforeach ?>
      <?= $title.'</tr>' ?>
      <?= $desc.'</tr>' ?>
      <?= $imageTab.'</tr>' ?>
      <?= $winnerDesc.'</tr>' ?>
      </table>
      </td></tr>
      <tr><td align="right" style="padding-top:20px; padding-bottom:20px">
        <? if($target=='freelancer'): ?>
          <a href='http://www.hiretheworld.com/browse/Design-Contests~(ALL-DESIGN)?c=<?=$campaignCode?>'><img src="http://www.hiretheworld.com/application/images/browse-contests-static.png" style="border:none" alt="Browse Contests"/></a>
        <? else: ?>
          <a href='http://www.hiretheworld.com/designtourney/projects/new?c=<?=$campaignCode?>'><img src="http://www.hiretheworld.com/application/images/design-contest-static.png" style="border:none" alt="Start a Design Contest"/>
        <? endif ?>
      </td></tr>
      <tr>
        <td bgcolor="#dfdfdf" height="30" style="font-size:18px; font-weight:bold; font-family: Arial, sans-serif">Recent Projects</td>
      </tr>
      <tr>
        <td style=" font-family: Arial, sans-serif"><p>
        <? if($target=='freelancer'): ?>
          Checkout who's making money on HiretheWorld:
        <? else: ?>
          Check out these recent projects posted on HiretheWorld:
        <? endif ?>
        </p></td>
      </tr>
      <? $rowColor = 0 ?>
     <? foreach( $jobs as $job ): ?>
     <? $jobObject = $this->job->load($job) ?>
        <tr>
          <td valign="middle" height = "30" bgcolor="<?=($rowColor ? "#ffffff" : "#b0e0ff") ?>" style="font-family: Arial, sans-serif">
            <a href="<?= 'http://www.hiretheworld.com/freelance/jobs/view/'.$jobObject->id ?>?c=<?=$campaignCode?>" style="color:#0978be; text-decoration:none">
            <? if($target=='freelancer'): ?>
              <? $this->user->readFromUsername($job->user_name) ?>
              <? $freelancer = $this->user ?>
              <? $avatar_type = $freelancer->avatar_type ?>
              <? if( $avatar_type == htw_user::$_AVATAR_TYPES['Hiretheworld']): ?>
                <? $pic = get_link('htw', 'avatars/thumbs/'.$freelancer->id.'.png') ?>
              <? else: ?>
                <? $pic = 'https://secure.gravatar.com/avatar/'.md5( strtolower($freelancer->email_address) ).'?s=50&d=mm' ?>
              <? endif ?>
              <?='<img src="'.$pic.'" alt="" width="50" height="50" style="border: 0; vertical-align:middle"/>' ?>
              <?=$freelancer->user_name.' made ' ?>
              <?='$'.$job->total_earned ?>
              <?=' doing '.$jobObject->subcategory()->name.': '.$jobObject->title ?>
            <? else: ?>
              <?= "In ".$jobObject->subcategory()->name.": " ?>
              <? if($jobObject->type() == 'Fixed Budget'): ?>
                <?='$'.$jobObject->budget ?>
              <? else: ?>
                <?= $jobObject->budget() ?>
              <? endif ?>
              <?= " Project with ".$jobObject->numberOfCandidates()." applicants" ?>
              <?= $jobObject->title ?></a>
            <? endif ?>
            </td>
          </tr>
          <? $rowColor = 1-$rowColor ?>
      <? endforeach ?>
      <tr><td align="right" style="padding-top:20px; padding-bottom:20px">
        <? if($target=='freelancer'): ?>
          <a href="http://www.hiretheworld.com/browse/FREELANCE/?c=<?=$campaignCode?>"><img src="http://www.hiretheworld.com/application/images/browse-jobs-static.png"style="border:none" alt="Browse Projects"/></a>
        <? else: ?>
          <a href="http://www.hiretheworld.com/freelance/jobs/create?c=<?=$campaignCode?>"><img src="http://www.hiretheworld.com/application/images/post-project-static.png"style="border:none" alt="Start a Project"/></a>
        <? endif ?>
      </td></tr>
</table>