@extends('layouts.web.app')

@section('content')
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@php
$score = $data['score'] ?? 0;

if ($score >= 80) {
    $status = 'Good';
    $color = 'green';
} elseif ($score >= 50) {
    $status = 'Average';
    $color = 'yellow';
} else {
    $status = 'Poor';
    $color = 'red';
}
@endphp

<div class="min-h-screen p-6">

    <div class="max-w-5xl mx-auto bg-white p-8 rounded-2xl shadow-xl">

        <h2 class="text-3xl font-bold text-center mb-8">
            🚀 Website Performance Report
        </h2>

        @if(isset($data['error']))
            <p class="text-red-500 text-center">{{ $data['error'] }}</p>
        @else

        <!-- GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- CHART -->
      <div class="bg-gray-50 p-6 rounded-xl text-center shadow-sm">

    <div class="mx-auto w-40 h-40">
        <canvas id="scoreChart"></canvas>
    </div>

    <p class="mt-3 text-gray-500">Performance Score</p>

    <h3 class="text-xl font-bold mt-1 text-{{ $color }}-600">
        {{ $status }}
    </h3>

</div>
            <!-- METRICS -->
            <div class="space-y-4">

                <div class="bg-gray-50 p-4 rounded-lg flex justify-between">
                    <span>First Contentful Paint</span>
                    <strong>{{ $data['fcp'] }}</strong>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg flex justify-between">
                    <span>Speed Index</span>
                    <strong>{{ $data['speed_index'] }}</strong>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg flex justify-between">
                    <span>Time to Interactive</span>
                    <strong>{{ $data['tti'] }}</strong>
                </div>

            </div>

        </div><div class="mt-8">

    <h3 class="text-xl font-bold mb-4">⚠️ Issues & Fix Suggestions</h3>

    <div class="space-y-4">

        @forelse($data['issues'] as $issue)

        <div class="p-4 rounded-xl shadow-sm border
            @if($issue['type'] == 'image') border-red-200 bg-red-50
            @elseif($issue['type'] == 'css') border-yellow-200 bg-yellow-50
            @elseif($issue['type'] == 'js') border-orange-200 bg-orange-50
            @elseif($issue['type'] == 'cache') border-blue-200 bg-blue-50
            @else border-gray-200 bg-gray-50
            @endif
        ">

            <!-- Issue -->
            <div class="flex items-center mb-2 font-semibold">
                <span class="mr-2">
                    @if($issue['type'] == 'image') 🖼️
                    @elseif($issue['type'] == 'css') 🎨
                    @elseif($issue['type'] == 'js') ⚙️
                    @elseif($issue['type'] == 'cache') ⚡
                    @else ℹ️
                    @endif
                </span>

                {{ $issue['message'] }}
            </div>

            <!-- Fix -->
            <div class="text-sm text-gray-700 ml-6">
                💡 {{ $issue['fix'] }}
            </div>

        </div>

        @empty
        <div class="bg-green-50 text-green-600 p-4 rounded-lg">
            ✅ No major issues found. Your site is well optimized!
        </div>
        @endforelse

    </div>

</div>
        <!-- CTA -->
       <div class="mt-10 text-center bg-gradient-to-r from-green-400 to-green-600 p-6 rounded-xl text-white">

    <h3 class="text-xl font-bold mb-2">
        🚀 Improve Your Website Speed Today
    </h3>

    <p class="mb-4">
        Faster websites = more sales & better rankings
    </p>

    <a href="https://wa.me/91XXXXXXXXXX"
       class="bg-white text-green-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100">
       Fix My Website Now
    </a>

</div>

        @endif

    </div>

</div>

<!-- CHART SCRIPT -->
<script>
    const score = {{ $data['score'] ?? 0 }};

    const ctx = document.getElementById('scoreChart').getContext('2d');

  new Chart(ctx, {
    type: 'doughnut',
    data: {
        datasets: [{
            data: [score, 100 - score],
            backgroundColor: [
                score > 80 ? '#22c55e' : (score > 50 ? '#facc15' : '#ef4444'),
                '#e5e7eb'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '75%',
        plugins: {
            tooltip: { enabled: false }
        }
    }
});

    // Add score text inside chart
    const centerText = {
        id: 'centerText',
        beforeDraw(chart) {
            const {width} = chart;
            const {height} = chart;
            const ctx = chart.ctx;

            ctx.restore();
            ctx.font = "bold 30px sans-serif";
            ctx.textAlign = "center";
            ctx.textBaseline = "middle";
            ctx.fillText(score, width / 2, height / 2);
            ctx.save();
        }
    };

    Chart.register(centerText);
</script>

@endsection