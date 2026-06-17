<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";

const sorting = ref([]);
const potongan = ref([]);
const lembur = ref([]);
const gajiBersih = ref([]);

const getData = async () => {
  try {
    const sortingRes = await api.get("/sorting-gelar");
    sorting.value = sortingRes.data;

    const potonganRes = await api.get("/potongan");
    potongan.value = potonganRes.data;

    const lemburRes = await api.get("/lembur");
    lembur.value = lemburRes.data;

    const gajiRes = await api.get("/gaji-bersih");
    gajiBersih.value = gajiRes.data;
  } catch (error) {
    console.error(error);
  }
};

onMounted(() => {
  getData();
});
</script>

<template>
  <div>
    <h2 class="mb-4">Laporan Penggajian</h2>

    <!-- Sorting Gelar -->
    <div class="card mb-4">
      <div class="card-header">Sorting Berdasarkan Gelar</div>

      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Gelar</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="item in sorting" :key="item.id_pegawai">
              <td>{{ item.nama }}</td>
              <td>{{ item.gelar }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Potongan -->
    <div class="card mb-4">
      <div class="card-header">Potongan Gaji</div>

      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Pegawai</th>
              <th>Potongan</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="(item, index) in potongan" :key="index">
              <td>{{ item.pegawai }}</td>
              <td>Rp {{ item.potongan }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Lembur -->
    <div class="card mb-4">
      <div class="card-header">Lembur</div>

      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Pegawai</th>
              <th>Uang Lembur</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="(item, index) in lembur" :key="index">
              <td>{{ item.pegawai }}</td>
              <td>Rp {{ item.lembur }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Gaji Bersih -->
    <div class="card">
      <div class="card-header">Gaji Bersih</div>

      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Pegawai</th>
              <th>Gaji Pokok</th>
              <th>Potongan</th>
              <th>Lembur</th>
              <th>Gaji Bersih</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="(item, index) in gajiBersih" :key="index">
              <td>{{ item.pegawai }}</td>
              <td>Rp {{ item.gaji_pokok }}</td>
              <td>Rp {{ item.potongan }}</td>
              <td>Rp {{ item.lembur }}</td>
              <td>
                <strong> Rp {{ item.gaji_bersih }} </strong>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>
