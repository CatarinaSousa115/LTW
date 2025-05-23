<?php

function getUserPhotoPath(int $user_id, ?string $photo): string {
    $default = 'images/tutors/default.jpg';

    if (!empty($photo)) {
        $base_dir = __DIR__ . '/../../public/';
        $photo_clean = basename($photo);

        if (file_exists($base_dir . $photo)) {
            return $photo;
        }

        if (file_exists($base_dir . 'images/tutors/' . $photo_clean)) {
            return 'images/tutors/' . $photo_clean;
        }

        $possible_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        foreach ($possible_extensions as $ext) {
            $test_path = 'images/tutors/' . $user_id . '.' . $ext;
            if (file_exists($base_dir . $test_path)) {
                return $test_path;
            }
        }
    }

    return $default;
}