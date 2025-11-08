<template>
	<div class="nav-container primary-menu">
		<div class="mobile-topbar-header">
			<div>
				<img src="../../../assets/images/logo-lauraTravel.png" class="logo-icon" alt="logo icon">
			</div>
			<div>
				<h4 class="logo-text">Rukada</h4>
			</div>
			<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
			</div>
		</div>
		<nav class="navbar navbar-expand-xl w-100">
			<ul class="navbar-nav justify-content-start flex-grow-1 gap-1">
				
				<li class="nav-item">
					<router-link to="/admin/danh-sach-tour">
						<a class="nav-link" href="/admin/danh-sach-tour">
						<div class="parent-icon"><i class="fa-solid fa-rectangle-list"></i>
						</div>
						<div class="menu-title">Danh Sách Tour</div>
					</a>
					</router-link>
				</li>
				<li class="nav-item">
					<router-link to="/admin/tk-khach-hang">
						<a class="nav-link" href="/admin/tk-khach-hang">
						<div class="parent-icon"><i class="fa-solid fa-user"></i>
						</div>
						<div class="menu-title">TK Khách Hàng</div>
					</a>
					</router-link>
				</li>
				<li class="nav-item">
					<router-link to="/admin/khach-hang">
						<a class="nav-link" href="/admin/khach-hang">
						<div class="parent-icon"><i class="fa-solid fa-users"></i>
						</div>
						<div class="menu-title">Khách Hàng</div>
					</a>
					</router-link>
				</li>
				<li class="nav-item">
					<router-link to="/admin/dai-ly">
						<a class="nav-link" href="/admin/dai-ly">
						<div class="parent-icon"><i class="fa-solid fa-user-secret"></i>
						</div>
						<div class="menu-title">Đại Lý</div>
					</a>
					</router-link>
				</li>
				<li class="nav-item">
					<router-link to="/admin/nhan-vien">
						<a class="nav-link" href="/admin/nhan-vien">
						<div class="parent-icon"><i class="fa-solid fa-user-tie"></i>
						</div>
						<div class="menu-title">Nhân Viên</div>
					</a>
					</router-link>
				</li>
				<li class="nav-item">
					<router-link to="/admin/huong-dan-vien">
						<a class="nav-link" href="/admin/huong-dan_vien">
						<div class="parent-icon"><i class="fa-solid fa-user-astronaut"></i>
						</div>
						<div class="menu-title">Hướng Dẫn Viên</div>
					</a>
					</router-link>
				</li>
				<li class="nav-item">
					<router-link to="/admin/chuc-vu">
						<a class="nav-link" href="/admin/chuc-vu">
						<div class="parent-icon"><i class="fa-solid fa-list"></i>
						</div>
						<div class="menu-title">Chức Vụ</div>
					</a>
					</router-link>
				</li>
				<li class="nav-item">
					<router-link to="/admin/diem-den">
						<a class="nav-link" href="/admin/diem-den">
						<div class="parent-icon"><i class="fa-solid fa-location-dot"></i>
						</div>
						<div class="menu-title">Điểm Đến</div>
					</a>
					</router-link>
				</li>
				<li class="nav-item">
					<router-link to="/admin/danh-gia">
						<a class="nav-link" href="/admin/danh-gia">
						<div class="parent-icon"><i class="fa-solid fa-comments"></i>
						</div>
						<div class="menu-title">Đánh Giá</div>
					</a>
					</router-link>
				</li>
				<li class="nav-item">
					<router-link to="/admin/ql-tour">
						<a class="nav-link" href="/admin/ql-tour">
						<div class="parent-icon"><i class="fa-solid fa-list-check"></i>
						</div>
						<div class="menu-title">QL Tour</div>
					</a>
					</router-link>
				</li>
				<li class="nav-item">
					<router-link to="/admin/bai-viet">
						<a class="nav-link" href="/admin/bai-viet">
						<div class="parent-icon"><i class="fa-solid fa-rectangle-list"></i>
						</div>
						<div class="menu-title">Bài Viết</div>
					</a>
					</router-link>
				</li>
				<li class="nav-item">
					<router-link to="/admin/thong-ke">
						<a class="nav-link" href="/admin/thong-ke">
						<div class="parent-icon"><i class="fa-solid fa-chart-simple"></i>
						</div>
						<div class="menu-title">Thống Kê</div>
					</a>
					</router-link>
				</li>
			</ul>
		</nav>
	</div>
</template>
<script>

export default {
	
}
</script>
<style></style>