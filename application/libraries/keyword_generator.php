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

  /**
   * Filters out a list of stop words from a string
   *
   * @param  string the text to filter
   * @param  string the filter to use: 'search-engine' or 'htw'
   * @return string the filtered text
   */
    function stopWordFilter($text = null, $filter = 'search-engine')
    {
      if ($text == null)
        return;
      if ($filter == null)
        return;

      include 'stopwords.php';

      if($filter == 'htw')
        $stopWords = $htwStopWords;
      else
        $stopWords = $searchEngineStopWords;

      $text = preg_split('/[\s,-:\/&\\\\_]+/',$text);
      foreach ($text as $index => $word) {
        foreach ($stopWords as $stopWord) {
          if(strcasecmp(trim($word), trim($stopWord)) == 0)
          {
            $text[$index] = "";
            continue;
          }
        }
      }
      return implode(" ", $text);
    }

  /**
   * Filters out duplicate words from a string
   *
   * @param  string the text to filter
   * @return string the filtered text
   *
   */
    function removeDuplicateWords($text = null)
    {
      if ($text == null)
        return;

      $text = preg_split('/[\s,-:\/&\\\\_]+/',$text);
      foreach ($text as $index1 => $word) {
        foreach ($text as $index2 => $secondWord) {
          if(strcasecmp(trim($word), trim($secondWord)) == 0 && $index1 != $index2)
          {
            $text[$index1] = "";
            continue;
          }
        }
      }
      return implode(" ", $text);
    }

  /**
   * Splits a string into specified length chunks since adwords only allows max 80 character keywords
   *
   * @param  string the text to split
   * @param  int the length of the strings to split into
   * @return array of $length length strings
   *
   */
    function splitKeywords($text = null, $length = 0)
    {
      if ($text == null)
        return;
      if($length == 0)
        return;

      $text = preg_split('/[\s,-:\/&\\\\_]+/',$text);
      $startIndex = 0;
      $totalLength = 0;
      $textCount = count($text);
      for($i = 0; $i<$textCount; $i++) {
        $totalLength+=strlen($text[$i]);
        if($totalLength+$i-$startIndex>=$length)
        {
          $word = implode(" ", array_slice($text, $startIndex, $i-$startIndex));
          $keywords[] = $word;
          $startIndex = $i;
          $totalLength = strlen($text[$i]);
        }
      }
      if($startIndex<$textCount)
      {
        $keywords[] = implode(" ", array_slice($text, $startIndex, $textCount));
      }

     return $keywords;
    }

  /**
   * Generates a list of keywords from the adwords api for a string
   *
   * @param  string the text to generate keywords for
   * @return array of keywords
   *
   */
    public function generateKeywords($text = null)
    {
      if($text == null)
        return array();
      // Create seed keyword.
      $words = explode("-",$text);

      $keyword = new Keyword();
      $keyword->text = $text;
      $keyword->matchType = 'BROAD';

      // Create selector.
      $selector = new TargetingIdeaSelector();
      $selector->requestType = 'IDEAS';
      $selector->ideaType = 'KEYWORD';
      $selector->requestedAttributeTypes =
          array('CRITERION','COMPETITION', 'AVERAGE_TARGETED_MONTHLY_SEARCHES');

      // Create related to keyword search parameter.
      $selector->searchParameters[] =
          new RelatedToKeywordSearchParameter(array($keyword));

      // Create keyword match type search parameter to ensure unique results.
      $selector->searchParameters[] =
          new KeywordMatchTypeSearchParameter(array('BROAD'));

      // exclude these results.
      include 'stopwords.php';
      foreach ($htwStopWords as $stopWord) {
        $found = false;
        foreach (explode(' ', $keyword->text) as $word) {
          if(strcasecmp(trim($word), trim($stopWord)) == 0)
          {
            $found = true;
            break;
          }
        }
        if(!$found)
        {
          $stopKeyword = new Keyword();
          $stopKeyword->text = trim($stopWord);
          $stopKeyword->matchType = 'BROAD';
          $stopFilter[] = $stopKeyword;
        }
      }
      $selector->searchParameters[] =
          new ExcludedKeywordSearchParameter($stopFilter);

      $selector->searchParameters[] =
          new CompetitionSearchParameter(array('LOW'));

      $english = new Language();
      $english->id = 1000;
      $selector->searchParameters[] =
          new LanguageSearchParameter($english);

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
            $result['monthly_search'] = $averageMonthlySearches;
            $results[] = $result;
          }
        }
        // Advance the paging index.
        $selector->paging->startIndex += PAGE_SIZE;
      } while ($page->totalNumEntries > $selector->paging->startIndex);
        return $results;
    }

  /**
   * Uses the Google Adwords Keyword Suggestion API to return lists of SEO Keywords, given some input text
   * @param  string  $title          Pagetitle that you're genereating keywords for
   * @param  array   $other_keywords Any other keywords, that aren't part of the page title
   * @param  int     $max_keywords   Maximum number of keywords to return
   * @param  array   $salt_words     Any salt words that you want to add to every keyword before it gets fed to the API
   * @return array
   */
  function generateKeywordsForPage($title = null, $other_keywords = null, $max_keywords = 10, $salt_words = null)
  {
    if ($title == null)
      return array();

    $salt_words = $this->stopWordFilter($salt_words);

    $title = $this->stopWordFilter($title);
    $title = $this->removeDuplicateWords($title);
    $title.= ' '.$salt_words;
    $titleWords = explode(" ", $title);

    $other_keywords = $this->stopWordFilter($other_keywords);
    $other_keywords = $this->removeDuplicateWords($other_keywords);
    $other_keywords = $this->splitKeywords($other_keywords, 80-strlen($salt_words));

    foreach ($other_keywords as $key => $value) {
      $other_keywords[$key].= ' '.$salt_words;
    }

    $keywords = array_merge(array($title), $other_keywords);
    $keyword_list = array();
    foreach ($keywords as $keyword) {
      $keyword_list = array_merge($keyword_list, $this->generateKeywords($keyword));
    }
    $CI =& get_instance();
    $CI->db->query('DROP TABLE IF EXISTS tmp_keywords');
    $CI->db->query('CREATE TEMPORARY TABLE tmp_keywords (text char(100), competition DECIMAL(3,2), monthly_search int(11), words int(2) ) ENGINE=MEMORY');
    $CI->db->insert_batch('tmp_keywords', $keyword_list);

    //do filtering here.
    $nameFilter = 'text LIKE "%'.$titleWords[0].'%" ';
    for($i = 1; $i<count($titleWords); $i++)
    {
      $nameFilter.= 'OR text LIKE "%'.$titleWords[$i].'%" ';
    }

    $CI->db->where(array('words >' => 2, 'competition >=' => 0, 'monthly_search >=' => 1))
             ->where('('.$nameFilter.')');

    $keyword_list = $CI->db->order_by('competition ASC, monthly_search DESC, words DESC')->group_by('text')->limit($max_keywords)->get('tmp_keywords')->result();

    // todo: why is this doing the same thing twice?
    if(count($keyword_list) < $max_keywords)
    {
      $keyword_list = array_merge($keyword_list, $CI->db->where(array('words >' => 2, 'competition >=' => 0, 'monthly_search >=' => 1))->order_by('competition ASC, monthly_search DESC, words DESC')->group_by('text')->limit($max_keywords-count($keyword_list))->get('tmp_keywords')->result());
    }

    $CI->db->query('DROP TABLE tmp_keywords');

    return $keyword_list;
  }

  /**
   * Generates a list of keywords from the adwords api from a spreadsheet
   *
   * @param  int     $job_id         The job id to get data for
   * @param  int     $max_keywords   Maximum number of keywords to return
   * @param  string  $site           Type of project to work from: 3 = freelance job| 2 = contest
   * @return array of keywords
   *
   */
  function generateKeywordsFromFile($id = null, $max_keywords = 10, $site = 3)
  {
    if(empty($id)) {
      return array();
    }

    // You might need local-infile=1 in you /etc/mysql/my.cnf for this to work. Also, permissions.

    // $dir = 'C:/Documents and Settings/Administrator/Desktop/adwords/'.$job_id.'/';
    // $dir = '/home/duncan/adwords/'.$job_id.'/';
    $dir = '/tmp/adwords/'.$site.'/'.$id.'/';

    if ($handle = opendir($dir)) {
      while (false !== ($entry = readdir($handle))) {
        if($entry != '.' && $entry != '..')
         $files[]=$entry;
      }
      closedir($handle);
    }

    // echo var_dump($files); exit;

    if(empty($files)) {
      echo 'file not found';
      return array();
    }

    $CI =& get_instance();

    switch ($site) {
      case 2: // contest
        $CI->load->model('project');
        $CI->project->read($id);
        $contest = $CI->project;

        if(empty($contest->name)) {
          return array();
        }

        $title = $contest->name;
        $other_keywords = $contest->public_description;
        $salt_words = $contest->projectType()->name;

        break;

      default:
      case 3: // freelance job
        $CI->load->model('job');
        $job = $CI->job->read($id);

        if(empty($job->title)) {
          return array();
        }

        $title = $job->title;
        $other_keywords = $job->description;
        // foreach ($job->skills() as $skill) {
        //   $other_keywords.= ' '.$skill->name;
        // }
        $salt_words =$job->category()->name;

        break;
    }

    $salt_words = $this->stopWordFilter($salt_words);

    $title = $this->stopWordFilter($title);
    $title = $this->removeDuplicateWords($title);
    $title.= ' '.$salt_words;
    $filterWords = explode(" ", $title);

    $other_keywords = $this->stopWordFilter($other_keywords);
    $other_keywords = $this->removeDuplicateWords($other_keywords);
    $other_keywords = $this->splitKeywords($other_keywords, 80-strlen($salt_words));

    foreach ($other_keywords as $key => $value) {
      $other_keywords[$key].= ' '.$salt_words;
    }

    // Create a temporary table, then load each CSV file into the table
    $CI->db->query('DROP TABLE IF EXISTS tmp_keywords');
    $CI->db->query('CREATE TEMPORARY TABLE `tmp_keywords` (
                    `id` int(11) NOT NULL AUTO_INCREMENT,
                    `text` char(100) DEFAULT NULL,
                    `competition` decimal(3,2) DEFAULT NULL,
                    `monthly_search` int(11) DEFAULT NULL,
                    `words` int(2) DEFAULT NULL,
                    PRIMARY KEY (`id`)
                    ) ENGINE=Memory');

    foreach ($files as $file) {
      $CI->db->query('LOAD DATA LOCAL INFILE \''.$dir.$file.'\'
                      INTO TABLE tmp_keywords
                      FIELDS TERMINATED BY \',\'
                      LINES TERMINATED BY \'\n\'
                      IGNORE 2 LINES
                      (text, competition, monthly_search);');
    }

    // Set the word count (to the number of spaces, plus one) for each row
    $CI->db->query("update tmp_keywords set words = (length(text) - length(replace(text,' ','')) + 1);");

    // Build Filters
    //
    // Create a filter that ensures that the results we get back contain a word from the project title, for relevance
    $nameFilter = 'text LIKE "%'.$filterWords[0].'%" ';
    for($i = 1; $i<count($filterWords); $i++)
    {
      $nameFilter.= 'OR text LIKE "%'.$filterWords[$i].'%" ';
    }

    // Create a filter that ensures that the results we get back don't contain any words from the HTW Stopwords list.
    include 'stopwords.php';
    $stopFilter = 'text NOT LIKE "%'.trim($htwStopWords[0]).'%" ';
    for($i = 1; $i<count($htwStopWords); $i++)
    {
      $stopFilter.= 'AND text NOT LIKE "%'.trim($htwStopWords[$i]).'%" ';
    }

    // Get the initial list of keywords
    $CI->db->where(array('words >' => 2, 'competition >=' => 0, 'monthly_search >=' => 1))
             ->where('('.$nameFilter.')')
             ->where($stopFilter);

    $keyword_list = $CI->db
      ->order_by('competition ASC, monthly_search DESC, words DESC')
      ->group_by('text')
      ->limit($max_keywords)
      ->get('tmp_keywords')
      ->result_array();

    // echo '<pre>';
    // echo var_dump($keyword_list);
    // echo "\n";
    // echo '</pre>';

    // If we didn't get enough keywords initially, try again, without the $nameFilter.
    // This will generally get you more results, at the expense of relevance.
    //
    // Don't fetch any of the initial results again, then concatenate the two lists.
    if(count($keyword_list) > 0 && count($keyword_list) < $max_keywords)
    {
      // Get a list of the ID's we initially fetched.
      $ids = '';
      $comma = '';
      foreach ($keyword_list as $row)
      {
         $ids .= $comma.$row['id'];
         $comma = ',';
      }

      $keyword_list = array_merge($keyword_list, $CI->db
            ->where(array('words >' => 2, 'competition >=' => 0, 'monthly_search >=' => 1))
            ->where($stopFilter)
            ->where('id not in ('.$ids.')')
            ->order_by('competition ASC, monthly_search DESC, words DESC')
            ->group_by('text')
            ->limit($max_keywords-count($keyword_list))
            ->get('tmp_keywords')->result_array());
    }

    $CI->db->query('DROP TABLE tmp_keywords');

    // echo '<pre>';
    // echo var_dump($keyword_list);
    // echo "\n";
    // echo var_dump($ids);
    // echo '</pre>';
    // exit;

    return $keyword_list;
  }

  /*
  * generateKeywordList
  * Generates a list of keywords to put into adwords keyword tool
  * @param  string  $title          Pagetitle that you're generating keywords for
  * @param  array   $other_keywords Any other keywords, that aren't part of the page title
  * @param  array   $salt_words     Any salt words that you want to add to every keyword before it gets fed to the API
  */
  function generateKeywordList($title = null, $other_keywords = null, $salt_words = null)
  {
    if ($title == null)
      return array();

    $salt_words = $this->stopWordFilter($salt_words);

    $title = $this->stopWordFilter($title);
    $title = $this->removeDuplicateWords($title);
    $titleWords = explode(" ", $title);
    $title.= ' '.$salt_words;

    $other_keywords = $this->stopWordFilter($other_keywords);
    $other_keywords = $this->removeDuplicateWords($other_keywords);
    $other_keywords = $this->splitKeywords($other_keywords, 80-strlen($salt_words));

    foreach ($other_keywords as $key => $value) {
      $other_keywords[$key].= ' '.$salt_words;
    }

    $keywords = array_merge(array($title), $other_keywords);

    header('Content-Encoding: UTF-8');
    header('Content-type: text/html; charset=UTF-8');
    foreach ($keywords as $keyword) {
      echo $keyword.'<br/>';
    }
  }
}

?>