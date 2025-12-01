<?php
function validateNamaObat($nama) {
    $nama = trim($nama);

    if (strlen($nama) < 4) {
        return false;
    }

    if (strlen($nama) > 50) {
        return false;
    }

    if (!preg_match("/^[A-Za-z0-9\s]+$/", $nama)) {
        return false;
    }

    if (preg_match("/^[0-9]+$/", $nama)) {
        return false;
    }

    return true;
}