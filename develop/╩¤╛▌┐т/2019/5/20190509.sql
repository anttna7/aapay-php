UPDATE `ln_merchants_accounts` as a ,`ln_merchants` as b  SET `a`.`training_type`= `b`.`merchant_status`,`a`.`unit_id`= `b`.`unit_id`  WHERE `a`.`merchant_id`=`b`.`id`  AND `a`.`delete_time` IS NULL;
