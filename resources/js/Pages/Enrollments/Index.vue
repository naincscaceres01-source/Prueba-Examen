<script setup>
import { ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AppLayout from "@/Layouts/AppLayout.vue"

const props = defineProps({
    enrollments: Array,
})

const showModal = ref(false)
const selectedEnrollment = ref(null)

function confirmDelete(enrollment) {
    selectedEnrollment.value = enrollment
    showModal.value = true
}

function deleteEnrollment() {
    router.delete(`/enrollments/${selectedEnrollment.value.id}`, {
        onFinish: () => {
            showModal.value = false
            selectedEnrollment.value = null
        },
    })
}
</script>

<template>
    <AppLayout>

        <v-alert
            v-if="$page.props.flash?.success"
            type="success"
            variant="tonal"
            closable
            class="ma-4"
        >
            {{ $page.props.flash.success }}
        </v-alert>

        <v-container fluid class="pa-6">

            <!-- Header -->
            <div class="d-flex justify-space-between align-center mb-6">
                <div class="d-flex align-center ga-3">
                    <v-icon color="orange-lighten-2" size="32">mdi-clipboard-list</v-icon>
                    <div>
                        <h1 class="text-h5 font-weight-bold text-white">Inscripciones</h1>
                        <p class="text-caption text-medium-emphasis">
                            {{ enrollments.length }} registros en total
                        </p>
                    </div>
                </div>
                <Link href="/enrollments/create">
                    <v-btn color="orange" prepend-icon="mdi-plus" elevation="2">
                        Crear Inscripción
                    </v-btn>
                </Link>
            </div>

            <!-- Table -->
            <v-card rounded="lg" elevation="2" color="#1e1e2e">
                <v-table hover theme="dark">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ESTUDIANTE</th>
                            <th>CURSO</th>
                            <th>ESTADO</th>
                            <th>FECHA DE INSCRIPCIÓN</th>
                            <th>NOTA</th>
                            <th class="text-center">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="enrollments.length === 0">
                            <td colspan="7">
                                <div class="d-flex flex-column align-center justify-center pa-10 text-medium-emphasis">
                                    <v-icon size="48" class="mb-2">mdi-clipboard-off-outline</v-icon>
                                    <span>No hay inscripciones registradas aún.</span>
                                </div>
                            </td>
                        </tr>

                        <tr v-for="(enrollment, index) in enrollments" :key="enrollment.id">
                            <td class="text-medium-emphasis text-caption">{{ index + 1 }}</td>
                            <td class="font-weight-medium text-white">
                                {{ enrollment.student?.name ?? '—' }}
                            </td>
                            <td>
                                <v-chip color="teal" variant="tonal" size="small">
                                    {{ enrollment.course?.name ?? '—' }}
                                </v-chip>
                            </td>
                            <td>
                                <v-chip
                                    size="small"
                                    variant="tonal"
                                    :color="enrollment.status === 'Active' ? 'green' : enrollment.status === 'Inactive' ? 'orange' : 'blue'"
                                >
                                    {{ enrollment.status === 'Active' ? 'Activo' : enrollment.status === 'Inactive' ? 'Inactivo' : 'Completado' }}
                                </v-chip>
                            </td>
                            <td class="text-medium-emphasis">{{ enrollment.enrollment_date }}</td>
                            <td class="text-medium-emphasis">{{ enrollment.grade ?? '—' }}</td>
                            <td>
                                <div class="d-flex justify-center ga-2">
                                    <Link :href="`/enrollments/${enrollment.id}/edit`">
                                        <v-btn color="blue" variant="tonal" size="small" prepend-icon="mdi-pencil">
                                            Editar
                                        </v-btn>
                                    </Link>
                                    <v-btn color="error" variant="tonal" size="small" prepend-icon="mdi-delete" @click="confirmDelete(enrollment)">
                                        Eliminar
                                    </v-btn>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </v-table>
            </v-card>

        </v-container>

        <!-- Modal eliminar -->
        <v-dialog v-model="showModal" max-width="420">
            <v-card rounded="lg" color="#1e1e2e">
                <v-card-text class="pa-6 text-center">
                    <v-icon size="52" color="error" class="mb-3">mdi-alert-circle-outline</v-icon>
                    <h2 class="text-h6 font-weight-bold mb-2 text-white">¿Eliminar inscripción?</h2>
                    <p class="text-body-2 text-medium-emphasis">
                        Estás a punto de eliminar la inscripción de
                        <strong class="text-white">{{ selectedEnrollment?.student?.name }}</strong>.
                        Esta acción no se puede deshacer.
                    </p>
                </v-card-text>
                <v-card-actions class="justify-center pb-5 ga-2">
                    <v-btn variant="tonal" @click="showModal = false">Cancelar</v-btn>
                    <v-btn color="error" variant="elevated" @click="deleteEnrollment">Sí, eliminar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>

    </AppLayout>
</template>

<style scoped>
</style>