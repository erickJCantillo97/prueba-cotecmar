<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItemType } from '@/types';
import { Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import PiezaEditForm from '@/components/PiezaEditForm.vue';
import PendingPiecesReport from '@/components/PendingPiecesReport.vue';
import ProjectChart from '@/components/ProjectChart.vue';
import StatsSummary from '@/components/StatsSummary.vue';

interface Project {
    id: number;
    name: string;
}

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
    projects: Project[];
    pendingReport: ProjectReport[];
    chartData: ChartData;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItemType[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 px-10 py-4">
            <Heading
                title="Dashboard"
                description="Panel de control y gestión de piezas"
            />

            <PiezaEditForm :projects="projects" />

            <StatsSummary :chart-data="chartData" />
            <div class="grid gap-6 lg:grid-cols-2">
                <PendingPiecesReport :report="pendingReport" />

                <ProjectChart :chart-data="chartData" />
            </div>

            <!-- Formulario de Edición de Piezas -->
            
        </div>
    </AppLayout>
</template>
