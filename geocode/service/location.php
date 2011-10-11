<?php
  /**
   * Aggregate Location Service
   *
   * Compiles data from the following services:
   * - city
   * - postal code
   */

  class LocationService extends BaseLocationService
  {
     // this service does NOT have a type
     public function __construct()
     {
       parent::__construct();
       $this->type = null;
     } // function

    /**
     * Process service request (see superclass).
     */
    public function process()
    {
      $services = array('Postalcode', 'City');
      foreach ($services as $service)
      {
        $service .= 'Service';
        $serviceObj = new $service;
        if ($serviceObj->process() && isset($serviceObj->obj->data))
        {
          if (!property_exists($this->obj, 'data'))
          {
            $this->obj->response = 1;
            $this->obj->data = array();
          }

          $this->obj->data = array_merge($this->obj->data, $serviceObj->obj->data);
        }

      }

      return property_exists($this->obj, 'data');
    } // function

  } // class