1. CHANGE promo_code to unique (TABLE : promos)
2. CHANGE member_email to unique (TABLE : members)
3. ADD is_paid to (TABLE : members_promo)
4. ADD payment_date to (TABLE : members_promo)

UPDATE members_promo AS a
INNER JOIN members AS b 
    ON a.member_id = b.id
LEFT JOIN referrals AS c
    ON b.added_by_referral_id = c.id
SET 
    a.is_paid = TRUE,
    a.payment_date = a.date_reg
WHERE b.member_status_id = '1';



SELECT a.member_id, COUNT(*) AS total_records
FROM members_promo AS a
INNER JOIN members AS b 
ON a.member_id = b.id
WHERE b.member_status_id = '1'
GROUP BY a.member_id;

5. ADD new (TABLE : gc_images)

6. ADD payment_method to (TABLE : members_promo)
