<script setup lang="ts">
import { computed } from 'vue';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';

interface Dataset {
    label: string;
    data: number[];
    backgroundColor: string;
    borderColor: string;
    borderWidth: number;
}

interface ChartData {
    labels: string[];
    datasets: Dataset[];
}

interface Props {
    chartData: ChartData;
}

const props = defineProps<Props>();

// Calcular totales
const totals = computed(() => {
    const pendingDataset = props.chartData.datasets.find((d) => d.label === 'Pendientes');
    const inProgressDataset = props.chartData.datasets.find((d) => d.label === 'En Proceso');
    const completedDataset = props.chartData.datasets.find((d) => d.label === 'Completadas');

    const pending = pendingDataset?.data.reduce((a, b) => a + b, 0) || 0;
    const inProgress = inProgressDataset?.data.reduce((a, b) => a + b, 0) || 0;
    const completed = completedDataset?.data.reduce((a, b) => a + b, 0) || 0;
    const total = pending + inProgress + completed;

    return {
        pending,
        inProgress,
        completed,
        total,
        completionRate: total > 0 ? ((completed / total) * 100).toFixed(0) : '0',
    };
});
</script>

<template>
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total de Piezas -->
        <Card>
            <CardHeader class="flex flex-row items-center justify-between space-y-0">
                <CardTitle class="text-sm font-medium">Total de Piezas</CardTitle>
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    class="h-4 w-4 text-muted-foreground"
                >
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                </svg>
            </CardHeader>
            <CardContent class="flex items-center gap-x-1">
                <div class="text-2xl font-bold">{{ totals.total }}</div>
                <p class="text-xs text-muted-foreground">En todos los proyectos</p>
            </CardContent>
        </Card>

        <!-- Piezas Completadas -->
        <Card>
            <CardHeader class="flex flex-row items-center justify-between space-y-0">
                <CardTitle class="text-sm font-medium">Completadas</CardTitle>
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    class="h-4 w-4 text-green-500"
                >
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
            </CardHeader>
            <CardContent class="flex items-center gap-x-1">
                <div class="text-2xl font-bold text-green-600">{{ totals.completed }}</div>
                <p class="text-xs text-muted-foreground">
                    {{ totals.completionRate }}% del total
                </p>
            </CardContent>
        </Card>

        <!-- Piezas En Proceso -->
        <Card>
            <CardHeader class="flex flex-row items-center justify-between space-y-0">
                <CardTitle class="text-sm font-medium">En Proceso</CardTitle>
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    class="h-4 w-4 text-amber-500"
                >
                    <path d="M12 2v20" />
                    <path d="m17 5 3.5 3.5" />
                    <path d="M6.5 15 10 18.5" />
                    <path d="m13 3 3.5 3.5" />
                </svg>
            </CardHeader>
            <CardContent class="flex items-center gap-x-1">
                <div class="text-2xl font-bold text-amber-600">{{ totals.inProgress }}</div>
                <p class="text-xs text-muted-foreground">Actualmente trabajando</p>
            </CardContent>
        </Card>

        <!-- Piezas Pendientes -->
        <Card>
            <CardHeader class="flex flex-row items-center justify-between space-y-0">
                <CardTitle class="text-sm font-medium">Pendientes</CardTitle>
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    class="h-4 w-4 text-red-500"
                >
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                </svg>
            </CardHeader>
            <CardContent class="flex items-center gap-x-1">
                <div class="text-2xl font-bold text-red-600">{{ totals.pending }}</div>
                <p class="text-xs text-muted-foreground">Por fabricar</p>
            </CardContent>
        </Card>
    </div>
</template>
