<?php

$target = intval($_POST['target']);

// Multi ukuran dataset
$sizes = [10, 100, 1000, 5000, 10000];

// Variabel untuk menyimpan waktu
$linearTimes = [];
$binaryTimes = [];

// --------- FUNGSI LINEAR SEARCH ----------
function linearSearch($arr, $target) {
    $start = microtime(true);

    foreach ($arr as $i => $val) {
        if ($val == $target) {
            return microtime(true) - $start;
        }
    }

    return microtime(true) - $start;
}

// --------- FUNGSI BINARY SEARCH ----------
function binarySearch($arr, $left, $right, $target) {
    if ($left > $right) return -1;

    $mid = intval(($left + $right) / 2);

    if ($arr[$mid] == $target) return $mid;
    if ($arr[$mid] > $target) return binarySearch($arr, $left, $mid - 1, $target);
    return binarySearch($arr, $mid + 1, $right, $target);
}

function binaryWrapper($arr, $target) {
    $start = microtime(true);
    binarySearch($arr, 0, count($arr)-1, $target);
    return microtime(true) - $start;
}

// --------- PROSES SETIAP DATASET ----------
foreach ($sizes as $size) {

    // Buat array random
    $data = [];
    for ($i = 0; $i < $size; $i++) {
        $data[] = rand(0, 100);
    }

    // Data untuk binary search harus diurutkan
    $sorted = $data;
    sort($sorted);

    // Catat waktu
    $linearTimes[] = linearSearch($data, $target);
    $binaryTimes[] = binaryWrapper($sorted, $target);
}

echo json_encode([
    "sizes" => $sizes,
    "linear" => $linearTimes,
    "binary" => $binaryTimes
]);
?>
