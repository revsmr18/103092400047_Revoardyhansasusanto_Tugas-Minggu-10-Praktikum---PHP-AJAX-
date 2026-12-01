
<?php

if (isset($_POST['nama'])) {

    $nama = trim($_POST['nama']);

    if ($nama == "") {
        echo "Input nama tidak boleh kosong!";
    } else {
        echo "Halo, " . htmlspecialchars($nama) .
             "! Selamat datang di AJAX!";
    }

} else {
    echo "Data nama tidak ditemukan!";
}

?>
