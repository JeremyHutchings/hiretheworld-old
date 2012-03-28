INSERT INTO `mkt_metadata_niches_types` (`mkt_metadata_niche_type`) VALUES ('Industry');
INSERT INTO `mkt_metadata_niches_types` (`mkt_metadata_niche_type`) VALUES ('Geographic');

DELETE FROM `mkt_metadata_niches` WHERE `id` in (4, 6);

UPDATE `mkt_metadata_niches` SET `niche_type`=1 WHERE `id` in (1, 2, 3, 5, 7, 8, 9, 10, 11, 13, 14);

UPDATE `mkt_metadata_niches` SET `niche_type`=2 WHERE `id`='12';
