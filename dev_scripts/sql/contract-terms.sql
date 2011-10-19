/* Anthony, 10/18 */
/* Create table for the contract terms history */
create table fr_contract_terms(id int(11) not null primary key auto_increment, application_id int(11), date datetime, comment_id int(11) not null default 0, bid decimal(14,2), upfront_payment decimal(14,2), delivery tinyint(2));

/* Add a reference to the candidates table */
alter table fr_candidates add terms_id int(11);
insert into fr_contract_terms(application_id, date, bid, upfront_payment, delivery) 
	 select id, activity_date, bid, upfront_payment, delivery from fr_candidates where bid is not null;
update fr_candidates set terms_id=(select max(id) from fr_contract_terms where fr_contract_terms.application_id=fr_candidates.id);
