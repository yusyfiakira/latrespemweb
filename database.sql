DROP DATABASE IF EXISTS bioskop;
CREATE DATABASE bioskop;
USE bioskop;
CREATE TABLE users(id_user INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(50) UNIQUE,password VARCHAR(255),nama_lengkap VARCHAR(100),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE film(id_film INT AUTO_INCREMENT PRIMARY KEY,judul_film VARCHAR(255),sutradara VARCHAR(255),harga_tiket INT);
INSERT INTO users(username,password,nama_lengkap) VALUES ('admin','admin','Administrator');
INSERT INTO film(judul_film,sutradara,harga_tiket) VALUES('Pengkhianat Jed','Hanung Bramantyo',75000),('Filosofi Kopi','Angga Dwimas Sasana',95000);
