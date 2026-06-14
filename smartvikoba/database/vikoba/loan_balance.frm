TYPE=VIEW
query=select `l`.`loan_id` AS `loan_id`,`m`.`fullname` AS `fullname`,`l`.`total_payable` AS `total_payable`,ifnull(sum(`r`.`amount_paid`),0) AS `total_paid`,`l`.`total_payable` - ifnull(sum(`r`.`amount_paid`),0) AS `remaining_balance` from ((`vikoba`.`loans` `l` join `vikoba`.`members` `m` on(`l`.`member_id` = `m`.`member_id`)) left join `vikoba`.`repayments` `r` on(`l`.`loan_id` = `r`.`loan_id`)) group by `l`.`loan_id`
md5=880c1dc5100f5baf8425a6f2d849550e
updatable=0
algorithm=0
definer_user=root
definer_host=localhost
suid=2
with_check_option=0
timestamp=0001781069431608020
create-version=2
source=SELECT\n    l.loan_id,\n    m.fullname,\n    l.total_payable,\n    IFNULL(SUM(r.amount_paid),0) AS total_paid,\n    (l.total_payable - IFNULL(SUM(r.amount_paid),0))\n    AS remaining_balance\nFROM loans l\nJOIN members m\nON l.member_id = m.member_id\nLEFT JOIN repayments r\nON l.loan_id = r.loan_id\nGROUP BY l.loan_id
client_cs_name=cp850
connection_cl_name=cp850_general_ci
view_body_utf8=select `l`.`loan_id` AS `loan_id`,`m`.`fullname` AS `fullname`,`l`.`total_payable` AS `total_payable`,ifnull(sum(`r`.`amount_paid`),0) AS `total_paid`,`l`.`total_payable` - ifnull(sum(`r`.`amount_paid`),0) AS `remaining_balance` from ((`vikoba`.`loans` `l` join `vikoba`.`members` `m` on(`l`.`member_id` = `m`.`member_id`)) left join `vikoba`.`repayments` `r` on(`l`.`loan_id` = `r`.`loan_id`)) group by `l`.`loan_id`
mariadb-version=100432
