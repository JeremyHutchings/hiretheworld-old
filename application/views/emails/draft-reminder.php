<h3>Hello and thanks for visiting HiretheWorld!</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<? if( isset($user->first_name) ): ?>
  <p>Hello <?= $user->_html->first_name ?>,</p>
<? else: ?>
  <p>Hello <?= $user->_html->user_name ?>,</p>
<? endif ?>
<p>
  My name is Evan, I'm your personal Design Contest expert here at HiretheWorld. I just wanted to let you know that when you're ready to proceed with your design contest, I'll be standing by to help, making sure you get a great result.
</p>
<p>
  In the meantime, if you're looking to get the most out of your contest and become a bona-fide "contest-ologist", I'd recommend looking through some of the helpful hints attached to this message (it's short, I promise!).
</p>
<p>
  Looking forward to helping you get an amazing design!
</p>
<?= $signature ?>
