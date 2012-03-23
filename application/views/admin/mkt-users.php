<div id="report" class="span-24">
  <div class="span-24 prepend-top">
    <? if($selected == 'selected' ): ?>
      <p>These users have been selected fo use in marketing. You can change their niche or remove them from the list of marketing contests.</p>
    <? elseif($selected == 'rejected' ): ?>
      <p>These users were marked as not suitable for use in marketing.</p>
    <? elseif($selected == 'waiting' ): ?>
      <p>These users haven't been reviewed for their suitability for use in marketing yet. Go through them and choose yes or no for each one and choose a niche that the contest falls into.</p>
    <? endif ?>
  </div>
  <table>
    <thead>
      <tr>
        <th class="first span-1" rowspan=2>Avatar</th>
        <th class="span-1" rowspan=2>User Name</th>
        <th class="span-4" rowspan=2>Contact</th>
        <th class="span-1" rowspan=2>Profile</th>
        <th class="span-1" rowspan=2>Total Earned</th>
        <th class="span-1" rowspan=2>Niche</th>
        <th class="span-2" rowspan=2>Flag for Marketing?</th>
      </tr>
    </thead>
    <tbody>
    <? foreach ($users as $user): $userObject = $userObject->load($user) ?>
      <tr>
        <td class="first">
          <a href ="<?= site_url('profile').$user->user_name ?>"><img src="<?= $userObject->avatar() ?>" alt="<?= $user->user_name ?>" /></a>
        </td>
        <td>
          <a href ="<?= site_url('profile').$user->user_name ?>"><?= $user->user_name ?></a>
        </td>
        <td>
          <?= $user->first_name.' '.$user->last_name ?><br/>
          <?= $user->email_address ?><br/>
          <? $address = $userObject->address() ?>
          <?= $address->countryCode().'-'.$address->areaCode().'-'.$address->phoneNumber() ?><br/>
          <?= $address->country()->name ?>
        </td>
        <td>
          <?= $user->profile_completeness.'%' ?>
        </td>
        <td>
          <?= money($user->total) ?>
        </td>
        <td>
            <?= form_open('admin/updateMktMaterial') ?>
            <?= form_multiselect('niches[]',$niches, $userObject->getNiches()) ?>
          </td>
          <td>
            <?= form_hidden('user-id', $user->id) ?>
            <?= form_hidden('pageNum', $pageNum) ?>
            <?= form_hidden('selected', $selected) ?>
            <? if($selected == 'waiting'): ?>
              <?= form_submit('Yes', 'Yes') ?>
              <?= form_submit('No', 'No') ?>
            <? elseif($selected == 'rejected'): ?>
              <?= form_submit('Yes', 'Yes') ?>
            <? else: ?>
              <?= form_submit('Update', 'Update') ?>
              <?= form_submit('Remove', 'Remove') ?>
            <? endif ?>
            <?= form_close() ?>
            </form>
           </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
</div>
