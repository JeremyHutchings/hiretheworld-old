<? // PAGE HEADER ?>
<div id="page-header">
  <? // top part ?>
  <div class = "span-15 frame grey last append-bottom">
    <div class = "span-2" id = "avatar-container">
      <img src="<?= $this->auth_user->avatar() ?>" alt ="&nbsp"/>
    </div>
    <div class ="span-12 prepend-small last">
      <div class = "span-12 last header-xlg">
        <?= $this->auth_user->displayName(true) ?>
      </div>
      <div class = "span-12 last">
        <img src="<?= site_url('application/images/flags/'.$this->auth_user->address()->country()->_uri->flag()) ?>" alt="flag of <?= $this->auth_user->address()->country()->_html->name ?>" title="<?= $this->auth_user->address()->country()->_html->name ?>" />
        <?= $this->auth_user->address()->country()->_html->name ?>
        <span class = "divider"></span>
        Local Time: 10:47am
      </div>
      <div class = "span-12 last" id = "status-box">
        Hi! I am blah blah blah blah blah
      </div>
    </div>
    <div class = "span-15 last">
      <span class = "header-lg">Specialization: 
      </span>
      <span class = "icon-pencil">Edit</span>
    </div>
    <div class = "span-15 last">
      Website design blahblah blah
    </div>
    <div class = "span-15 last">
      <div class = "header-lg">Other areas of expertise:
      </div>
    </div>
    <div class = "span-15 last">
      Website design blahblah blah
    </div>
  </div>
  
  <? // tabs ?>
  <ul id="tabs" class="buttons dark-grey">
    <li class="first <?= ($page == 'overview') ? 'current' : '' ?>">
      <a href="<?= site_url('freelancer-profile/'.$user->_uri->user_name.'/overview') ?>" title="Overview">Overview</a>
    </li>
    <li class="<?= ($page == 'feedback') ? 'current' : '' ?>">
      <a href="<?= site_url('freelancer-profile/'.$user->_uri->user_name.'/feedback') ?>" title="Feedback & History">Feedback &#38; History</a>
    </li>
    <li class="last <?= ($page == 'portfolio') ? 'current' : '' ?>">
      <a href=""<?= site_url('freelancer-profile/'.$user->_uri->user_name.'/portfolio') ?>"" title="Portfolio">Portfolio</a>
    </li>
  </ul>
</div>

