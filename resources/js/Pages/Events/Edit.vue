<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent inline-flex items-center gap-2">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                Esemény szerkesztése
            </h2>
            <p class="text-gray-600 mt-1">{{ event.name }}</p>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <!-- Error Summary Toast -->
                <div v-if="Object.keys(errors).length > 0" class="mb-6 p-5 bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 text-red-800 rounded-lg shadow-xl backdrop-blur-sm">
                    <div class="flex items-start">
                        <svg class="w-8 h-8 mr-3 flex-shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <div class="flex-1">
                            <h3 class="font-bold mb-2 text-lg">Hiba történt az esemény mentése során</h3>
                            <ul class="list-disc list-inside text-sm">
                                <li v-for="(error, field) in errors" :key="field">
                                    <span class="font-semibold">{{ getFieldName(field) }}:</span> {{ Array.isArray(error) ? error[0] : error }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-2xl rounded-2xl p-8 border border-white/20">
                    <form @submit.prevent="submitForm" enctype="multipart/form-data">
                        <!-- Name -->
                        <div class="mb-6">
                            <label for="name" class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                Esemény neve
                            </label>
                            <input 
                                v-model="form.name"
                                type="text" 
                                id="name"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.name }"
                            />
                            <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ Array.isArray(errors.name) ? errors.name[0] : errors.name }}</p>
                        </div>

                        <!-- Event Date -->
                        <div class="mb-6">
                            <label for="event_date" class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                Esemény dátuma
                            </label>
                            <input 
                                v-model="form.event_date"
                                type="datetime-local" 
                                id="event_date"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.event_date }"
                            />
                            <p v-if="errors.event_date" class="text-red-500 text-sm mt-1">{{ Array.isArray(errors.event_date) ? errors.event_date[0] : errors.event_date }}</p>
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <label for="description" class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Leírás
                            </label>
                            <textarea 
                                v-model="form.description"
                                id="description"
                                rows="5"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.description }"
                            ></textarea>
                            <p v-if="errors.description" class="text-red-500 text-sm mt-1">{{ Array.isArray(errors.description) ? errors.description[0] : errors.description }}</p>
                        </div>

                        <!-- Limit -->
                        <div class="mb-6">
                            <label for="limit" class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6.5 20a4.5 4.5 0 100-9 4.5 4.5 0 000 9z" /></svg>
                                Maximális létszám
                            </label>
                            <input 
                                inputmode="numeric"
                                v-model.number="form.limit"
                                type="number" 
                                id="limit"
                                min="1"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.limit }"
                            />
                            <p v-if="errors.limit" class="text-red-500 text-sm mt-1">{{ Array.isArray(errors.limit) ? errors.limit[0] : errors.limit }}</p>
                        </div>

                        <!-- Image -->
                        <div class="mb-8">
                            <label for="image" class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L20 16M8 14l1.586-1.586a2 2 0 012.828 0L16 16M4 6h16v12H4z" /></svg>
                                Esemény képe (opcionális, max. 3MB)
                            </label>
                            <div v-if="event.image && !imagePreview" class="mb-4">
                                <p class="text-sm text-gray-600 mb-2 font-medium">Jelenlegi kép:</p>
                                <img :src="`/storage/${event.image}`" alt="Jelenlegi kép" class="max-h-48 rounded-lg shadow-lg">
                            </div>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-indigo-500 transition-colors">
                                <div class="space-y-1 text-center">
                                    <div v-if="imagePreview" class="mb-4">
                                        <p class="text-sm text-green-600 mb-2 font-medium">Új kép előnézet:</p>
                                        <img :src="imagePreview" alt="Előnézet" class="mx-auto max-h-64 rounded-lg shadow-lg">
                                    </div>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                            <span>{{ imagePreview ? 'Másik kép választása' : event.image ? 'Kép cseréje' : 'Kép feltöltése' }}</span>
                                            <input 
                                                @change="handleImageChange"
                                                type="file" 
                                                id="image"
                                                accept="image/*"
                                                class="sr-only"
                                            />
                                        </label>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF max 3MB</p>
                                </div>
                            </div>
                            <p v-if="errors.image" class="text-red-500 text-sm mt-2 font-medium">{{ Array.isArray(errors.image) ? errors.image[0] : errors.image }}</p>
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-4">
                            <button 
                                type="submit"
                                :disabled="form.processing"
                                class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 shadow-lg hover:shadow-xl transition-all transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none font-bold text-lg"
                            >
                                <svg v-if="form.processing" class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12a8 8 0 018-8v4m0 0a4 4 0 014 4h4m-4 0a4 4 0 01-4 4v4m0-4a4 4 0 01-4-4H4" /></svg>
                                <template v-else>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </template>
                                <span>{{ form.processing ? 'Mentés...' : 'Frissítés' }}</span>
                            </button>
                            <Link 
                                :href="`/events/${event.id}`"
                                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-lg hover:from-gray-600 hover:to-gray-700 shadow-lg hover:shadow-xl transition-all transform hover:scale-105 font-bold text-lg"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                Mégse
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    event: Object,
});

const imagePreview = ref(null);

const form = useForm({
    name: props.event.name,
    description: props.event.description,
    event_date: props.event.event_date.replace(' ', 'T').substring(0, 16),
    limit: props.event.limit,
    image: null,
});

const errors = ref({});

const handleImageChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.image = file;
        const reader = new FileReader();
        reader.onload = (event) => {
            imagePreview.value = event.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const submitForm = () => {
    form.post(`/events/${props.event.id}`, {
        forceFormData: true,
        onError: (err) => {
            errors.value = err;
            // Scroll to top to see error summary
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        _method: 'PUT'
    });
};

const getFieldName = (field) => {
    const names = {
        name: 'Esemény neve',
        event_date: 'Esemény dátuma',
        description: 'Leírás',
        limit: 'Maximális létszám',
        image: 'Kép'
    };
    return names[field] || field;
};
</script>
