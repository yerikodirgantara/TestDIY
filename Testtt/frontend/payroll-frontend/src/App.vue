<template>
  <div class="container mt-4">
    <h2 class="mb-4">Payroll Management System</h2>

    <div class="mb-4">
      <router-link to="/jabatan" class="btn btn-primary me-2">
        Jabatan
      </router-link>

      <router-link to="/pegawai" class="btn btn-success me-2">
        Pegawai
      </router-link>

      <router-link to="/presensi" class="btn btn-warning me-2">
        Presensi
      </router-link>

      <router-link to="/laporan" class="btn btn-danger"> Laporan </router-link>
    </div>

    <router-view />
  </div>
</template>
