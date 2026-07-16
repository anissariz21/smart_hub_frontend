<template>
  <AppLayout :user="user">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-3">
      <h1 class="text-2xl font-bold text-gray-800">Data Peminjaman</h1>
      <Link :href="route('bookings.create')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium text-center">
        + Buat Peminjaman
      </Link>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
              <th class="px-4 py-3 text-left">Peminjam</th>
              <th class="px-4 py-3 text-left hidden sm:table-cell">Peralatan</th>
              <th class="px-4 py-3 text-left hidden md:table-cell">Waktu</th>
              <th class="px-4 py-3 text-left">Status</th>
              <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-if="bookings.length === 0">
              <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada peminjaman</td>
            </tr>
            <tr v-for="booking in bookings" :key="booking.id" class="hover:bg-gray-50">
              <td class="px-4 py-3 font-medium text-gray-800">{{ booking.user?.name }}</td>
              <td class="px-4 py-3 text-gray-600 hidden sm:table-cell">{{ booking.equipment?.name }}</td>
              <td class="px-4 py-3 text-gray-500 hidden md:table-cell text-xs">
                {{ formatDate(booking.start_time) }}
              </td>
              <td class="px-4 py-3">
                <span :class="statusClass(booking.status)" class="px-2 py-1 rounded-full text-xs font-medium">
                  {{ booking.status }}
                </span>
              </td>
              <td class="px-4 py-3">
                <select
                  v-if="booking.status === 'pending'"
                  @change="updateStatus(booking.id, $event.target.value)"
                  class="text-xs border border-gray-300 rounded px-2 py-1 focus:outline-none"
                >
                  <option value="">Ubah status</option>
                  <option value="approved">Approve</option>
                  <option value="rejected">Reject</option>
                </select>
                <span v-else class="text-gray-400 text-xs">-</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({
  bookings: Array,
  equipment: Array,
  user: Object,
});

function statusClass(status) {
  return {
    'pending':   'bg-yellow-100 text-yellow-700',
    'approved':  'bg-green-100 text-green-700',
    'rejected':  'bg-red-100 text-red-700',
    'completed': 'bg-blue-100 text-blue-700',
    'cancelled': 'bg-gray-100 text-gray-700',
  }[status] ?? 'bg-gray-100 text-gray-700';
}

function formatDate(date) {
  return new Date(date).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
}

function updateStatus(id, status) {
  if (!status) return;
  router.put(route('bookings.update', id), { status });
}
</script>