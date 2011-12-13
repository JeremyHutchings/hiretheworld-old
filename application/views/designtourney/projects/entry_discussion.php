<div class="content">
  <div id="container">
  <? if($this->auth_user->loggedIn() and ($this->auth_user->owns($project) or $this->auth_user->id == $designer->id)): ?>
    <!-- project description and comment part -->
    <? if( isset($single_entry) ): ?>
      <input type="hidden" name="entry_number" value="<?= $entry->number ?>" />
    <? endif ?>
    <input type="hidden" id="current_sorter" />
    <hr />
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
        <div class="span-24">
          <form id="formcomment-form" action="<?= site_url('designtourney/design/add/comment') ?>" method="post">
            <?= form_textarea('body', '', 'class="span-23 chat box"') ?>
            <?= form_hidden('project_id',$project->id) ?>
            <?= form_hidden('user_id',$this->auth_user->id) ?>
            <?= form_hidden('designer_id',$designer->id) ?>
            <?= form_hidden('entry_id',$entry->id) ?>
            <div class="span-23 prepend-small prepend-top align-right append-bottom last">
              <a class="btn-post-comment action" href="#">Submit</a>
            </div>
            </form>
        </div>
      <? endif ?>
      <div class="span-24 comments">
        <? foreach($comments as $comment): ?>
          <? if ($comment->deleted == 0 || ($comment->deleted == 1 && $this->auth_user->isAdministrator())): ?>
              <? $toGrey = ($comment->deleted == 1) ? 'background-color: #E8E8E8' : ''; ?>
              <? $comment = $commentObject->load($comment); ?>
            <? if ($comment->author()->owns($project, true)): ?>
              <div class="span-24 comment owner">
            <? else: ?>
              <div class="span-24 comment">
            <? endif ?>
              <div class="comment-avatar">
                <a rel="author" href="<?= site_url('profile/'.$comment->author()->_uri->user_name.'/') ?>"><img src="<?= $comment->author()->avatar() ?>" alt="Avatar of <?= $comment->author()->_html->user_name ?>" /></a>
                <? $badge = $comment->author()->htwApproved(); ?>
                <? if ($badge): ?>
                  <img src="<?= $badge->small_url(); ?>" class="approval_badge"/>
                  <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
                <? endif ?>
              </div>
              <div class="span-21 last box <?= ($comment->user_id == $project->owner_id)? 'owner': '' ?>" style="<?= $toGrey ?>">
                <div class="span-19" id="comment-header">
                  <? $profile = ($comment->author()->owns($project)) ? 'employer-profile' : 'freelancer-profile' ?>
                  <? $label= '' ?>
                  <? $highlight = '' ?>
                  <? $label_text = '' ?>
                  <? if ($comment->author()->owns($project, true)): ?>
                    <? $label = 'holder-label' ?>
                    <? $highlight = 'holder-highlight' ?>
                    <? $label_text = 'CONTEST HOLDER' ?>
                  <? endif ?>
                  <? if ($comment->author()->isAdministrator()): ?>
                    <? $label = 'admin-label' ?>
                    <? $highlight = 'admin-highlight' ?>
                    <? $label_text = 'ADMIN' ?>
                  <? endif ?>
                  <? if ($this->auth_user->owns($comment, true)): ?>
                    <? $label = 'commenter-label' ?>
                    <? $highlight = 'commenter-highlight' ?>
                    <? $label_text = 'YOU' ?>
                  <? endif ?>

                  <a  rel="author" href="<?= site_url($profile.'/'.$comment->author()->_uri->user_name.'/') ?>" class="<?= $highlight ?>"><?= $comment->author()->_html->user_name ?></a>
                  <? if ($label_text != ''): ?>
                    <span id="<?= $label ?>"><?= $label_text ?></span>
                  <? endif ?>
                  <p class="comment-time"><?= dateTime($comment->date)?> </p>
                </div>
                <? if( $this->auth_user->owns($comment) ): ?>
                  <div class="span-2 last">
                  <a href="<?= site_url('designtourney/comments/delete/'.$comment->id) ?>" class="icon-delete" title="delete">Delete</a>
                  </div>
                <? endif ?>
                <hr />
                <div class="span-21">
                  <? $entry_numbers = $comment->entry_numbers(); ?>
                  <? $entries = $project->getEntryByNumber($entry_numbers); ?>
                  <? $usernames = $comment->usernames(); ?>
                  <? $users = $project->getValidUsers($usernames); ?>
                  <?= nl2br(username_urls(entry_urls(auto_link($comment->_html->body,'url',true), $entries), $users)) ?>
                </div>
              </div>
            </div>
          <? endif ?>
        <? endforeach ?>
      </div>
    </div>
  <? endif ?>
  </div>
</div>
