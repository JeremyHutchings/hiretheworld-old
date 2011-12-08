<? // PAGE HEADER ?>
<div id="page-header">
  <? // top part ?>
  <?
    // // $array = ('Helpdesk');
    //  $temp = '[[Helpdesk]], Helpdesk, [[Adobe Photoshop]], PHP, Adobe Photoshop,';  
    // //echo preg_replace('/\[\[([^\[\]]+)\]\]/', '$1', $temp);
    // preg_match_all('/\[\[([^\[\]]+)\]\]/', $temp, $matches);
    // print_r($matches[1]);
    // echo join(",", $matches[1])
    // // //echo preg_replace('/(?<!\[\[)(^[\[\]]+)(?!\]\])/', 'Helpdesk', $temp);
    // // //echo preg_replace('/([^\[\]]+)/', 'Helpdesk', $temp);
    // // $var = "Helpdesk";
    // // $var = "Adobe Photoshop";
    // // echo preg_replace("/(?<!\[\[)($var)(?!\]\])/", '[[$1]]', $temp);
   ?>
  <div class = "span-15 frame grey last append-bottom">
    <div class = "span-2 relative" id = "avatar-container">
      <img src="<?= $this->user->avatar() ?>" alt ="&nbsp"/>
      <? $badge = $user->htwApproved(); ?>
      <? if( $badge ): ?>
        <img src="<?= $badge->url(); ?>" class="approval_badge" alt="">
      <? endif ?>
    </div>
    <div class ="span-12 prepend-small2 last">
      <div class = "span-12 last header-xlg">
        <?= $user->displayName(true) ?>
      </div>
      <div class = "span-12 last">
        <img src="<?= site_url('application/images/flags/'.$user->address()->country()->_uri->flag()) ?>" alt="flag of <?= $user->address()->country()->_html->name ?>" title="<?= $user->address()->country()->_html->name ?>" />
        <?= $user->address()->country()->_html->name ?>
        <span class = "divider"></span>
        Local Time: 10:47am
      </div>
      <hr>

      <div class = "relative span-13" id = "keyword-container">
      <? if($edit): ?>
        <?= form_hidden('all_skills',json_encode($skills) ) ?>
          <form id="keywordDescription-form" action="<?= site_url('users/processProfileKeyword') ?>" method="post">
          <?= form_hidden('input_keyword', $input_keyword) ?>
          <?= form_textarea(array('name' => 'keyword_description', 'id' => 'keyword_description', 'maxlength'=>200, 'class'=>'span-12 hidden','value'=>$keyword_description)) ?>
          </form>
          <div class = "span-3 align-right last prepend-small2" id = "save-key">
          <a href = "#" class = "action small btn-key-save">save</a>
        </div>
        <? endif ?>
          <div class = "placeholder span-12" id = "keyword"><?= $keyword_description_html?></div>
        </div>
        
      
    </div>

    <? if($edit): ?>
      <div class = "relative span-12" id = "status-container">
      <form id="profileStatus-form" action="<?= site_url('users/processProfileStatus') ?>" method="post">
        <?= form_textarea(array('name' => 'status', 'id' => 'status', 'maxlength'=>140, 'class'=>'span-12')) ?>
      </form>
        <span class = "placeholder" id = "status"><?= empty($user->status)?'I am working on...':$user->status?></span>
      </div>
      <div class = "span-3 align-right last prepend-small2 hidden" id = "update-status">
        <a href = "#" class = "action small btn-update">Update</a>
      </div>
    <? else: ?>
      <div class = "span-14" id = "status-box">
        <?= $user->status ?>
      </div>
    <? endif ?>
    <div class = "span-15 header-lg">FEATURED SKILLS &#38; SERVICES</div>
    <div class = "span-15">
    <? foreach($featuredSkills as $skill): ?>
      <a class = "action yellow sticky small append-bottom1"><?= $skill->name ?></a>
    <? endforeach ?>
    </div>
  </div>
  
  
  <? // Tabs ?>
  <? $viewPublic = $edit ? '' : '/true' ?>
  <ul id="tabs" class="buttons dark-grey">
    <li class="first <?= ($page == 'overview') ? 'current' : '' ?>">
      <a href="<?= site_url('profile/'.$user->_uri->user_name.'/overview'.$viewPublic) ?>" title="Overview">Overview</a>
    </li>
    <li class="<?= ($page == 'feedback') ? 'current' : '' ?>">
      <a href="<?= site_url('profile/'.$user->_uri->user_name.'/feedback'.$viewPublic) ?>" title="Feedback & History">Feedback &#38; History</a>
    </li>
    <li class="last <?= ($page == 'portfolio') ? 'current' : '' ?>">
      <a href="<?= site_url('profile/'.$user->_uri->user_name.'/portfolio'.$viewPublic) ?>" title="Portfolio">Portfolio</a>
    </li>
  </ul>
</div>

