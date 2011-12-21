<? if(!isset($comments)): ?>
  <? $comments = $this->comment->application( $application ) ?>
<? endif ?>
<div class="interview-thread">
  <? foreach($comments as $comment): $comment = $commentObject->load($comment); ?>

    <div class="comment append-bottom">
      <? // User's name colour and text ?>
  		<? 
        $author = $comment->author();
        $ownMessage = ( $author->id == $this->auth_user->id );

        if( $this->auth_user->isAdministrator() )
        {
          $authorText = $author->_html->user_name;
          
          if( $job->owner()->id == $author->id )
            $colourClass = 'employer';
          elseif( $author->id == $application->provider_id )
            $colourClass = 'contractor';
          elseif( $author->isAdministrator() )
            $colourClass = 'admin';
        }
        elseif( $ownMessage )
        {
          $colourClass = 'owner';
          $authorText = 'You';
        }
        elseif( $author->isAdministrator() )
        {
          $colourClass = 'admin';
          $authorText = $authorText = $author->_html->displayName(false).' (Administrator)';
        }
        else
        {
          $colourClass = 'respondent';
          $authorText = $author->_html->displayName(false);
        }
      ?>

      <div class="sender owner <?= $colourClass ?>">
        <?= $authorText ?> said (<?= format($comment->date) ?>):
      </div>

      <div class="">
        <?= nl2br($comment->_html->body) ?>
      </div>

      <? if( $comment->file()->exists() ): ?>
        <div class="">
          <a href="<?= $comment->file()->link() ?>" title="Download <?=$comment->file()->name ?>" id = "comment-file" class = "icon-download" target = "_blank">Download <?= $comment->file()->name ?></a>
        </div>
      <? endif ?>
    </div>
  <? endforeach ?>
</div>
<div id="ajax-loader-local" class="noprint hidden">
  <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
</div>
