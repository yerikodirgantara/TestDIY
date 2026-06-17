<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";

const pegawai = ref([]);

const getPegawai = async () => {
  try {
    const response = await api.get("/pegawai");
    pegawai.value = response.data;
  } catch (error) {
    console.error(error);
  }
};

onMounted(() => {
  getPegawai();
});
</script>

<template>
  <div>
    <h3 class="mb-3">Data Pegawai</h3>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Gelar</th>
          <th>Jabatan</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="item in pegawai" :key="item.id_pegawai">
          <td>{{ item.id_pegawai }}</td>
          <td>{{ item.nama }}</td>
          <td>{{ item.gelar }}</td>
          <td>{{ item.jabatan?.nama_jabatan }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
