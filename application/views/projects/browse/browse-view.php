<div id="browse">
  <div id="content" class="container prepend-top">
    <div class="span-6">
      <? if(!$ajax): ?>
        <? $this->load->view('projects/browse/browse-filter') ?>
      <? endif ?>
    </div>
    <div class="span-14 last" id="user-list">
      <h1>Browse Projects</h1>
      <?= form_hidden('expand-img', site_url('application/images/icon/expand.png')) ?>
      <?= form_hidden('collapse-img', site_url('application/images/icon/collapse.png')) ?>
      <? if( true /*$this->pagination->total_rows > 0*/): ?>
      <div>
        <a href="#" class="action multi-click small expand-all">Expand All</a>
        <a href="#" class="action multi-click small last collapse-all">Collapse All</a>
        <?=$projectCount ?> <?=($projectCount == 1 ? 'project' : 'projects')?> found
        <span class="pagination right"><?= $this->pagination->create_links(); ?></span></div>
        <?= form_hidden('page_number',$page_number) ?>
        <?= form_hidden('filter_name',$filter_name) ?>
        <? foreach ($projects as $project): $project = $projectObject->load($project) ?>
          <div class="span-14 last">
            <?=getPosting($project) ?>
          </div>
        <? endforeach ?>
        <div class="pagination right"><?= $this->pagination->create_links(); ?></div>
      <? else: ?>
        <div>No matches found</div>
      <? endif ?>
    </div>
    <div id="filters-sidebar" class="span-4 last">
      <input id="search_term" value="<?= $search_term ?>" class="hidden" />
      <div class="span-4 last">
        <?= form_input( array('name'=>'search_projects', 'id'=>'search_projects', 'placeholder'=>'Search Projects', 'class'=>'span-4') ) ?>
      </div>
      <? if ($this->auth_user->exists()): ?>
        <?= form_open('edit-filter-form') ?>
          <div class="span-4 last prepend-top" id="default-filters">
            <h4 class="span-4 last"><b>Default Filters</b></h4>
                <?
            // <div class="hidden qtip-content-ALL">
            //   <div class="user-filter-tooltip">
                  // $user_filter->defaultFilter("ALL");
                  // if( $this->auth_user->hasSubscribed( $user_filter, 50004 ) )
                  // {
                  //   $current_action = site_url('subscriptions/removeAdded/UserFilter/50004/0/');
                  //   $next_action = site_url('subscriptions/add/UserFilter/50004/');
                  //   $current_email_text = 'Turn Email Off';
                  //   $next_email_text = 'Turn Email On';
                  //   $next_email_src = site_url('application/images/icon/list-item-email-off.png');
                  //   $current_email_class = 'email-on';
                  //   $next_email_class = 'email-off';
                  //   $sub_icon = '<img src="'.site_url('application/images/icon/list-item-email.png').'" alt="subscribed" title="You are receiving email notifications for this filter." class="sub-icon" next_src="'.$next_email_src.'" />';
                  // }
                  // else
                  // {
                  //   $current_action = site_url('subscriptions/add/UserFilter/50004/');
                  //   $next_action = site_url('subscriptions/removeAdded/UserFilter/50004/0/');
                  //   $current_email_text = 'Turn Email On';
                  //   $next_email_text = 'Turn Email Off';
                  //   $next_email_src = site_url('application/images/icon/list-item-email.png');
                  //   $current_email_class = 'email-off';
                  //   $next_email_class = 'email-on';
                  //   $sub_icon = '<img src="'.site_url('application/images/icon/list-item-email-off.png').'" alt="not subscribed" title="You\'re not receiving email notifications for this filter." class="sub-icon" next_src="'.$next_email_src.'" />';
                  // }
            //   </div>
            // </div>
                ?>
            <span class="span-4 last"><a href="<?= site_url('browse/OPEN') ?>" id="OPEN">All</a></span>
            <span class="span-4 last"><a href="<?= site_url('browse/DESIGN') ?>" id="DESIGN">Design Contests</a></span>
            <span class="span-4 last"><a href="<?= site_url('browse/FREELANCE') ?>" id="FREELANCE">Projects</a></span>
          </div>
          <div class="span-4 last" id="user-filters">
            <h4 class="span-4 last"><b>Custom Filters</b></h4>
            <?
              if (empty($filters))
              {
                echo 'Your custom filters will go here!';
              }

              foreach ($filters as $f)
              {
                $user_filter->load( $f );
                // If the user has subscribed to get emails for this filter ( 50004 is the message type for the transition to open ):
                if( $this->auth_user->hasSubscribed( $user_filter, 50004 ) )
                {
                  $current_action = site_url('subscriptions/removeAdded/UserFilter/50004/'.$user_filter->id);
                  $next_action = site_url('subscriptions/add/UserFilter/50004/'.$user_filter->id);
                  $current_email_text = 'Turn Email Off';
                  $next_email_text = 'Turn Email On';
                  $next_email_src = site_url('application/images/icon/list-item-email-off.png');
                  $current_email_class = 'email-on';
                  $next_email_class = 'email-off';
                  $sub_icon = '<img src="'.site_url('application/images/icon/list-item-email.png').'" alt="subscribed" title="You are receiving email notifications for this filter." class="sub-icon" next_src="'.$next_email_src.'" />';
                }
                else
                {
                  $current_action = site_url('subscriptions/add/UserFilter/50004/'.$user_filter->id);
                  $next_action = site_url('subscriptions/removeAdded/UserFilter/50004/'.$user_filter->id);
                  $current_email_text = 'Turn Email On';
                  $next_email_text = 'Turn Email Off';
                  $next_email_src = site_url('application/images/icon/list-item-email.png');
                  $current_email_class = 'email-off';
                  $next_email_class = 'email-on';
                  $sub_icon = '<img src="'.site_url('application/images/icon/list-item-email-off.png').'" alt="not subscribed" title="You\'re not receiving email notifications for this filter." class="sub-icon" next_src="'.$next_email_src.'" />';
                }

                // This is the content of the qTip
                echo '
                  <div class="hidden qtip-content-' . $user_filter->id . '">
                    <div class="user-filter-tooltip">
                      <a class="subscribe-link" href="' . $current_action . '" next_url="' . $next_action . '" next_text="' . $next_email_text . '" filter_id = "' . $user_filter->id . '" title="Subscribe to this filter">
                        <span class="user-filter-email-icon-placeholder email-text ' . $current_email_class . '" current_email_class="' . $current_email_class . '" next_email_class="' . $next_email_class . '" title="Subscribe to this filter">' . $current_email_text . '</span>
                      </a>
                      <span class="user-filter-icon-divider">|</span>
                      <a class="delete-filter" href="' . $user_filter->id . '">
                        <span class="user-filter-delete-icon-placeholder" title="Delete this filter"></span>
                      </a>
                      <span class="user-filter-icon-divider">|</span>
                      <a class="rename-filter" href="' . $user_filter->id . '">
                        <span class="user-filter-pencil-icon-placeholder" title="Edit this filter"></span>
                      </a>
                    </div>
                  </div>';

                echo '<span class="span-4 last">' . $sub_icon . '<a href="' . site_url('browse/' . $this->auth_user->user_name . '/' . $user_filter->_uri->name) . '" id="' . $user_filter->_html->id . '" current_action="' . $current_action . '" next_action="' . $next_action . '">' . $user_filter->_html->name . '</a></span>';
              }
            ?>
          </div>
          <div id="user-filters-rename" class="span-4 last hidden">
            <?= form_input('filter_name', '', 'class="span-4" maxlength="60"') ?>
            <div class="span-4">
              <a href="#" class="action small narrow new-name-filter">Save</a>
              <a href="#" class="action small narrow new-name-cancel">Cancel</a>
            </div>
          </div>
        <?= form_close() ?>
          <div class="span-4 prepend-top">
            <? $this->load->view('announcements/announcement-widget') ?>
          </div>
      <? else: ?>
        <div class="logged-out-spacer"></div>
        <div class="span-4 append-bottom last" id="default-filters">
          <h4 class="span-4 last"><b>Default Filters</b></h4>
          <span class="span-4 last"><a href="<?= site_url('browse/OPEN') ?>" id="OPEN">All</a></span>
          <span class="span-4 last"><a href="<?= site_url('browse/DESIGN') ?>" id="DESIGN">Design Contests</a></span>
          <span class="span-4 last"><a href="<?= site_url('browse/FREELANCE') ?>" id="FREELANCE">Projects</a></span>
        </div>
        <div class="span-4 prepend-top last" id="user-filters">
          <a class="action wrap span-3" href="<?= site_url("freelance/jobs/create") ?>">Post Your<br>Project Now</a>
          <div class="span-4 prepend-top">
            <? $this->load->view('announcements/announcement-widget') ?>
          </div>
        </div>
      <? endif ?>
    </div>
  </div>
</div>