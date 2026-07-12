USE aquaos_store;

INSERT INTO products (sku, name, short_description, long_description, price, stock_qty, category) VALUES
('AOS-FIELD-01', 'AquaOS Field Kit', 'Complete field-deployable water-budget monitoring for arid farms.',
'SKU: AOS-FIELD-01
Dimensions: 420 × 280 × 95 mm (enclosure)
Power draw: 2.4 W avg / 4.1 W peak
Materials: UV-stabilized ABS enclosure, stainless flow fittings
Flow range: 0.1–8 L/min
Soil moisture range: 0–100% VWC
Connectivity: LoRa 915 MHz + local SD logging
Operating temp: -10°C to 55°C
Water saved / kit: ~40,000 L / season (field avg)', 24999.00, 18, 'Full Kit'),

('AOS-BENCH-01', 'AquaOS Bench Kit', 'Bench-scale kit for calibration and small-plot trials.',
'SKU: AOS-BENCH-01
Dimensions: 310 × 220 × 70 mm (enclosure)
Power draw: 1.8 W avg / 3.2 W peak
Materials: Powder-coated steel base, polycarbonate cover
Flow range: 0.05–4 L/min
Soil moisture range: 0–100% VWC
Connectivity: USB-C data export
Operating temp: 5°C to 45°C
Water saved / kit: ~12,000 L / season (bench trial avg)', 12999.00, 24, 'Full Kit'),

('AOS-FLOW-01', 'Flow Sensor Module', 'Inline flow sensor add-on for existing AquaOS nodes.',
'SKU: AOS-FLOW-01
Dimensions: 120 × 45 × 32 mm
Power draw: 0.6 W
Materials: Brass body, ceramic rotor
Flow range: 0.1–10 L/min
Accuracy: ±2% of reading
Cable: 1.5 m shielded', 3499.00, 42, 'Add-on'),

('AOS-SOIL-01', 'Soil Probe Module', 'Capacitive soil moisture probe for dryland plots.',
'SKU: AOS-SOIL-01
Dimensions: Probe 180 mm × 12 mm dia.
Power draw: 0.4 W
Materials: 316 stainless shaft, epoxy-sealed head
Moisture range: 0–100% VWC
Depth rating: 0–40 cm install
Cable: 2 m field-rated', 2799.00, 35, 'Add-on'),

('AOS-SOLAR-01', 'Solar Power Pack', '12V solar supply for off-grid field deployments.',
'SKU: AOS-SOLAR-01
Dimensions: Panel 480 × 320 × 25 mm
Power draw: Supplies up to 15 W
Materials: Tempered glass panel, aluminum frame
Battery: 12 Ah LiFePO4 pack included
Runtime: 72 h buffer (no sun)
Mounting: Pole bracket included', 8999.00, 2, 'Add-on');

-- Realistic product photos (gallery, sort_order 0-2) + technical blueprints (description, sort_order 10+)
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

INSERT INTO reviews (product_id, reviewer_name, rating, comment) VALUES
(1, 'H. Abdi', 5, 'Deployed on a 2-hectare plot in Hargeisa. Flow logs matched our manual readings within 3%.'),
(1, 'NGO Field Team', 4, 'Solid enclosure for dust exposure. Setup took one afternoon with two technicians.'),
(1, 'M. Hassan', 5, 'Water budget alerts helped cut over-irrigation in the first month.'),
(2, 'Lab Tech R.', 5, 'Perfect for calibrating sensors before field install. USB export is straightforward.'),
(2, 'Procurement Unit', 4, 'Bench kit arrived complete. Missing one cable clamp in the box, replaced quickly.'),
(2, 'A. Yusuf', 4, 'Good for trial plots. Would like a longer USB cable option.');
