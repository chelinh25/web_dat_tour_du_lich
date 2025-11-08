<template>
    <div class="schedule-container">
        <h1 class="schedule-title">Lịch Trình Khách Hàng</h1>
        <div class="schedule-header">
            <p class="schedule-subtitle">Quản lý lịch trình dễ dàng và trực quan</p>
        </div>
        <table class="schedule-table">
            <thead>
                <tr>
                    <th>ID Phương Tiện</th>
                    <th>ID Tour</th>
                    <th>ID Điểm Đến</th>
                    <th>Thứ Tự</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="schedule in schedules" :key="schedule.id">
                    <td>{{ schedule.id_phuong_tien }}</td>
                    <td>{{ schedule.id_tour }}</td>
                    <td>{{ schedule.id_diem_den }}</td>
                    <td>{{ schedule.thu_tu }}</td>
                </tr>
            </tbody>
        </table>
        <div class="schedule-gallery">
            <h2 class="gallery-title">Hình Ảnh Liên Quan</h2>
            <div class="gallery-images">
                <img v-for="image in images" :src="image.src" :alt="image.alt" :key="image.id" class="gallery-image">
            </div>
        </div>
        <div class="schedule-footer">
            <p class="footer-text">Được thiết kế để mang đến trải nghiệm tốt nhất cho khách hàng.</p>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            schedules: [
                { id: 1, id_phuong_tien: 'PT01', id_tour: 'TOUR01', id_diem_den: 'DD01', thu_tu: 1 },
                { id: 2, id_phuong_tien: 'PT02', id_tour: 'TOUR02', id_diem_den: 'DD02', thu_tu: 2 },
                { id: 3, id_phuong_tien: 'PT03', id_tour: 'TOUR03', id_diem_den: 'DD03', thu_tu: 3 },
            ],
            images: [
                { id: 1, src: 'https://i.pinimg.com/736x/65/b3/05/65b30526103dfdcc2be7e7a36247dd4f.jpg ', alt: 'Hình ảnh 1' },
                { id: 2, src: 'https://i.pinimg.com/736x/65/b3/05/65b30526103dfdcc2be7e7a36247dd4f.jpg ', alt: 'Hình ảnh 2' },
                { id: 3, src: 'https://i.pinimg.com/736x/65/b3/05/65b30526103dfdcc2be7e7a36247dd4f.jpg ', alt: 'Hình ảnh 3' },
            ]
        };
    }
};
</script>

<style>
.schedule-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
    background: linear-gradient(to right, #f9f9f9, #e6e6e6);
    border-radius: 15px;
    box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
}

.schedule-title {
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 10px;
}

.schedule-subtitle {
    text-align: center;
    font-size: 18px;
    color: #7f8c8d;
    margin-bottom: 20px;
}

.schedule-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    margin-bottom: 20px;
}

.schedule-table th, .schedule-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.schedule-table th {
    background-color: #2980b9;
    color: white;
    text-transform: uppercase;
}

.schedule-table tr:hover {
    background-color: #f1f1f1;
}

.schedule-gallery {
    margin-top: 30px;
    text-align: center;
}

.gallery-title {
    font-size: 22px;
    color: #2c3e50;
    margin-bottom: 15px;
}

.gallery-images {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.gallery-image {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.gallery-image:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
}

.schedule-footer {
    margin-top: 30px;
    text-align: center;
}

.footer-text {
    font-size: 16px;
    color: #7f8c8d;
}
</style>
