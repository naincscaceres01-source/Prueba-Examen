<script setup>
import { ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AppLayout from "@/Layouts/AppLayout.vue"

const props = defineProps({
    students: Array,
})

const showModal = ref(false)
const selectedStudent = ref(null)

function initials(name) {
    return name.split(' ').slice(0, 2).map(n => n[0]).join('').toUpperCase()
}

function confirmDelete(student) {
    selectedStudent.value = student
    showModal.value = true
}

function deleteStudent() {
    router.delete(`/students/${selectedStudent.value.id}`, {
        onFinish: () => {
            showModal.value = false
            selectedStudent.value = null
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
                    <v-icon color="indigo-lighten-2" size="32">mdi-account-school</v-icon>
                    <div>
                        <h1 class="text-h5 font-weight-bold text-white">Estudiantes</h1>
                        <p class="text-caption text-medium-emphasis">
                            {{ students.length }} registros en total
                        </p>
                    </div>
                </div>
                <Link href="/students/create">
                    <v-btn color="indigo" prepend-icon="mdi-plus" elevation="2">
                        Nuevo Estudiante
                    </v-btn>
                </Link>
            </div>

            <!-- Table -->
            <v-card rounded="lg" elevation="2" color="#1e1e2e">
                <v-table hover theme="dark">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Facultad</th>
                            <th>Estado</th>
                            <th>Admisión</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="students.length === 0">
                            <td colspan="8">
                                <div class="d-flex flex-column align-center justify-center pa-10 text-medium-emphasis">
                                    <v-icon size="48" class="mb-2">mdi-account-off-outline</v-icon>
                                    <span>No hay estudiantes registrados aún.</span>
                                </div>
                            </td>
                        </tr>

                        <tr v-for="(student, index) in students" :key="student.id">
                            <td class="text-medium-emphasis text-caption">{{ index + 1 }}</td>
                            <td>
                                <div class="d-flex align-center ga-3">
                                    <v-avatar size="36" color="indigo">
                                        <span class="text-caption font-weight-bold text-white">
                                            {{ initials(student.name) }}
                                        </span>
                                    </v-avatar>
                                    <span class="font-weight-medium text-white">{{ student.name }}</span>
                                </div>
                            </td>
                            <td class="text-medium-emphasis">{{ student.email }}</td>
                            <td class="text-medium-emphasis">{{ student.phone }}</td>
                            <td>
                                <v-chip color="deep-purple" variant="tonal" size="small">
                                    {{ student.faculty?.name ?? `Facultad #${student.faculty_id}` }}
                                </v-chip>
                            </td>
                            <td>
                                <v-chip
                                    size="small"
                                    variant="tonal"
                                    :color="student.status === 'Active' ? 'green' : student.status === 'Inactive' ? 'orange' : 'red'"
                                >
                                    {{ student.status }}
                                </v-chip>
                            </td>
                            <td class="text-medium-emphasis">{{ student.admission_type }}</td>
                            <td>
                                <div class="d-flex justify-center ga-2">
                                    <Link :href="`/students/${student.id}/edit`">
                                        <v-btn color="blue" variant="tonal" size="small" prepend-icon="mdi-pencil">
                                            Editar
                                        </v-btn>
                                    </Link>
                                    <v-btn color="error" variant="tonal" size="small" prepend-icon="mdi-delete" @click="confirmDelete(student)">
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
                    <h2 class="text-h6 font-weight-bold mb-2 text-white">¿Eliminar estudiante?</h2>
                    <p class="text-body-2 text-medium-emphasis">
                        Estás a punto de eliminar a <strong class="text-white">{{ selectedStudent?.name }}</strong>.
                        Esta acción no se puede deshacer.
                    </p>
                </v-card-text>
                <v-card-actions class="justify-center pb-5 ga-2">
                    <v-btn variant="tonal" @click="showModal = false">Cancelar</v-btn>
                    <v-btn color="error" variant="elevated" @click="deleteStudent">Sí, eliminar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>

    </AppLayout>
</template>

<style scoped>
</style>