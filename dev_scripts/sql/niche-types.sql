-- Add niche types
INSERT INTO `mkt_metadata_niches_types` (`mkt_metadata_niche_type`) VALUES ('Industry');
INSERT INTO `mkt_metadata_niches_types` (`mkt_metadata_niche_type`) VALUES ('Geographic');

-- Remove useless niches
DELETE FROM `mkt_metadata_niches` WHERE `id` in (4, 6);

-- drop stuff that was using the old useless niches
delete from mkt_metadata_all_niches where
mkt_metadata_all_niches.mkt_metadata_niche_id not in (select id from mkt_metadata_niches)
;

-- Assign niche types to niches
UPDATE `mkt_metadata_niches` SET `niche_type`=1 WHERE `id` in (1, 2, 3, 5, 7, 8, 9, 10, 11, 13, 14);
UPDATE `mkt_metadata_niches` SET `niche_type`=2 WHERE `id` in (12);
