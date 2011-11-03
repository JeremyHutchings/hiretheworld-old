<?= form_hidden('min_prize', $project->minimumPrize()); ?>

  <div class="portalContent winner-form hidden" id="master-winner-form">
  <div class="span 23 append-bottom">
  <p>Are you sure you would like to choose this to be the winner? This action cannot be undone. When you click Confirm, the winner will be announced and will be awarded the prize amount.  If you are sure, please fill out this survey form and confirm your choice of <span id="winner-candidate">&nbsp;</span> as the winner!</p>
  </div>
  <form class="rating-form" method="post" action="<?= site_url('idea-contests/projects/saveWinner') ?>">
    <div class="span-23 last font-dark append-bottom">
      Please select an award to assign to this entry.
      <?= form_dropdown('prize_rank', $prizes, false, 'class="required prize_pick"') ?>
    </div>
    <div class="span-22 last">
      <div class="rate-freelancer">
        <div class="span-22 last">
          <div class="span-22 last">
            <?= form_label('How would you rate the contractor?') ?>
          </div>
          <div class="span-14 prepend-8 last">
            <? foreach( $provider_ratings as $rating ): ?>
              <div class="span-14 last">
                <div class="span-3">
                  <?= _htmltransform($rating->name) ?>:
                </div>
                <div class="span-11 last">
                  <? for( $i=1; $i<=5; $i++ ): ?>
                    <?= form_radio('provider_rating['.$rating->id.']',$i,false,'class="rating required star-form-rating"') ?>
                  <? endfor ?>
                </div>
              </div>
            <? endforeach ?>
          </div>
        </div>
        <div class="span-22 prepend-top last">
          <div class="span-8">
            <?= form_label('Do you have any comments on the contractor?') ?>
          </div>
          <div class="span-14 last">
            <?= form_textarea('comments_for_provider','','class="span-9 last"') ?>
          </div>
        </div>
       </div>
       <? if(count($project->prizes(true)) == 1): ?>
        <div class="span-22 last">
          <div class="span-22 last">
            <?= form_label('How would you rate Hiretheworld.com?') ?>
          </div>
          <div class="span-14 prepend-8 last">
            <? foreach( $site_ratings as $rating ): ?>
              <div class="span-14 last">
                <div class="span-6">
                  <?= _htmltransform($rating->name) ?>:
                </div>
                <div class="span-8 last">
                  <? for( $i=1; $i<=5; $i++ ): ?>
                    <?= form_radio('site_rating['.$rating->id.']',$i,false,'class="rating required star-form-rating"') ?>
                  <? endfor ?>
                </div>
              </div>
            <? endforeach ?>
          </div>
        </div>
        <div class="span-22 prepend-top last">
          <div class="span-8">
            <?= form_label('Do you have any comments on Hiretheworld.com?') ?>
          </div>
          <div class="span-14 last">
            <?= form_textarea('site_comments','','class="span-9 last"') ?>
          </div>
        </div>
      <? endif ?>
      <div class="span-8 prepend-15 prepend-top last append-bottom">
        <ul class="rating-div">
          <a href="#" class="action cancel-winner hidden"> Cancel </a>
          <a href="#" class="action confirm-winner hidden"> Confirm Winner </a>
        </ul>
      </div>
    </div>
    <?= form_hidden('entry_id', $entryObject->id); ?>
    <?= form_hidden('project_id', $project->id); ?>
    <?= form_hidden('first_winner', empty($winners) ? '1' : '0'); ?>

    </form>
</div>
<div class="span-24 entries-list last">
  <? if( isset( $designer ) ): ?>
    <input type="hidden" name="designer_id" value="<?= $designer->id ?>" />
  <? endif ?>
  <? if( $this->auth_user->owns($project) and $project->ended() ): ?>
    <?
      $end_date = strtotime($project->end_date().' + 7 days');
      $end_date = date('Y-m-d H:i:s',$end_date);
      $date = diff( $end_date );
    ?>
    <? if (!$project->winnersSelected()): ?>
      <div class="important prepend-top append-bottom span-24">
        <h1>Pick a Winner</h1>
        <p>Select your winning entries and award the appropriate prize(s). A notification will then be sent to the winning applicant(s) alerting them of your choice!</p>
        <? if( $date ): ?>
          <div class="deadline span-24">
            <p>You have <?= $date->days ?> days, <?= $date->hours ?> hours and <?= $date->minutes ?> minutes to select the winner(s).</p>
          </div>
        <? endif ?>
      </div>
    <? elseif (!$project->status('Complete') ): ?>
      <div class="important prepend-top append-bottom span-24">
        <h1>Waiting on Confirmation</h1>
        <p>A notification has been sent to the contest winners. The project will be complete as soon as the contest winners read their notification and confirm their winnings!</p>
      </div>
    <? endif ?>
  <? elseif ($project->status('Complete') ): ?>
    <div class="important prepend-top append-bottom span-24">
      <p>This contest has ended. <?= $project->owner()->_html->displayName(); ?> has chosen the winner and the prize has been awarded.  Thank you to all who participated! </p>
    </div>
  <? endif ?>
