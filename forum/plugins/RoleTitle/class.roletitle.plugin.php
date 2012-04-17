<?php if (!defined('APPLICATION')) exit();

$PluginInfo['RoleTitle'] = array(
   'Name' => 'RoleTitle',
   'Description' => "Adds user's roles under their name in comments.",
   'Version' => '0.1',
   'RequiredApplications' => array('Vanilla' => '2.0.17'),
   'RequiredTheme' => FALSE, 
   'RequiredPlugins' => FALSE,
   'HasLocale' => TRUE,
   'RegisterPermissions' => FALSE,
   'Author' => "Matt Lincoln Russell",
   'AuthorEmail' => 'lincolnwebs@gmail.com',
   'AuthorUrl' => 'http://lincolnwebs.com'
);

class RoleTitlePlugin extends Gdn_Plugin {
   
   public function DiscussionController_CommentInfo_Handler($Sender) {
      $this->AttachTitle($Sender);
   }
   
   public function PostController_CommentInfo_Handler($Sender) {
      $this->AttachTitle($Sender);
   }
   
   protected function AttachTitle($Sender) {
      $Roles = array();
      $UserModel = new UserModel();
      $RoleData = $UserModel->GetRoles($Sender->EventArguments['Author']->UserID);
      if ($RoleData !== FALSE && $RoleData->NumRows(DATASET_TYPE_ARRAY) > 0) 
         $Roles = ConsolidateArrayValuesByKey($RoleData->Result(), 'Name');
      echo '<span>'.implode(', ', $Roles).'</span> ';
   }
}