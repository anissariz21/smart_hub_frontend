<template>
  <AppLayout :user="user">
    <div class="max-w-lg mx-auto">
      <h1 class="text-2xl font-bold text-gray-800 mb-6">Buat Peminjaman</h1>

      <div class="bg-white rounded-xl shadow p-6">
        <form @submit.prevent="submit">
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Peralatan</label>
            <select v-model="form.equipment_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
              <option value="">-- Pilih Peralatan --</option>
              <option v-for="item in equipment" :key="item.id" :value="item.id" :disabled="!item.is_available">
                {{ item.name }} {{ !item.is_available ? '(Tidak tersedia)' : '' }}
              </option>
            </select>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai</label>
            <input v-model="form.start_time" type="datetime-local" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none" />
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Selesai</label>
            <input v-model="form.end_time" type="datetime-local" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none" />
          </div>

          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
            <textarea v-model="form.notes" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
          </div>

          <div class="flex gap-3">
            <button type="submit" :disabled="form.processing" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium disabled:opacity-50">
              Buat Peminjaman
            </button>
            <Link :href="route('bookings.index')" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-medium">
              Batal
            </Link>
          </div>
        </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

defineProps({ equipment: Array, user: Object });

const form = useForm({
  equipment_id: '',
  start_time: '',
  end_time: '',
  notes: '',
});

function submit() {
  form.post(route('bookings.store'));
}
</script>