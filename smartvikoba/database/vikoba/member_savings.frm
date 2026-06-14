TYPE=VIEW
query=select `m`.`member_id` AS `member_id`,`m`.`fullname` AS `fullname`,ifnull(sum(`c`.`amount`),0) AS `total_savings` from (`vikoba`.`members` `m` left join `vikoba`.`contributions` `c` on(`m`.`member_id` = `c`.`member_id`)) group by `m`.`member_id`
md5=c0c4e4ca48cbf51a4614f7527f11307d
updatable=0
algorithm=0
definer_user=root
definer_host=localhost
suid=2
with_check_option=0
timestamp=0001781069367559121
create-version=2
source=SELECT\n    m.member_id,\n    m.fullname,\n    IFNULL(SUM(c.amount),0) AS total_savings\nFROM members m\nLEFT JOIN contributions c\nON m.member_id = c.member_id\nGROUP BY m.member_id
client_cs_name=cp850
connection_cl_name=cp850_general_ci
view_body_utf8=select `m`.`member_id` AS `member_id`,`m`.`fullname` AS `fullname`,ifnull(sum(`c`.`amount`),0) AS `total_savings` from (`vikoba`.`members` `m` left join `vikoba`.`contributions` `c` on(`m`.`member_id` = `c`.`member_id`)) group by `m`.`member_id`
mariadb-version=100432
