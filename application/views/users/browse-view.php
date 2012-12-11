<div id="browse">
  <div id="content" class="container prepend-top">
    <div class="span-6">
      <? if(!$ajax): ?>
        <? $this->load->view('users/browse-filter') ?>
      <? endif ?>
    </div>
    <h1>Browse Designers</h1>
    <div class="span-18 last">
      <div class="search-box span-18 last">
        <?= form_open('#',array('id' => 'search-form')) ?>
        <?= form_hidden('invite', $invite) ?>
        <?= form_hidden('user_id', $this->auth_user->id) ?>
        <p>Found <b class="user-count"><?=$userCount ?></b> <?=($userCount == 1 ? 'designer' : 'designers')?> based on your search criteria</p>
        <?= form_input('search-term', $filter->search_term,'class="jesusbig" id="search-top" placeholder="Keywords..."') ?>
        <a href="#" class="action medium multi-click search-people">Search</a><br/>
        <?= form_checkbox(array('name' => 'keep_filter', 'id' => 'keep_filter', 'value' => true, 'checked' => 'checked')) ?>
        <?= form_label('Filter search results', 'keep_filter') ?>
        <?= form_close() ?>
      </div>
      <div class="span-18 last" id="user-list">
        <?= form_hidden('page_number',$page_number) ?>
        <?= form_hidden('filter_name',$filter_name) ?>
        <?= form_hidden('user_count',$userCount) ?>
        <? if($this->pagination->total_rows > 0): ?>
          <span class="pagination right"><?= $this->pagination->create_links(); ?></span>
          <? foreach ($users as $user): $user = $userObject->read($user->user_id) ?>
              <? getBrowseProfile($user) ?>
          <? endforeach ?>
          <div class="pagination right"><?= $this->pagination->create_links(); ?></div>
        <? else: ?>
          <div class="frame grey cta-widget double span-18 last">
            <h1>Don't worry, we can still help you find the perfect designer!</h1>
            <p class="span5 right">Get dozens of designers to compete for your next design project instead of just one. With our money back guarantee and spectacular customer service, HiretheWorld offers a proven and risk free way to buy your new design.</p>
            <div class="span5 right"><a href="<?=site_url('start-a-design-contest')?>" class="action large" id="main-cta">Get Started Now</a><br/><b class="small-font">Don't worry, you'll love the results!</b>
              <div class="guarantee"></div>
            </div>
          </div>
        <? endif ?>
      </div>
    </div>
  </div>
</div>