UPDATE img_products i
JOIN products p ON p.id = i.product_id
SET i.img_path = CASE p.slug
    WHEN 'dell-xps-13'                     THEN 'images/products/dell-xps-13.jpg'
    WHEN 'hp-spectre-x360'                 THEN 'images/products/hp-spectre-x360.jpg'
    WHEN 'asus-rog-strix'                  THEN 'images/products/asus-rog-strix.jpg'
    WHEN 'msi-optix-mag272cqr'             THEN 'images/products/msi-optix-mag272cqr.jpg'
    WHEN 'gigabyte-geforce-rtx-3080'       THEN 'images/products/gigabyte-rtx-3080.png'
    WHEN 'corsair-vengeance-lpx-16gb-ddr4' THEN 'images/products/corsair-vengeance-lpx.jpg'
    ELSE i.img_path
END
WHERE i.img_path = 'images/';
