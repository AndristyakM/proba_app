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
                                <Link href="/" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-600 hover:text-gray-900 hover:border-gray-300 transition-all gap-1">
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
                <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                    <!-- Flash messages -->
                    <div v-if="($page.props.flash as any)?.success" class="mb-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-800 rounded-lg shadow-md backdrop-blur-sm">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="font-medium">{{ ($page.props.flash as any).success }}</span>
                        </div>
                    </div>
                    <div v-if="($page.props.flash as any)?.error" class="mb-6 p-4 bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 text-red-800 rounded-lg shadow-md backdrop-blur-sm">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 mr-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="font-medium">{{ ($page.props.flash as any).error }}</span>
                        </div>
                    </div>

                    <!-- Event Owner Actions -->
                    <div v-if="isEventOwner" class="flex gap-3 mb-6">
                        <Link 
                            :href="`/events/${event.id}/edit`"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg hover:from-yellow-600 hover:to-orange-600 shadow-md hover:shadow-lg transition-all transform hover:scale-105 font-medium"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            Szerkesztés
                        </Link>
                        <button
                            @click="deleteEvent"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-red-500 to-rose-600 text-white rounded-lg hover:from-red-600 hover:to-rose-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 font-medium"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            Törlés
                        </button>
                    </div>

                    <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-2xl rounded-2xl border border-white/20">
                    <!-- Event Title -->
                    <div class="p-8 bg-gradient-to-r from-indigo-50 to-purple-50 border-b border-white/20">
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">{{ event.name }}</h1>
                    </div>

                    <!-- Image -->
                    <div class="h-96 bg-gradient-to-br from-indigo-200 via-purple-200 to-pink-200 overflow-hidden relative group">
                        <img 
                            v-if="event.image"
                            :src="`/storage/${event.image}`"
                            :alt="event.name"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                        />
                        <div v-else class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-400 via-purple-400 to-pink-400">
                            <svg class="text-white w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        </div>
                    </div>

                    <div class="p-8">
                        <!-- Basic Info -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 p-5 rounded-xl shadow-sm">
                                <label class="block text-sm font-semibold text-gray-600 mb-2 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    Dátum
                                </label>
                                <p class="text-gray-900 font-bold text-lg">
                                    {{ formatDate(event.event_date) }}
                                </p>
                            </div>
                            <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-5 rounded-xl shadow-sm">
                                <label class="block text-sm font-semibold text-gray-600 mb-2 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    Szervező
                                </label>
                                <p class="text-gray-900 font-bold text-lg">
                                    {{ event.user.name }}
                                </p>
                            </div>
                        </div>

                        <!-- Available Spots -->
                        <div class="mb-8 p-6 rounded-xl text-center font-bold text-xl shadow-inner flex items-center justify-center" :class="{
                            'bg-gradient-to-r from-red-100 to-rose-100 text-red-700': isEventFull(),
                            'bg-gradient-to-r from-green-100 to-emerald-100 text-green-700': !isEventFull()
                        }">
                            <span v-if="isEventFull()" class="flex items-center gap-2 text-2xl">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M18 1.5c.828 0 1.5.672 1.5 1.5v14c0 .828-.672 1.5-1.5 1.5H4.5A1.5 1.5 0 013 16.5V3c0-.828.672-1.5 1.5-1.5h14zM16.5 7.5a.75.75 0 00-1.5 0v6a.75.75 0 001.5 0v-6zm-3 .75a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm-3 0a.75.75 0 01.75.75v3a.75.75 0 01-1.5 0v-3a.75.75 0 01.75-.75z" /></svg>
                                BETELT
                            </span>
                            <span v-else class="flex items-center gap-2 text-2xl">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                {{ getAvailableSpots() }} / {{ event.limit }} szabad hely
                            </span>
                        </div>

                        <!-- Description -->
                        <div class="mb-8 bg-gradient-to-r from-gray-50 to-gray-100 p-6 rounded-xl shadow-sm">
                            <h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Leírás
                            </h3>
                            <p class="text-gray-700 whitespace-pre-wrap leading-relaxed text-lg">
                                {{ event.description }}
                            </p>
                        </div>

                        <!-- Registration Button -->
                        <div v-if="$page.props.auth.user" class="mb-8">
                            <button
                                v-if="isUserRegistered()"
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 bg-gradient-to-r from-gray-400 to-gray-500 text-white rounded-xl cursor-not-allowed opacity-70 text-lg font-bold"
                                disabled
                            >
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" /></svg>
                                Már jelentkeztél
                            </button>
                            <button
                                v-else-if="!isEventFull()"
                                @click="registerEvent"
                                :disabled="isRegistering"
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl shadow-lg hover:shadow-xl transition-all transform text-lg font-bold"
                                :class="{
                                    'hover:from-green-600 hover:to-emerald-700 hover:scale-105 cursor-pointer': !isRegistering,
                                    'opacity-70 cursor-not-allowed': isRegistering
                                }"
                            >
                                <svg v-if="!isRegistering" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                <svg v-else class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                                {{ isRegistering ? 'Feldolgozás...' : 'Jelentkezem az eseményre' }}
                            </button>
                            <button
                                v-else
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 bg-gradient-to-r from-gray-400 to-gray-500 text-white rounded-xl cursor-not-allowed opacity-70 text-lg font-bold"
                                disabled
                            >
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 1.5c.828 0 1.5.672 1.5 1.5v14c0 .828-.672 1.5-1.5 1.5H4.5A1.5 1.5 0 013 16.5V3c0-.828.672-1.5 1.5-1.5h14zM16.5 7.5a.75.75 0 00-1.5 0v6a.75.75 0 001.5 0v-6zm-3 .75a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm-3 0a.75.75 0 01.75.75v3a.75.75 0 01-1.5 0v-3a.75.75 0 01.75-.75z" /></svg>
                                Az esemény betelt
                            </button>
                        </div>
                        <div v-else class="mb-8 p-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-indigo-500 rounded-lg">
                            <p class="text-indigo-800 text-lg inline-flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3 1.343 3 3v3H9v-3c0-1.657 1.343-3 3-3zm0-7a4 4 0 00-4 4v3h8V8a4 4 0 00-4-4z" /></svg>
                                Jelentkezéshez kérlek 
                                <Link href="/login" class="font-bold underline hover:text-indigo-600">jelentkezz be</Link>
                                vagy 
                                <Link href="/register" class="font-bold underline hover:text-indigo-600">regisztrálj</Link>.
                            </p>
                        </div>

                        <!-- Registrations Table - Only for logged in users -->
                        <div v-if="$page.props.auth.user" class="mt-10">
                            <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6.5 20a4.5 4.5 0 100-9 4.5 4.5 0 000 9z" /></svg>
                                Jelentkezések ({{ event.registrations.length }})
                            </h3>
                            <div v-if="event.registrations.length > 0" class="overflow-x-auto rounded-xl shadow-lg">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                                            <th class="px-6 py-4 text-left font-bold">Név</th>
                                            <th class="px-6 py-4 text-left font-bold">Email</th>
                                            <th class="px-6 py-4 text-left font-bold">Jelentkezés dátuma</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        <tr v-for="registration in event.registrations" :key="registration.id" class="border-b border-gray-200 hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 transition-colors">
                                            <td class="px-6 py-4 text-gray-800 font-medium">{{ registration.name }}</td>
                                            <td class="px-6 py-4 text-gray-600">{{ registration.email }}</td>
                                            <td class="px-6 py-4 text-gray-600">
                                                {{ formatDate(registration.pivot.created_at) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p v-else class="text-gray-600 dark:text-gray-400">
                                Még nincsenek jelentkezések.
                            </p>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

interface User {
    id: number;
    name: string;
    email: string;
}

interface Registration extends User {
    pivot: {
        created_at: string;
    };
}

interface Event {
    id: number;
    name: string;
    description: string;
    event_date: string;
    limit: number;
    image: string | null;
    user_id: number;
    registrations: Registration[];
    user: User;
}

const props = defineProps<{
    event: Event;
}>();

const page = usePage();

const formatDate = (date: string) => {
    const d = new Date(date);
    return d.toLocaleDateString('hu-HU', { 
        year: 'numeric', 
        month: '2-digit', 
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const getAvailableSpots = () => {
    return props.event.limit - props.event.registrations.length;
};

const isEventFull = () => {
    return getAvailableSpots() <= 0;
};

const isUserRegistered = () => {
    const user = page.props.auth?.user as User | undefined;
    if (!user) return false;
    return props.event.registrations.some((r: Registration) => r.id === user.id);
};

const isEventOwner = computed(() => {
    const user = page.props.auth?.user as User | undefined;
    return user?.id === props.event.user_id;
});

const isRegistering = ref(false);

const registerEvent = () => {
    if (isRegistering.value) return; // Megakadályozzuk a kettős kattintást
    isRegistering.value = true;
    router.post(`/events/${props.event.id}/register`, {}, {
        onFinish: () => {
            isRegistering.value = false;
        }
    });
};

const deleteEvent = () => {
    if (confirm('Biztosan törlöd az eseményt?')) {
        router.delete(`/events/${props.event.id}`);
    }
};
</script>
