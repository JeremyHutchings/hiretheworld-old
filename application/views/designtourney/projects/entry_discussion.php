<div class="content contest">
  <div id="container">
    <? if($this->auth_user->loggedIn() and ($this->auth_user->owns($project) or $this->auth_user->id == $designer->id)): ?>
      <!-- project description and comment part -->
      <? if( isset($single_entry) ): ?>
        <input type="hidden" name="entry_number" value="<?= $entry->number ?>" />
      <? endif ?>
      <input type="hidden" id="current_sorter" />
      <hr />

      <div class="row contest comments-v2">
        <a name="comment-area"></a>
        <input type="hidden" id="current_sorter" value="desc"/>
        <div class="span-full">
          <? if( $this->auth_user->loggedIn() ): ?>
            <div class="span-24">
              <div class="span-16 pad-projectDiscussion-title">
                <? if( $this->auth_user->owns($project) ): ?>
                <strong class="font-dark">Private Discussion with Designer</strong>
                <? else: ?>
                <strong class="font-dark">Private Discussion with Contest Holder</strong>
                <? endif ?>
              <strong class="prepend-small hint"> Use # to tag an entry (eg. #112), or @ to tag a user (eg. @username)</strong>
                </div>
              <div class="span-7 prepend-small align-right last font-dark padding-dropDown">
                Show <?= form_dropdown('comment_sorter',array("desc"=>"newest first","asc"=>"oldest first","ph"=>"only contest holder")) ?>
              </div>
            </div>
            <?= $this->load->view('comments/form', array(
                  'assets' => $assets,
                  'system_project_id' => $entry->project()->project_get_project_id(),
                  'employer_id' => $entry->project()->owner_id,
                  'freelancer_id' => $entry->designer_id,
                  'template' => "Regarding Entry #$entry->number: ",
            )); ?>
          <? endif ?>
          <div class="comments">
            <div class="comment-thread comments-translate-you">
              <?= $this->load->view('comments/list'); ?>
            </div>
          </div>
        </div>
      </div>

    <? endif ?>
  </div>
</div>
