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
      <div class="span-10">
        <strong class="font-dark">Entry Discussion</strong>
      </div>
      <div class="span-5 prepend-7 last font-dark">
        Show <?= form_dropdown('comment_sorter',array("desc"=>"newest first","asc"=>"oldest first","ph"=>"only project holder")) ?>
      </div>
    </div>
    <div class="span-24 last comments prepend-top">
      <? foreach($comments as $comment): ?>
        <?
          $comment = $commentObject->load($comment);
        ?>
        <div class="span-23 last box comment <?= ($comment->user_id == $entry->project()->owner_id)? 'owner' : '' ?>">
          <div class="span-5 comment-profile-box" id="discussion">
            <div class="span-5">
              <a href="<?= HTW.'profile/'.$comment->author()->user_name.'/' ?>" class="font-blue font-small"><?= $comment->author()->user_name?></a>
              <p><? print time_elapsed($comment->getUnixTime()->date) . ' ago' ?> </p>
            </div>
            <div class="span-5">
              <a href="<?= HTW.'profile/'.$comment->author()->user_name.'/' ?>" class="font-blue"><img src="<?= $comment->author()->avatar() ?>" alt="Avatar of <?= $comment->author()->user_name ?>" /></a>
              <? if ($comment->author()->htwApproved()): ?>
                <img src="<?= $comment->author()->htwApprovedBadge()->url(); ?>" class="approval_badge"/>
                <span class="approval_badge_tooltip"><?= $comment->author()->htwApprovedBadge()->description ?></span>
              <? endif ?>
            </div>
          </div>
          <div class="span-15 append-bottom">
            <?= nl2br(auto_link($comment->body,'url',true)) ?>
          </div>
          <? if( $this->auth_user->owns($comment) ): ?>
            <div class="span-2 last">
              <a href="<?= HTW.'idea-contests/comments/delete/'.$comment->id ?>" title="delete">delete</a>
            </div>
          <? endif ?>
        </div>
      <? endforeach ?>
    </div>

    <? if( $this->auth_user->loggedIn() ): ?>
      <div class="span-24 last">
        <form id="formcomment-form" action="<?= HTW.'idea-contests/design/add/comment' ?>" method="post">
          <?= form_textarea('body') ?>
          <?= form_hidden('project_id',$project->id) ?>
          <?= form_hidden('user_id',$this->auth_user->id) ?>
          <?= form_hidden('designer_id',$designer->id) ?>
          <?= form_hidden('entry_id',$entry->id) ?>
          <div class="span-22 align-right last prepend-top">
            <a class="btn-post-comment action large" href="#">Submit</a>
          </div>
        </form>
      </div>
    <? endif ?>
  </div>
<? endif ?>
</div>
</div>
