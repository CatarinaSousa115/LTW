<?php

function getUserPhotoPath(int $user_id, ?string $photo): string {
    $default = 'images/tutors/default.jpg';
    $base_dir = __DIR__ . '/../../public/';
    
    if (!empty($photo)) {
        $photo_clean = basename($photo);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($photo_clean, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed_extensions, true)) {
            $photo_path = 'images/tutors/' . $photo_clean;
            if (file_exists($base_dir . $photo_path)) {
                return $photo_path;
            }
        }

        foreach ($allowed_extensions as $ext) {
            $test_path = 'images/tutors/' . $user_id . '.' . $ext;
            if (file_exists($base_dir . $test_path)) {
                return $test_path;
            }
        }
    }

    return $default;
}
