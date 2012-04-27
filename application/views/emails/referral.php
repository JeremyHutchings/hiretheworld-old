<h2><?=$inviter ?> has invited you to HiretheWorld!</h2>

<p>Hi there!</p>

<p><?=$inviter ?> has invited you to check out HiretheWorld.com.</p>

<? if(!empty($message)): ?>
  <table width="500" bgcolor="#dfdfdf" cellpadding="15">
    <tbody>
      <tr>
        <td>
          <b><?=$inviter ?>:</b><br/>
          <em><?=$message ?></em>
        </td>
      </tr>
    </tbody>
  </table>
<? endif ?>

<p>HiretheWorld provides access to freelancers in 125 countries ready to produce high quality work on demand. Businesses are saving up to 90% of their employment costs.</p>

<p>Whether you require marketing, SEO, website improvements, writing, book keeping, administrative assistant or graphic design, post your task for free and begin working smarter today!</p>

<p>Looking for Work? We have employers looking to access talent from all over the world, sign up now to ensure you don’t miss out.</p>

<a href="<?=$link ?>"><img src="https://htw.s3.amazonaws.com/static/email/join.png" alt="Join HiretheWorld" width="338" height="56"/></a>
<br/><br/>