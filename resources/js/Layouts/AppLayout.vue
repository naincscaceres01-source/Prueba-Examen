<script setup>
import { ref } from 'vue'
import { usePage, router } from '@inertiajs/vue3'

const page = usePage()
const drawer = ref(true)

const navItems = [
    { title: 'Estudiantes', icon: 'mdi-account-school', href: '/students' },
    { title: 'Facultades', icon: 'mdi-domain', href: '/faculties' },
    { title: 'Cursos', icon: 'mdi-book-open-variant', href: '/courses' },
    { title: 'Inscripciones', icon: 'mdi-clipboard-list', href: '/enrollments' },
]

function isActive(href) {
    return page.url.startsWith(href)
}

function logout() {
    router.post('/logout')
}
</script>

<template>
    <v-app theme="dark">

        <!-- Sidebar -->
        <v-navigation-drawer v-model="drawer" :width="240" color="#1e1e2e">

            <!-- Logo -->
            <div class="pa-5 pb-3">
                <div class="d-flex align-center ga-2">
                    <v-icon color="indigo-lighten-2" size="28">mdi-school</v-icon>
                    <span style="font-size:1.1rem; font-weight:700; color:white; letter-spacing:0.03em">
                        EduSystem
                    </span>
                </div>
            </div>

            <v-divider color="rgba(255,255,255,0.08)" class="mb-2" />

            <!-- User info -->
            <div class="px-4 py-3">
                <div class="d-flex align-center ga-3">
                    <v-avatar color="indigo" size="36">
                        <span class="text-caption font-weight-bold text-white">
                            {{ $page.props.auth.user.name.charAt(0).toUpperCase() }}
                        </span>
                    </v-avatar>
                    <div>
                        <div style="color:white; font-size:0.85rem; font-weight:600">
                            {{ $page.props.auth.user.name }}
                        </div>
                        <div style="color:rgba(255,255,255,0.45); font-size:0.75rem">
                            {{ $page.props.auth.user.email }}
                        </div>
                    </div>
                </div>
            </div>

            <v-divider color="rgba(255,255,255,0.08)" class="mb-2" />

            <!-- Nav items -->
            <v-list nav density="compact" class="px-2">
                <v-list-item
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    :active="isActive(item.href)"
                    active-color="indigo-lighten-2"
                    rounded="lg"
                    class="mb-1"
                >
                    <template #prepend>
                        <v-icon :color="isActive(item.href) ? 'indigo-lighten-2' : 'rgba(255,255,255,0.5)'">
                            {{ item.icon }}
                        </v-icon>
                    </template>
                    <v-list-item-title
                        :style="{ color: isActive(item.href) ? '#a5b4fc' : 'rgba(255,255,255,0.6)', fontWeight: '500', fontSize: '0.88rem' }"
                    >
                        {{ item.title }}
                    </v-list-item-title>
                </v-list-item>
            </v-list>

            <!-- Logout at bottom -->
            <template #append>
                <v-divider color="rgba(255,255,255,0.08)" />
                <div class="pa-3">
                    <v-btn
                        block
                        variant="tonal"
                        color="red-lighten-1"
                        prepend-icon="mdi-logout"
                        @click="logout"
                    >
                        Cerrar sesión
                    </v-btn>
                </div>
            </template>

        </v-navigation-drawer>

        <!-- Top bar -->
        <v-app-bar color="#2a2a3e" elevation="1" :height="60">
            <v-app-bar-nav-icon @click="drawer = !drawer" />
            <v-app-bar-title>
                <span style="font-size:0.95rem; font-weight:600; color:white">
                    EduSystem
                </span>
            </v-app-bar-title>
        </v-app-bar>

        <!-- Main content -->
        <v-main style="background:#13131f">
            <slot />
        </v-main>

    </v-app>
</template>

<style scoped>
</style>