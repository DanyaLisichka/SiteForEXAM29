SELECT p.brand,
       COUNT(w.id) AS warranty_count,
       ROUND(AVG(w.duration_months), 1) AS avg_months,
       SUM(DATE_ADD(w.purchased_on, INTERVAL w.duration_months MONTH) >= CURRENT_DATE) AS active_count,
       MAX(DATE_ADD(w.purchased_on, INTERVAL w.duration_months MONTH)) AS last_expiry
FROM products AS p
JOIN warranties AS w ON w.product_id = p.id
GROUP BY p.brand
HAVING COUNT(w.id) >= 2
ORDER BY p.brand;
