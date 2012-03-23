/** Sasan - March 22 **/

/* Adding Expiry dates to contracts **/
alter table fr_contract_terms add column `expiry_date` datetime NOT NULL;
/* Who offered the contract */
alter table fr_contract_terms add column `user_id` integer(11) NOT NULL;
/* All initial contracts are offered by the candidate */
update fr_contract_terms 
	 set user_id = (select fr_candidates.provider_id from fr_candidates where fr_candidates.id = fr_contract_terms.application_id);