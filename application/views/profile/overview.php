<div class="span-15" id = "overview">
  <? //About ?>
  <div class = "span-15 append-bottom">
    <div class = "span-15">
      <div class = "span-8 last header-lg">About</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right relative">
          <div class="span-4 privacy-setting align-left" id="about">
            <div class = "span-4 not-last">Only Me</div>
            <div class = "span-4 not-last">People I Work With</div>
            <div class = "span-4 not-last">HiretheWorld Members</div>
            <div class = "span-4">Everyone</div>
          </div>
          <a href="#" class = "icon icon-lock" id="privacy">Privacy</a>
          <a href="#" class = "icon icon-down-arrow">Move Down</a>
          <a href="#" class = "icon icon-up-arrow">Move Up</a>
          <a href="#" class = "icon icon-pencil" id = "about-edit">Edit</a>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15" id = "about-sub-section">
      <div class = "span-15" id = "body">
        <? if ( strlen($user->_html->description) > 0 ): ?>
          <?= nl2br($user->_html->description) ?>
        <? elseif ( $edit ): ?>
          <a href="#" class = "add-info">+Tell the world yourself and why you are great to work with</a>
        <? endif ?>
      </div>
      <? if($edit): ?>
      <div class = "left highlight hidden" id="about-body-edit">
        <form id="about-form" action="<?= site_url('users/processAbout') ?>" method="post">
          <?= form_textarea(array('name'=>'description','id'=>'about_edit_box','style'=>'resize: none','value'=>$user->description,'maxlength'=>'750', 'class'=>'span-15 last append-bottom')); ?>
        </form>
        <div class="prepend-9 span-6 align-right last">
          <a href="#" class="action cancel-about small">Cancel</a>
          <a class="btn-submit-about action small" href="#">Save</a>
        </div>
      </div>
      <? endif ?>
    </div>
  </div>
  

  <? //Skills ?>
  <div class = "span-15 append-bottom">
    <div class = "span-15">
      <div class = "span-8 last header-lg">Skills</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right relative">
          <div class="span-4 privacy-setting align-left" id="skills">
            <div class = "span-4 not-last">Only Me</div>
            <div class = "span-4 not-last">People I Work With</div>
            <div class = "span-4 not-last">HiretheWorld Members</div>
            <div class = "span-4">Everyone</div>
          </div>
          <a href="#" class = "icon icon-lock" id="privacy">Privacy</a>
          <a href="#" class = "icon icon-down-arrow">Move Down</a>
          <a href="#" class = "icon icon-up-arrow">Move Up</a>
          <a href="#" class = "icon icon-plus" id = "add-info">Add</a>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15" id = "sub-section">
      <? if ( false ): ?>
        <?= $user->_html->description ?>
      <? elseif ( $edit ): ?>
        <a href="#" class = "add-info">+Help the world find you when they research for a specific skill set</a>
      <? endif ?>
    </div>
  </div>
  
  <? //Work Experience ?>
  <div class = "span-15 append-bottom">
    <div class = "span-15">
      <div class = "span-8 last header-lg">Work Experience</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right relative">
          <div class="span-4 privacy-setting align-left" id="employment">
            <div class = "span-4 not-last">Only Me</div>
            <div class = "span-4 not-last">People I Work With</div>
            <div class = "span-4 not-last">HiretheWorld Members</div>
            <div class = "span-4">Everyone</div>
          </div>
          <a href="#" class = "icon icon-lock" id="privacy">Privacy</a>
          <a href="#" class = "icon icon-down-arrow">Move Down</a>
          <a href="#" class = "icon icon-up-arrow">Move Up</a>
          <a href="#" class = "icon icon-plus" id = "add-info">Add</a>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15" id = "sub-section">
    <?= form_hidden('section_name', 'employment') ?>
      <? if( $edit ): ?>
        <div class = "span-15 highlight hidden" id = "body-add">
        </div>
      <? endif ?>
    <? $employments = $user->employments() ?>
      <? if( !empty($employments) ): ?>
        <? $prepend = '' ?>
        <? foreach($employments as $employment): $employment = $employmentObject->load($employment) ?>
          <?= $prepend ?>
          <div class="span-15" id = "body">
            <?= form_hidden('field_id', $employment->id) ?>
            <div class="span-9" id = "position"><strong><?= $employment->_html->position ?></strong></div>
            <div class="span-6 align-right last">
              <?= dateShort($employment->start_date) ?>
              &nbsp;-&nbsp;
              <?= ($employment->end_date)?dateShort($employment->end_date):'Present' ?>
              <? if($edit): ?>
              <a href = "#" class = "icon icon-pencil">Edit</a>
              <? endif ?>
            </div>
            <div class="span-15 last" id = "position"><?= $employment->_html->company ?></div>
            <div class="span-14 last prepend-top1"><?= nl2br($employment->_html->description) ?></div>
          </div>
          <? if( $edit ): ?>
          <div class = "span-15 highlight hidden" id = "body-edit">
          </div>
          <? endif ?>
          <? $prepend = '<div class="span-15">&nbsp</div>' ?>
        <? endforeach ?>
        <? if( $edit ): ?>
          <div class = "span-15 highlight hidden" id = "body-add">
          </div>
        <? endif ?>
      <? elseif( $edit ): ?>
        <a href = "#" class="add-info">+Show off your previous positions you've held. All work done on Hiretheworld will be listed in Feedback &#38; History</a>
       <? endif ?>
    </div>
  </div>
  
  <? //Education ?>
  <div class = "span-15 append-bottom">
    <div class = "span-15">
      <div class = "span-8 last header-lg">Education</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right relative">
          <div class="span-4 privacy-setting align-left" id="education">
            <div class = "span-4 not-last">Only Me</div>
            <div class = "span-4 not-last">People I Work With</div>
            <div class = "span-4 not-last">HiretheWorld Members</div>
            <div class = "span-4">Everyone</div>
          </div>
          <a href="#" class = "icon icon-lock" id="privacy">Privacy</a>
          <a href="#" class = "icon icon-down-arrow">Move Down</a>
          <a href="#" class = "icon icon-up-arrow">Move Up</a>
          <a href="#" class = "icon icon-plus" id = "add-info">Add</a>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <? $educations = $user->education() ?>
    <div class = "span-15" id = "sub-section">
    <?= form_hidden('section_name', 'education') ?>
      <? if( $edit ): ?>
        <div class = "span-15 highlight hidden" id = "body-add">
        </div>
      <? endif ?>
      <? if( $educations ): ?>
        <? $prepend = '' ?>
        <? foreach($educations as $education): $education = $educationObject->load($education) ?>
          <?= $prepend ?>
          <div class="span-15" id = "body">
            <?= form_hidden('field_id', $education->id) ?>
            <div class="span-9" id = "position"><strong><?= $education->_html->school ?></strong></div>
            <div class="span-6 align-right last">
                <?= dateShort($education->start_date) ?>
                &nbsp;-&nbsp;
                <?= ($education->end_date)?dateShort($education->end_date):'Present' ?>
                <? if($edit): ?>
                <a href = "#" class = "icon icon-pencil">Edit</a>
                <? endif ?>
            </div>
            <div class="span-15 last" id = "position"><?= $education->_html->area_of_study ?>,&nbsp;<?= $education->_html->degree ?></div>
            <div class="span-14 last prepend-top1"><?= nl2br($education->_html->description) ?></div>
          </div>
          <? if( $edit ): ?>
          <div class = "span-15 highlight hidden" id = "body-edit">
          </div>
          <? endif ?>
          <? $prepend = '<div class="span-15">&nbsp</div>' ?>
        <? endforeach ?>
      <? elseif( $edit ): ?>
        <a href="#" class="add-info">+Show the world any formal training, certificates or degress you've received</a>
      <? endif ?>
    </div>
  </div>


  <? //User links ?>
  <div class = "span-15 append-bottom">
    <div class = "span-15">
      <div class = "span-8 last header-lg">Contact Information</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right relative">
          <div class="span-4 privacy-setting align-left" id="links">
            <div class = "span-4 not-last ">Only Me</div>
            <div class = "span-4 not-last">People I Work With</div>
            <div class = "span-4 not-last">HiretheWorld Members</div>
            <div class = "span-4 current">Everyone</div>
          </div>
          <a href="#" class = "icon icon-lock" id="privacy">Privacy</a>
          <a href="#" class = "icon icon-down-arrow">Move Down</a>
          <a href="#" class = "icon icon-up-arrow">Move Up</a>
          <a href="#" class = "icon icon-plus" id = "add-info">Add</a>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15" id = "sub-section">
    <? if( !empty($user_links) ): ?>
      <? $prepend = '' ?>
      <? foreach ($users_links as $link): ?>
        <div class="span-15 last <?= $prepend ?>">
          <div class="span-5"><?= $link->link_name ?></div>
          <div class="span-10 last">
            <a href = "<?= correct_url($link['url']) ?>"><?= $link->link_name ?></a>
          </div>
        </div>
        <? $prepend = 'prepend-top' ?>
      <? endforeach ?>
    <? elseif($edit): ?>
      <a href="#" class="add-info">+Share your contact information</a>
    <? endif ?>
    </div>
  </div>

</div>