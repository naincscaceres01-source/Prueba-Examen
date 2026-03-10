<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout>
        <v-container fluid class="pa-6">
            <v-row>
                <v-col cols="12">
                    <h1 class="text-h5 font-weight-bold mb-1 text-white">Bienvenido al Sistema Educativo</h1>
                    <p class="text-medium-emphasis">Usa el menú lateral para navegar entre Estudiantes y Facultades.</p>
                </v-col>

                <!-- Card Students -->
                <v-col cols="12" md="6">
                    <v-card rounded="lg" elevation="2" href="/students" link color="#1e1e2e">
                        <v-card-text class="d-flex align-center ga-4 pa-6">
                            <v-avatar color="indigo" size="52">
                                <v-icon size="28">mdi-account-school</v-icon>
                            </v-avatar>
                            <div>
                                <div class="text-h6 font-weight-bold text-white">Estudiantes</div>
                                <div class="text-medium-emphasis text-body-2">Ver listado de estudiantes</div>
                            </div>
                            <v-spacer />
                            <v-icon color="grey">mdi-chevron-right</v-icon>
                        </v-card-text>
                    </v-card>
                </v-col>

                <!-- Card Faculties -->
                <v-col cols="12" md="6">
                    <v-card rounded="lg" elevation="2" href="/faculties" link color="#1e1e2e">
                        <v-card-text class="d-flex align-center ga-4 pa-6">
                            <v-avatar color="deep-purple" size="52">
                                <v-icon size="28">mdi-domain</v-icon>
                            </v-avatar>
                            <div>
                                <div class="text-h6 font-weight-bold text-white">Facultades</div>
                                <div class="text-medium-emphasis text-body-2">Ver listado de facultades</div>
                            </div>
                            <v-spacer />
                            <v-icon color="grey">mdi-chevron-right</v-icon>
                        </v-card-text>
                    </v-card>
                </v-col>

            </v-row>
        </v-container>
    </AppLayout>
</template>