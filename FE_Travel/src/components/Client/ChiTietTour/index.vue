<template>
    <div class="wrapper mt-5">
        <!-- Tour Title -->
        <div class="row">
            <div class="col-12 mb-3">
                <h2 class="fw-bold ">{{ tour.ten_tour }}</h2>
            </div>
        </div>
        <!-- Carousel and Images -->
        <div class="row mb-5">
            <!-- Carousel Section -->
            <div class="col-lg-8">
                <div id="carouselExampleIndicators" class="carousel slide shadow-lg rounded" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
                            class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                            aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                            aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner rounded">
                        <div class="carousel-item active" data-bs-interval="3000">
                            <img v-bind:src="tour.hinh_anh" class="d-block w-100"
                                style="height: 450px; object-fit: cover;" alt="Slide 1">
                        </div>
                        <div class="carousel-item" data-bs-interval="3000">
                            <img v-bind:src="tour.hinh_anh" class="d-block w-100"
                                style="height: 450px; object-fit: cover;" alt="Slide 2">
                        </div>
                        <div class="carousel-item" data-bs-interval="3000">
                            <img v-bind:src="tour.hinh_anh" class="d-block w-100"
                                style="height: 450px; object-fit: cover;" alt="Slide 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <!-- Additional Images -->
            <div class="col-lg-4 d-flex flex-column gap-3">
                <img v-bind:src="tour.hinh_anh" class="img-fluid rounded shadow-lg"
                    style="height: 200px; object-fit: cover;" alt="Extra Image 1">
                <img v-bind:src="tour.hinh_anh" class="img-fluid rounded shadow-lg"
                    style="height: 235px; object-fit: cover;" alt="Extra Image 2">
            </div>
        </div>
        <!-- Information Cards -->
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card p-4 shadow-lg" style="background-color: #fff5e1;">
                    <p class="text-dark fw-semibold">{{ tour.mo_ta }}</p>
                    <p>{{ tour.mo_ta }}</p>
                    <button type="button" class="btn btn-warning rounded-pill" data-bs-toggle="modal"
                        data-bs-target="#exampleModal">Xem Thêm</button>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">{{ tour.ten_tour }}</div>
                    <div class="card-body">
                        <h3><b>{{ tour.gia_tour }} VNĐ</b></h3>
                        <div class="d-grid gap-3 col-6 mx-auto">
                            <button class="btn btn-primary" type="button">Chọn Các gói dịch vụ</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Thời tiết -->
        <div class="container mt-4">
            <div class="card-weather text-center">
                <div class="card-header-weather">
                    <h2><b>Thời Tiết Hiện Tại</b></h2>
                </div>
                <div class="card-body">
                    <div v-if="weatherData">
                        <div class="weather-icon mb-3">
                            <img :src="weatherIcon" alt="Weather Icon" />
                        </div>
                        <h3>{{ weatherData.name }}</h3>
                        <div class="temperature">
                            <h4>{{ weatherData.main.temp }}°C</h4>
                        </div>
                        <div class="description">
                            <p>{{ weatherData.weather[0].description }}</p>
                        </div>
                        <div class="details">
                            <span>Độ ẩm: {{ weatherData.main.humidity }}%</span> |
                            <span>Tốc độ gió: {{ weatherData.wind.speed }} m/s</span> |
                            <span>Áp suất: {{ weatherData.main.pressure }} hPa</span>
                        </div>
                    </div>
                    <div v-else>
                        <p>Đang tải dữ liệu thời tiết...</p>
                    </div>
                </div>
                <div class="card-footer-weather text-center">
                    <input v-model="city" @keyup.enter="fetchWeatherData" class="form-control text-center"
                        placeholder="Nhập tên thành phố và nhấn Enter" />
                </div>
            </div>
        </div>
        <!-- Modal xem thêm -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title text-primary"><b>Điểm nổi bật của tour</b></h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <ul>
                            {{ tour.mo_ta }}
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- Thông tin về Tour -->
        <h2 class="fw-bold mb-3">Các gói dịch vụ</h2>
        <div class="row mb-3">
            <!-- dịch vụ đi kèm -->
            <div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        <!-- Section: Chọn ngày & gói dịch vụ -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="fw-bold text-dark">Vui lòng chọn ngày & gói dịch vụ</h3>
                        </div>
                        <p class="mb-3 text-muted">Xin chọn ngày đi tour</p>
                        <button class="btn btn-primary d-flex align-items-center justify-content-center gap-2 mb-3"
                            data-bs-toggle="modal" data-bs-target="#ChonNgayModal">
                            <i class="fa-regular fa-calendar"></i> Lựa chọn ngày đi
                        </button>
                        <!--Chọn ngày Modal -->
                        <div class="modal fade" id="ChonNgayModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="ChonNgayModal">Vui lòng chọn ngày đi</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form>
                                            <div class="mb-3">
                                                <label for="ngayXuatPhat" class="form-label">Ngày xuất phát</label>
                                                <input v-model="create.ngay_bat_dau" type="date" class="form-control"
                                                    id="ngayXuatPhat">
                                            </div>
                                            <div class="mb-3">
                                                <label for="ngayKetThuc" class="form-label">Ngày kết thúc</label>
                                                <input v-model="create.ngay_ket_thuc" type="date" class="form-control"
                                                    id="ngayKetThuc">
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Đóng</button>
                                        <button type="button" class="btn btn-primary">Lưu thay đổi</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Hiển thị kết quả bao nhiêu ngày đi  -->
                        <div id="result" class="mt-3 text-success fw-bold" style="display: none;">

                        </div>
                        <div class="container">
                            <p>Địa điểm khởi hành</p>
                            <select v-model="create.khoi_hanh" class="dropdown form-control mb-3">
                                <option value="">Chọn điểm khởi hành</option>
                                <option value="1">Hà Nội</option>
                                <option value="2">TP. Hồ Chí Minh</option>
                                <option value="3">Đà Nẵng</option>
                                <option value="4">Khác</option>

                            </select>
                        </div>
                        <!-- Section: Hướng dẫn viên -->
                        <p class="mb-3 text-muted">Tùy chọn Hướng dẫn viên</p>
                        <div class="d-inline-flex gap-1 mb-3">
                            <button type="button" class="btn btn-outline-warning">Hướng dẫn viên Tiếng Anh</button>
                            <button type="button" class="btn btn-outline-warning">Hướng dẫn viên Tiếng Trung</button>
                            <button type="button" class="btn btn-outline-warning">Hướng dẫn viên Tiếng Hàn</button>
                            <button type="button" class="btn btn-outline-warning">Hướng dẫn viên Bản Địa</button>
                            <!-- <button v-on:click="chonHuongDanTour('is_ban_dia', value.id)" v-if="value.is_ban_dia ==1" type="button" class="btn btn-outline-warning">Hướng dẫn viên Bản Địa</button> -->
                        </div>


                        <!-- Section: Số lượng người tham gia -->
                        <p class="mb-3 text-muted">Số lượng người tham gia Tour</p>

                        <!-- Người lớn -->
                        <div class="card bg-light border-0 rounded-3 p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="d-flex align-items-center justify-content-center gap-2">Người Lớn</p>
                                <div class="d-flex flex-row-reverse align-items-center gap-2">
                                    <div class="p-2">
                                        <button v-on:click="truLon()" class="btn btn-danger"
                                            id="btn-subtract">-</button>
                                    </div>
                                    <div class="p-2">
                                        <input v-on:change="doiNguoiLon()" v-model="tour.so_nguoi_lon" type="number"
                                            class="form-control text-center">
                                    </div>
                                    <div class="p-2">
                                        <button v-on:click="congLon()" class="btn btn-primary" id="btn-add">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Trẻ em -->
                        <div class="card bg-light border-0 rounded-3 p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="d-flex align-items-center justify-content-center gap-2">Trẻ em (5 đến 9 tuổi)
                                </p>
                                <div class="d-flex flex-row-reverse align-items-center gap-2">
                                    <div class="p-2">
                                        <button v-on:click="truTre()" class="btn btn-danger"
                                            id="btn-subtract">-</button>
                                    </div>
                                    <div class="p-2">
                                        <input v-on:change="doiTreEm()" v-model="tour.so_tre_em" type="number"
                                            class="form-control text-center">
                                    </div>
                                    <div class="p-2">
                                        <button v-on:click="congTre()" class="btn btn-primary" id="btn-add">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="p-2 flex-grow-1">
                                <h2>
                                    <b>Giá {{ tour.gia_tour }} VNĐ</b>
                                </h2>
                            </div>
                            <div class="p-2">
                                <button v-on:click="datNgay()"
                                    class="btn btn-warning d-flex align-items-center justify-content-center gap-2">
                                    <i class="fa-solid fa-cart-shopping"></i> Đặt ngay
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Thông tin cụ thể của tourr -->
            <div class="col-lg-4">
                <!-- Thông tin cụ thể của tourr -->
                <div class="row">
                    <div class="card">
                        <nav class="navbar warning-subtle text-white rounded-top">
                            <div class="container-fluid d-flex justify-content-between align-items-center">
                                <h3 class="m-0"><b class="text-primary">Thông tin chi tiết về Tour</b></h3>
                                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#ThongTinVeTour" aria-controls="ThongTinVeTour"
                                    aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon"></span>
                                </button>
                            </div>
                        </nav>
                        <div class="collapse" id="ThongTinVeTour">
                            <div class="bg-white p-4 rounded-bottom">
                                <div class="card-body p-4 scrollable-content">
                                    <!-- Section: Chọn ngày & gói dịch vụ -->
                                    <div class="mb-3">
                                        <h3><b>{{ tour.ten_tour }}</b></h3>
                                        <button type="button" class="btn btn-outline-secondary">Hủy miễn phí trong 48
                                            giờ</button>
                                        <button type="button" class="btn btn-outline-secondary">Xác nhận trong 24
                                            giờ</button>
                                        <button type="button" class="btn btn-outline-secondary">Đặt trước cho ngày
                                            mai</button>
                                    </div>
                                    <!-- Section: Lịch trình -->
                                    <div class="mb-3">
                                        <!-- Ngày 1 -->
                                        <div>
                                            <h3><b class="mb-3">Lịch Trình</b></h3>
                                            <h5 class="text-center mb-2"><b><i
                                                        class="fa-solid fa-calendar-days mt-2"></i>
                                                    Ngày1</b>
                                            </h5>
                                            <div class="mb-2">
                                                <h5 class="mb-2"><i class="fa-solid fa-location-dot mt-2"></i><b> 12:00
                                                        . Khởihành</b>
                                                </h5>
                                                <h5 class="mb-2"><i class="fa-solid fa-location-crosshairs mt-2"></i> <b
                                                        class="text-decoration-underline">{{ lich_trinh.khoi_hanh }}</b>
                                                </h5>
                                                <p class="mb-1">Tour tự hướng dẫn</p>
                                                <p>Lên tàu , nhận phòng và nhâm nhi thức uống</p>
                                                <p>Thuyền trưởng giới thiệu về lịch trình </p>
                                                <div class="mb-2">
                                                    <img class="rounded"
                                                        src="https://res.klook.com/image/upload/c_fill,w_1265,h_712/q_80/w_80,x_15,y_15,g_south_west,l_Klook_water_br_trans_yhcmh3/activities/vsfgsa7bbn646im84io2.webp"
                                                        alt="" style="height: 100px; width: 150px; margin-right: 10px;">
                                                    <img class="rounded"
                                                        src="https://res.klook.com/image/upload/c_fill,w_1265,h_712/q_80/w_80,x_15,y_15,g_south_west,l_Klook_water_br_trans_yhcmh3/activities/vsfgsa7bbn646im84io2.webp"
                                                        alt="" style="height: 100px; width: 150px;">
                                                </div>
                                                <!-- Dùng bửa trưa -->
                                                <h5 class="mb-2"><i class="fa-solid fa-bell"></i> <b>13:00 . Dùng bửa
                                                        trưa</b>
                                                </h5>
                                                <div>
                                                    <p class="text">{{ lich_trinh.mo_ta }}</p>
                                                </div>
                                                <!-- Địa điểm tham quan Hang sửng sốt -->
                                                <div class="mb-2">
                                                    <h5><b class="text-decoration-underline"> Hang Sửng Sốt</b></h5>
                                                    <P class="mb-2">Tour có hướng dẫn viên</P>
                                                    <p>Tham quan hang Sửng Sốt hang động lớn nhất và đẹp nhất ở Vịnh Hạ
                                                        Long</p>
                                                    <div>
                                                        <img class="rounded"
                                                            src="https://i.pinimg.com/236x/12/65/76/126576361d000c63aa22342e37a43ddc.jpg"
                                                            alt=""
                                                            style="height: 100px; width: 150px; margin-right: 10px;">
                                                        <img class="rounded"
                                                            src="https://i.pinimg.com/236x/5d/47/ba/5d47baa3d9a4a4dd916edebae65edc5b.jpg"
                                                            alt="" style="height: 100px; width: 150px;">
                                                    </div>
                                                </div>
                                                <!-- Đảo Ti Top -->
                                                <div class="mb-2">
                                                    <h5 class="mb-2"><b class="text-decoration-underline"> Đảo Ti
                                                            Top</b></h5>
                                                    <p>Tour tự hướng dẫn</p>
                                                    <p>Thư giãn trên bãi biển cát trắng, bơi lội, trải nghiệm leo lên
                                                        những đỉnh
                                                        đảo
                                                        Titop </p>
                                                    <div>
                                                        <img class="rounded"
                                                            src="https://i.pinimg.com/736x/01/43/d1/0143d120bf1c90a176b6da0b78055581.jpg"
                                                            alt=""
                                                            style="height: 100px; width: 150px; margin-right: 10px;">
                                                    </div>
                                                </div>
                                                <!-- Dùng bửa tối -->
                                                <div class="mb-2">
                                                    <h5 class="mb-2"><i class="fa-solid fa-bell"></i> <b>16:00 . Dùng
                                                            bửa tối
                                                        </b>
                                                    </h5>
                                                    <p class="text">Thưởng thức bữa tốiận hưởng một số hoạt động như câu
                                                        mực, hát karaoke, thư giãn
                                                        trên boongtắmnắng</p>
                                                </div>
                                                <!-- Lưu trú -->
                                                <div class="mb-2">
                                                    <h5 class="mb-2"><i class="fa-solid fa-moon"></i> <b>21:00 . Nghĩ
                                                            ngơi</b>
                                                    </h5>
                                                    <p class="text">Khách hàng về phòng nghĩ ngơi </p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Ngày 2 -->
                                        <div class="mb-3">
                                            <div>
                                                <h5 class="text-center mb-2"><b><i
                                                            class="fa-solid fa-calendar-days mt-2"></i>
                                                        Ngày
                                                        2</b>
                                                </h5>
                                                <div class="mb-2">
                                                    <!-- Dùng bửa sáng -->
                                                    <h5 class="mb-2"><i class="fa-solid fa-bell"></i> <b>7:00 . Dùng bửa
                                                            sáng</b>
                                                    </h5>
                                                    <div>
                                                        <p class="text">Khởi động ngày mới với bài học Taichi (vovinam)
                                                            trênboongtắm nắngBữa sáng nhẹ tại nhà hàng</p>
                                                    </div>
                                                    <!-- Địa điểm tham quan Hang Luồn -->
                                                    <div class="mb-2">
                                                        <h5><i class="fa-solid fa-camera-retro"></i> <b
                                                                class="text-decoration-underline"> 9:00 Hang Luồn</b>
                                                        </h5>
                                                        <P class="mb-2">Tour có hướng dẫn viên</P>
                                                        <p>tham quan Hang Luồn bằng thuyền tre</p>
                                                        <div>
                                                            <img class="rounded"
                                                                src="https://i.pinimg.com/236x/9f/42/68/9f4268ff954dc359202adceb3e3343b4.jpg"
                                                                alt=""
                                                                style="height: 100px; width: 150px; margin-right: 10px;">
                                                            <img class="rounded"
                                                                src="https://i.pinimg.com/736x/0f/95/e4/0f95e44f2e3ce50914ded1841e74cda6.jpg"
                                                                alt="" style="height: 100px; width: 150px;">
                                                        </div>
                                                    </div>
                                                    <!-- Bải cháy -->
                                                    <div class="mb-2">
                                                        <h5 class="mb-2"><i class="fa-solid fa-camera-retro"></i><b>
                                                                10:00 </b><b class="text-decoration-underline"> .Bải
                                                                cháy</b></h5>
                                                        <p>Tour tự hướng dẫn</p>
                                                        <p>Trở lại du thuyền</p>
                                                        <div>
                                                            <img class="rounded"
                                                                src="https://i.pinimg.com/474x/d0/57/e5/d057e5482522d1cd61199a77d6df2154.jpg"
                                                                alt=""
                                                                style="height: 100px; width: 150px; margin-right: 10px;">
                                                            <img class="rounded"
                                                                src="https://i.pinimg.com/236x/0a/7d/b3/0a7db39a2d137bb1f2995466a2c4f970.jpg"
                                                                alt=""
                                                                style="height: 100px; width: 150px; margin-right: 10px;">
                                                        </div>
                                                    </div>
                                                    <!-- Dùng bửa trưa -->
                                                    <div class="mb-2">
                                                        <h5 class="mb-2"><i class="fa-solid fa-bell"></i> <b>12:00 .
                                                                Dùng bửatrưa</b></h5>
                                                        <p class="text">Dùng bữa trưa khi thuyền quay trở lại bến cảng
                                                        </p>
                                                    </div>
                                                    <!-- Quay về  -->
                                                    <div class="mb-2">
                                                        <h5 class="mb-2"><i class="fa-solid fa-moon"></i> <b>16:00 .
                                                                Quay về</b>
                                                        </h5>
                                                        <p class="text">* Lịch trình có thể thay đổi tùy vào điều kiện
                                                            giaothông vàthời tiết</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <!-- Bao Gồm -->
                                        <div class="my-3 shadow-sm">
                                            <nav class="navbar warning-subtle text-white rounded-top">
                                                <div
                                                    class="container-fluid d-flex justify-content-between align-items-center">
                                                    <h3 class="m-0"><b>Bao gồm</b></h3>
                                                    <button class="navbar-toggler" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#Cacquydinh"
                                                        aria-controls="Cacquydinh" aria-expanded="false"
                                                        aria-label="Toggle navigation">
                                                        <span class="navbar-toggler-icon"></span>
                                                    </button>
                                                </div>
                                            </nav>
                                            <div class="collapse" id="Cacquydinh">
                                                <div class="bg-white p-4 rounded-bottom">
                                                    <ul class="list-unstyled">
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-check text-success me-2"></i>
                                                            <b>Vào cửa các điểm tham quan</b>
                                                        </li>
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-check text-success me-2"></i>
                                                            <b>Hướng dẫn viên chuyên nghiệp</b>
                                                        </li>
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-check text-success me-2"></i>
                                                            <b>Vé xe đưa đón</b>
                                                        </li>
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-check text-success me-2"></i>
                                                            <b>Bảo hiểm du lịch</b>
                                                        </li>
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-check text-success me-2"></i>
                                                            <b>Đồ ăn và thức uống miễn phí</b>
                                                        </li>
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-xmark me-2 text-danger"></i>
                                                            <b>
                                                                Chi phí cá nhân khác
                                                            </b>
                                                        </li>
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-xmark me-2 text-danger"></i>
                                                            <b>
                                                                Tiền típ
                                                            </b>
                                                        </li>
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-xmark me-2 text-danger"></i>
                                                            <b>
                                                                Bảo hiểm
                                                            </b>
                                                        </li>
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-xmark me-2 text-danger"></i>
                                                            <b>
                                                                Nước uống
                                                            </b>
                                                        </li>
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-xmark me-2 text-danger"></i>
                                                            <b>
                                                                Dịch vụ Spa trên tàu
                                                            </b>
                                                        </li>
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-xmark me-2 text-danger"></i>
                                                            <b>
                                                                Phương tiện vận chuyển đến điểm tập trung
                                                            </b>
                                                        </li>
                                                        <li class="mb-2">
                                                            <i class="fa-solid fa-xmark me-2 text-danger"></i>
                                                            <b>
                                                                An extra charge of 950,000 VND when traveling on 31/12 -
                                                                01/01/2025,
                                                                01 - 03/02/2025, 29/04 - 02/05/2025 and 02/09/2025. Pay
                                                                directly
                                                                on-site.</b>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

