ALTER TABLE mkt_metadata_niche_landing_pages ADD COLUMN external_domain VARCHAR(45);
UPDATE `mkt_metadata_niche_landing_pages` SET `external_domain`='bookcoverdesign.me' WHERE `id`='1'; 