</div>


<div id="text-entries" class="span-24">
<?
  if ($this->auth_user->designedFor($project)) {
    $entries = $project->entries(null, 1, 'dt_entries.deleted = 0', null, $this->auth_user);
  } elseif ($this->auth_user->owns($project)) {
    $entries = $project->entries(NULL,NULL);
  } else {
    $entries = $project->getAllEntries();
  }
?>
<div class="container prepend-top" id="approve-pitches">
<? if($project->numberofEntries()> 0):?>
  <? if($this->auth_user->designedFor($project) || $this->auth_user->owns($project)):?>
  <div class="span-24 prepend-top last">
    <div class="span-24 align-right append-bottom">
      <input type="hidden" id="current_filter" />
      <div class="span-4 last left font-dark">
        Show <?= form_dropdown('entry_filter',array("all"=>"All","r"=>"Rated","ur" =>"Unrated")) ?>
      </div>

      <div class="span-5 last left font-dark">
          Order By <?= form_dropdown('entry_sorter',array("hr" =>"Highest Rated", "lr" =>"Lowest Rated", "desc"=>"Newest First","asc"=>"Oldest First")) ?>
      </div>
      <? /*
      <a href="#" class="action hidden" id="exp">Expand All<img src="/application/images/icon-expand-white.png" class="expand-icon"/></a>
      <a href="#" class="action" id="col">Collapse All<img src="/application/images/icon-collapse-white.png" class="collapse-icon"/></a>
      */ ?>
    </div>
  </div>
  <? endif ?>
  <? endif ?>
  <div class="span-24">
    <? if ($project->numberofEntries() == 0): ?>
    <div class="important prepend-top append-bottom span-24">
      <p>There are no entries yet!</p>
    </div>
    <? endif ?>
    <?
      foreach ($entries as $entry):
        $entryObject = $entryObject->load($entry);
        $prevWinner = 0;
        foreach ($winners as $winner):
          $projectWinnerObject = $projectWinnerObject->load($winner);
          if ($entryObject->designer()->owns($projectWinnerObject->entry())):
            $prevWinner = 1;
          endif;
        endforeach;
    ?>

    <div class="<?= ($this->auth_user->owns($entryObject) && $entryObject->isWinner() && $entryObject->winner()->requiresRating() and !$this->auth_user->rated($entryObject->winner(), 'site', 'idea_contests')) ? 'span-24 portalBlock pitch_frame winner-frame' : 'span-24 portalBlock pitch_frame' ?>" id="<?= $entryObject->id ?>" <?= ( $this->auth_user->owns($project) ) ? 'entry-rating="'. $entryObject->rating . '"' : '' ?>>
      <div class= <?= ($this->auth_user->owns($entryObject) && $entryObject->isWinner() && $entryObject->winner()->requiresRating() and !$this->auth_user->rated($entryObject->winner(), 'site', 'idea_contests')) ? '"portalHeader winner-header"' : '"portalHeader"' ?>>
        <ul class= <?= ( $entryObject->isWinner() and ( $this->auth_user->owns($project) or $this->auth_user->owns($entryObject) ) )?'"left-items winner"':'"left-items"' ?>>
          <div class=<?= ($entryObject->isWinner() and ($this->auth_user->owns($project) or $this->auth_user->owns($entryObject)) )?'"contest-winner"':'"contest-winner hidden"' ?>>
                <img id="winner-ribbon" src="<?= site_url('application/images/idea-contest-winner.png') ?>">
          </div>
              <li class="entry-num"> <span> # <?= $entry->number ?> </span></li>
              <li class="entry-date"> <span> Submitted <?= date('M d, Y H:i a', strtotime($entry->date)) ?> by: </span></li>
              <li class="entry-user"> <a href="<?= HTW.'freelancer-profile/'.$entryObject->designer()->_html->user_name.'/' ?>" title="view <?= $entryObject->designer()->_html->user_name ?>'s profile"><?= $entryObject->designer()->_html->user_name ?> </a> </li>
              <? if ($entryObject->designer()->address()->country()->_html->name != ''): ?>
              <li class="country-div" title="<?= $entryObject->designer()->address()->country()->_html->name ?>"> <img src="<?= site_url('application/images/flags/'.$entryObject->designer()->address()->country()->_uri->flag()) ?>" alt="Flag of <?= $entryObject->designer()->address()->country()->_html->flag() ?>" /></li>
              <? endif ?>
          </ul>
        <? if ($this->auth_user->owns($project) and !$entryObject->deleted): ?>
          <div class="header-right">
            <ul>
                <li><a href="<?=site_url('idea-contests/entries/view/'.$entry->id)?>" class="entry-discussion-link">(view entry discussion)</a></li>
                  <? if( $entryObject->isWinner() ): ?>
                    <li class="far-right">
                      <img src="<?= site_url('application/images/stars/stars-idea-5.png') ?>" />
                    </li>
                  <? else: ?>
                  <li class="far-right">
                    <span class="simplerating" data-rating="<?= $entryObject->rating?>">
                        <? for( $i=0; $i<5; $i++ ): ?>
                          <div></div>
                        <? endfor ?>
                    </span>
                  </li>
                  <? endif ?>
                  <? if (!$entryObject->isWinner() and !$project->winnersSelected() and !$entryObject->deleted and $project->ended() and !$project->status('Complete')): ?>
                  <ul class="winner-buttons">
                    <a href="#" class="action pick-winner"> Pick a Winner </a>
                      <a href="#" class="action cancel-winner hidden"> Cancel </a>
                    <a href="#" class="action confirm-winner hidden"> Confirm Winner </a>
                  </ul>
                  <? endif ?>

              </li>
            </ul>
          </div>

          <? elseif ($this->auth_user->owns($entryObject) and !$entryObject->deleted): ?>
          <div class="header-right">
          <ul>
            <li>
              <a href="<?=site_url('idea-contests/entries/view/'.$entry->id)?>" class="entry-discussion-link">(view entry discussion)</a>
            </li>
            <? if (!$entry->deleted and !$entryObject->isWinner()): ?>
            <li>
              <div class="span-2 last" onClick="return confirm('Are you sure you wish to delete this entry?')">
                <a href="<?= site_url('idea-contests/entries/delete/'.$entry->id) ?>" title="delete">delete</a>
              </div>
            </li>
           <li class="far-right">
              <img src="<?= site_url('application/images/stars/stars-idea-' . $entryObject->rating . '.png') ?>" />
            </li>
            <? endif ?>
          </ul>
          </div>
          <? endif ?>
          </div>
          <? if ($this->auth_user->owns($entryObject) or $this->auth_user->owns($project) or $this->session->userdata('canVote'.$project->id) ): ?>
            <? if ( !$entryObject->deleted ): ?>
            <div class= <?= ($entryObject->isWinner() and $entryObject->winner()->requiresRating() and $this->auth_user->owns($entryObject) and !$this->auth_user->rated($entryObject->winner(), 'site', 'idea_contests'))? '"portalContent winner-body"': '"portalContent"' ?>>
                <div class= <?= ($entryObject->isWinner() and ( $this->auth_user->owns($project) or $this->auth_user->owns($entryObject) ) )?'"description-body winner"':'"description-body add-bottom"' ?>>
                  <div class= <?= ($entryObject->isWinner() and !$entryObject->winner()->requiresRating() and $this->auth_user->owns($entryObject))? '"excerpt hidden"' : '"excerpt"' ?>"">
                    <? /* if (strlen(_htmltransform($entry->description)) > 120): ?>
                    <?= excerpt(_htmltransform($entry->description),120); ?> ...
                    <a href="#" class="show-more">( read more )</a>
                    <? else: */ ?>
                    <?= _htmltransform($entry->description) ?>
                    <? // endif ?>
                  </div>
                  <span class= <?= ($entryObject->isWinner() and !$entryObject->winner()->requiresRating() and $this->auth_user->owns($entryObject))? '"full-body"' : '"full-body hidden"' ?>>
                    <?= _htmltransform($entry->description) ?>
                  </span>
                  </div>
              </div>
            <? /*
            <a href="#" class= <?= ($entryObject->isWinner() and $entryObject->winner()->requiresRating() and $this->auth_user->owns($entryObject) and !$this->auth_user->rated($entryObject->winner(), 'site', 'idea_contests') or (strlen(_htmltransform($entry->description)) < 120))? '"expand-link hidden"' : '"expand-link"'?>>expand </a> */ ?>
            <? else: ?>
              <div class="portalContent" >
                <div class="description-body add-bottom">
                 <div class= "excerpt" style="color: grey; font-style:italic">
                  <?= "[this entry has been withdrawn]" ?>
                 </div>
                </div>
              </div>
            <? endif ?>
          <? endif ?>
          <? if ($this->auth_user->owns($entryObject) && $entryObject->isWinner() && $entryObject->winner()->requiresRating() && !$this->auth_user->rated( $entryObject->winner(), 'site', 'idea_contest' ) ): ?>
            <? if (!isset($feedback_loaded)): $feedback_loaded = true ?>
              <? $this->load->view('idea-contests/entries/feedback.php') ?>
            <? endif ?>
          <? endif ?>
            <?= form_hidden('prevWinner', $prevWinner); ?>
          </div>
        <? endforeach ?>
      </div>
  </div>
</div>
