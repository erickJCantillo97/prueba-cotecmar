<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Trash2, Pencil, Plus } from 'lucide-vue-next';

import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItemType } from '@/types';
import { ref } from 'vue';

interface Project {
    id: number;
    name: string;
    created_at: string;
    updated_at: string;
}

interface Props {
    projects: Project[];
}

const props = defineProps<Props>();

const breadcrumbItems: BreadcrumbItemType[] = [
    {
        title: 'Proyectos',
        href: '/projects',
    },
];

const deleteDialogOpen = ref(false);
const projectToDelete = ref<Project | null>(null);

const openDeleteDialog = (project: Project) => {
    projectToDelete.value = project;
    deleteDialogOpen.value = true;
};

const closeDeleteDialog = () => {
    deleteDialogOpen.value = false;
    projectToDelete.value = null;
};

const deleteProject = () => {
    if (projectToDelete.value) {
        router.delete(`/projects/${projectToDelete.value.id}`, {
            onSuccess: () => {
                closeDeleteDialog();
            },
        });
    }
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Proyectos" />

        <div class="flex flex-col gap-6 px-10 py-4">
            <Heading
                title="Proyectos"
                description="Gestiona todos los proyectos del sistema"
            />

            <Card>
                <CardHeader class="flex flex-row items-center justify-between">
                    <div>
                        <CardTitle>Lista de Proyectos</CardTitle>
                        <CardDescription>
                            Visualiza, edita y elimina proyectos
                        </CardDescription>
                    </div>
                    <Link href="/projects/create">
                        <Button>
                            <Plus class="mr-2 h-4 w-4" />
                            Crear Proyecto
                        </Button>
                    </Link>
                </CardHeader>
                <CardContent>
                    <div v-if="projects.length === 0" class="py-12 text-center">
                        <p class="text-muted-foreground">
                            No hay proyectos disponibles. Crea uno nuevo para
                            comenzar.
                        </p>
                    </div>

                    <Table v-else>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID</TableHead>
                                <TableHead>Nombre</TableHead>
                                <TableHead>Fecha de Creación</TableHead>
                                <TableHead class="text-right"
                                    >Acciones</TableHead
                                >
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="project in projects"
                                :key="project.id"
                            >
                                <TableCell class="font-medium">{{
                                    project.id
                                }}</TableCell>
                                <TableCell>{{ project.name }}</TableCell>
                                <TableCell>{{
                                    formatDate(project.created_at)
                                }}</TableCell>
                                <TableCell class="text-right">
                                    <div
                                        class="flex items-center justify-end gap-2"
                                    >
                                        <Link
                                            :href="`/projects/${project.id}/edit`"
                                        >
                                            <Button
                                                variant="outline"
                                                size="sm"
                                            >
                                                <Pencil class="h-4 w-4" />
                                            </Button>
                                        </Link>
                                        <Button
                                            variant="destructive"
                                            size="sm"
                                            @click="openDeleteDialog(project)"
                                        >
                                            <Trash2 class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </div>

        <!-- Delete Confirmation Dialog -->
        <Dialog v-model:open="deleteDialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>¿Confirmar eliminación?</DialogTitle>
                    <DialogDescription>
                        Esta acción no se puede deshacer. El proyecto
                        <strong v-if="projectToDelete">{{
                            projectToDelete.name
                        }}</strong>
                        será eliminado permanentemente.
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" @click="closeDeleteDialog">
                        Cancelar
                    </Button>
                    <Button variant="destructive" @click="deleteProject">
                        Eliminar
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
