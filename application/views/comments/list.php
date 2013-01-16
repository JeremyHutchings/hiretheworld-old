<?
  // Takes a array of comments and turns them in to HTML
  // This prerenders the existing comments. The PHP handles existing comments while the JS handles new comments.

  // load the badge helper here because every comment element will need
  // it
  $this->load->helper('badge');

  // load project love model
  $this->load->model_only('Project_Love');
?>
<? foreach($comments as $comment): $comment = $commentObject->load($comment); ?>
    <?
      // Users can delete comments which they own unless it is the cover letter
      $canDelete = true;
      if(isset($isCoverletter) && $isCoverletter)
      {
        $canDelete = false;
        $isCoverletter = false;
      }

      $author = $comment->author();

      // don't show comments for users who have been ninja-banned
      // (except to themselves)
      if ((!$this->auth_user->hasAdmin()) && ($author->id != $this->auth_user->id) && ($author->ninja_ban))
      {
        continue;
      }

      // Set variable for the text to display and the css classes to apply to the header based on the commenter's relationship to the project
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

      if ($this->auth_user->hasAdmin() && ($author->ninja_ban))
      {
        $highlight_text = ' NINJA BANNED';
        $colourClass[] = 'deleted';
      }

      if($comment->deleted == 1)
      {
        $colourClass[] = 'deleted';
      }

      // HTML escape the body of the comment now since if we do it later, the html will will generate in the next few functions will not work
      $body = $comment->_html->body;

      // Decode # and @ and new lines since we escaped them above and the new functions don't look for the escaped values
      $body = preg_replace(array("/\&num;/", "/\&commat;/", "/\&NewLine;/"), array("#", "@", "\r\n"), $body);

      // Turn URL's into links
      // @todo There is no corresponding function in Openfire. For consistancy, the functionality should be implemented in the Openfire plugin/JS or this call should be removed
      $body = auto_link($body,'url',true);

      // Show entry on hover
      if(!empty($project) && $project->exists())
      {
        $entry_numbers = $comment->entry_numbers();
        $entries = $project->getEntriesByNumber($entry_numbers);
        $body = entries_urls($body, $entries);
      }

      // Link @username to the user's profile
      $usernames = $comment->usernames();
      $users = htw_user::getValidUsers($usernames);
      $body = username_urls($body, $users);

      // Convert new lines to <br/> so they appear in the browser
      $body = nl2br($body);

      // If this type of comments can have files, the controller will pass in $fileObj
      // If the controller doesn't pass in $fileObj, set it to null so we don't throw warnings when we pass it into the comment view
      if(empty($fileObj))
      {
        $fileObj = null;
      }

      // Load the comment view to generate the html for the comment
      $this->load->view('comments/comment', array(
          'user' => $author,
          'user_highlight' => $colourClass,
          'user_highlight_text' => $highlight_text,
          'authorName' => $authorText,
          'comment' => $comment,
          'fileObj' => $fileObj,
          'body' => $body,
          'canDelete' => $canDelete,
          'isNew' => (isset($last_comments) && in_array($comment->id, $last_comments)),
          ));
    ?>
<? endforeach ?>