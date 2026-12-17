-- ============================================================================
-- p21_jawaban.sql — Worksheet P21: SQL Query (Bagian 1 sampai 4)
-- Nama  : Zahra Maziluna Putri Aditia
-- NIM   : 25523246
-- Kelas : B
-- ============================================================================

USE hr;

-- BAGIAN 1: SELECT, WHERE, dan ORDER BY
SELECT first_name, last_name, email FROM employees WHERE department_id = 50 ORDER BY last_name ASC;
SELECT last_name, salary, salary * 12 AS gaji_setahun FROM employees WHERE salary BETWEEN 5000 AND 8000 ORDER BY gaji_setahun DESC;
SELECT last_name FROM employees WHERE last_name LIKE '_a%';
SELECT last_name, job_id, hire_date FROM employees WHERE job_id IN ('ST_CLERK', 'SH_CLERK') AND hire_date BETWEEN '1998-01-01' AND '1998-12-31' ORDER BY hire_date ASC;
SELECT DISTINCT job_id FROM employees WHERE department_id = 50;
SELECT last_name, salary, commission_pct FROM employees WHERE commission_pct >= 0.3 ORDER BY commission_pct DESC, last_name ASC;
SELECT last_name FROM employees WHERE commission_pct = NULL;
SELECT last_name FROM employees WHERE department_id = 80 OR department_id = 50 AND salary > 8000;
SELECT last_name FROM employees WHERE (department_id = 80 OR department_id = 50) AND salary > 8000;
SELECT last_name FROM employees WHERE department_id NOT IN (10, 20);

-- BAGIAN 2: Fungsi Agregat, GROUP BY, dan HAVING
SELECT COUNT(*) AS jumlah_pegawai, SUM(salary) AS total_gaji, ROUND(AVG(salary), 2) AS rata_gaji FROM employees WHERE department_id = 50;
SELECT job_id, COUNT(*) AS jumlah_pegawai FROM employees GROUP BY job_id ORDER BY jumlah_pegawai DESC;
SELECT department_id, COUNT(*) AS jumlah_pegawai, ROUND(AVG(salary), 2) AS rata_gaji FROM employees GROUP BY department_id HAVING COUNT(*) > 5;
SELECT manager_id, COUNT(*) AS jumlah_bawahan FROM employees WHERE manager_id IS NOT NULL GROUP BY manager_id HAVING COUNT(*) >= 5;
SELECT COUNT(*), COUNT(commission_pct), COUNT(DISTINCT department_id) FROM employees;
SELECT department_id, COUNT(*) AS jumlah_pegawai FROM employees GROUP BY department_id;
SELECT department_id, AVG(salary) AS rata_gaji FROM employees GROUP BY department_id HAVING AVG(salary) > 8000;
SELECT department_id, job_id, SUM(salary) AS total_gaji FROM employees GROUP BY department_id, job_id;
SELECT department_id, COUNT(*) AS jumlah FROM employees WHERE salary >= 5000 GROUP BY department_id HAVING COUNT(*) >= 3 ORDER BY jumlah DESC;

-- BAGIAN 3: JOIN dan Subquery
SELECT e.last_name, j.job_title, e.salary FROM employees e JOIN jobs j ON e.job_id = j.job_id WHERE e.department_id = 60;
SELECT e.last_name, d.department_name, l.city FROM employees e JOIN departments d ON e.department_id = d.department_id JOIN locations l ON d.location_id = l.location_id WHERE l.city = 'Seattle';
SELECT d.department_name, l.city, c.country_name FROM departments d JOIN locations l ON d.location_id = l.location_id JOIN countries c ON l.country_id = c.country_id WHERE c.country_name <> 'United States of America';
SELECT d.department_name FROM departments d LEFT JOIN employees e ON d.department_id = e.department_id WHERE e.employee_id IS NULL;
SELECT d.department_name, COUNT(e.employee_id) AS jumlah_pegawai FROM departments d LEFT JOIN employees e ON d.department_id = e.department_id GROUP BY d.department_id, d.department_name;
SELECT e.last_name AS pegawai, m.last_name AS atasan FROM employees e LEFT JOIN employees m ON e.manager_id = m.employee_id WHERE e.department_id = 60;
SELECT last_name, salary FROM employees WHERE salary > (SELECT AVG(salary) FROM employees);
SELECT last_name FROM employees WHERE department_id = (SELECT department_id FROM employees WHERE last_name = 'Zlotkey') AND last_name <> 'Zlotkey';
SELECT last_name FROM employees WHERE department_id IN (SELECT department_id FROM departments WHERE location_id IN (SELECT location_id FROM locations WHERE city = 'Seattle'));
SELECT last_name, salary FROM employees WHERE salary > ALL (SELECT salary FROM employees WHERE department_id = 60);
SELECT last_name FROM employees WHERE department_id IN (SELECT department_id FROM departments WHERE location_id = 1700);
SELECT ROUND(AVG(salary), 2) AS rata_seluruh FROM employees;
SELECT d.department_name, ROUND(AVG(e.salary), 2) AS rata_gaji FROM employees e JOIN departments d ON e.department_id = d.department_id GROUP BY d.department_id, d.department_name;
SELECT d.department_name, ROUND(AVG(e.salary), 2) AS rata_gaji FROM employees e JOIN departments d ON e.department_id = d.department_id GROUP BY d.department_id, d.department_name HAVING AVG(e.salary) > (SELECT AVG(salary) FROM employees) ORDER BY rata_gaji DESC;

