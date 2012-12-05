<!-- project description and comment part -->
<? if( !$project->winnersSelected() or $this->auth_user->isAdministrator() ): ?>
  <input type="hidden" id="current_sorter" />
  <hr />
  <? if( $this->auth_user->loggedIn() ): ?>
    <div class="row">
      <div class="span-full">
          <div class="discussion-title">
            <strong class="font-dark">Project Discussion</strong>
            <small class="prepend-small hint"> Use # to tag an entry (eg. #112), or @ to tag a user (eg. @username)</small>
            <?= zenhelp('filter', 'Feel free to clarify any information from the contest brief and ask questions that might help you meet the contest holder\'s expectations.') ?>
          </div>
          <!-- <div class="pull-right padding-dropDown">
            Show <?= form_dropdown('comment_sorter',array("desc"=>"newest first","asc"=>"oldest first","ph"=>"only contest holder")) ?>
          </div> -->
      </div>
    </div>
  <? endif ?>
  <? // the following condition is forced to 1 because we're not sure if we want to show comments or not after a contest closes ?>
  <? if (1 || $this->auth_user->loggedIn() || (!$project->ended())): ?>

    <div class="row contest comments-v2">
      <a name="comment-area"></a>
      <input type="hidden" id="current_sorter" value="desc"/>
      <div class="span-full">
        <? if( $this->auth_user->loggedIn() ): ?>
          <div id="discussion_rules">
            <? if( $this->auth_user->owns($project) ): ?>
              <p>This is a public discussion with all of the designers in your contest. If you would like to speak privately with a designer, or about a specific design, click on an entry to find a private chat box.</p>
            <? else: ?>
              <p>This discussion is to communicate professionally and positively with the contest owner and other designers.<br /> If you wish to report a copied design, <a href="<?= site_url('designtourney/projects/registerComplaint/'.$project->id) ?>">click here</a>. <br />For all other issues, please utilize our <a href="http://help.hiretheworld.com" target="_blank">Help Center</a>.</p>
            <? endif ?>
          </div>
          <?= $this->load->view('comments/form', array(
                'assets' => $assets,
                'system_project_id' => $project->project_get_project_id(),
                'employer_id' => $project->owner_id
           )) ?>
        <? endif ?>
        <div class="comments">
          <div class="comment-thread comments-translate-you">
            <?= $this->load->view('comments/list'); ?>
          </div>
        </div>
      </div>
    </div>

  <? endif ?>
<? endif ?>
