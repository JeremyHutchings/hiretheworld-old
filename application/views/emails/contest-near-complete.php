<p>Hi <?= $user->_html->user_name ?>,</p>
<p>
I hope you’re enjoying watching the designs roll in as much as I am. I just wanted to make sure you were aware of the “<a href="<?= email_url($email_address, 'designtourney/projects/add-ons/'.$project->id) ?>">design contest extension</a>” option. The extension adds 5 additional days onto your design contest, giving you some extra time if you’re still searching for something special. The extension option is available on your design contest display page under “upgrade design contest” and costs $35. Some design contest holders increase the size of the prize (also under the “upgrade contest” button) to keep designers engaged, but that’s completely up to you.
</p>
<p>If you have any questions, comments or concerns, please feel free to contact me.
</p>
<p>
Thanks!
</p>
<?= $signature ?>