<div id="discussion-board">
  <hr />
    <div class="span-24">
      <div class="span-16">
        <strong class="font-dark board-title">Clarification Board</strong>
        <? if(!$this->auth_user->owns($job)) : ?>
          <?= zenhelp('filter', '<strong>Do:</strong> Ask questions about the details of the project <br /><strong>Don\'t:</strong> Post bids or Contact Information.<br/>Click <a target="_blank" href="https://hiretheworld.zendesk.com/entries/20946367-clarification-board-guildelines" rel="info">here</a> for more about the Clarification Board.') ?>
        <? else : ?>
          <?= zenhelp('filter', 'The Clarification Board is for prospective applicants to ask questions about your project before applying.') ?>
        <? endif ?>
      </div>
    </div>
    <div>
    <? if(!$this->auth_user->owns($job)) : ?>
      <p>Use the Clarification Board to post questions to the employer about this job.&nbsp;  <strong>Do not post bids or contact information.</strong></p>
    <? endif ?>
    </div>
  <? if( $this->auth_user->loggedIn() && $job->isVisible($this->auth_user) && $job->is('open') ): ?>
    <div class="span-24">
      <form id="formcomment-form" action="<?= site_url('freelance/comments/add') ?>" method="post">
        <?= form_textarea('body', '', 'class="span-24 chat box required"') ?>
        <?= form_hidden('job_id',$job->id) ?>
        <?= form_hidden('user_id',$this->auth_user->id) ?>
      <? if( !$this->auth_user->owns($job) or $this->auth_user->isAdministrator() ) : ?>
        <div id="anonymous-checkbox" class="span-21">
          <?= form_checkbox('anonymous','yes', FALSE, 'id="anonymous"') ?>
          <?= form_label('Post anonymously?','anonymous') ?>
          <?= zenhelp('anonymous', 'Ask questions without revealing who you are to the employer. These comments will pass through a moderation process to ensure they follow <a target="_blank" href="https://hiretheworld.zendesk.com/entries/20946367-clarification-board-guildelines" rel="guidelines">HiretheWorld guidelines</a>.') ?>
          <span id="notapp">
            <?= form_checkbox('notapp','yes', FALSE, 'id="notapp" class="checkbox required"') ?>
            <?= form_label('This is not an application, this is a general question about this job. [REQUIRED] ','notapp', FALSE, 'class="red"') ?>
            <?= zenhelp('notapp', 'The intent of the Clarification Board is to be able to ask questions about the job to the employer, not to send in or inquire about an application.') ?>
          </span>
        </div>
      <? endif ?>
      <div id="discussion_rules" class="span-20">
        <p>Use this discussion to communicate professionally and positively with the employer about the project. Any concerns or complaints should be sent to HiretheWorld staff through the <a href="http://hiretheworld.zendesk.com/anonymous_requests/new" title="Help Center" target="_blank">Help Center</a> or through support@hiretheworld.com</p>
      </div>
      <div class="prepend-small span-3 align-right prepend-top append-bottom last submit-btn">
        <a class="btn-post-comment action" href="#">Submit</a>
      </div>
      </form>
    </div>
  <? elseif ( $this->auth_user->loggedIn() and $job->isVisible($this->auth_user) and $job->is('pending') ) : ?>
    <div class="span-24">
     The Clarification Board will open when this posting has been approved.
    </div>
  <? endif ?>

<? if( !$job->is('pending') ) : ?>
  <!-- COMMENTS -->
  <div class="span-24 comments">
  <? if(count($job_comments) <= 0) : ?>
    <p> No comments yet.</p>
  <? else : ?>
    <? foreach($job_comments as $comment): ?>
      <? $job_commentObject->clear(); $commentModel = $job_commentObject->load($comment); $commentModel->id = $comment->id; ?>
      <?= $this->load->view('jobs/comment', array('commentArray'=>$comment,'job'=>$job, 'reply'=> false, 'thread_id' => $comment->id)) ?>
      <? $replies = $commentModel->getChildren($this->auth_user->isAdministrator());
        if(count($replies) > 0) :
            foreach($replies as $reply) : ?>
             <?= $this->load->view('jobs/comment', array('commentArray'=>$reply, 'parent'=>$comment, 'job'=>$job,'reply'=>true, 'thread_id' => $comment->id)) ?>
           <? endforeach ?>
        <? endif ?>
    <? endforeach ?>
  <? endif ?>
  </div>
  <!-- END COMMENTS -->
<? endif ?>
</div>
