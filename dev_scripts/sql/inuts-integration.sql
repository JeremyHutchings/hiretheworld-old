/* Anthony, 04/05/2012 */  
/* Timeline settings */
alter table fr_contract_terms add column `project_timeline` integer(2) NOT NULL default 0;

/* Invoice Trigger Date */
alter table invoices add column `trigger_date` datetime;

/* Timeline fields for job */
alter table fr_jobs add column `project_timeline` integer(2) NOT NULL default 0;
alter table fr_jobs add column `interval` integer NOT NULL default 600000;