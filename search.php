<?php

if ($category == "") {
    $sql = "SELECT * FROM product WHERE 1";
} else {
    $sql = "SELECT * FROM product WHERE category = '$category'";
}

// CATEGORY FILTER

if (isset($_GET['filter']) && $_GET['filter'] != "") {
    $filter = mysqli_real_escape_string($conn, $_GET['filter']);

    $sql .= " AND sub_category = '$filter'";
}

// SEARCH FILTER

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql .= " AND (productName LIKE '%$search%'
              OR sub_category LIKE '%$search%'
              OR category LIKE '%$search%')";
}

$result = mysqli_query($conn, $sql);

?>