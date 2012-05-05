/* add deleted column to users_referral_connections table */
ALTER TABLE users_referral_connections ADD deleted TINYINT(1) NOT NULL DEFAULT 0;