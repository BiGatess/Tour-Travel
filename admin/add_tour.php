<?php
$page_title = 'Thêm Tour Mới';
include 'partials/header.php';
?>

<div class="row justify-content-center">
<div class="col-xl-10">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="manage_tours.php" class="back-link">
                <i data-feather="arrow-left" class="me-2"></i>
                <span>Quay lại</span>
            </a>
            <h2 class="mt-2">Thêm Tour Mới</h2>
        </div>
    </div>

    <form action="save.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="file_type" value="tours">

        <div class="card edit-form-card mb-4">
            <div class="card-header">
                <i data-feather="info" class="me-2"></i>Thông tin cơ bản
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-lg-8 mb-3">
                        <label for="name" class="form-label">Tên Tour</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="duration" class="form-label">Thời gian</label>
                        <div class="input-group">
                            <span class="input-group-text"><i data-feather="clock"></i></span>
                            <input type="text" class="form-control" id="duration" name="duration" placeholder="Ví dụ: 2 ngày 1 đêm">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Giá</label>
                        <div class="input-group">
                            <span class="input-group-text"><i data-feather="tag"></i></span>
                            <input type="text" class="form-control" id="price" name="price" placeholder="Ví dụ: 1.299.000 VNĐ/người">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description_short" class="form-label">Mô tả ngắn</label>
                    <textarea class="form-control" id="description_short" name="description_short" rows="4" placeholder="Nhập mô tả ngắn gọn về tour..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ảnh Chính Tour (Bắt buộc)</label>
                    <div class="image-upload-box">
                        <div id="card_image_wrapper" class="image-preview-wrapper me-3">
                            <img alt="Xem trước">
                            <button type="button" class="remove-image-btn"></button>
                        </div>
                        <label for="card_image" class="btn btn-sm btn-outline-secondary">
                            <i data-feather="upload" class="me-1" style="width:20px; height:20px;"></i> Chọn ảnh
                        </label>
                        <input type="file" id="card_image" name="card_image" class="d-none image-upload-input" data-wrapper="#card_image_wrapper" accept="image/*" required>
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
                    </div>
                <button type="button" id="add-timeline-btn" class="btn btn-outline-primary mt-3">
                    <i data-feather="plus" class="me-1"></i> Thêm điểm Timeline
                </button>
            </div>
        </div>

        <div class="card edit-form-card mb-4">
            <div class="card-header">
                <i data-feather="calendar" class="me-2"></i>Quản lý Lịch trình
            </div>
            <div class="card-body p-4">
                <div id="itinerary-container">
                     </div>
                <button type="button" id="add-itinerary-btn" class="btn btn-outline-primary mt-3">
                    <i data-feather="plus" class="me-1"></i> Thêm ngày
                </button>
            </div>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-primary btn-lg" id="main-save-btn">
                <i data-feather="plus-circle" class="me-2"></i>Tạo Tour Mới
            </button>
        </div>
    </form>

</div>
</div>

<script>
    // --- SCRIPT CHUNG CHO XEM TRƯỚC VÀ XÓA ẢNH ---
    document.addEventListener('change', function(e) {
        if (e.target.matches('.image-upload-input')) {
            const input = e.target;
            const file = input.files[0];
            const wrapper = document.querySelector(input.dataset.wrapper);
            if (file && wrapper) {
                const img = wrapper.querySelector('img');
                const reader = new FileReader();
                reader.onload = function(ev) {
                    img.src = ev.target.result;
                    wrapper.style.display = 'inline-block';
                };
                reader.readAsDataURL(file);
            }
        }
    });
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.remove-image-btn');
        if (btn) {
            const wrapper = btn.closest('.image-preview-wrapper');
            const input = document.querySelector(`[data-wrapper="#${wrapper.id}"]`);
            if (input) input.value = '';
            wrapper.querySelector('img').src = '';
            wrapper.style.display = 'none';
        }
    });

    // --- SCRIPT THÊM MỚI TIMELINE ---
    document.getElementById('add-timeline-btn').addEventListener('click', function() {
        const container = document.getElementById('timeline-container');
        const id = Date.now();
        const div = document.createElement('div');
        div.className = 'edit-item-row';
        div.innerHTML = `
            <div class="edit-item-fields">
                <input type="text" name="timeline[${id}][name]" class="form-control mb-2" placeholder="Tên điểm mới">
                <textarea name="timeline[${id}][desc]" class="form-control mb-2" rows="2" placeholder="Mô tả điểm mới"></textarea>
                <div class="image-upload-box">
                     <div id="timeline_wrapper_${id}" class="image-preview-wrapper me-3">
                       <img alt="Xem trước">
                       <button type="button" class="remove-image-btn"></button>
                    </div>
                    <label for="timeline_image_${id}" class="btn btn-sm btn-outline-secondary">
                        <i data-feather="upload" class="me-1" style="width:20px; height:20px;"></i>Chọn ảnh
                    </label>
                    <input type="file" id="timeline_image_${id}" name="timeline_image_${id}" data-wrapper="#timeline_wrapper_${id}" class="d-none image-upload-input" required>
                </div>
            </div>
            <button type="button" class="btn edit-item-delete-btn" onclick="if(confirm('Bạn có chắc chắn muốn xóa mục này?')) { this.closest('.edit-item-row').remove(); }">
                <i data-feather="trash-2"></i>
            </button>
        `;
        container.appendChild(div);
        feather.replace();
    });

    document.getElementById('add-itinerary-btn').addEventListener('click', function() {
        const container = document.getElementById('itinerary-container');
        const div = document.createElement('div');
        div.className = 'edit-item-row';
        div.innerHTML = `
            <div class="edit-item-fields">
                <input type="text" name="itinerary_day[]" class="form-control mb-2" placeholder="Tên ngày mới (VD: Ngày 03)">
                <textarea name="itinerary_activities[]" class="form-control" rows="5" placeholder="Các hoạt động của ngày mới (mỗi hoạt động một dòng)"></textarea>
            </div>
            <button type="button" class="btn edit-item-delete-btn" onclick="if(confirm('Bạn có chắc chắn muốn xóa mục này?')) { this.closest('.edit-item-row').remove(); }">
                <i data-feather="trash-2"></i>
            </button>
        `;
        container.appendChild(div);
        feather.replace();
    });
</script>

<?php include 'partials/footer.php'; ?>