-- BAGIAN 4: Query untuk PustakaUII
USE pustakauii;

SELECT b.judul, p.tanggal_pinjam FROM anggota a JOIN peminjaman p ON a.anggota_id = p.anggota_id JOIN detail_peminjaman dp ON p.peminjaman_id = dp.peminjaman_id JOIN buku b ON dp.buku_id = b.buku_id WHERE a.nama = 'Rina';
SELECT pg.nama, COUNT(dp.peminjaman_id) AS kali_dipinjam FROM pengarang pg JOIN buku_pengarang bp ON pg.pengarang_id = bp.pengarang_id JOIN buku b ON bp.buku_id = b.buku_id JOIN detail_peminjaman dp ON b.buku_id = dp.buku_id GROUP BY pg.pengarang_id, pg.nama ORDER BY kali_dipinjam DESC;
SELECT b.judul, a.nama AS nama_anggota, p.tanggal_jatuh_tempo FROM detail_peminjaman dp JOIN peminjaman p ON dp.peminjaman_id = p.peminjaman_id JOIN anggota a ON p.anggota_id = a.anggota_id JOIN buku b ON dp.buku_id = b.buku_id WHERE dp.tanggal_kembali IS NULL;
SELECT b.judul FROM buku b LEFT JOIN detail_peminjaman dp ON b.buku_id = dp.buku_id WHERE dp.buku_id IS NULL;
SELECT a.nama, SUM(dp.denda) AS total_denda FROM anggota a JOIN peminjaman p ON a.anggota_id = p.anggota_id JOIN detail_peminjaman dp ON p.peminjaman_id = dp.peminjaman_id GROUP BY a.anggota_id, a.nama HAVING SUM(dp.denda) > 0 ORDER BY total_denda DESC;
SELECT a.nama FROM anggota a LEFT JOIN kartu k ON a.anggota_id = k.anggota_id WHERE k.kartu_id IS NULL;
SELECT b.judul, COUNT(bp.pengarang_id) AS jumlah_pengarang FROM buku b JOIN buku_pengarang bp ON b.buku_id = bp.buku_id GROUP BY b.buku_id, b.judul HAVING COUNT(bp.pengarang_id) > 1;
SELECT judul, jumlah_eksemplar FROM buku WHERE jumlah_eksemplar > (SELECT AVG(jumlah_eksemplar) FROM buku);
SELECT nama FROM anggota WHERE anggota_id IN (SELECT p.anggota_id FROM peminjaman p JOIN detail_peminjaman dp ON p.peminjaman_id = dp.peminjaman_id WHERE dp.buku_id IN (SELECT b.buku_id FROM buku b JOIN kategori k ON b.kategori_id = k.kategori_id WHERE k.nama_kategori = 'Komputer'));
SELECT b.judul, DATEDIFF(dp.tanggal_kembali, p.tanggal_jatuh_tempo) AS keterlambatan_hari, dp.denda FROM detail_peminjaman dp JOIN peminjaman p ON dp.peminjaman_id = p.peminjaman_id JOIN buku b ON dp.buku_id = b.buku_id WHERE dp.tanggal_kembali > p.tanggal_jatuh_tempo;
