<?php
$access = $_GET['accessID'] ?? '';

function get_content($id) {
    $pages = [
        '1' => 'Welcome user 1',
        '2' => 'Welcome user 2',
        '3' => 'Welcome user 3'
    ];

    if ($id === '999') {
        return "<h2>Admin panel</h2><pre>FLAG{id_999_master}</pre>";
    }

    if (isset($pages[$id])) {
        return "<p>" . htmlspecialchars($pages[$id]) . "</p>";
    }

    return "<p>No access for id={$id}</p>";
}

echo "<h1>Access Panel</h1>";
echo get_content((string)$access);
?>
