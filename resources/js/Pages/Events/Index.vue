<template>
    <div>
        <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50">
            <nav class="backdrop-blur-md bg-white/70 border-b border-white/20 shadow-sm sticky top-0 z-50">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between">
                        <div class="flex">
                            <div class="flex shrink-0 items-center">
                                <Link href="/" class="inline-flex items-center gap-2 text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent hover:from-indigo-700 hover:to-purple-700 transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    Eseménykezelő
                                </Link>
                            </div>
                            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                                <Link href="/" class="inline-flex items-center px-1 pt-1 border-b-2 border-indigo-500 text-sm font-medium text-gray-900 gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    Események
                                </Link>
                                <Link v-if="$page.props.auth.user" href="/my-events" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-600 hover:text-gray-900 hover:border-gray-300 transition-all gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                    Saját eseményeim
                                </Link>
                            </div>
                        </div>
                        <div class="hidden sm:ms-6 sm:flex sm:items-center sm:gap-4">
                            <div v-if="$page.props.auth.user" class="flex items-center gap-4">
                                <Link href="/events/create" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 shadow-md hover:shadow-lg transform hover:scale-105 transition-all font-medium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                    Új esemény
                                </Link>
                                <div class="relative">
                                    <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button type="button" class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none">
                                                {{ $page.props.auth.user.name }}
                                                <svg class="-me-0.5 ms-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>
                                    <template #content>
                                        <DropdownLink :href="route('profile.edit')">
                                            Profil
                                        </DropdownLink>
                                        <DropdownLink :href="route('logout')" method="post" as="button">
                                            Kijelentkezés
                                        </DropdownLink>
                                    </template>
                                    </Dropdown>
                                </div>
                            </div>
                            <div v-else class="space-x-4">
                                <Link href="/login" class="text-gray-700 hover:text-gray-900 font-medium transition-colors">
                                    Bejelentkezés
                                </Link>
                                <Link href="/register" class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 shadow-md hover:shadow-lg transform hover:scale-105 transition-all font-medium">
                                    Regisztráció
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div class="mb-8">
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-2">Jövőbeli események</h1>
                        <p class="text-gray-600 inline-flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            Fedezd fel a közelgő programokat és csatlakozz hozzánk!
                        </p>
                    </div>

                    <!-- Events Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div 
                            v-for="event in events.data" 
                            :key="event.id"
                            class="bg-white/80 backdrop-blur-md rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-white/20 hover:scale-105 group"
                        >
                            <!-- Image -->
                            <div class="h-48 bg-gradient-to-br from-indigo-200 via-purple-200 to-pink-200 overflow-hidden relative">
                                <img 
                                    v-if="event.image"
                                    :src="`/storage/${event.image}`"
                                    :alt="event.name"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                />
                                <div v-else class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-400 via-purple-400 to-pink-400">
                                    <svg class="text-white w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                                <div class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-indigo-600 shadow-md inline-flex items-center gap-1">
                                    <template v-if="new Date(event.event_date) > new Date()">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h.01M8 8h.01M11 8h.01M14 8h.01M17 8h.01M4 12h16M4 16h16M6 20h12" /></svg>
                                        Közelgő
                                    </template>
                                    <template v-else>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </template>
                                </div>
                            </div>

                            <div class="p-5">
                                <!-- Title -->
                                <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-1">
                                    {{ event.name }}
                                </h3>

                                <!-- Description -->
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed">
                                    {{ event.description }}
                                </p>

                                <!-- Date -->
                                <div class="mb-2 flex items-center text-sm text-gray-700 bg-indigo-50 rounded-lg p-2">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    <span class="font-medium">{{ formatDate(event.event_date) }}</span>
                                </div>

                                <!-- Organizer -->
                                <div class="mb-4 flex items-center text-sm text-gray-700 bg-purple-50 rounded-lg p-2">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A7 7 0 0112 15a7 7 0 016.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    <span class="font-medium">{{ event.user.name }}</span>
                                </div>

                                <!-- Available Spots -->
                                <div class="mb-4 p-3 rounded-lg text-center font-bold shadow-inner flex items-center justify-center" :class="{
                                    'bg-gradient-to-r from-red-100 to-rose-100 text-red-700': getAvailableSpots(event) <= 0,
                                    'bg-gradient-to-r from-green-100 to-emerald-100 text-green-700': getAvailableSpots(event) > 5,
                                    'bg-gradient-to-r from-yellow-100 to-orange-100 text-orange-700': getAvailableSpots(event) > 0 && getAvailableSpots(event) <= 5
                                }">
                                    <span v-if="getAvailableSpots(event) <= 0" class="flex items-center gap-1">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 1.5c.828 0 1.5.672 1.5 1.5v14c0 .828-.672 1.5-1.5 1.5H4.5A1.5 1.5 0 013 16.5V3c0-.828.672-1.5 1.5-1.5h14zM16.5 7.5a.75.75 0 00-1.5 0v6a.75.75 0 001.5 0v-6zm-3 .75a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm-3 0a.75.75 0 01.75.75v3a.75.75 0 01-1.5 0v-3a.75.75 0 01.75-.75z" /></svg>
                                        BETELT
                                    </span>
                                    <span v-else class="flex items-center gap-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        {{ getAvailableSpots(event) }} / {{ event.limit }} szabad hely
                                    </span>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex gap-2">
                                    <Link 
                                        :href="`/events/${event.id}`"
                                        class="flex-1 inline-flex items-center justify-center gap-1 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg text-sm font-medium hover:from-indigo-700 hover:to-purple-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        Részletek
                                    </Link>
                                    <button
                                        v-if="isUserRegistered(event)"
                                        class="flex-1 inline-flex items-center justify-center gap-1 px-4 py-2.5 bg-gradient-to-r from-gray-400 to-gray-500 text-white text-sm rounded-lg cursor-not-allowed opacity-70 font-medium"
                                        disabled
                                    >
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" /></svg>
                                        Jelentkeztél
                                    </button>
                                    <button
                                        v-else-if="getAvailableSpots(event) > 0 && $page.props.auth.user"
                                        @click="registerEvent(event)"
                                        class="flex-1 inline-flex items-center justify-center gap-1 px-4 py-2.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white text-sm rounded-lg hover:from-green-600 hover:to-emerald-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 font-medium"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                        Jelentkezem
                                    </button>
                                    <Link
                                        v-else-if="!$page.props.auth.user"
                                        href="/login"
                                        class="flex-1 inline-flex items-center justify-center gap-1 px-4 py-2.5 bg-gradient-to-r from-yellow-500 to-orange-500 text-white text-sm rounded-lg hover:from-yellow-600 hover:to-orange-600 shadow-md hover:shadow-lg transition-all transform hover:scale-105 font-medium"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v2a2 2 0 01-2 2H7a2 2 0 01-2-2v-2" /></svg>
                                        Bejelentkezés
                                    </Link>
                                    <button
                                        v-else
                                        class="flex-1 inline-flex items-center justify-center gap-1 px-4 py-2.5 bg-gradient-to-r from-gray-400 to-gray-500 text-white text-sm rounded-lg cursor-not-allowed opacity-70 font-medium"
                                        disabled
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3 1.343 3 3v3H9v-3c0-1.657 1.343-3 3-3zm0-7a4 4 0 00-4 4v3h8V8a4 4 0 00-4-4z" /></svg>
                                        Betelt
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="events.last_page > 1" class="mt-10 flex justify-center items-center gap-3">
                        <Link 
                            v-if="events.prev_page_url"
                            :href="events.prev_page_url"
                            class="px-5 py-2.5 bg-white/80 backdrop-blur-md text-gray-700 rounded-lg hover:bg-white shadow-md hover:shadow-lg transition-all transform hover:scale-105 font-medium border border-white/20"
                        >
                            ← Előző
                        </Link>
                        <span class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg font-bold shadow-md">
                            {{ events.current_page }} / {{ events.last_page }}
                        </span>
                        <Link 
                            v-if="events.next_page_url"
                            :href="events.next_page_url"
                            class="px-5 py-2.5 bg-white/80 backdrop-blur-md text-gray-700 rounded-lg hover:bg-white shadow-md hover:shadow-lg transition-all transform hover:scale-105 font-medium border border-white/20"
                        >
                            Következő →
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

const props = defineProps({
    events: Object,
    auth: Object,
});

const formatDate = (date) => {
    const d = new Date(date);
    return d.toLocaleDateString('hu-HU', { 
        year: 'numeric', 
        month: '2-digit', 
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const getAvailableSpots = (event) => {
    if (!event.registrations) return event.limit;
    return event.limit - event.registrations.length;
};

const isUserRegistered = (event) => {
    if (!props.auth?.user || !event.registrations) return false;
    return event.registrations.some(r => r.id === props.auth.user.id);
};

const registerEvent = (event) => {
    router.post(`/events/${event.id}/register`);
};

const unregisterEvent = (event) => {
    router.delete(`/events/${event.id}/register`);
};
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

