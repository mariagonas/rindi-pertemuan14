CREATE TABLE IF NOT EXISTS catatan (
  id SERIAL PRIMARY KEY,
  judul VARCHAR(100) NOT NULL,
  isi TEXT,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO catatan (judul, isi) VALUES
('Belajar Docker hari ini', 'Belajar Docker hari ini'),
('CPMK-4 Platform Security Basics', 'CPMK-4 Platform Security Basics'),
('Rindi Berjalan!', 'Rindi Berjalan!');