<template>
  <AppLayout :user="user">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-3">
      <h1 class="text-2xl font-bold text-gray-800">Data Peralatan</h1>
      <Link :href="route('equipment.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium text-center">
        + Tambah Peralatan
      </Link>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
              <th class="px-4 py-3 text-left">Nama</th>
              <th class="px-4 py-3 text-left">Kode</th>
              <th class="px-4 py-3 text-left hidden sm:table-cell">Lokasi</th>
              <th class="px-4 py-3 text-left hidden md:table-cell">Stok</th>
              <th class="px-4 py-3 text-left">Status</th>
              <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-if="equipment.length === 0">
              <td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada data peralatan</td>
            </tr>
            <tr v-for="item in equipment" :key="item.id" class="hover:bg-gray-50">
              <td class="px-4 py-3 font-medium text-gray-800">{{ item.name }}</td>
              <td class="px-4 py-3 text-gray-600">{{ item.code }}</td>
              <td class="px-4 py-3 text-gray-600 hidden sm:table-cell">{{ item.location ?? '-' }}</td>
              <td class="px-4 py-3 text-gray-600 hidden md:table-cell">{{ item.available_qty }}/{{ item.quantity }}</td>
              <td class="px-4 py-3">
                <span :class="statusClass(item.status)" class="px-2 py-1 rounded-full text-xs font-medium">
                  {{ item.status }}
                </span>
              </td>
              <td class="px-4 py-3">
                <button @click="hapus(item.id)" class="text-red-500 hover:text-red-700 text-xs font-medium">
                  Hapus
                </button>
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
  equipment: Array,
  user: Object,
});

function statusClass(status) {
  return {
    'available': 'bg-green-100 text-green-700',
    'maintenance': 'bg-yellow-100 text-yellow-700',
    'retired': 'bg-red-100 text-red-700',
  }[status] ?? 'bg-gray-100 text-gray-700';
}

function hapus(id) {
  if (confirm('Yakin ingin menghapus peralatan ini?')) {
    router.delete(route('equipment.destroy', id));
  }
}
</script>