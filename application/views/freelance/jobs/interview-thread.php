<div class="span-12 last interview-thread">
  <? if(!isset($comments)): ?>
    <? $comments = $this->comment->application( $application ) ?>
  <? endif ?>
  <? if( count($comments) == 0 ): ?>
        <div class="span-12 prepend-small2 append-small">
        <?
          if($this->auth_user->owns($job))
            if($application->is('hired'))
              echo '<b>There has been no messages sent yet. Ask any questions you have by going to the <a href = "'.site_url('freelance/assignments/view/'.$application->assignment()->id.'/').'">contract page</a></b>';
            else
              echo '<b>There has been no messages sent yet. Ask any questions you have by clicking on the box below.</b>';
          else
            echo '<b>If the Employer decides to initiate contact, their message will show here.</b>';
          ?>
        </div>
      
  <? else: ?>   
    
    <? foreach($comments as $comment):
      $comment = $commentObject->load($comment);
      ?>

      <div class="comment span-11 append-bottom">
  		<? $own_message = ($comment->author()->_html->user_name == $this->auth_user->_html->user_name) ?>

      <? if($own_message): ?>
        <div class="sender span-11 owner ">
          You said (<?= format($comment->date) ?>):
        </div>
      <? else: ?>
        <div class="sender span-11 respondent ">
          <?= ($job->owner()->user_name == $this->auth_user->user_name)?' Contractor said ' : 'Employer said ' ?>
          (<?= format($comment->date) ?>):
        </div>
      <? endif ?>
        <div class="span-11 last">
          <?= nl2br($comment->_html->body) ?>
        </div>

        <? if( $comment->file()->exists() ): ?>
        <div class="span-11 last">
          <a href="<?= $comment->file()->link() ?>" title="Download <?=$comment->file()->name ?>" id = "comment-file" class = "icon-download" target = "_blank">Download <?= $comment->file()->name ?></a>
        </div>
        <? endif ?>
      </div>
    <? endforeach ?>
    <? if( !$job->allowMessage($this->auth_user) ): ?>
        <div class="span-12 prepend-small2 append-small">
          <b>Your application status has been changed. If the Employer decides to initiate contact, their message will show here.</b>
        </div>
    <? elseif( $this->auth_user->owns($job) and $application->is('hired') ): ?>
        <div class="span-12 align-center append-bottom">
          <b>You can continue to send messages in the <a href = "<?= site_url('freelance/assignments/view/'.$application->assignment()->id.'/') ?>">contract page</a></b>
        </div>
    <? endif ?>
  <? endif ?>
</div>
<div id="ajax-loader-local" class="noprint hidden">
  <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
</div>
