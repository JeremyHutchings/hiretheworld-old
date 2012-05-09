<p>Hello <?= $user->_html->user_name ?>,</p>
<p>
I just want to remind you that your designer is still waiting for you to accept the design files waiting for you in the <a href="<?= email_url('designtourney/projects/wrap-up/'.$project->id, false, $email_address) ?>">contest wrap-up section</a>. As soon as you’ve clicked “I’m happy with these files” and continue to the last step, we can release the payment to the winner.
</p>
<p>As always, if you have any questions, please feel free to contact me.
</p>
<p>
Thanks very much!
</p>
<?= $signature ?>