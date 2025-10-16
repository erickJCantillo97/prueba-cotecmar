<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Trash2, Pencil, Plus } from 'lucide-vue-next';

import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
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

interface Bloque {
    id: number;
    name: string;
}

interface User {
    id: number;
    name: string;
}

interface Pieza {
    id: number;
    name: string;
    bloque_id: number;
    bloque: Bloque;
    user_id: number | null;
    user: User | null;
    peso_teorico: number;
    peso_real: number | null;
    estado: string;
    created_at: string;
    updated_at: string;
}

interface Props {
    piezas: Pieza[];
}

const props = defineProps<Props>();

const breadcrumbItems: BreadcrumbItemType[] = [
    {
        title: 'Piezas',
        href: '/piezas',
    },
];

const deleteDialogOpen = ref(false);
const piezaToDelete = ref<Pieza | null>(null);

const openDeleteDialog = (pieza: Pieza) => {
    piezaToDelete.value = pieza;
    deleteDialogOpen.value = true;
};

const closeDeleteDialog = () => {
    deleteDialogOpen.value = false;
    piezaToDelete.value = null;
};

const deletePieza = () => {
    if (piezaToDelete.value) {
        router.delete(`/piezas/${piezaToDelete.value.id}`, {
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

const getEstadoBadgeVariant = (estado: string) => {
    const variants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
        pendiente: 'secondary',
        en_proceso: 'default',
        completado: 'outline',
    };
    return variants[estado] || 'default';
};

const getEstadoLabel = (estado: string) => {
    const labels: Record<string, string> = {
        pendiente: 'Pendiente',
        en_proceso: 'En Proceso',
        completado: 'Completado',
    };
    return labels[estado] || estado;
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Piezas" />

        <div class="flex flex-col gap-6 px-10 py-4">
            <Heading
                title="Piezas"
                description="Gestiona todas las piezas del sistema"
            />

            <Card>
                <CardHeader class="flex flex-row items-center justify-between">
                    <div>
                        <CardTitle>Lista de Piezas</CardTitle>
                        <CardDescription>
                            Visualiza, edita y elimina piezas
                        </CardDescription>
                    </div>
                    <Link href="/piezas/create">
                        <Button>
                            <Plus class="mr-2 h-4 w-4" />
                            Crear Pieza
                        </Button>
                    </Link>
                </CardHeader>
                <CardContent>
                    <div v-if="piezas.length === 0" class="py-12 text-center">
                        <p class="text-muted-foreground">
                            No hay piezas disponibles. Crea una nueva para
                            comenzar.
                        </p>
                    </div>

                    <Table v-else>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID</TableHead>
                                <TableHead>Nombre</TableHead>
                                <TableHead>Bloque</TableHead>
                                <TableHead>Usuario</TableHead>
                                <TableHead>Peso Teórico</TableHead>
                                <TableHead>Peso Real</TableHead>
                                <TableHead>Estado</TableHead>
                                <TableHead class="text-right"
                                    >Acciones</TableHead
                                >
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="pieza in piezas" :key="pieza.id">
                                <TableCell class="font-medium">{{
                                    pieza.id
                                }}</TableCell>
                                <TableCell>{{ pieza.name }}</TableCell>
                                <TableCell>{{ pieza.bloque.name }}</TableCell>
                                <TableCell>
                                    <span v-if="pieza.user">{{
                                        pieza.user.name
                                    }}</span>
                                    <span v-else class="text-muted-foreground"
                                        >Sin asignar</span
                                    >
                                </TableCell>
                                <TableCell>{{ pieza.peso_teorico }} kg</TableCell>
                                <TableCell>
                                    <span v-if="pieza.peso_real"
                                        >{{ pieza.peso_real }} kg</span
                                    >
                                    <span v-else class="text-muted-foreground"
                                        >-</span
                                    >
                                </TableCell>
                                <TableCell>
                                    <Badge
                                        :variant="
                                            getEstadoBadgeVariant(pieza.estado)
                                        "
                                    >
                                        {{ getEstadoLabel(pieza.estado) }}
                                    </Badge>
                                </TableCell>
                                <TableCell class="text-right">
                                    <div
                                        class="flex items-center justify-end gap-2"
                                    >
                                        <Link
                                            :href="`/piezas/${pieza.id}/edit`"
                                        >
                                            <Button variant="outline" size="sm">
                                                <Pencil class="h-4 w-4" />
                                            </Button>
                                        </Link>
                                        <Button
                                            variant="destructive"
                                            size="sm"
                                            @click="openDeleteDialog(pieza)"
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
                        Esta acción no se puede deshacer. La pieza
                        <strong v-if="piezaToDelete">{{
                            piezaToDelete.name
                        }}</strong>
                        será eliminada permanentemente.
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" @click="closeDeleteDialog">
                        Cancelar
                    </Button>
                    <Button variant="destructive" @click="deletePieza">
                        Eliminar
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
