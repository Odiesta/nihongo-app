<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({ decks: Array });
</script>

<template>
    <Head title="My Decks" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl leading-tight font-semibold text-gray-800">
                My Japanese Decks
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div
                        v-for="deck in decks"
                        :key="deck.id"
                        class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm"
                    >
                        <h3 class="text-lg font-bold">{{ deck.name }}</h3>
                        <p class="mb-4 text-gray-600">{{ deck.description }}</p>
                        <button
                            class="rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700"
                        >
                            Study Now
                        </button>
                    </div>

                    <div
                        v-if="decks.length === 0"
                        class="rounded-lg border-2 border-dashed bg-gray-50 p-12 text-center"
                    >
                        <p>No decks yet. Start your journey by creating one!</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
