<script setup lang="ts">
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
import { Badge } from '@/components/ui/badge';

interface Piece {
    id: number;
    name: string;
    bloque_name: string;
    bloque_code: string;
    peso_teorico: number;
    user_name: string;
}

interface ProjectReport {
    project_id: number;
    project_name: string;
    total_pending: number;
    pieces: Piece[];
}

interface Props {
    report: ProjectReport[];
}

const props = defineProps<Props>();
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>Reporte de Piezas Pendientes</CardTitle>
            <CardDescription>
                Piezas pendientes de fabricación agrupadas por proyecto
            </CardDescription>
        </CardHeader>
        <CardContent>
            <div v-if="report.length === 0" class="text-center py-8 text-muted-foreground">
                No hay piezas pendientes en este momento
            </div>

            <div v-else class="space-y-6">
                <div
                    v-for="projectReport in report"
                    :key="projectReport.project_id"
                    class="space-y-3"
                >
                    <!-- Encabezado del proyecto -->
                    <div class="flex items-center gap-3">
                        <h3 class="text-lg font-semibold">
                            {{ projectReport.project_name }}
                        </h3>
                        <Badge variant="destructive">
                            {{ projectReport.total_pending }} pendiente{{
                                projectReport.total_pending !== 1 ? 's' : ''
                            }}
                        </Badge>
                    </div>

                    <!-- Tabla de piezas -->
                    <div class="rounded-md border">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Pieza</TableHead>
                                    <TableHead>Bloque</TableHead>
                                    <TableHead>Código</TableHead>
                                    <TableHead class="text-right">Peso Teórico (kg)</TableHead>
                                    <TableHead>Responsable</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow
                                    v-for="piece in projectReport.pieces"
                                    :key="piece.id"
                                >
                                    <TableCell class="font-medium">
                                        {{ piece.name }}
                                    </TableCell>
                                    <TableCell>{{ piece.bloque_name }}</TableCell>
                                    <TableCell>
                                        <code class="text-xs bg-muted px-1.5 py-0.5 rounded">
                                            {{ piece.bloque_code }}
                                        </code>
                                    </TableCell>
                                    <TableCell class="text-right font-mono">
                                        {{ piece.peso_teorico.toFixed(2) }}
                                    </TableCell>
                                    <TableCell>
                                        <span
                                            :class="
                                                piece.user_name === 'Sin asignar'
                                                    ? 'text-muted-foreground italic'
                                                    : ''
                                            "
                                        >
                                            {{ piece.user_name }}
                                        </span>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
