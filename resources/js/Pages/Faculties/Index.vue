<script setup>
import { ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AppLayout from "@/Layouts/AppLayout.vue"

const props = defineProps({
    faculties: Array,
})

const showModal = ref(false)
const selectedFaculty = ref(null)

function initials(name) {
    return name.split(' ').slice(0, 2).map(n => n[0]).join('').toUpperCase()
}

function confirmDelete(faculty) {
    selectedFaculty.value = faculty
    showModal.value = true
}

function deleteFaculty() {
    router.delete(`/faculties/${selectedFaculty.value.id}`, {
        onFinish: () => {
            showModal.value = false
            selectedFaculty.value = null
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
                    <v-icon color="deep-purple-lighten-2" size="32">mdi-domain</v-icon>
                    <div>
                        <h1 class="text-h5 font-weight-bold text-white">Facultades</h1>
                        <p class="text-caption text-medium-emphasis">
                            {{ faculties.length }} registros en total
                        </p>
                    </div>
                </div>
                <Link href="/faculties/create">
                    <v-btn color="deep-purple" prepend-icon="mdi-plus" elevation="2">
                        Nueva Facultad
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
                            <th>Decano</th>
                            <th>Correo</th>
                            <th>Estudiantes</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="faculties.length === 0">
                            <td colspan="6">
                                <div class="d-flex flex-column align-center justify-center pa-10 text-medium-emphasis">
                                    <v-icon size="48" class="mb-2">mdi-domain-off</v-icon>
                                    <span>No hay facultades registradas aún.</span>
                                </div>
                            </td>
                        </tr>

                        <tr v-for="(faculty, index) in faculties" :key="faculty.id">
                            <td class="text-medium-emphasis text-caption">{{ index + 1 }}</td>
                            <td>
                                <div class="d-flex align-center ga-3">
                                    <v-avatar size="36" color="deep-purple">
                                        <span class="text-caption font-weight-bold text-white">
                                            {{ initials(faculty.name) }}
                                        </span>
                                    </v-avatar>
                                    <span class="font-weight-medium text-white">{{ faculty.name }}</span>
                                </div>
                            </td>
                            <td class="text-medium-emphasis">{{ faculty.dean ?? '—' }}</td>
                            <td class="text-medium-emphasis">{{ faculty.email ?? '—' }}</td>
                            <td>
                                <v-chip color="indigo" variant="tonal" size="small">
                                    {{ faculty.students_count }} estudiantes
                                </v-chip>
                            </td>
                            <td>
                                <div class="d-flex justify-center ga-2">
                                    <Link :href="`/faculties/${faculty.id}/edit`">
                                        <v-btn color="blue" variant="tonal" size="small" prepend-icon="mdi-pencil">
                                            Editar
                                        </v-btn>
                                    </Link>
                                    <v-btn color="error" variant="tonal" size="small" prepend-icon="mdi-delete" @click="confirmDelete(faculty)">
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
                    <h2 class="text-h6 font-weight-bold mb-2 text-white">¿Eliminar facultad?</h2>
                    <p class="text-body-2 text-medium-emphasis">
                        Estás a punto de eliminar <strong class="text-white">{{ selectedFaculty?.name }}</strong>.
                        Esta acción eliminará también todos sus estudiantes.
                    </p>
                </v-card-text>
                <v-card-actions class="justify-center pb-5 ga-2">
                    <v-btn variant="tonal" @click="showModal = false">Cancelar</v-btn>
                    <v-btn color="error" variant="elevated" @click="deleteFaculty">Sí, eliminar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>

    </AppLayout>
</template>

<style scoped>
</style>