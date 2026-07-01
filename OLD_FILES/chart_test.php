<!DOCTYPE html>
<html>
<head>
    <title>Chart Test</title>
    <style>
        body { margin: 0; }
        #box {
            width: 100vw;
            height: 100vh;
            background: #ffffff;
        }
    </style>
</head>
<body>

<div id="box">
    <canvas id="testChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('testChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['A','B','C','D','E'],
        datasets: [{
            label: 'Test Line',
            data: [1,5,3,6,4],
            borderColor: 'red',
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

</body>
</html>