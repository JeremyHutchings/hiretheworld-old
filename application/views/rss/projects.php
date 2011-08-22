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

	<? foreach($projects as $project): ?>
	<? $project = $projectObject->load($project); ?>
		<? if($project->professional): ?>
		<item>
			<title>Professional Tourney</title>
			<link><?= HTW.'designtourney/project/'.url_title($project->name).'/entries/' . $project->id ?></link>
			<guid><?= HTW.'designtourney/project/'.url_title($project->name).'/entries/' . $project->id ?></guid>
			<description>
				<![CDATA[
					<p><strong>Prize Amount</strong>: $<?= number_format($project->prize,2) ?></p>
					<p><strong>End Date</strong>: <?= format_GMT($project->end_date()) ?> (GMT)</p>
					<p>Log in as a designer to view this designtourney.</p>
				]]>
			</description>
			<pubDate><?= format_GMT($project->start_date,'r')?></pubDate>
		</item>
		<? elseif($project->private): ?>
		<item>
			<title>Private Tourney</title>
			<link><?= HTW.'designtourney/project/'.url_title($project->name).'/entries/' . $project->id ?></link>
			<guid><?= HTW.'designtourney/project/'.url_title($project->name).'/entries/' . $project->id ?></guid>
			<description>
				<![CDATA[
					<p><strong>Prize Amount</strong>: $<?= number_format($project->prize,2) ?></p>
					<p><strong>End Date</strong>: <?= format_GMT($project->end_date()) ?> (GMT)</p>
					<p>Log in as a designer to view this designtourney.</p>
				]]>
			</description>
			<pubDate><?= format_GMT($project->start_date,'r')?></pubDate>
		</item>
		<? else: ?>
    	<item>
			<title><?= $project->_html->name ?></title>
			<link><?= HTW.'designtourney/project/'.url_title($project->name).'/entries/' . $project->id ?></link>
			<guid><?= HTW.'designtourney/project/'.url_title($project->name).'/entries/' . $project->id ?></guid>
			<description>
				<![CDATA[
					<p><strong>Prize Amount</strong>: $<?= number_format($project->prize,2) ?></p>
					<p><strong>End Date</strong>: <?= format_GMT($project->end_date()) ?> (GMT)</p>
					<p><strong>About our organization</strong>:<?= $project->_html->organization_description ?></p>
					<p><strong>Target Audience</strong>:<?= $project->_html->audience_description ?></p>
				]]>
			</description>
			<pubDate><?= format_GMT($project->start_date,'r')?></pubDate>
		</item>
		<? endif ?>
	<? endforeach; ?>
    
    </channel></rss>  
