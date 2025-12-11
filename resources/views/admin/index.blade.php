@extends('tempelates.app')

@section('content')
<div class="container mx-auto p-4 md:p-8 max-w-6xl">
    <h1 class="text-3xl font-bold text-white mb-6">
        Admin Dashboard
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-lg">
            <p class="text-sm text-gray-400">Total Users</p>
            <p class="text-3xl font-bold text-white">{{ $userCount }}</p>
        </div>
        <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-lg">
            <p class="text-sm text-gray-400">Active Posts</p>
            <p class="text-3xl font-bold text-white">{{ $postCount }}</p>
        </div>
        <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-lg">
            <p class="text-sm text-gray-400">Trashed Posts</p>
            <p class="text-3xl font-bold text-white">{{ $trashedPostCount }}</p>
        </div>
    </div>

    <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-lg flex space-x-4">
        <a href="{{ route('admin.users') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
            Manage Users
        </a>
        <a href="{{ route('admin.posts') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
            Manage Posts
        </a>
        <a
             href="{{ route('admin.users.export') }}" 
             class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">Export (.xlsx)
        </a>
    </div>
    <div class="col-6">
        <h5>Data chart admin</h5>
        <canvas id="chartPie" class="w-50 h-75 ps-5"></canvas>
    </div>
</div>
@endsection

@push('script')
<script>
$(function () {

    let labelPie = [];
    let dataPie = [];

    $.ajax({
        url: "{{ route('admin.chart') }}",
        method: "GET",
        success: function(response) {

            labelPie = response.labels;
            dataPie = response.data;

            showChartPie();
        },
        error: function(err) {
            console.error(err);
            alert("Gagal mengambil data chart!");
        }
    });

    function showChartPie() {
        const ctx = document.getElementById('chartPie');

        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labelPie,
                datasets: [{
                    data: dataPie,
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.8)',   // Users
                        'rgba(75, 192, 192, 0.8)',   // Active Posts
                        'rgba(255, 99, 132, 0.8)'    // Trash Posts
                    ],
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
            }
        });
    }

});
</script>
@endpush
