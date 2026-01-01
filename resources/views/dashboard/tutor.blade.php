@extends('layouts.app')

@section('title', 'Tutor Dashboard')

@section('content')
<div class="w-full max-w-none mb-8 space-y-16">
    <!-- JUDUL -->
    <h1 class="text-4xl italic font-bold text-center text-blue-700 mb-8">
        Statistik Data Tutor {{ auth()->user()->full_name }}
    </h1>
    <!-- GRID DASHBOARD -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        <!-- TOTAL MODUL -->
        <div class="bg-white rounded-xl shadow-sm p-8 mb-6 flex flex-col items-center">
            <h2 class="text-2xl text-center font-bold text-gray-500">
                <i class="fa fa-folder text-2xl leading-none"></i>
                Total Modul
            </h2>
            <p class="text-3xl text-center font-bold text-blue-600 mt-3">
                {{ $modules ?? 0 }}
            </p>
        </div>

        <!-- TOTAL KUIS -->
        <div class="bg-white rounded-xl shadow-sm p-8 mb-6">
            <h2 class="text-2xl text-center font-bold text-gray-500">
                <i class="fa fa-question-circle text-2xl leading-none"></i>
                Total Kuis
            </h2>
            <p class="text-3xl text-center font-bold text-green-600 mt-3">
                {{ $quizzes ?? 0 }}
            </p>
        </div>

        <!-- TOTAL MAHASISWA -->
        <div class="bg-white rounded-xl shadow-sm p-8 mb-6">
            <h2 class="text-2xl text-center font-bold text-gray-500">
                <i class="fa fa-users text-2xl leading-none"></i>
                Total Mahasiswa
            </h2>
            <p class="text-3xl text-center font-bold text-purple-600 mt-3">
                {{ $students ?? 0 }}
            </p>
        </div>
    </div>
</div>

<!-- CHART OVERVIEW -->
<div class="bg-white rounded-xl shadow-sm p-8 mb-6" style="height:400px;">
    <h2 class="text-2xl italic font-semibold">Overview Data</h2>
    <canvas id="tutorChart"></canvas>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('tutorChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Modul', 'Kuis', 'Mahasiswa'],
            datasets: [{
                label: 'Total Data',
                data: @json($chartData),
                borderWidth: 2,
                backgroundColor: '#3b82f6'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Statistik Data',
                    color: '#111827',
                    font: { size: 24, weight: 'bold' }
                },
                legend: {
                    labels: { color: '#2563eb', font: { size: 20 } }
                },
                tooltip: { backgroundColor: '#1f2937', titleColor: '#fff', bodyColor: '#e5e7eb' }
            },
            scales: {
                x: { ticks: { color: '#374151', font: { size: 20 } } },
                y: { ticks: { color: '#374151', font: { size: 20 } } }
            }
        }
    });
</script>

@endsection
