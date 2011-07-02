<div class="span-24 white-background">
  <div class="span-6 prepend-top prepend-1">
    <? if( $this->auth_user->hasCompleted('contact') ): ?>
      <div class="span-6 last done <?= ($page=='contact')? 'active':'' ?>">Personal Information</div>
    <? else: ?>
      <a href="<?= site_url('users/contact-information') ?>" title="Personal Information" class="filter <?= ($page=='contact')? 'active':'' ?>">Personal Information</a>
    <? endif ?>
  </div>
  <div class="span-6 prepend-top prepend-1">
    <? if( $this->auth_user->hasCompleted('interests') ): ?>
      <div class="span-6 last done <?= ($page=='interests')? 'active':'' ?>">Interests &amp; Specialties</div>
    <? else: ?>
      <a href="<?= site_url('users/contact-information') ?>" title="Interests and Specialties" class="filter <?= ($page=='interests')? 'active':'' ?>">Interests &amp; Specialties</a>
    <? endif ?>
  </div>
</div>
