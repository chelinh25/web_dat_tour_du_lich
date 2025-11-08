<template>
  <div class="nav-container primary-menu">
    <div class="mobile-topbar-header">
      <div>
        <img src="" class="logo-icon" alt="logo icon" />
      </div>
      <div>
        <h4 class="logo-text">LAURATRAVEL</h4>
      </div>
      <div class="toggle-icon ms-auto"><i class="bx bx-arrow-to-left"></i></div>
    </div>
    <nav class="navbar navbar-expand-xl w-100">
      <ul class="navbar-nav justify-content-start flex-grow-1 gap-1">
        <!-- <li class="nav-item">
          <a class="nav-link" href="/">
            <div class="parent-icon"><i class="bx bx-home-circle"></i></div>
            <div class="menu-title">Home</div>
          </a>
        </li> -->

        <router-link to="/khach-hang/home-page">
          <li class="nav-item">
            <a class="nav-link" href="/khach-hang/home-page">
              <div class="parent-icon"><i class="bx bx-home-circle"></i></div>
              <div class="menu-title">Trang Chủ</div>
            </a>
          </li>
        </router-link>
        <router-link to="/khach-hang/danh-muc-tour">
          <li class="nav-item">
            <a class="nav-link" href="/khach-hang/danh-muc-tour">
              <div class="parent-icon"><i class="fa-solid fa-sliders"></i></div>
              <div class="menu-title">Danh Mục Tour</div>
            </a>
          </li>
        </router-link>
        
        
        <router-link to="/khach-hang/bai-viet">
          <li class="nav-item">
            <a class="nav-link" href="/khach-hang/bai-viet">
              <div class="parent-icon"><i class="fa-solid fa-address-book"></i></div>
              <div class="menu-title">Bài Viết</div>
            </a>
          </li>
        </router-link>
        <router-link to="/khach-hang/lich-trinh">
          <li class="nav-item">
            <a class="nav-link" href="/khach-hang/lich-trinh">
              <div class="parent-icon"><i class="fa-solid fa-calendar-days"></i></div>
              <div class="menu-title">Lịch Trình</div>
            </a>
          </li>
        </router-link>
        <router-link to="/khach-hang/lien-he">
          <li class="nav-item">
            <a class="nav-link" href="/khach-hang/lien-he">
              <div class="parent-icon"><i class="fa-solid fa-phone"></i></div>
              <div class="menu-title">Liên Hệ</div>
            </a>
          </li>
        </router-link>
      </ul>
    </nav>
  </div>
</template>
<script>
export default {};
</script>
<style></style>
