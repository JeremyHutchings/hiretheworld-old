<div id="browse">
  <div id="content" class="container prepend-top">
    <div class="span-6">
      <? if(!$ajax): ?>
        <? $this->load->view('users/browse-filter') ?>
      <? endif ?>
    </div>
    <h1>Browse People</h1>
    <div class="span-18 last">
      <div class="search-box span-18 last">
        <?= form_open('#',array('id' => 'search-form')) ?>
        <?= form_hidden('invite', $invite) ?>
        <?= form_hidden('user_id', $this->auth_user->id) ?>
        <p>Found <b class="user-count"><?=$userCount ?></b> <?=($userCount == 1 ? 'profile' : 'profiles')?> based on your search criteria</p>
        <?= form_input('search-term', $filter->search_term,'class="jesusbig" id="search-top" placeholder="Keywords..."') ?>
        <a href="#" class="action medium multi-click search-people">Search</a><br/>
        <?= form_checkbox(array('name' => 'keep_filter', 'id' => 'keep_filter', 'value' => true, 'checked' => 'checked')) ?>
        <?= form_label('Keep filter selections', 'keep_filter') ?>
        <?= form_close() ?>
      </div>
      <div class="span-18 last" id="user-list">
        <? if($this->pagination->total_rows > 0): ?>
          <span class="pagination right"><?= $this->pagination->create_links(); ?></span>
          <?= form_hidden('page_number',$page_number) ?>
          <?= form_hidden('filter_name',$filter_name) ?>
          <?= form_hidden('user_count',$userCount) ?>
          <? foreach ($users as $user): $user = $userObject->read($user->user_id) ?>
              <?=getBrowseProfile($user) ?>
          <? endforeach ?>
          <div class="pagination right"><?= $this->pagination->create_links(); ?></div>
        <? else: ?>
          <div>No matches found</div>
          <hr class="space"/>
          <h2>Don't worry, we can still help you find the perfect freelancer!</h2>
          <hr class="space"/>
          <div class="frame grey cta-widget double span-18 last">
            <div class="span-8 append-half">
              <h4>Talk it over with the Experts:</h4>
              <p><img src="/mkt/images/team-pics/andrew_king_100x100.jpg" alt="" class="avatar" />Have a free, no obligation chat with one of our friendly outsourcing experts:<br /><br /></p>
              <p title="Call us anytime. We're around from 9am - 5pm PST, but you can leave a message anytime and we'll get right back to you ;)">1-888-771-9675</p>
              <p class="align-right"><a href="mailto:andrew@hiretheworld.com">andrew@hiretheworld.com</a></p>
            </div>
            <div class="span-2 divider">
              <span>or</span>
            </div>
            <div class="span-7 last">
              <h4>Start your project today:</h4>
              <p>If you have a good idea of what you need, simply post a project and our oursourcing experts will help you find qualified freelancers:</p>
              <div class="button-container center">
                <a href="<?=site_url('freelance/jobs/create')?>" class="action medium">Start Your Project</a>
              </div>
            </div>
            <div class="align-center"><p>Remember, we'll be here to help, every step of the way.</p></div>
          </div>
        <? endif ?>
      </div>
    </div>
  </div>
</div>