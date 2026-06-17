<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";

const jabatan = ref([]);

const form = ref({
  nama_jabatan: "",
  gaji_pokok: "",
});

const isEdit = ref(false);
const editId = ref(null);

const getJabatan = async () => {
  try {
    const response = await api.get("/jabatan");
    jabatan.value = response.data;
  } catch (error) {
    console.error(error);
  }
};

const simpanJabatan = async () => {
  try {
    if (isEdit.value) {
      await api.put(`/jabatan/${editId.value}`, form.value);
    } else {
      await api.post("/jabatan", form.value);
    }

    resetForm();
    getJabatan();
  } catch (error) {
    console.error(error);
  }
};

const editJabatan = (item) => {
  isEdit.value = true;
  editId.value = item.id_jabatan;

  form.value = {
    nama_jabatan: item.nama_jabatan,
    gaji_pokok: item.gaji_pokok,
  };
};

const hapusJabatan = async (id) => {
  if (!confirm("Yakin ingin menghapus data?")) {
    return;
  }

  try {
    await api.delete(`/jabatan/${id}`);
    getJabatan();
  } catch (error) {
    console.error(error);
  }
};

const resetForm = () => {
  form.value = {
    nama_jabatan: "",
    gaji_pokok: "",
  };

  isEdit.value = false;
  editId.value = null;
};

onMounted(() => {
  getJabatan();
});
</script>

<template>
  <div>
    <h3 class="mb-3">Data Jabatan</h3>

    <div class="card mb-4">
      <div class="card-body">

        <div class="mb-3">
          <label class="form-label">
            Nama Jabatan
          </label>

          <input
            type="text"
            class="form-control"
            v-model="form.nama_jabatan"
          />
        </div>

        <div class="mb-3">
          <label class="form-label">
            Gaji Pokok
          </label>

          <input
            type="number"
            class="form-control"
            v-model="form.gaji_pokok"
          />
        </div>

        <button
          class="btn btn-primary me-2"
          @click="simpanJabatan"
        >
          {{ isEdit ? "Update" : "Simpan" }}
        </button>

        <button
          class="btn btn-secondary"
          @click="resetForm"
        >
          Reset
        </button>

      </div>
    </div>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Jabatan</th>
          <th>Gaji Pokok</th>
          <th width="180">Aksi</th>
        </tr>
      </thead>

      <tbody>
        <tr
          v-for="item in jabatan"
          :key="item.id_jabatan"
        >
          <td>{{ item.id_jabatan }}</td>
          <td>{{ item.nama_jabatan }}</td>
          <td>Rp {{ item.gaji_pokok }}</td>

          <td>
            <button
              class="btn btn-warning btn-sm me-2"
              @click="editJabatan(item)"
            >
              Edit
            </button>

            <button
              class="btn btn-danger btn-sm"
              @click="hapusJabatan(item.id_jabatan)"
            >
              Hapus
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>