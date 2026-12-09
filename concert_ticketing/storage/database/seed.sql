INSERT INTO venues (id, name, city, address, capacity, created_at, updated_at) VALUES
(1, 'Gelora Nusantara Arena', 'Jakarta', 'Jl. Contoh Raya No. 1', 20000, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(2, 'Lembah Pelangi Hall', 'Bandung', 'Jl. Fiktif No. 22', 5000, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT INTO concerts (id, venue_id, title, artist, description, concert_date, status, created_at, updated_at) VALUES
(1, 1, 'Malam Senja Festival', 'Senja Biru Band', 'Konser akbar akhir tahun.', '2027-02-09 19:00:00', 'on_sale', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(2, 2, 'Akustik Laut Tenang', 'Nadira Laut', 'Konser akustik intim.', '2027-03-09 19:00:00', 'on_sale', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(3, 1, 'Bumi Berdentum Live', 'Rimba Elektrik', 'Belum dibuka.', '2027-05-09 19:00:00', 'draft', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT INTO ticket_categories (id, concert_id, name, price, quota, sold, created_at, updated_at) VALUES
(1, 1, 'VIP', 1500000, 100, 0, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(2, 1, 'Festival', 750000, 500, 0, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(3, 1, 'Regular', 350000, 1000, 0, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(4, 2, 'Premium', 600000, 50, 0, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(5, 2, 'Regular', 250000, 300, 0, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT INTO promo_codes (id, code, type, value, is_active, expires_at, created_at, updated_at) VALUES
(1, 'HEMAT10', 'percentage', 10, 1, NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(2, 'POTONG50K', 'fixed', 50000, 1, NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(3, 'KADALUARSA', 'percentage', 20, 1, '2026-01-01 00:00:00', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

-- ---------- Akun login (password semua akun: password123) ----------

INSERT INTO admins (id, name, email, password, created_at, updated_at) VALUES
(1, 'Admin nopal', 'admin@gmail.com', '$2y$12$nSdYmkqGbNpXoZDCWeUehOHvsXDHADXt0JTAWfjrCR3AoxCPKAGZO', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at) VALUES
(1, 'Naufalino', 'nopal@gmail.com', NULL, '$2y$12$8nQ3asGLls9HS8lduO2ijuIKnXYaYy5onZCAxOXUc.n3nugjDDRUq', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(2, 'samil', 'sari@gmail.com', NULL, '$2y$12$thhP7SfdVYWK3L.KZq9t.O1cd38aVI3.SciSj2VSZjVp.MP6qAX6.', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);