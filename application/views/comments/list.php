<? foreach($comments as $comment): $comment = $commentObject->load($comment); ?>

		<?
      $canDelete = true;
      if(isset($isCoverletter) && $isCoverletter)
      {
        $canDelete = false;
        $isCoverletter = false;
      }

      $author = $comment->author();

      $colourClass = array();
      $authorText = $author->_html->displayName(false);
      $highlight_text = "";  

      if ($comment->author()->isAdministrator())
      {
        $highlight_text = 'ADMIN';
        $colourClass[] = 'admin';
        $authorText = $author->_html->displayName(false).' (Administrator)';
      }
      
      if (!empty($project) && $project->exists() && $comment->author()->owns($project, true))
      {
        $highlight_text = 'CONTEST HOLDER';
        $colourClass[] = 'employer';
      }
      else if (!empty($application) && $application->exists() && $comment->user_id == $application->employer_id)
      {
        $colourClass[] = 'employer';
      }

      if(!empty($application) && $author->id == $application->provider_id )
      {
        $colourClass[] = 'contractor';
      }

      if ($this->auth_user->owns($comment, true))
      {
        $highlight_text = 'YOU';
        $colourClass[] = 'owner';
        
        if(!empty($application) && $application->exists())
        {
          $authorText = 'You';
        }
      }

      if($comment->deleted == 1)
      {
        $colourClass[] = 'deleted';
      }

      $body = $comment->_html->body;

      // Decode # and @ and new line
      $body = preg_replace(array("/\&num;/", "/\&commat;/", "/\&NewLine;/"), array("#", "@", "\r\n"), $body);

      // Turn URL's into links
      $body = auto_link($body,'url',true);

      // Show entry on hover
      if(!empty($project) && $project->exists())
      {
        $entry_numbers = $comment->entry_numbers();
        $entries = $project->getEntriesByNumber($entry_numbers);
        $body = entries_urls($body, $entries);
      }

      // Link to @username to user's profile
      $usernames = $comment->usernames();
      $users = htw_user::getValidUsers($usernames);
      $body = username_urls($body, $users);

      $body = nl2br($body);
      
      if(empty($fileObj))
      {
        $fileObj = null;
      }

      $this->load->view('comments/comment', array(
          'user' => $author,
          'user_highlight' => $colourClass,
          'user_highlight_text' => $highlight_text,
          'authorName' => $authorText,
          'comment' => $comment,
          '$fileObj' => $fileObj,
          'body' => $body,
          'canDelete' => $canDelete
          ));
    ?>  
<? endforeach ?>