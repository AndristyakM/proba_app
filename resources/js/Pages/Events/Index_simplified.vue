<template>
    <div class="min-h-screen bg-gray-50">
        <nav class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <Link href="/" class="text-xl font-bold text-indigo-600">
                            Eseménykezelő
                        </Link>
                        <div class="ml-10 flex space-x-4">
                            <Link href="/" class="text-gray-900 px-3 py-2 border-b-2 border-indigo-500">
                                Események
                            </Link>
                            <Link v-if="$page.props.auth.user" href="/my-events" class="text-gray-600 hover:text-gray-900 px-3 py-2">
                                Saját eseményeim
                            </Link>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div v-if="$page.props.auth.user" class="flex items-center gap-3">
                            <Link href="/events/create" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                Új esemény
                            </Link>
                            <Dropdown align="right">
                                <template #trigger>
                                    <button class="text-gray-700">
                                        {{ $page.props.auth.user.name }}
                                    </button>
                                </template>
                                <template #content>
                                    <DropdownLink :href="route('profile.edit')">Profil</DropdownLink>
                                    <DropdownLink :href="route('logout')" method="post" as="button">Kijelentkezés</DropdownLink>
                                </template>
                            </Dropdown>
                        </div>
                        <div v-else class="flex gap-3">
                            <Link href="/login" class="text-gray-700">Bejelentkezés</Link>
                            <Link href="/register" class="px-4 py-2 bg-indigo-600 text-white rounded">Regisztráció</Link>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4">
                <!-- Flash üzenetek -->
                <div v-if="$page.props.flash?.success" class="mb-4 p-3 bg-green-100 border-l-4 border-green-500 text-green-700">
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error" class="mb-4 p-3 bg-red-100 border-l-4 border-red-500 text-red-700">
                    {{ $page.props.flash.error }}
                </div>

                <h1 class="text-3xl font-bold text-gray-900 mb-6">Jövőbeli események</h1>

                <!-- TODO: filter/search funkció -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div v-for="event in events.data" :key="event.id" class="bg-white rounded-lg shadow hover:shadow-lg transition">
                        <div class="h-40 bg-gray-200 overflow-hidden">
                            <img v-if="event.image" :src="`/storage/${event.image}`" :alt="event.name" class="w-full h-full object-cover">
                            <div v-else class="w-full h-full flex items-center justify-center bg-indigo-100">
                                <span class="text-gray-400">Nincs kép</span>
                            </div>
                        </div>

                        <div class="p-4">
                            <h3 class="text-lg font-bold mb-2">{{ event.name }}</h3>
                            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ event.description }}</p>
                            
                            <div class="text-sm text-gray-700 mb-2">
                                📅 {{ formatDate(event.event_date) }}
                            </div>
                            <div class="text-sm text-gray-700 mb-3">
                                👤 {{ event.user.name }}
                            </div>

                            <!-- Férőhelyek -->
                            <div class="mb-3 p-2 rounded text-center font-bold" :class="{
                                'bg-red-100 text-red-700': getAvailableSpots(event) <= 0,
                                'bg-green-100 text-green-700': getAvailableSpots(event) > 5,
                                'bg-yellow-100 text-yellow-700': getAvailableSpots(event) > 0 && getAvailableSpots(event) <= 5
                            }">
                                <span v-if="getAvailableSpots(event) <= 0">BETELT</span>
                                <span v-else>{{ getAvailableSpots(event) }} / {{ event.limit }} hely</span>
                            </div>

                            <!-- Gombok -->
                            <div class="flex gap-2">
                                <Link :href="`/events/${event.id}`" class="flex-1 px-3 py-2 bg-indigo-600 text-white text-center rounded hover:bg-indigo-700 text-sm">
                                    Részletek
                                </Link>
                                <button v-if="isUserRegistered(event)" class="flex-1 px-3 py-2 bg-gray-400 text-white rounded cursor-not-allowed text-sm" disabled>
                                    Jelentkeztél
                                </button>
                                <button v-else-if="getAvailableSpots(event) > 0 && $page.props.auth.user" @click="registerEvent(event)" class="flex-1 px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                                    Jelentkezés
                                </button>
                                <Link v-else-if="!$page.props.auth.user" href="/login" class="flex-1 px-3 py-2 bg-yellow-600 text-white text-center rounded hover:bg-yellow-700 text-sm">
                                    Bejelentkezés
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lapozás -->
                <div v-if="events.last_page > 1" class="mt-8 flex justify-center gap-3">
                    <Link v-if="events.prev_page_url" :href="events.prev_page_url" class="px-4 py-2 bg-white shadow rounded">
                        Előző
                    </Link>
                    <span class="px-4 py-2 bg-indigo-600 text-white rounded">
                        {{ events.current_page }} / {{ events.last_page }}
                    </span>
                    <Link v-if="events.next_page_url" :href="events.next_page_url" class="px-4 py-2 bg-white shadow rounded">
                        Következő
                    </Link>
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
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('hu-HU', { 
        year: 'numeric', 
        month: '2-digit', 
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const getAvailableSpots = (event) => {
    return event.limit - (event.registrations?.length || 0);
};

const isUserRegistered = (event) => {
    if (!props.auth?.user || !event.registrations) return false;
    return event.registrations.some(r => r.id === props.auth.user.id);
};

const registerEvent = (event) => {
    router.post(`/events/${event.id}/register`);
};
</script>
