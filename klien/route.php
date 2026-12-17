<?php
$p=$_GET['page'];

switch ($p) {
	case 'proyek':
		require_once 'proyek.php';
		break;
	case 'detail-proyek':
		require_once 'detail-proyek.php';
		break;
	case 'riwayat-revisi':
		require_once 'history-revisi.php';
		break;
	case 'tambah-revisi':
		require_once 'form-revisi.php';
		break;

	default:
		require_once 'dashboard.php';
		break;
}