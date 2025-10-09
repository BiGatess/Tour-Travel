<?php
session_start();
if (!isset($_SESSION['is_admin_logged_in']) || !$_SESSION['is_admin_logged_in']) {
    http_response_code(403); die('Forbidden');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method.');
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    if (empty($text)) { return 'n-a-' . uniqid(); }
    return $text;
}

function upload_file($file_key, $prefix, $old_file_path = null) {
    if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../images/';
        $file_extension = pathinfo($_FILES[$file_key]['name'], PATHINFO_EXTENSION);
        $file_name = uniqid($prefix . '-') . '.' . $file_extension;
        
        if (move_uploaded_file($_FILES[$file_key]['tmp_name'], $upload_dir . $file_name)) {
            if ($old_file_path && file_exists('../' . $old_file_path)) {
                @unlink('../' . $old_file_path);
            }
            return 'images/' . $file_name;
        }
    }
    return null;
}

$file_type = $_POST['file_type'] ?? null;
$action = $_POST['action'] ?? null;

if (!$file_type || !in_array($file_type, ['tours', 'destinations'])) {
    die('Loại file không hợp lệ.');
}

$file_path = '../data/' . $file_type . '.json';
if (!file_exists($file_path) || !is_writable($file_path)) {
    die('Không thể ghi vào file dữ liệu. Vui lòng kiểm tra đường dẫn và quyền hạn.');
}

$data = json_decode(file_get_contents($file_path), true);

switch ($action) {
    case 'add':
        $new_tour_id = slugify($_POST['name']);

        $new_tour = [
            'id' => $new_tour_id,
            'name' => $_POST['name'] ?? '',
            'duration' => $_POST['duration'] ?? '',
            'price' => $_POST['price'] ?? '',
            'description_short' => $_POST['description_short'] ?? '',
            'card_image' => upload_file('card_image', 'card'),
            'timeline' => [],
            'itinerary' => []
        ];

        if (isset($_POST['timeline'])) {
            foreach ($_POST['timeline'] as $index => $point) {
                $image_path = upload_file('timeline_image_' . $index, 'timeline');
                if ($image_path) {
                    $new_tour['timeline'][] = [
                        'name' => $point['name'],
                        'desc' => $point['desc'],
                        'image' => $image_path
                    ];
                }
            }
        }

        if (isset($_POST['itinerary_day'])) {
            foreach ($_POST['itinerary_day'] as $index => $day_name) {
                if (!empty($day_name)) {
                    $activities_text = $_POST['itinerary_activities'][$index] ?? '';
                    $activities_array = array_filter(array_map('trim', explode("\n", $activities_text)));
                    $new_tour['itinerary'][$day_name] = $activities_array;
                }
            }
        }

        $data[] = $new_tour;
        $redirect_status = 'added';
        break;

    case 'edit':
        $id = $_POST['id'] ?? null;
        if (!$id) { die('Thiếu ID để sửa.'); }

        $found = false;
        foreach ($data as &$item) {
            if ($item['id'] == $id) {
                $found = true;
                // Cập nhật các trường thông tin
                $item['name'] = $_POST['name'] ?? $item['name'];
                $item['duration'] = $_POST['duration'] ?? $item['duration'];
                $item['price'] = $_POST['price'] ?? $item['price'];
                $item['description_short'] = $_POST['description_short'] ?? $item['description_short'];
                
                if ($new_path = upload_file('card_image', 'card', $item['card_image'])) {
                    $item['card_image'] = $new_path;
                }

                // Xây dựng lại mảng timeline
                $new_timeline = [];
                if (isset($_POST['timeline'])) {
                    foreach ($_POST['timeline'] as $index => $point) {
                        $current_image = $point['current_image'] ?? null;
                        $new_point = ['name' => $point['name'], 'desc' => $point['desc'], 'image' => $current_image];
                        if ($new_image_path = upload_file('timeline_image_' . $index, 'timeline', $current_image)) {
                            $new_point['image'] = $new_image_path;
                        }
                        $new_timeline[] = $new_point;
                    }
                }
                $item['timeline'] = $new_timeline;

                $new_itinerary = [];
                if (isset($_POST['itinerary_day'])) {
                    foreach ($_POST['itinerary_day'] as $index => $day_name) {
                        if (!empty($day_name)) {
                            $activities_text = $_POST['itinerary_activities'][$index];
                            $activities_array = array_filter(array_map('trim', explode("\n", $activities_text)));
                            $new_itinerary[$day_name] = $activities_array;
                        }
                    }
                }
                $item['itinerary'] = $new_itinerary;
                break; 
            }
        }
        unset($item);

        if (!$found) {
            die('Lỗi: Không tìm thấy mục với ID cung cấp để sửa.');
        }
        $redirect_status = 'updated';
        break;

    case 'delete':
        $id_to_delete = $_POST['id'] ?? null;
        if (!$id_to_delete) { die('Thiếu ID để xóa.'); }

        $original_count = count($data);
        $data = array_filter($data, function($item) use ($id_to_delete) {
            return $item['id'] != $id_to_delete;
        });

        if (count($data) === $original_count) {
            die('Lỗi: Không tìm thấy mục với ID cung cấp để xóa.');
        }
        $redirect_status = 'deleted';
        break;

    default:
        die('Hành động không hợp lệ.');
}

file_put_contents($file_path, json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
header('Location: manage_tours.php?status=' . $redirect_status);
exit;