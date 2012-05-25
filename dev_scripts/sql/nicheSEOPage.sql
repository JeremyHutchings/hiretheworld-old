ALTER TABLE mkt_metadata_niches ADD COLUMN niche_url VARCHAR(50);
ALTER TABLE `htw`.`mkt_metadata_niches` ADD UNIQUE INDEX (`niche_url`); 
INSERT INTO mkt_metadata_niches (niche_name, niche_type) 
VALUES  ('Blog Design', 1),
	('Business Website', 1),
	('Trip Planning', 1), 
	('Personal Tasks', 1), 
	('How It Works Video',1), 
	('Presentation', 1),
	('Classified Postings', 1),
	('Internet Marketing', 1)
	;
UPDATE mkt_metadata_niches SET niche_url = LOWER(REPLACE(TRIM(niche_name), ' ', '-'));
UPDATE mkt_metadata_niches SET niche_url = 'realtors-and-realty' WHERE niche_name = "Realtors &amp; Realty";