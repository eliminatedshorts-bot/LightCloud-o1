<?php
// This file automatically creates website-data.json when you save
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$dataFile = 'website-data.json';

// If file doesn't exist, create it with default data
if (!file_exists($dataFile)) {
    $defaultData = [
        'planCategories' => [
            [
                'id' => 'cat1',
                'name' => 'Light Pro Series',
                'icon' => 'fas fa-bolt',
                'plans' => [
                    ['id' => 1, 'name' => '6GB Performance', 'price' => '₹399/month', 'badge' => 'Popular', 'cpu' => '250% CPU Power', 'ram' => '6GB RAM', 'storage' => '15GB NVMe SSD', 'backups' => '2x Backup Slots', 'subdomain' => '1x Subdomain', 'ports' => '2x Additional Ports']
                ]
            ]
        ],
        'socialLinks' => [
            ['url' => 'https://dsc.gg/lightcloud', 'icon' => 'fab fa-discord'],
            ['url' => 'https://www.youtube.com/@lightcloud1', 'icon' => 'fab fa-youtube']
        ],
        'contactMessages' => [],
        'logoUrl' => '',
        'logoText' => 'LightCloud'
    ];
    file_put_contents($dataFile, json_encode($defaultData, JSON_PRETTY_PRINT));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
    echo json_encode(['success' => true, 'message' => 'Saved successfully!']);
} else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($dataFile)) {
        echo file_get_contents($dataFile);
    } else {
        echo json_encode([]);
    }
}
?>
