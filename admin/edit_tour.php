<?php
$tour_id = $_GET['id'] ?? null;
if (!$tour_id) {
    die('ID tour không hợp lệ.');
}

$tours = json_decode(file_get_contents('../data/tours.json'), true);
$tour_to_edit = null;
$tour_key = null;
foreach ($tours as $key => $tour) {
    if ($tour['id'] == $tour_id) {
        $tour_to_edit = $tour;
        $tour_key = $key;
        break;
    }
}
if (!$tour_to_edit) {
    die('Không tìm thấy tour.');
}

$page_title = 'Sửa Tour: ' . htmlspecialchars($tour_to_edit['name']);
include 'partials/header.php';
?>

<div class="row justify-content-center">
<div class="col-xl-10">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="manage_tours.php" class="back-link">
                <i data-feather="arrow-left" class="me-2"></i>
                <span>Quay lại danh sách Tours</span>
            </a>
            <h2 class="mt-2">Tour: <span class="text-primary"><?= htmlspecialchars($tour_to_edit['name']) ?></span></h2>
        </div>
    </div>

    <form action="save.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($tour_to_edit['id']) ?>">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="file_type" value="tours">
        <input type="hidden" name="tour_key" value="<?= $tour_key ?>">

        <div class="card edit-form-card mb-4">
            <div class="card-header">
                <i data-feather="info" class="me-2"></i>Thông tin
            </div>
            <div class="card-body p-4">

                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="name" class="form-label">Tên Tour</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($tour_to_edit['name']) ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3"><label for="duration" class="form-label">Thời gian</label>
                        <div class="input-group"><span class="input-group-text"><i data-feather="clock"></i></span><input type="text" class="form-control" id="duration" name="duration" value="<?= htmlspecialchars($tour_to_edit['duration']) ?>"></div>
                    </div>
                    <div class="col-md-6 mb-3"><label for="price" class="form-label">Giá</label>
                        <div class="input-group"><span class="input-group-text"><i data-feather="tag"></i></span><input type="text" class="form-control" id="price" name="price" value="<?= htmlspecialchars($tour_to_edit['price']) ?>"></div>
                    </div>
                </div>
                <div class="mb-3"><label for="description_short" class="form-label">Mô tả ngắn</label><textarea class="form-control" id="description_short" name="description_short" rows="4"><?= htmlspecialchars($tour_to_edit['description_short']) ?></textarea></div>
                <div class="mb-3">
                    <label class="form-label">Ảnh chính</label>
                    <div class="image-upload-box">
                        <img src="../<?= htmlspecialchars($tour_to_edit['card_image']) ?>" alt="Ảnh hiện tại" class="rounded" style="max-width: 150px; border: 1px solid #ddd;">
                        <div>
                            <div id="card_image_wrapper" class="image-preview-wrapper">
                                <img alt="Xem trước">
                                <button type="button" class="remove-image-btn"></button>
                            </div>
                            <label for="card_image" class="btn btn-sm btn-outline-primary">
                                <i data-feather="upload" class="me-1" style="width:16px;"></i>Thay đổi ảnh
                            </label>
                            <input type="file" id="card_image" name="card_image" class="d-none image-upload-input" data-wrapper="#card_image_wrapper" accept="image/*">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card edit-form-card mb-4">
            <div class="card-header">
                <i data-feather="git-commit" class="me-2"></i>Quản lý Timeline
            </div>
            <div class="card-body p-4">
                <div id="timeline-container">
                    <?php foreach ($tour_to_edit['timeline'] as $index => $point): ?>
                        <div class="edit-item-row">
                            <div class="edit-item-fields">
                                <input type="text" name="timeline[<?= $index ?>][name]" class="form-control mb-2" placeholder="Tên điểm" value="<?= htmlspecialchars($point['name']) ?>">
                                <textarea name="timeline[<?= $index ?>][desc]" class="form-control mb-2" rows="2" placeholder="Mô tả điểm"><?= htmlspecialchars($point['desc']) ?></textarea>
                                <div class="image-upload-box">
                                    <img src="../<?= htmlspecialchars($point['image']) ?>" class="rounded" height="50" style="border: 1px solid #ddd;"><input type="hidden" name="timeline[<?= $index ?>][current_image]" value="<?= htmlspecialchars($point['image']) ?>">
                                    <div>
                                        <div id="timeline_wrapper_<?= $index ?>" class="image-preview-wrapper">
                                            <img alt="Xem trước">
                                            <button type="button" class="remove-image-btn"></button>
                                        </div>
                                        <label for="timeline_image_<?= $index ?>" class="btn btn-sm btn-outline-secondary">
                                            <i data-feather="upload" class="me-1" style="width:16px;"></i>Thay đổi
                                        </label>
                                        <input type="file" id="timeline_image_<?= $index ?>" name="timeline_image_<?= $index ?>" data-wrapper="#timeline_wrapper_<?= $index ?>" class="d-none image-upload-input">
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn edit-item-delete-btn" 
                                    onclick="if(confirm('Bạn có chắc chắn muốn xóa mục này?')) { this.closest('.edit-item-row').remove(); }">
                                <i data-feather="trash-2"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" id="add-timeline-btn" class="btn btn-outline-primary mt-3">
                    <i data-feather="plus" class="me-1"></i> Thêm điểm Timeline
                </button>
            </div>
        </div>

        <div class="card edit-form-card mb-4">
            <div class="card-header">
                <i data-feather="calendar" class="me-2"></i>Lịch trình
            </div>
            <div class="card-body p-4">
                <div id="itinerary-container">
                    <?php foreach ($tour_to_edit['itinerary'] as $day => $activities): ?>
                        <div class="edit-item-row">
                            <div class="edit-item-fields">
                                <input type="text" name="itinerary_day[]" class="form-control mb-2" placeholder="Tên ngày (VD: Ngày 01)" value="<?= htmlspecialchars($day) ?>">
                                <textarea name="itinerary_activities[]" class="form-control" rows="5" placeholder="Các hoạt động (mỗi hoạt động một dòng)"><?= htmlspecialchars(implode("\n", $activities)) ?></textarea>
                            </div>
                            <button type="button" class="btn edit-item-delete-btn" 
                                    onclick="if(confirm('Bạn có chắc chắn muốn xóa mục này?')) { this.closest('.edit-item-row').remove(); }">
                                <i data-feather="trash-2"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" id="add-itinerary-btn" class="btn btn-outline-primary mt-3">
                    <i data-feather="plus" class="me-1"></i> Thêm ngày
                </button>
            </div>
        </div>

        <div class="mt-4 text-center d-flex justify-content-center gap-3">
            <button type="submit" id="main-save-btn" class="btn btn-primary btn-lg">
                <i data-feather="save" class="me-2"></i>Lưu tất cả thay đổi
            </button>
            <button type="submit" name="action" value="delete" class="btn btn-danger btn-lg" 
                    onclick="return confirm('Hành động này không thể hoàn tác! Bạn có chắc chắn muốn XÓA VĨNH VIỄN tour này không?');">
                <i data-feather="trash-2" class="me-2"></i>Xóa Tour
            </button>
        </div>
        
    </form>

