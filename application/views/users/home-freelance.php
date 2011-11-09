<div id="dashboard" class="container prepend-top">
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>
  <div class="span-19 contests last align-center">
    <? if( $this->auth_user->mustSee('complete_subscription') ): ?>
    <hr class="space" />
    <h2 class="last">Welcome to Your HiretheWorld Dashboard!</h2>
      <hr class="space" />
    <h3 class="align-center last span-19">If you don't have time to stay, or if you haven't found the right job for you,<br />tell us what you're looking for. We'll use the settings below to let you know<br />when we find what you're looking for.</h3>
    <hr class="space" />
    <div class="center frame grey prepend-half">
      <form id="subscribe-form" action="<?= site_url('users/subscribe') ?>" method="post" enctype="multipart/form-data">

        <?= form_hidden('contests', ''); ?>
        <hr class="space" />
        
        <span class ="bold description">These are the default settings, customize them here or go to your <a href = "<?= site_url('notifications/settings/') ?>">Account Settings</a> for more advanced options.</span>
        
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
        <div class = "span-3 prepend-10 append-bottom"> 
          <a href = "#" class = "action small btn-save">Save</a>
        </div>
      </form>  
    </div>
    <a href = "<?= site_url('users/skip') ?>" class = "span-16 align-right">I don't want any subscriptions</a>
    <? else: ?>
    <div class="span-19 contests last">
      <h2 class="last">Welcome to HiretheWorld</h2>
        <hr class="space" />
      <h3 class="align-center last">Your shiny new HiretheWorld account lets you work <em>or</em> get work done - <strong>when</strong> you want, <strong>where</strong> you want and <strong>how</strong> you want.</h3>
      <hr class="space">
      <div class="span-19 frame grey align-center append-bottom last">
        <hr class="space" />
        <div class="text-padding">
          <h4 class="prepend-top">We have two innovative ways to get your work done online: A Creative Contest, where hundreds of talented professionals strive to submit work that best meets your needs - or you can hire an individual contractor to complete any task that can be done online.</h3>
        </div>
        <a class="action large" href="<?= site_url('freelance/jobs/mine/active') ?>" title="Get Work Done">Get Your Work Done Now</a>
        <hr class="space" />
      </div>
      <div class="span-19 frame grey align-center last">
        <hr class="space" />
        <div class="text-padding">
          <h4 class="prepend-top">We also have two great ways to find work: look through $1000s of dollars worth of contracts available online right now, then just <em>apply and start earning</em>. Don’t see a job that fits you? Use our job filter to subscribe to your ideal contract and <em>we’ll alert you</em> when your perfect jobs get posted.</h3>
        </div>
        <a class="action large" href="<?= site_url('freelance/applications/mine/open') ?>" title="Browse Jobs and Contests">Start Working &amp; Earning Money</a>
        <hr class="space" />
      </div>
    </div>

    <? endif; ?>
  </div>
</div>