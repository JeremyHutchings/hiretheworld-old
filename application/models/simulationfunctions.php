<?
class SimulationFunctions extends BaseModel
{
  function displayName()
  {
    return $this->name;
  }

  function cardType()
  {
    return $this->type;
  }

  function is($type)
  {
    switch($type)
    {
      case 'inProgress':
        return $this->inprogress == 'true' || $this->inprogress == 'yes';
        break;
    }
  }

  function amount($param)
  {
    return $this->amount;
  }

  function source()
  {
    return $this;
  }

  function job()
  {
    return $this;
  }

  function owner()
  {
    $this->name = $this->owner_name;
    return $this;
  }

  function application()
  {
    return $this;
  }

  function provider()
  {
    $this->name = $this->provider_name;
    return $this;
  }
}
?>