</div>
</div> 
<script>
    document.getElementById('add-timeline-btn').addEventListener('click', function() {
        const container = document.getElementById('timeline-container');
        const index = Date.now();
        const newItem = document.createElement('div');
        newItem.className = 'edit-item-row';
        newItem.innerHTML = `
        <div class="edit-item-fields">
            <input type="text" name="timeline[${index}][name]" class="form-control mb-2" placeholder="Tên điểm mới">
            <textarea name="timeline[${index}][desc]" class="form-control mb-2" rows="2" placeholder="Mô tả điểm mới"></textarea>
            <div>
                <div id="timeline_wrapper_${index}" class="image-preview-wrapper">
                   <img alt="Xem trước">
                   <button type="button" class="remove-image-btn"></button>
                </div>
                <label for="timeline_image_${index}" class="btn btn-sm btn-outline-secondary"><i data-feather="upload" class="me-1" style="width:16px;"></i>Chọn ảnh</label>
                <input type="file" id="timeline_image_${index}" name="timeline_image_${index}" data-wrapper="#timeline_wrapper_${index}" class="d-none image-upload-input" required>
            </div>
        </div>
        // === SỬA TẠI ĐÂY ===
        <button type="button" class="btn edit-item-delete-btn" onclick="if(confirm('Bạn có chắc chắn muốn xóa mục này?')) { this.closest('.edit-item-row').remove(); }"><i data-feather="trash-2"></i></button>
    `;
        container.appendChild(newItem);
        feather.replace();
    });

    document.getElementById('add-itinerary-btn').addEventListener('click', function() {
        const container = document.getElementById('itinerary-container');
        const newItem = document.createElement('div');
        newItem.className = 'edit-item-row';
        newItem.innerHTML = `
        <div class="edit-item-fields">
            <input type="text" name="itinerary_day[]" class="form-control mb-2" placeholder="Tên ngày mới (VD: Ngày 03)">
            <textarea name="itinerary_activities[]" class="form-control" rows="5" placeholder="Các hoạt động của ngày mới (mỗi hoạt động một dòng)"></textarea>
        </div>
        // === SỬA TẠI ĐÂY ===
        <button type="button" class="btn edit-item-delete-btn" onclick="if(confirm('Bạn có chắc chắn muốn xóa mục này?')) { this.closest('.edit-item-row').remove(); }"><i data-feather="trash-2"></i></button>
    `;
        container.appendChild(newItem);
        feather.replace();
    });

    document.addEventListener('change', function(event) {
        if (event.target.matches('.image-upload-input')) {
            const input = event.target;
            const file = input.files[0];
            const wrapper = document.querySelector(input.dataset.wrapper);

            if (file && wrapper) {
                const previewImage = wrapper.querySelector('img');
                const reader = new FileReader();

                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    wrapper.style.display = 'inline-block';
                }
                reader.readAsDataURL(file);
            }
        }
    });
    document.addEventListener('click', function(event) {
        const removeBtn = event.target.closest('.remove-image-btn');
        if (removeBtn) {
            const wrapper = removeBtn.closest('.image-preview-wrapper');
            const fileInput = document.querySelector(`[data-wrapper="#${wrapper.id}"]`);

            if (fileInput) {
                fileInput.value = '';
            }
            wrapper.querySelector('img').src = '';
            wrapper.style.display = 'none';
        }
    });
</script>

<?php include 'partials/footer.php'; ?>