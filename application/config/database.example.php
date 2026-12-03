<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| DATABASE CONNECTIVITY SETTINGS (CONTOH / TEMPLATE)
| -------------------------------------------------------------------
| File ini adalah template. File yang dipakai aplikasi adalah
| application/config/database.php dan file itu TIDAK ikut di-commit
| (ada di .gitignore) karena berisi kredensial tiap mesin.
|
| Cara pakai:
|   1. copy file ini menjadi application/config/database.php
|   2. sesuaikan hostname / username / password / database
|
| Import struktur + data awal dari file penilaian_guru.sql
| (sudah termasuk database `project`).
| -------------------------------------------------------------------
*/

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
	'dsn'	=> '',
	'hostname' => 'localhost',
	'username' => 'root',			// ganti sesuai user MySQL lokal
	'password' => '',			// ganti sesuai password MySQL lokal
	'database' => 'penilaian_guru',
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
);