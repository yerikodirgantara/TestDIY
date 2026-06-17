<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";

const presensi = ref([]);

const getPresensi = async () => {
  try {
    const response = await api.get("/presensi");
    presensi.value = response.data;
  } catch (error) {
    console.error(error);
  }
};

onMounted(() => {
  getPresensi();
});
</script>

<template>
  <div>
    <h3 class="mb-3">Data Presensi</h3>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Pegawai</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Jam Masuk</th>
          <th>Jam Keluar</th>
          <th>Terlambat</th>
          <th>Lembur</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="item in presensi" :key="item.id_presensi">
          <td>{{ item.pegawai?.nama }}</td>
          <td>{{ item.tanggal }}</td>
          <td>{{ item.status_hadir }}</td>
          <td>{{ item.jam_masuk }}</td>
          <td>{{ item.jam_keluar }}</td>
          <td>{{ item.terlambat_menit }} menit</td>
          <td>{{ item.lembur_menit }} menit</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
