ALTER TABLE mkt_metadata_niches ADD description TEXT NULL;
ALTER TABLE mkt_metadata_niches ADD custom_title TEXT NULL;

UPDATE mkt_metadata_niches SET description = '<strong>WordPress</strong> is a popular free and open source blogging and content management (CMS) system that is used by individuals and companies alike to build blogs and websites. WordPress is based on PHP and MySQL, but is most widely used because of how user-friendly it is; the website features a &#8220;plug-in architecture&#8221; which means users can select from a library of pre-created templates to achieve the look that they want, and create a sophisticated website without knowing HTML or PHP. WordPress is considered the most popular CMS on the internet due in large part to its simple, user-friendly interface, and how easy it is to install, switch, and manage themes without knowing HTML coding. However, WordPress also allows programmers to develop and extend abilities by building applications through the library of WordPress plugin architecture - with over 18,000 plugins available developers can enhance WordPress sites quickly and easily, including installing plugins to assist with SEO management, web analytics, and managing permalinks. WordPress will allow you to enhance your online web presence by offering you a sophisticated and easy to manage website or blog, so find a contractor experienced in building and managing WordPress sites today. Post a job on Hire the World and find a WordPress expert in just minutes!' WHERE id = 28;
UPDATE mkt_metadata_niches SET custom_title = 'Hire the World\'s Best Wordpress Developers' WHERE id = 28;
UPDATE mkt_metadata_niches SET niche_name = "Bookkeeping" WHERE id = 29;
UPDATE mkt_metadata_niches SET custom_title = 'Hire the World\'s Best Freelance Bookkeepers' WHERE id = 29;

INSERT INTO mkt_metadata_all_niches (mkt_metadata_source_id, mkt_metadata_niche_id, mkt_metadata_type_id)
VALUES (9889,29, 3),
	 (5897,29, 3),
	 (8183,29, 3),
	 (10057,29, 3),
	 (6593,29, 3),
	 (9971,29, 3);
	 
INSERT INTO mkt_metadata_users (user_id, last_checked_date)
VALUES (9889,NOW()),
	 (5897,NOW()),
	 (8183,NOW()),
	 (10057,NOW()),
	 (6593,NOW()),
	 (9971,NOW());
