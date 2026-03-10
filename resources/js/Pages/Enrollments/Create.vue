<script setup>
import { useForm } from '@inertiajs/vue3'
import AppLayout from "@/Layouts/AppLayout.vue"

const props = defineProps({
    students: Array,
    courses:  Array,
})

const form = useForm({
    student_id:      null,
    course_id:       null,
    status:          null,
    enrollment_date: '',
    grade:           '',
})

const statuses = [
    { title: 'Activo',      value: 'Active' },
    { title: 'Inactivo',    value: 'Inactive' },
    { title: 'Completado',  value: 'Completed' },
]

function submit() {
    form.post(route('enrollments.store'))
}
</script>

<template>
    <AppLayout>
        <v-container fluid class="pa-6">

            <!-- Header -->
            <div class="d-flex align-center ga-3 mb-6">
                <v-icon color="orange-lighten-2" size="32">mdi-clipboard-plus</v-icon>
                <div>
                    <h1 class="text-h5 font-weight-bold text-white">Crear Inscripción</h1>
                    <p class="text-caption text-medium-emphasis">Completa los campos para registrar una inscripción</p>
                </div>
            </div>

            <!-- Form -->
            <v-card rounded="lg" elevation="2" color="#1e1e2e" max-width="750">
                <v-card-text class="pa-6">
                    <v-row>

                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.student_id"
                                label="Estudiante"
                                prepend-inner-icon="mdi-account-school"
                                variant="outlined"
                                density="comfortable"
                                :items="students"
                                item-title="name"
                                item-value="id"
                                :error-messages="form.errors.student_id"
                            />
                        </v-col>

                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.course_id"
                                label="Curso"
                                prepend-inner-icon="mdi-book-open-variant"
                                variant="outlined"
                                density="comfortable"
                                :items="courses"
                                item-title="name"
                                item-value="id"
                                :error-messages="form.errors.course_id"
                            />
                        </v-col>

                        <v-col cols="12" md="6">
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

                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.enrollment_date"
                                label="Fecha de Inscripción"
                                prepend-inner-icon="mdi-calendar"
                                variant="outlined"
                                density="comfortable"
                                type="date"
                                :error-messages="form.errors.enrollment_date"
                            />
                        </v-col>

                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.grade"
                                label="Nota (opcional)"
                                prepend-inner-icon="mdi-star"
                                variant="outlined"
                                density="comfortable"
                                type="number"
                                :error-messages="form.errors.grade"
                            />
                        </v-col>

                    </v-row>
                </v-card-text>

                <v-divider />

                <v-card-actions class="pa-4 ga-2">
                    <v-btn variant="tonal" :href="route('enrollments.index')" prepend-icon="mdi-arrow-left">
                        Cancelar
                    </v-btn>
                    <v-spacer />
                    <v-btn
                        color="orange"
                        variant="elevated"
                        prepend-icon="mdi-content-save"
                        :loading="form.processing"
                        @click="submit"
                    >
                        Guardar Inscripción
                    </v-btn>
                </v-card-actions>
            </v-card>

        </v-container>
    </AppLayout>
</template>

<style scoped>
</style>