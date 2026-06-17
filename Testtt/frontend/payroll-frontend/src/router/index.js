import { createRouter, createWebHistory } from "vue-router";

import JabatanView from "../views/JabatanView.vue";
import PegawaiView from "../views/PegawaiView.vue";
import PresensiView from "../views/PresensiView.vue";
import LaporanView from "../views/LaporanView.vue";

const routes = [
  {
    path: "/",
    redirect: "/jabatan",
  },
  {
    path: "/jabatan",
    component: JabatanView,
  },
  {
    path: "/pegawai",
    component: PegawaiView,
  },
  {
    path: "/presensi",
    component: PresensiView,
  },
  {
    path: "/laporan",
    component: LaporanView,
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;