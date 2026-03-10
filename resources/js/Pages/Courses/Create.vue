<script setup>
import { useForm } from '@inertiajs/vue3'
import AppLayout from "@/Layouts/AppLayout.vue"

const props = defineProps({
    teachers: Array,
})

const form = useForm({
    name:            '',
    code:            '',
    description:     '',
    credits:         '',
    teacher_id:      null,
    academic_period: null,
    capacity:        '',
    status:          null,
})

const periods = ['Primero', 'Segundo', 'Tercero', 'Cuarto', 'Quinto']
const statuses = [
    { title: 'Activo', value: 'Active' },
    { title: 'Inactivo', value: 'Inactive' },
]

function submit() {
    form.post(route('courses.store'))
}
</script>

<template>
    <AppLayout>
        <v-container fluid class="pa-6">

            <!-- Header -->
            <div class="d-flex align-center ga-3 mb-6">
                <v-icon color="teal-lighten-2" size="32">mdi-book-plus</v-icon>
                <div>
                    <h1 class="text-h5 font-weight-bold text-white">Crear Curso</h1>
                    <p class="text-caption text-medium-emphasis">Completa los campos para registrar un curso</p>
                </div>
            </div>

            <!-- Form -->
            <v-card rounded="lg" elevation="2" color="#1e1e2e" max-width="750">
                <v-card-text class="pa-6">
                    <v-row>

                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.name"
                                label="Nombre"
                                prepend-inner-icon="mdi-book"
                                variant="outlined"
                                density="comfortable"
                                :error-messages="form.errors.name"
                            />
                        </v-col>

                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.code"
                                label="Código"
                                prepend-inner-icon="mdi-barcode"
                                variant="outlined"
                                density="comfortable"
                                :error-messages="form.errors.code"
                            />
                        </v-col>

                        <v-col cols="12">
                            <v-textarea
                                v-model="form.description"
                                label="Descripción"
                                prepend-inner-icon="mdi-text"
                                variant="outlined"
                                density="comfortable"
                                rows="3"
                                :error-messages="form.errors.description"
                            />
                        </v-col>

                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.credits"
                                label="Créditos"
                                prepend-inner-icon="mdi-counter"
                                variant="outlined"
                                density="comfortable"
                                type="number"
                                :error-messages="form.errors.credits"
                            />
                        </v-col>

                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.capacity"
                                label="Capacidad"
                                prepend-inner-icon="mdi-account-group"
                                variant="outlined"
                                density="comfortable"
                                type="number"
                                :error-messages="form.errors.capacity"
                            />
                        </v-col>

                        <v-col cols="12" md="4">
                            <v-select
                                v-model="form.teacher_id"
                                label="Docente"
                                prepend-inner-icon="mdi-account-tie"
                                variant="outlined"
                                density="comfortable"
                                :items="teachers"
                                item-title="name"
                                item-value="id"
                                :error-messages="form.errors.teacher_id"
                            />
                        </v-col>

                        <v-col cols="12" md="4">
                            <v-select
                                v-model="form.academic_period"
                                label="Periodo Académico"
                                prepend-inner-icon="mdi-calendar"
                                variant="outlined"
                                density="comfortable"
                                :items="periods"
                                :error-messages="form.errors.academic_period"
                            />
                        </v-col>

                        <v-col cols="12" md="4">
                            <v-select
                                v-model="form.status"
                                label="Estado"
                                prepend-inner-icon="mdi-circle-slice-8"
                                variant="outlined"
                                density="comfortable"
                                :items="statuses"
                                item-title="title"
                                item-value="value"
                                :error-messages="form.errors.status"
                            />
                        </v-col>

                    </v-row>
                </v-card-text>

                <v-divider />

                <v-card-actions class="pa-4 ga-2">
                    <v-btn variant="tonal" :href="route('courses.index')" prepend-icon="mdi-arrow-left">
                        Cancelar
                    </v-btn>
                    <v-spacer />
                    <v-btn
                        color="teal"
                        variant="elevated"
                        prepend-icon="mdi-content-save"
                        :loading="form.processing"
                        @click="submit"
                    >
                        Guardar Curso
                    </v-btn>
                </v-card-actions>
            </v-card>

        </v-container>
    </AppLayout>
</template>

<style scoped>
</style>