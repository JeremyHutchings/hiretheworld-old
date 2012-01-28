<? if(!isset($comments)): ?>
  <? $comments = $this->comment->application( $application ) ?>
<? endif ?>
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
        $authorText = $author->_html->displayName(false).' (Administrator)';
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

    <? foreach( $comment->files() as $file ): $file = $fileObject->load( $file ) ?>
      <div class="">
        <td class="t-file">
          <a href="<?= $file->link() ?>" title="Download <?=$file->name ?>" id = "comment-file" class = "icon-download" target = "_blank">Download <?= $file->name ?></a>
        </td>
      </div>
    <? endforeach ?>
  </div>
<? endforeach ?>
