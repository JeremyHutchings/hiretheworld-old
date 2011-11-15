<div id="dashboard" class="container prepend-top">
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>
  <div class="span-19 contests last align-center">
    <hr class="space" />
    <h2 class="last">Welcome to Your HiretheWorld Dashboard!</h2>
      <hr class="space" />
    <h3 class="align-center last span-19">If you don't have time to stay, or if you haven't found the right job for you,<br />tell us what you're looking for. We'll use the settings below to let you know<br />when we find what you're looking for.</h3>
    <hr class="space" />
    <div class="center frame grey prepend-half">
      <form id="subscribe-form" action="<?= site_url('users/subscribe') ?>" method="post" enctype="multipart/form-data">

        <?= form_hidden('contests', ''); ?>
        <hr class="space" />
        
<!--         <span class ="bold description">These are the default settings, customize them here or go to your <a href = "<?= site_url('notifications/settings/') ?>">Account Settings</a> for more advanced options.</span>
 -->        
        <hr class="space" />
        <div class = "span-8" id = "contests-jobs">
          <div class = "span-8 last" id = "contest-section">
            <div class="span-8 last"><?= form_checkbox('','','checked','class="selectAll"') ?>
            <?= form_label('I want to hear about new contests', 'contests') ?>
            </div>
          </div>
          <hr class = "span-7 prepend-top">
          <div class = "span-8 last" id = "job-section">
            <div class="span-8 last"><?= form_checkbox('','','checked','class="selectAll"') ?>
            <?= form_label('I want to hear about new jobs', 'jobs') ?>
            </div>
            <div class = "span-8" id = "pref">
              <ul>
                <? foreach( $job_categories as $cat ): ?>
                  <li><?= form_label(form_checkbox('jobs[]', $cat->id, 'checked', 'id="job-category-'.$cat->id.'"').$cat->name, 'job-category-'.$cat->id) ?>                
                  </li>
                <? endforeach ?>
              </ul>
            </div>
          </div>
        </div>
        <div class = "span-5 last" id = "frequency">
          <span class = "span-5 last bold">Frequency:</span>
          <span class = "span-5">
            <?= form_radio(array('name'=>'freq', 'id'=>'everyday'), '0') ?>
            <?= form_label('Everyday', 'everyday') ?>
          </span>
          <span class = "span-5">
            <?= form_radio(array('name'=>'freq', 'id'=>'customized'),1, true) ?>
            <?= form_label('Customized', 'customized') ?>
          </span>
          <ul class = "span-5 last" id = "customized-freq">
          <? foreach( htw_user:: $_DAYS_OF_WEEK as $dayKey => $dayValue ): $k = '37_'.$dayValue; ?>
            <li>
            <? if( $dayValue == 2 or $dayValue == 4 or $dayValue == 6): ?>
              <? $checked = 'checked' ?>
            <? else: ?>
              <? $checked = '' ?>
            <? endif ?>
              <?= form_checkbox('notifications[]',$k,$checked,'id="'.$k.'"') ?>
              <?= form_label($dayKey, $k) ?>
            </li>
          <? endforeach ?>
          </ul>
        </div>
        <div class = "span-12 append-bottom"> 
          <a href = "#" class = "action small btn-save span-5 last">Email me projects like these</a>
        </div>
      </form> 
    </div>
    <div class="prepend-11 span-5">
      <a href = "<?= site_url('users/skip') ?>" class = "span-5 align-right">I don't want any subscriptions</a>
    </div>
  </div>
</div>