<?php

  require_once 'google-adwords-api-client/Google/Api/Ads/AdWords/Lib/AdWordsUser.php';
  require_once 'google-adwords-api-client/Google/Api/Ads/Common/Util/MapUtils.php';

  define('PAGE_SIZE', 500);

  class keyword_generator extends AdWordsUser
  {
    var $username = "adwords_sandbox_admin@hiretheworld.com";
    var $password = "getshitdone";
    var $currencyCode = "CAD";
    var $developerToken;
    var $targetingIdeaService;

     /**
     * Constructor
     *
     * @access  public
     *
     */
    public function __construct()
    {
      $this->developerToken = $this->username.'++'.$this->currencyCode;
      parent::__construct(null, $this->username, $this->password, $this->developerToken);
      $this->SetDefaultServer("https://adwords-sandbox.google.com/");
      $this->LogAll();
      $this->SetClientId('3288154387');

      try {
        // Get the service, which loads the required classes.
        $this->targetingIdeaService = $this->GetService('TargetingIdeaService', 'v201109');
      } catch (Exception $e) {
        echo 'Caught exception: ',  $e->getMessage(), "\n";
        var_dump($e);
      }
    }

    public function generateKeywords($text = null)
    {
      if($text == null)
        return array();
      // Create seed keyword.
      $words = explode("-",$text);

      foreach ($words as $word) {
        $keyword = new Keyword();
        $keyword->text = $word;
        $keyword->matchType = 'BROAD';
        $keywords[] = $keyword;
      }


      // Create selector.
      $selector = new TargetingIdeaSelector();
      $selector->requestType = 'IDEAS';
      $selector->ideaType = 'KEYWORD';
      $selector->requestedAttributeTypes =
          array('CRITERION','COMPETITION', 'AVERAGE_TARGETED_MONTHLY_SEARCHES');

      // Create related to keyword search parameter.
      $selector->searchParameters[] =
          new RelatedToKeywordSearchParameter($keywords);

      // Create keyword match type search parameter to ensure unique results.
      $selector->searchParameters[] =
          new KeywordMatchTypeSearchParameter(array('BROAD'));
      // exclude these results.
      $exclude = new Keyword();
      $exclude->text = 'red herring';
      $exclude->matchType = 'BROAD';
      $selector->searchParameters[] =
          new ExcludedKeywordSearchParameter(array($exclude));

      // Set selector paging (required by this service).
      $selector->paging = new Paging(0, PAGE_SIZE);

      $results = array();
      do {
        // Make the get request.
        $page = $this->targetingIdeaService->get($selector);

        // Display results.
        if (isset($page->entries)) {
          foreach ($page->entries as $targetingIdea) {
            $data = MapUtils::GetMap($targetingIdea->data);
            $keyword = $data['CRITERION']->value;
            $averageMonthlySearches = isset($data['AVERAGE_TARGETED_MONTHLY_SEARCHES']->value)? $data['AVERAGE_TARGETED_MONTHLY_SEARCHES']->value : 0;
            $competition = isset($data['COMPETITION']->value) ? $data['COMPETITION']->value : 0;
            $result['text'] = $keyword->text;
            $result['words'] = count(explode(" ",$keyword->text));
            //$result['matchType'] = $keyword->matchType;
            $result['competition'] = $competition;
            $result['monthlySearch'] = $averageMonthlySearches;
            $results[] = $result;
          }
        }
        // Advance the paging index.
        $selector->paging->startIndex += PAGE_SIZE;
      } while ($page->totalNumEntries > $selector->paging->startIndex);
        return $results;
    }
  }

?>