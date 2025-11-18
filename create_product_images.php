<?php
// Create images/products directory if it doesn't exist
$upload_dir = 'images/products/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Sample image URLs (you can replace these with actual image URLs)
$sample_images = [
    'tomatoes.jpg' => 'https://images.unsplash.com/photo-1546094097-24607b921c96?w=500&h=500&fit=crop',
    'bell-peppers.jpg' => 'https://images.unsplash.com/photo-1563565375-f3fdfdbefa83?w=500&h=500&fit=crop',
    'spinach.jpg' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=500&h=500&fit=crop',
    'potatoes.jpg' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=500&h=500&fit=crop',
    'broccoli.jpg' => 'https://images.unsplash.com/photo-1584270354949-c26b0d5b4a0c?w=500&h=500&fit=crop',
    'carrots.jpg' => 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?w=500&h=500&fit=crop',
    'lettuce.jpg' => 'https://images.unsplash.com/photo-1622206151226-18ca2c9ab4a1?w=500&h=500&fit=crop',
    'onions.jpg' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=500&h=500&fit=crop',
    'cucumber.jpg' => 'https://images.unsplash.com/photo-1604977042946-1eecc30f269e?w=500&h=500&fit=crop',
    'green-beans.jpg' => 'https://images.unsplash.com/photo-1567375698348-5d9d5ae99de0?w=500&h=500&fit=crop'
];

// Download and save images
foreach ($sample_images as $filename => $url) {
    $image_path = $upload_dir . $filename;
    if (!file_exists($image_path)) {
        $image_data = file_get_contents($url);
        if ($image_data !== false) {
            file_put_contents($image_path, $image_data);
            echo "Downloaded: " . $filename . "<br>";
        } else {
            echo "Failed to download: " . $filename . "<br>";
        }
    } else {
        echo "Image already exists: " . $filename . "<br>";
    }
}

echo "Image setup completed!";
?> 