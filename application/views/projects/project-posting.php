<? if($this->type == self::$_FIXED_BUDGET_TYPE)
      $this_type = '<img src="'.site_url('application/images').'icon-jobs-fixed.png" alt="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Fixed Freelance Project" title="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Fixed Freelance Project" class="project-icon">';
    elseif($this->type == self::$_HOURLY_TYPE)
      $this_type = '<img src="'.site_url('application/images').'icon-jobs-hourly.png" alt="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Hourly Freelance Project" title="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Hourly Freelance Project" class="project-icon">';
    else
      $this_type = '<img src="'.site_url('application/images').'icon-jobs-perunit.png" alt="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Per Unit Freelance Project" title="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Per Unit Freelance Project" class="project-icon">';
    ?>

<div class="project-posting<?=($showStatus ? ($this->status == self::$_STATUS['open'] ? ' open' : ' closed' ) : '').($this->project_get_display() && $this->status == self::$_STATUS['open'] ? ' highlight' : '' )?>">
  <div class="title-box">
    <?=$this_type ?>
    <a href="<?=createFreelanceJobURL($this) ?>" class="large"><?=$this->title ?></a>
    <div class="small">
      <a href="<?=site_url('browse/Freelance-Jobs~(FREELANCE)') ?>">Projects</a> &raquo; <a href="<?=site_url('browse/'.url_title($category->name).'~(F'.$category->id.')') ?>"><?=$category->name ?></a> &raquo; <a href="<?= site_url('browse/'.url_title($subcategory->name).'~(f'.$subcategory->id.')')?>"><?=$subcategory->name ?></a>
    </div>
  </div>
  <div class="prepend-top">
    <div class="span-3 v-divider">
      <div class="small">
        <img src="<?=site_url('application/images').'browse-icons-prize.png' ?>" alt="">Budget
      </div>
      <div class="giant">
        <?=money($this->budget, true).($this->type == self::$_HOURLY_TYPE ? '<span class="hourly">/hr</span>' : '' ).($this->type == self::$_PER_UNIT_TYPE ? '<span class="hourly">/unit</span>' : '' ) ?>
      </div>
    </div>
    <div class="span-4 v-divider">
      <div class="small">
        <img src="<?=site_url('application/images').'browse-icons-time.png' ?>" alt="">Publish Date
      </div>
      <div class="giant"><?= date('M j, Y', strtotime($this->publish_date)) ?></div>
    </div>
    <div class="span-2">
      <div class="small">
        <img src="<?=site_url('application/images').'browse-icons-entries.png' ?>" alt="">Applicants
      </div>
      <div class="giant"><?=$this->numberOfCandidates('all') ?></div>
    </div>
    <div class="span-2 last">
      <?=($showStatus ? ($this->status == self::$_STATUS['open'] ? '
        <a href="'.site_url('freelance/applications/create').$this->id.'" class="small action-right">Apply</a>
      ' : ''): '')?>
    </div>
    <div class="prepend-top span-11 last"></div>
    <div class="prepend-top span-11 last hidden public-description" style="display: none; ">
      <?=nl2br($this->description) ?>
      <br/><br/>
    </div>
    <img src="<?=site_url('application/images/icon').'expand.png' ?>" class="description-toggler" alt="">
  </div>
</div>