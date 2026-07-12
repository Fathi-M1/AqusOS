USE aquaos_store;

DELETE FROM product_images;
ALTER TABLE product_images AUTO_INCREMENT = 1;

INSERT INTO product_images (product_id, image_path, sort_order) VALUES
(1, '/aquaos-store/assets/images/products/field-kit-main.png', 0),
(1, '/aquaos-store/assets/images/products/field-kit-angle2.png', 1),
(1, '/aquaos-store/assets/images/products/field-kit-field.png', 2),
(1, '/aquaos-store/assets/images/products/field-kit-1.svg', 10),
(1, '/aquaos-store/assets/images/products/field-kit-2.svg', 11),
(1, '/aquaos-store/assets/images/products/field-kit-3.svg', 12),
(2, '/aquaos-store/assets/images/products/bench-kit-main.png', 0),
(2, '/aquaos-store/assets/images/products/bench-kit-angle2.png', 1),
(2, '/aquaos-store/assets/images/products/bench-kit-field.png', 2),
(2, '/aquaos-store/assets/images/products/bench-kit-1.svg', 10),
(2, '/aquaos-store/assets/images/products/bench-kit-2.svg', 11),
(3, '/aquaos-store/assets/images/products/flow-sensor-main.png', 0),
(3, '/aquaos-store/assets/images/products/flow-sensor-angle2.png', 1),
(3, '/aquaos-store/assets/images/products/flow-sensor-field.png', 2),
(3, '/aquaos-store/assets/images/products/flow-sensor-1.svg', 10),
(3, '/aquaos-store/assets/images/products/flow-sensor-2.svg', 11),
(4, '/aquaos-store/assets/images/products/soil-probe-main.png', 0),
(4, '/aquaos-store/assets/images/products/soil-probe-angle2.png', 1),
(4, '/aquaos-store/assets/images/products/soil-probe-field.png', 2),
(4, '/aquaos-store/assets/images/products/soil-probe-1.svg', 10),
(4, '/aquaos-store/assets/images/products/soil-probe-2.svg', 11),
(5, '/aquaos-store/assets/images/products/solar-pack-main.png', 0),
(5, '/aquaos-store/assets/images/products/solar-pack-angle2.png', 1),
(5, '/aquaos-store/assets/images/products/solar-pack-field.png', 2),
(5, '/aquaos-store/assets/images/products/solar-pack-1.svg', 10),
(5, '/aquaos-store/assets/images/products/solar-pack-2.svg', 11);
