USE kampus;

INSERT INTO mahasiswa (nama, nim, email)
SELECT 'Budi Santoso', '25523102', 'budi.santoso@students.uii.ac.id'
WHERE NOT EXISTS (SELECT 1 FROM mahasiswa WHERE nim = '25523102');
