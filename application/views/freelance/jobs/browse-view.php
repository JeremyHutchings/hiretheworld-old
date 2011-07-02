<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
    <div id="sub-tabs">
      <ul>
        <li <?= ($page=='job-category')?'class="current"':'' ?>>
          <a href="<?= HTW.'freelance/jobs/browse-by-category' ?>" title="Browse Jobs">Browse Jobs</a>
        </li>
        <li <?= ($page=='provider-category')?'class="current"':'' ?>>
          <a href="<?= HTW.'contractors/browse-by-category' ?>" title="Browse Freelancers">Browse Freelancers</a>
        </li>
      </ul>
    </div>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top last">
    <? $this->load->view('freelance/'.$view_tab) ?>
  </div>
</div>
