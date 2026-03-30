<?php
$url = "http://localhost/pet_adoption_api/apply_adoption.php";

$data = [
    "pet_id" => 1,
    "user_id" => 1,
    "applicant_name" => "John Doe",
    "message" => "I would like to adopt this pet."
];

$options = [
    "http" => [
        "header"  => "Content-type: application/x-www-form-urlencoded",
        "method"  => "POST",
        "content" => http_build_query($data)
    ]
];

$context = stream_context_create($options);
echo file_get_contents($url, false, $context);
?>