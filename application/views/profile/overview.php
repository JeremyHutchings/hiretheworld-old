<div class="span-15" id = "overview">
  <? //About ?>
  <div class = "span-15 append-bottom">
    <div class = "span-15">
      <div class = "span-8 last header-lg">About</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right">
          <span class = "icon-lock">Privacy</span>
          <span class = "icon-down-arrow">Move Down</span>
          <span class = "icon-up-arrow">Move Up</span>
          <span class = "icon-pencil">Edit</span>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class="span-15">
      <? if ( strlen($user->_html->description) > 0 ): ?>
        <?= $user->_html->description ?>
      <? elseif ( $edit ): ?>
        <a href="#" class = "add-info">+Tell the world yourself and why you are great to work with</a>
      <? endif ?>
    </div>
  </div>

  <? //Skills ?>
  <div class = "span-15 append-bottom">
    <div class = "span-15">
      <div class = "span-8 last header-lg">Skills</div>
      <? if( $edit ): ?>
        <div class = "span-7 last align-right">
          <span class = "icon-lock">Privacy</span>
          <span class = "icon-down-arrow">Move Down</span>
          <span class = "icon-up-arrow">Move Up</span>
          <span class = "icon-plus">Add</span>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class="span-15">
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
        <div class = "span-7 last align-right">
          <span class = "icon-lock">Privacy</span>
          <span class = "icon-down-arrow">Move Down</span>
          <span class = "icon-up-arrow">Move Up</span>
          <span class = "icon-plus">Add</span>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15">
    <? $employments = $user->employments() ?>
      <? if( !empty($employments) ): ?>
        <? $prepend = '' ?>
        <? foreach($employments as $employment): $employment = $employmentObject->load($employment) ?>
            <div class="span-15 last <?= $prepend ?>">
              <div class="span-10" id = "position"><strong><?= $employment->_html->position ?></strong></div>
              <div class="span-5 align-right last">
                  <?= dateShort($employment->start_date) ?>
                  &nbsp;-&nbsp;
                  <?= ($employment->end_date)?dateShort($employment->end_date):'Present' ?>
              </div>
              <div class="span-15 last" id = "position"><?= $employment->_html->company ?></div>
              <div class="span-14 last prepend-top1"><?= nl2br($employment->_html->description) ?></div>
            </div>
            <? $prepend = 'prepend-top' ?>
        <? endforeach ?>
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
        <div class = "span-7 last align-right">
          <span class = "icon-lock">Privacy</span>
          <span class = "icon-down-arrow">Move Down</span>
          <span class = "icon-up-arrow">Move Up</span>
          <span class = "icon-plus">Add</span>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15">
    <? $educations = $user->education() ?>
      <? if( $educations ): ?>
        <? $prepend = '' ?>
        <? foreach($educations as $education): $education = $educationObject->load($education) ?>
          <div class="span-15 last <?= $prepend ?>">
            <div class="span-10" id = "position"><strong><?= $education->_html->school ?></strong></div>
            <div class="span-5 align-right last">
                <?= dateShort($education->start_date) ?>
                &nbsp;-&nbsp;
                <?= ($education->end_date)?dateShort($education->end_date):'Present' ?>
            </div>
            <div class="span-15 last" id = "position"><?= $education->_html->area_of_study ?>,&nbsp;<?= $education->_html->degree ?></div>
            <div class="span-14 last prepend-top1"><?= nl2br($education->_html->description) ?></div>
          </div>
          <? $prepend = 'prepend-top' ?>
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
        <div class = "span-7 last align-right">
          <span class = "icon-lock">Privacy</span>
          <span class = "icon-down-arrow">Move Down</span>
          <span class = "icon-up-arrow">Move Up</span>
          <span class = "icon-plus">Add</span>
        </div>
      <? endif ?>
    </div>
    <hr class = "section-divider">
    <div class = "span-15">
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