/* Anthony, 10/12 */
alter table comments modify body mediumtext null;
ALTER TABLE `fr_jobs`     CHANGE `expiry_date` `expiry_date` DATETIME NULL ;

/* Anthony, 10/18 */
/* Add an invitation flag */
alter table fr_candidates add invited tinyint(1) not null default 0;
update fr_candidates set invited = 1 where status = 5;

/* Anthony, 10/18 */
/* Create table for the contract terms history */
create table fr_contract_terms(id int(11) not null primary key auto_increment, application_id int(11), date datetime, comment_id int(11) not null default 0, bid decimal(14,2), upfront_payment decimal(14,2), delivery tinyint(2));

/* Add a reference to the candidates table */
alter table fr_candidates add terms_id int(11);
insert into fr_contract_terms(application_id, date, bid, upfront_payment, delivery) 
	 select id, activity_date, bid, upfront_payment, delivery from fr_candidates where bid is not null;
update fr_candidates set terms_id=(select max(id) from fr_contract_terms where fr_contract_terms.application_id=fr_candidates.id);

/* Anthony, 10/20 */
/* Close all ended postings */
update fr_jobs set status = 2 where status=6;
/* Open all hired postings that accept applications */
update fr_jobs set status = 4 where status=5 and accept_applications=1;
/* Close all hired postings that don't accept applications */
update fr_jobs set status = 2 where status=5 and accept_applications=0;

/* Anthony, 10/25 */
/* Finalyze all the completed assignments that have feedback provided on both sides */
update fr_candidates set status=11 where id in (select application_id from fr_assignments where id in (select source_id from payments where type=1)) and status=10;