</template>
<script>
import axios from 'axios';


export default {
    props: ['id_tour', 'slug_tour'],
    name: "WeatherComponent",
    data() {
        return {
            id: this.$route.params.id_tour,
            tour: {},
            create: {},
            lich_trinh: {},
            apiKey: "48abf5d7d9eff8f5a9f0b8629642fd84",
            city: "Hanoi", // Thành phố mặc định
            weatherData: null,
        }
    },
    computed: {
        // URL của icon thời tiết
        weatherIcon() {
            if (this.weatherData && this.weatherData.weather[0].icon) {
                return `https://openweathermap.org/img/wn/${this.weatherData.weather[0].icon}@2x.png`;
            }
            return "";
        },
    },
    mounted() {
        this.layThongTinTour();
    },
    created() {
        this.fetchWeatherData(); // Tải dữ liệu mặc định khi khởi chạy
    },
    methods: {
        async fetchWeatherData() {
            try {
                const response = await axios.get(
                    `https://api.openweathermap.org/data/2.5/weather?q=${this.city}&appid=${this.apiKey}&units=metric&lang=vi`
                );
                this.weatherData = response.data;
            } catch (error) {
                console.error("Lỗi khi lấy dữ liệu thời tiết:", error);
                alert("Không tìm thấy thông tin thời tiết cho thành phố này.");
            }
        },
        chonHuongDanTour(type, tourId) {
            const payload = {
                id: tourId, // ID của tour cần thay đổi
                type: type, // Hướng Dẫn tour mới: 'is_trung', 'is_anh', 'is_han', 'is_banDia'
            };

            axios
                .post("http://127.0.0.1:8000/api/admin/ql-dat-tour/chon-huong-dan-tour", payload, {
                    headers: {
                        Authorization: "Bearer " + localStorage.getItem("key_khach_hang"),
                    },
                })
                .then((res) => {
                    if (res.data.status) {
                        this.$toast.success(res.data.message);
                        this.loadData();
                    } else {
                        this.$toast.error(res.data.message);
                    }
                })
                .catch((error) => {
                    this.$toast.error("Có lỗi xảy ra. Vui lòng thử lại!");
                    console.error(error);
                });
        },
        doiNguoiLon() {
            if (this.tour.so_nguoi_lon < 1) {
                var message = "Số lượng người lớn tối thiểu phải là 1 người."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
                this.tour.so_nguoi_lon = 1;
            } else if (this.tour.so_nguoi_lon > this.tour.so_nguoi_lon) {
                this.tour.so_nguoi_lon = this.tour.so_nguoi_lon;
                var message = "Số lượng người lớn tối đa chỉ được " + this.tour.so_nguoi_lon + " người."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
            }
        },
        truLon() {
            this.tour.so_luong_nguoi = this.tour.so_luong_nguoi * 1 - 1;
            if (this.tour.so_luong_nguoi < 1) {
                var message = "Số lượng người tối thiểu phải là 1 người."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
                this.tour.so_luong_nguoi = 1;
            }
        },
        congLon() {
            this.tour.so_luong_nguoi = this.tour.so_luong_nguoi * 1 + 1;
            if (this.tour.so_luong_nguoi > this.tour.so_luong_nguoi) {
                this.tour.so_luong_nguoi = this.tour.so_luong_nguoi;
                var message = "Số lượng người tối đa chỉ được " + this.tour.so_luong + " người."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
            }
        },
        doiTreEm() {
            if (this.tour.so_tre_em < 0) {
                var message = "Số lượng trẻ em tối thiểu phải là 0 người."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
                this.tour.so_tre_em = 0;
            } else if (this.tour.so_tre_em > this.tour.so_tre_em) {
                this.tour.so_tre_em = this.tour.so_tre_em;
                var message = "Số lượng trẻ em tối đa chỉ được " + this.tour.so_tre_em + " người."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
            }
        },
        truTre() {
            this.tour.so_luong_nguoi = this.tour.so_luong_nguoi * 1 - 1;
            if (this.tour.so_luong_nguoi < 0) {
                var message = "Số lượng người tối thiểu phải là 1 người."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
                this.tour.so_luong_nguoi = 0;
            }
        },
        congTre() {
            this.tour.so_luong_nguoi = this.tour.so_luong_nguoi * 1 + 1;
            if (this.tour.so_luong_nguoi > this.tour.so_luong_nguoi) {
                this.tour.so_luong_nguoi = this.tour.so_luong_nguoi;
                var message = "Số lượng người tối đa chỉ được " + this.tour.so_luong + " người."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
            }
        },
        datNgay() {
            axios
                .post("http://127.0.0.1:8000/api/khach-hang/ql-dat-tour/create", this.tour, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_khach_hang")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.$router.push({ params: { id_chi_tiet_tour: res.data.chi_tiet_tour.id } });
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                        this.$router.push('/khach-hang/dang-nhap');
                    }
                })
        },
        layThongTinTour() {
            axios
                .get('http://127.0.0.1:8000/api/chi-tiet-tour/' + this.id)
                .then((res) => {
                    if (res.data.status) {
                        this.tour = res.data.data;

                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                        this.$router.push('/');
                    }
                })
        },
    },
};

