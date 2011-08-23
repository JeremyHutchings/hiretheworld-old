<?= '<?xml version="1.0" encoding="utf-8"?>' . "\n";?>
<rss version="2.0"
    xmlns:dc="http://purl.org/dc/elements/1.1/"
    xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
    xmlns:admin="http://webns.net/mvcb/"
    xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#"
    xmlns:content="http://purl.org/rss/1.0/modules/content/">

	<channel>
    
	<title><?= $feed_name; ?></title>

	<link><?= $feed_url; ?></link>
	<description><?= $page_description; ?></description>
	<dc:language><?= $page_language; ?></dc:language>
	<dc:creator><?= $creator_email; ?></dc:creator>
	
	<dc:rights>Copyright <?= gmdate("Y", time()); ?></dc:rights>
	<admin:generatorAgent rdf:resource="http://www.hiretheworld.com/" />

	<? foreach($jobs as $job): ?>
	<? $job = $jobObject->load($job); ?>
    <item>
			<title><?= $job->_html->title ?></title>
			<link><?= HTW.'freelance/jobs/view/' . $job->id ?></link>
			<guid><?= HTW.'freelance/jobs/view/' . $job->id ?></guid>
			<description>
				<![CDATA[
					<p>
            <strong>Job Terms</strong>: <?= $job->_html->terms() ?><br />
            <strong>Job Category</strong>: <?= $job->subcategory()->category()->_html->name ?><br />
            <strong>Job Subcategory</strong>: <?= $job->subcategory()->_html->name ?><br />
            <strong>Job Description</strong>: <?= $job->_html->description ?>
          </p>
				]]>
			</description>
			<pubDate><?= format_GMT($job->publish_date,'r')?></pubDate>
		</item>
	<? endforeach; ?>
    
    </channel></rss>  
