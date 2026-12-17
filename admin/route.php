<?php
$p=$_GET['page'];

switch ($p) {
	case 'klien':
		require_once 'klien.php';
		break;
	case 'tambah-klien':
		require_once 'form-klien.php';
		break;
	case 'hapus-klien':
		require_once 'delete-klien.php';
		break;
	case 'proyek':
		require_once 'proyek.php';
		break;
	case 'detail-proyek':
		require_once 'detail-proyek.php';
		break;
	case 'tambah-proyek':
		require_once 'form-proyek.php';
		break;
	case 'hapus-proyek':
		require_once 'delete-proyek.php';
		break;
	case 'riwayat-revisi':
		require_once 'history-revisi.php';
		break;


	default:
		require_once 'dashboard.php';
		break;
}