</script>
<style scoped>
.scrollable-content {
    max-height: 700px;
    /* Chiều cao tối đa của khung */
    overflow-y: auto;
    /* Bật cuộn theo chiều dọc */
    overflow-x: hidden;
    /* Ẩn cuộn theo chiều ngang nếu có */
    scrollbar-width: thin;
    /* Làm mỏng thanh cuộn (chỉ áp dụng với Firefox) */
}
.card-weather {
    background: linear-gradient(135deg, #74ebd5, #acb6e5);
    border: none;
    color: #ffffff;
    border-radius: 15px;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    overflow: hidden;
}

/* Phần Header */
.card-header-weather {
    background: rgba(0, 0, 0, 0.2);
    padding: 20px 0;
    font-size: 1.8rem;
    text-transform: uppercase;
    font-weight: bold;
    letter-spacing: 1.5px;
    color: #ffffff;
}

/* Icon thời tiết */
.weather-icon img {
    width: 100px;
    height: 100px;
    animation: fadeIn 1.5s ease-in-out;
    transition: transform 0.5s;
}

.weather-icon img:hover {
    transform: scale(1.1);
}

/* Nhiệt độ */
.temperature h4 {
    font-size: 3rem;
    font-weight: 700;
    margin: 10px 0;
    color: #ffd700; /* Màu vàng nổi bật */
}

/* Mô tả thời tiết */
.description p {
    font-size: 1.3rem;
    font-style: italic;
    color: #f1f1f1;
}

/* Thông tin chi tiết */
.details span {
    display: inline-block;
    margin: 8px 15px;
    font-weight: 500;
    font-size: 1rem;
    color: #e0f7fa;
}

/* Ô nhập thành phố */
input {
    border: none;
    border-radius: 50px;
    padding: 12px 20px;
    font-size: 1.1rem;
    color: #333;
    outline: none;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
}

input:focus {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

/* Animation hiệu ứng xuất hiện */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Footer */
.card-footer-weather {
    background: rgba(0, 0, 0, 0.2);
    padding: 15px 0;
    font-size: 0.9rem;
    color: #e0f7fa;
}
</style>
