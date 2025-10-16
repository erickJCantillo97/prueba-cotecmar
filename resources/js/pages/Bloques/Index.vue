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
}

interface Bloque {
    id: number;
    name: string;
    code: string;
    project_id: number;
    project: Project;
    created_at: string;
    updated_at: string;
}

interface Props {
    bloques: Bloque[];
}

const props = defineProps<Props>();

const breadcrumbItems: BreadcrumbItemType[] = [
    {
        title: 'Bloques',
        href: '/bloques',
    },
];

const deleteDialogOpen = ref(false);
const bloqueToDelete = ref<Bloque | null>(null);

const openDeleteDialog = (bloque: Bloque) => {
    bloqueToDelete.value = bloque;
    deleteDialogOpen.value = true;
};

const closeDeleteDialog = () => {
    deleteDialogOpen.value = false;
    bloqueToDelete.value = null;
};

const deleteBloque = () => {
    if (bloqueToDelete.value) {
        router.delete(`/bloques/${bloqueToDelete.value.id}`, {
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
        <Head title="Bloques" />

        <div class="flex flex-col gap-6 px-10 py-4">
            <Heading
                title="Bloques"
                description="Gestiona todos los bloques del sistema"
            />

            <Card>
                <CardHeader class="flex flex-row items-center justify-between">
                    <div>
                        <CardTitle>Lista de Bloques</CardTitle>
                        <CardDescription>
                            Visualiza, edita y elimina bloques
                        </CardDescription>
                    </div>
                    <Link href="/bloques/create">
                        <Button>
                            <Plus class="mr-2 h-4 w-4" />
                            Crear Bloque
                        </Button>
                    </Link>
                </CardHeader>
                <CardContent>
                    <div v-if="bloques.length === 0" class="py-12 text-center">
                        <p class="text-muted-foreground">
                            No hay bloques disponibles. Crea uno nuevo para
                            comenzar.
                        </p>
                    </div>

                    <Table v-else>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID</TableHead>
                                <TableHead>Nombre</TableHead>
                                <TableHead>Código</TableHead>
                                <TableHead>Proyecto</TableHead>
                                <TableHead>Fecha de Creación</TableHead>
                                <TableHead class="text-right"
                                    >Acciones</TableHead
                                >
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="bloque in bloques"
                                :key="bloque.id"
                            >
                                <TableCell class="font-medium">{{
                                    bloque.id
                                }}</TableCell>
                                <TableCell>{{ bloque.name }}</TableCell>
                                <TableCell>
                                    <code
                                        class="rounded bg-muted px-2 py-1 text-sm"
                                        >{{ bloque.code }}</code
                                    >
                                </TableCell>
                                <TableCell>{{
                                    bloque.project.name
                                }}</TableCell>
                                <TableCell>{{
                                    formatDate(bloque.created_at)
                                }}</TableCell>
                                <TableCell class="text-right">
                                    <div
                                        class="flex items-center justify-end gap-2"
                                    >
                                        <Link
                                            :href="`/bloques/${bloque.id}/edit`"
                                        >
                                            <Button variant="outline" size="sm">
                                                <Pencil class="h-4 w-4" />
                                            </Button>
                                        </Link>
                                        <Button
                                            variant="destructive"
                                            size="sm"
                                            @click="openDeleteDialog(bloque)"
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
                        Esta acción no se puede deshacer. El bloque
                        <strong v-if="bloqueToDelete">{{
                            bloqueToDelete.name
                        }}</strong>
                        será eliminado permanentemente.
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" @click="closeDeleteDialog">
                        Cancelar
                    </Button>
                    <Button variant="destructive" @click="deleteBloque">
                        Eliminar
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
