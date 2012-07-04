<? if( $owns and $edit ): ?>
  <a href="#" class="hidden action-tab span-7 append-bottom portfolio-upload last">Upload Items</a>
<? elseif(!$owns && ($user->isProvider() || (!$user->isProvider() && !$user->isClient()))): ?>
  <a href="#" id="hire-me" class="action-tab span-7 append-bottom last">Hire Me</a>
<? endif ?>

<div id="checklist">
  <? if( $owns and $edit ): ?>
    <? $this->load->view_escaped('profile/checklist') ?>
  <? endif ?>
</div>

<div class ="span-7" id = "portfolio-sidebar-container">
  <? $this->load->view_escaped('profile/featuredPortfolio') ?>
</div>
