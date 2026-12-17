<?php
// config.php - koneksi database + class Database (nama function sesuai materi)
session_start();
date_default_timezone_set('Asia/Jakarta');

class Database {
    public $conn;

    function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "rental_ps");
        if ($this->conn->connect_error) {
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }
    }

    function esc($v) {
        return $this->conn->real_escape_string($v);
    }

    // membuat kalimat WHERE dari array ['kolom'=>'nilai']
    function where($w) {
        if (empty($w)) { return ""; }
        $a = [];
        foreach ($w as $k => $v) {
            $a[] = $k . "='" . $this->esc($v) . "'";
        }
        return " WHERE " . implode(" AND ", $a);
    }

    // SELECT -> array baris, selain SELECT -> true/false
    function sql($q) {
        $r = $this->conn->query($q);
        if ($r === true || $r === false) { return $r; }
        $d = [];
        while ($row = $r->fetch_assoc()) { $d[] = $row; }
        return $d;
    }

    function show($tabel) {
        return $this->sql("SELECT * FROM $tabel");
    }

    function getWhere($tabel, $w) {
        return $this->sql("SELECT * FROM $tabel" . $this->where($w));
    }

    function get($tabel, $w) {
        $d = $this->getWhere($tabel, $w);
        if (empty($d)) { return null; }
        return $d[0];
    }

    function countWhere($tabel, $w) {
        return count($this->getWhere($tabel, $w));
    }

    function insert($tabel, $data) {
        $kolom = [];
        $isi = [];
        foreach ($data as $k => $v) {
            $kolom[] = $k;
            $isi[] = "'" . $this->esc($v) . "'";
        }
        return $this->sql("INSERT INTO $tabel (" . implode(",", $kolom) . ") VALUES (" . implode(",", $isi) . ")");
    }

    function save($tabel, $data, $w) {
        $set = [];
        foreach ($data as $k => $v) {
            $set[] = $k . "='" . $this->esc($v) . "'";
        }
        return $this->sql("UPDATE $tabel SET " . implode(",", $set) . $this->where($w));
    }

    function del($tabel, $w) {
        return $this->sql("DELETE FROM $tabel" . $this->where($w));
    }
}

$db = new Database();

function rupiah($n) {
    return "Rp" . number_format($n, 0, ',', '.');
}

function e($s) {
    return htmlspecialchars($s);
}
