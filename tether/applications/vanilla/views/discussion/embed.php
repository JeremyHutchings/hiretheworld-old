<?php if (!defined('APPLICATION')) exit();
$Session = Gdn::Session();
if (!function_exists('WriteComment'))
   include($this->FetchViewLocation('helper_functions', 'discussion'));

?>
<div class="Embed">
<?php if ($this->Discussion->Closed == '1') { ?>
   <div class="Foot Closed">
      <div class="Note Closed"><?php echo T('This discussion has been closed.'); ?></div>
   </div>
<?php } else { ?>
   <h3><?php echo T('Leave Comments'); ?></h3>
   <div class="MessageForm CommentForm">
      <?php
      echo $this->Form->Open();
      echo $this->Form->Errors();
      echo Wrap($this->Form->TextBox('Body', array('MultiLine' => TRUE)), 'div', array('class' => 'TextBoxWrapper'));
      echo "<div class=\"Buttons\">\n";
      if ($Session->IsValid()) {
				$AuthenticationUrl = Gdn::Authenticator()->SignOutUrl(Gdn::Request()->PathAndQuery());
			?>
			<div class="AttachFileWrapper AttachmentWindow">
				 <div class="AttachFileLink">
						<a href="javascript:void(0);"><?php echo T('Attach a file'); ?></a>
						<?= $this->Form->Button('Post Comment', array('class' => 'Button CommentButton Right')); ?>
						<div class="CurrentUploader"></div>
				 </div>
				 <div class="AttachFileContainer">
						<div class="PrototypicalAttachment" style="display:none;">
							 <div class="Attachment">
									<div class="FilePreview"></div>
									<div class="FileHover">
										 <div class="FileMeta">
												<div>
													 <span class="FileName"><?php echo T('FileName'); ?></span>
													 <span class="FileSize"><?php echo T('FileSize'); ?></span>
												</div>
												<span class="FileOptions"></span>
												<a class="InsertImage Hidden"><?php echo T('Insert Image'); ?></a>
										 </div>
									</div>
							 </div>
							 <div class="UploadProgress">
									<div class="Foreground"><strong><?php echo T('Uploading...'); ?></strong></div>
									<div class="Background">&nbsp;</div>
									<div>&nbsp;</div>
							 </div>
						</div>
				 </div>
			</div>
			<script type="text/javascript">
				 if (GdnUploaders)
						GdnUploaders.Prepare();
			</script>
			<?php }
      echo "</div>\n";
      echo $this->Form->Close();
      ?>
   </div>
<?php } ?>
<ul class="MessageList Discussion">
   <?php
   $this->FireEvent('BeforeCommentsRender');
   $CurrentOffset = $this->Offset;
   $CommentData = $this->CommentData->Result();
   foreach ($CommentData as $Comment) {
      ++$CurrentOffset;
      $this->CurrentComment = $Comment;
      WriteComment($Comment, $this, $Session, $CurrentOffset);
   }
   ?>
</ul>
<?php
if ($this->Pager->LastPage()) {
   $LastCommentID = $this->AddDefinition('LastCommentID');
   if(!$LastCommentID || $this->Data['Discussion']->LastCommentID > $LastCommentID)
      $this->AddDefinition('LastCommentID', (int)$this->Data['Discussion']->LastCommentID);
   $this->AddDefinition('Vanilla_Comments_AutoRefresh', Gdn::Config('Vanilla.Comments.AutoRefresh', 0));
}
echo $this->Pager->ToString('more');
?>
</div>