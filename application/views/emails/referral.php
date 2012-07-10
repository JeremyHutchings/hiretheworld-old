<p>Hi there,</p>

<? if(!empty($message)): ?>
  <p><?=$inviter ?> has invited you to check out HiretheWorld.com.</p>
<? endif ?>
<table align="center">
  <tbody>
    <tr>
      <td>
        <table bgcolor="#0978BE" cellpadding="1">
          <tbody>
            <tr>
              <td>
                <table width="500" bgcolor="#B0E0FF" cellpadding="10">
                  <tbody>
                    <tr>
                      <td>
                        <img src="<?=$avatar ?>"alt="" width="50" height="50"/>
                      </td>
                      <td>
                        <b><?=$inviter ?></b>
                        <? if(!empty($message)): ?>
                          :<br/><em><?=$message ?></em>
                        <? else: ?>
                           has invited you to check out HiretheWorld.com.
                        <? endif ?>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </td>
            </tr>
          </tbody>
        </table>
      </td>
    </tr>
  </tbody>
</table>
<table width="650">
  <tbody>
    <tr>
      <td>
        <p>HiretheWorld provides access to freelancers in 125 countries ready to produce high quality work on demand. Businesses are saving up to 90% of their employment costs.</p>

        <p>Whether you require designs for business branding, online media, websites, blogs, print media, book covers, packaging, or vehicles, post your task for free and begin working smarter today!</p>

        <p>Looking for Work? We have employers looking to access talent from all over the world, sign up now to ensure you don’t miss out.</p>
      </td>
    </tr>
  </tbody>
</table>

<a href="<?=$link ?>"><img src="https://htw.s3.amazonaws.com/static/email/join.png" alt="Join HiretheWorld" width="248" height="44"/></a>
<br/><br/>