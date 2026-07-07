<div>


<script src="https://cdn.jsdelivr.net/npm/chart.js@4.2.1/dist/chart.umd.min.js"></script>

<h1 style="text-align: center; color:blue;">Employees Chart</h1>
<div  style="min-height: 1000px; max-width: 1000px; margin: auto;">
    <canvas id="chart"></canvas>
</div>

<script>
var ctx = document.getElementById('chart').getContext('2d');

var employeeChart = new Chart(ctx,{

    type:'bar',
   data: {
    labels: {!! json_encode($labels) !!},
    datasets: {!! json_encode($datasets) !!}
}
});
</script>

</div>
