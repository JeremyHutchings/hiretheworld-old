/* Anthony, 12/19 */
/* Renaming assignments to contracts in the 'reasons' table */
update reasons set name = 'Contract was completed' where id=1;
update reasons set name = 'Contract was not completed' where id=2;
update reasons set name = 'Contract was cancelled' where id=3;
update reasons set name = 'Contract was rejected by freelancer' where id=4;
