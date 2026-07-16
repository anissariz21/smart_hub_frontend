<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          <div class="flex items-center gap-6">
            <span class="font-bold text-lg">Smart-Hub</span>
            <div class="hidden md:flex gap-4">
              <Link :href="route('dashboard')" class="hover:text-indigo-200 text-sm">Dashboard</Link>
              <Link :href="route('equipment.index')" class="hover:text-indigo-200 text-sm">Peralatan</Link>
              <Link :href="route('bookings.index')" class="hover:text-indigo-200 text-sm">Peminjaman</Link>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <span class="text-sm hidden sm:block">{{ user?.name }}</span>
            <form @submit.prevent="logout">
              <button type="submit" class="bg-indigo-800 hover:bg-indigo-900 px-3 py-1.5 rounded text-sm">
                Logout
              </button>
            </form>
          </div>
        </div>
        <!-- Mobile menu -->
        <div class="md:hidden pb-3 flex gap-4">
          <Link :href="route('dashboard')" class="hover:text-indigo-200 text-sm">Dashboard</Link>
          <Link :href="route('equipment.index')" class="hover:text-indigo-200 text-sm">Peralatan</Link>
          <Link :href="route('bookings.index')" class="hover:text-indigo-200 text-sm">Peminjaman</Link>
        </div>
      </div>
    </nav>

    <!-- Flash messages -->
    <div v-if="$page.props.flash?.success" class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 mx-4 mt-4 rounded">
      {{ $page.props.flash.success }}
    </div>
    <div v-if="$page.props.flash?.error" class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 mx-4 mt-4 rounded">
      {{ $page.props.flash.error }}
    </div>

    <!-- Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <slot />
    </main>
  </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';

defineProps({ user: Object });

function logout() {
  router.post(route('logout'));
}
</script>