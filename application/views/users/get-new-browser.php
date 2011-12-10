<<<<<<< HEAD
<p><strong>Look, it's not you, it's me</strong></p>
<p>It's just that I have standards and your browser doesn't.<br />To save this relationship, just download any modern browser</p>
=======
<p><strong>Want to work smarter?</strong></p>
<p>Download any of these modern browsers to ensure the web works how it was designed to.</p>
>>>>>>> master

<div class="span-10 append-bottom">
  <a href="http://www.google.com/chrome"><div class="span-5"><img src="<?= site_url('application/images/chrome-icon.png') ?>" width="48" height="48" alt="chrome" /><span class="new-browser-link">Chrome</span></div></a>
  <a href="http://www.apple.com/safari/download/"><div class="span-5"><img src="<?= site_url('application/images/safari-icon.png') ?>" width="48" height="48" alt="safari" /><span class="new-browser-link">Safari</span></div></a>
</div>
<br />
<div class="span-10">
  <a href="http://www.mozilla.org/en-US/firefox/new/"><div class="span-5"><img src="<?= site_url('application/images/firefox-icon.png') ?>" width="48" height="48" alt="firefox" /><span class="new-browser-link">Firefox</span></div></a>
  <a href="http://www.microsoft.com/download/en/details.aspx?id=43"><div class="span-5"><img src="<?= site_url('application/images/ie9-icon.png') ?>" width="48" height="48" alt="ie9" /><span class="new-browser-link">Internet Explorer 8+</span></div></a>
</div>

<?= form_open(site_url('users/setNoStandards'), array('id'=>'no-standards')) ?>
<?= form_close() ?>