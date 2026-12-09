-- setup.sql : tabel materi proyek Ayam Sayur (dari ERD tim, P20) + dua baris contoh
-- Aman dijalankan ulang: tabel tidak dibuat dobel dan contoh tidak ditambah dobel.
-- Bila database belajar_anak sudah dibuat dari kelompok/01_skema.sql, berkas ini tidak mengubah apa pun.
CREATE DATABASE IF NOT EXISTS belajar_anak DEFAULT CHARACTER SET utf8mb4;
USE belajar_anak;

CREATE TABLE IF NOT EXISTS materi (
  id_materi  INT          NOT NULL AUTO_INCREMENT,
  judul      VARCHAR(100) NOT NULL,
  kategori   VARCHAR(30)  NOT NULL,
  isi        TEXT         NOT NULL,
  gambar     VARCHAR(255) NULL,
  urutan     INT          NOT NULL DEFAULT 1,
  PRIMARY KEY (id_materi),
  CONSTRAINT ck_materi_urutan CHECK (urutan >= 1)
) ENGINE=InnoDB;

INSERT INTO materi (judul, kategori, isi, gambar, urutan)
SELECT 'Mengenal Huruf A sampai E', 'huruf',
       'A untuk Apel, B untuk Bola, C untuk Cicak, D untuk Domba, E untuk Es.', 'huruf_ae.png', 1
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM materi WHERE judul = 'Mengenal Huruf A sampai E');

INSERT INTO materi (judul, kategori, isi, gambar, urutan)
SELECT 'Mengenal Angka 1 sampai 5', 'angka',
       'Hitung apel di meja: 1, 2, 3, 4, 5.', 'angka_15.png', 2
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM materi WHERE judul = 'Mengenal Angka 1 sampai 5');
