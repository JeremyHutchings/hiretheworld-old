<?
  $empty_links = empty($users_links);
?>

<? if( (!$empty_links and $user->sectionVisible('links')) ): ?>
<div class="span-17 append-bottom" id="section-container">
  <h3 class="span-5 header-lg">Other Profile Links</h3>
  <? echo $this->load->view('profile/icon-row', array('sort_order' => $order['sort_order'], 'section_name' => $section_name, 'addicon' => true)); ?>
  <hr class="section-divider span-16">
  <div class="span-16" id="sub-section">
  <?= form_hidden('section_name', 'links') ?>

  <? if( !empty($users_links) ): ?>
    <? foreach ($users_links as $link): ?>
      <div class="span-16 last">
        <div class="span-10 last"><a href="<?= correct_url($link['url']).(($link['about_me'])? '?rel=author' : '') ?>" ><?= $link['link_name']; ?></a></div>
        <div class="span-6 last"><a href="<?= site_url('settings/clearGoogle') ?>" class="right">remove</a></div>
      </div>
    <? endforeach ?>
  <? elseif($edit): ?>
    <a href="#" id="add-info" class="add-info">+Share your contact information</a>
  <? endif ?>
  </div>
</div>
<? endif ?>