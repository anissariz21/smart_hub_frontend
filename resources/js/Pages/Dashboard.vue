<template>
  <AppLayout :user="user">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
      <div class="bg-white rounded-xl shadow p-6 border-l-4 border-indigo-500">
        <p class="text-sm text-gray-500">Total Peralatan</p>
        <p class="text-3xl font-bold text-indigo-600 mt-1">{{ equipmentCount }}</p>
      </div>
      <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
        <p class="text-sm text-gray-500">Total Peminjaman</p>
        <p class="text-3xl font-bold text-green-600 mt-1">{{ bookingCount }}</p>
      </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
      <h2 class="text-lg font-semibold text-gray-700 mb-4">Menu Cepat</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <Link :href="route('equipment.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white text-center py-3 rounded-lg font-medium transition">
          + Tambah Peralatan
        </Link>
        <Link :href="route('bookings.create')" class="bg-green-600 hover:bg-green-700 text-white text-center py-3 rounded-lg font-medium transition">
          + Buat Peminjaman
        </Link>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
  equipmentCount: Number,
  bookingCount: Number,
  user: Object,
});
</script>