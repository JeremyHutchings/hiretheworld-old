<div class="content">
  <div id="container">
  <? if($this->auth_user->loggedIn() and ($this->auth_user->owns($project) or $this->auth_user->id == $designer->id)): ?>
    <!-- project description and comment part -->
    <? if( isset($single_entry) ): ?>
      <input type="hidden" name="entry_number" value="<?= $entry->number ?>" />
    <? endif ?>
    <input type="hidden" id="current_sorter" />

      <hr />
      <div class="span-24 last">
        <div class="span-16 pad-projectDiscussion-title">
          <? if( $this->auth_user->owns($project) ): ?>
          <strong class="font-dark">Private Discussion with Designer</strong>
          <? else: ?>
          <strong class="font-dark">Private Discussion with Contest Holder</strong>
          <? endif ?>
        <strong class="prepend-small hint"> Use # to tag an entry (eg. #112), or @ to tag a user (eg. @username)</strong>
          </div>
        <div class="span-5 prepend-3 last font-dark padding-dropDown">
          Show <?= form_dropdown('comment_sorter',array("desc"=>"newest first","asc"=>"oldest first","ph"=>"only project holder")) ?>
        </div>
      </div>
      <? if( $this->auth_user->loggedIn() ): ?>
        <div class="span-24 last">
          <form id="formcomment-form" action="<?= site_url('designtourney/design/add/comment') ?>" method="post">
            <?= form_textarea('body', '', 'class="span-24"') ?>
            <?= form_hidden('project_id',$project->id) ?>
            <?= form_hidden('user_id',$this->auth_user->id) ?>
            <?= form_hidden('designer_id',$designer->id) ?>
            <?= form_hidden('entry_id',$entry->id) ?>
            <div class="span-24 prepend-top align-right append-bottom last">
              <a class="btn-post-comment action" href="#">Submit</a>
            </div>
            </form>
        </div>
      <? endif ?>
      <div class="span-24 last comments">
        <? foreach($comments as $comment): ?>
          <?
            $comment = $commentObject->load($comment);
          ?>
          <div class="span-23 last box comment <?= ($comment->user_id == $entry->project()->owner_id)? 'owner' : '' ?>">
            <div class="span-5 comment-profile-box" id="discussion">
              <div class="span-5">
                <a rel ="author" href="<?= site_url('profile/'.$comment->author()->_uri->user_name.'/') ?>" class="font-blue font-small"><?= $comment->author()->_html->user_name?></a>
                <p><? print time_elapsed($comment->getUnixTime()->date) . ' ago' ?> </p>
              </div>
              <div class="span-5">
                <a href="<?= site_url('profile/'.$comment->author()->_uri->user_name.'/') ?>" class="font-blue"><img src="<?= $comment->author()->avatar() ?>" alt="Avatar of <?= $comment->author()->_html->user_name ?>" /></a>
                <? $badge = $comment->author()->htwApproved(); ?>
                <? if ($badge): ?>
                  <img src="<?= $badge->url(); ?>" class="approval_badge"/>
                  <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
                <? endif ?>
              </div>
            </div>
            <div class="span-15 append-bottom">
              <? $entry_numbers = $comment->entry_numbers(); ?>
              <? $entries = $project->getEntryByNumber($entry_numbers); ?>
              <? $usernames = $comment->usernames(); ?>
              <? $users = $project->getValidUsers($usernames); ?>
              <?= nl2br(username_urls(entry_urls(auto_link($comment->_html->body,'url',true), $entries), $users)) ?>
            </div>
            <? if( $this->auth_user->owns($comment) ): ?>
              <div class="span-2 last">
                <a href="<?= site_url('designtourney/comments/delete/'.$comment->id) ?>" title="delete">delete</a>
              </div>
            <? endif ?>
          </div>
        <? endforeach ?>
      </div>
    </div>
  <? endif ?>
  </div>
</div>
