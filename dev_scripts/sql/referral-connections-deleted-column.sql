/* add deleted column to users_referral_connections table */
ALTER TABLE users_referral_connections ADD deleted TINYINT(1) NOT NULL DEFAULT 0;
/* add created date column to referral connections and email referral tables */
ALTER TABLE users_referral_connections ADD created DATETIME;
ALTER TABLE users_email_referrals ADD created DATETIME;
/* set previous entries to created now */
UPDATE users_referral_connections SET created = NOW();
UPDATE users_email_referrals SET created = NOW();