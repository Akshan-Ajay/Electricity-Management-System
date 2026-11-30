<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Electricity — Smart Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* ===== Global ===== */
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f0f2f7;
    margin: 0;
    padding: 20px;
    color: #333;
}

/* ===== Container ===== */
.container {
    max-width: 1200px;
    margin: auto;
}

/* ===== Heading ===== */
h1 {
    text-align: center;
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 40px;
}

/* ===== Grid ===== */
.row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

/* ===== Columns ===== */
.col-lg-4 {
    flex: 0 0 100%;
}
.col-lg-8 {
    flex: 0 0 100%;
}

@media(min-width:768px) {
    .col-lg-4 { flex: 0 0 32%; }
    .col-lg-8 { flex: 0 0 66%; }
}

/* ===== Cards ===== */
.meter-card {
    background: #ffffff;
    border-radius: 15px;
    padding: 25px 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
}

.meter-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.12);
}

.meter-card h5 {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 15px;
    color: #2c3e50;
}

/* ===== Status Dot ===== */
.status-dot {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 10px;
}

/* ===== Meter Values ===== */
.meter-amount {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.small-muted, .small {
    color: #7f8c8d;
    font-size: 0.9rem;
}

/* ===== Progress Bar ===== */
.progress {
    width: 100%;
    height: 28px;
    background: #e0e0e0;
    border-radius: 14px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    text-align: center;
    color: #fff;
    font-weight: 600;
    line-height: 28px;
    transition: width 0.4s ease;
    border-radius: 14px 0 0 14px;
}

/* ===== Buttons ===== */
button, .btn {
    display: inline-block;
    background: #2c3e50;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
    text-align: center;
    text-decoration: none;
}

button:hover, .btn:hover {
    background: #34495e;
    transform: translateY(-2px);
}

/* ===== Canvas Charts ===== */
canvas {
    max-width: 100%;
    height: 320px;
}

/* ===== Utility Classes ===== */
.mt-3 { margin-top: 15px; }
.mt-4 { margin-top: 25px; }
.my-3 { margin: 12px 0; }
.d-flex { display: flex; align-items: center; gap: 10px; }

/* ===== Card Spacing ===== */
.meter-card + .meter-card {
    margin-top: 20px;
}
</style>

</head>
<body>

<div class="container">
<h1 class="mb-4">Electricity — Smart Dashboard</h1>
<div class="row g-4">

<div class="col-lg-4">
<div class="meter-card">
<h5>Live Meter</h5>
<p class="small-muted">Instantaneous power & cumulative units</p>
<div class="d-flex align-items-center my-3">
<div id="statusDot" class="status-dot" style="background:green"></div>
<div>
<div id="powerW" class="fs-4">-- W</div>
<div class="small text-muted">Instantaneous Power</div>
</div>
</div>
<div class="my-3">
<div class="meter-amount" id="meterKwh">-- kWh</div>
<div class="small text-muted">Cumulative Units</div>
</div>
<div class="mt-3">
<label class="form-label">Usage Level</label>
<div class="progress" style="height:28px; border-radius:12px;">
<div id="usageProgress" class="progress-bar" role="progressbar" style="width:0%;">0%</div>
</div>
</div>
<div class="mt-3">
<button id="forceAlert" class="btn btn-warning btn-sm">Force Alert (Test)</button>

</div>
</div>
</div>

<div class="col-lg-8">
<div class="meter-card">
<h5>Live Graph (Last 60 points)</h5>
<canvas id="liveChart"></canvas>
</div>
<div class="mt-4 meter-card">
<h5>Weekly Comparison (This week vs Last week)</h5>
<canvas id="weeklyChart"></canvas>
</div>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const POLL_INTERVAL = 5000;
let buffer = [], MAX_POINTS = 60;

const liveCtx = document.getElementById('liveChart').getContext('2d');
const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');

const liveChart = new Chart(liveCtx, { type:'line', data:{ labels:[], datasets:[{label:'Power (W)', data:[], fill:true, tension:0.25}] }, options:{responsive:true, scales:{y:{beginAtZero:true}}}});
const weeklyChart = new Chart(weeklyCtx, { type:'bar', data:{labels:[], datasets:[{label:'This Week (kWh)', data:[], stack:'a'},{label:'Last Week (kWh)', data:[], stack:'a'}]}, options:{responsive:true, scales:{x:{stacked:true}, y:{beginAtZero:true}}}});

function updateUI(item) {
    document.getElementById('powerW').innerText = item.power_w+' W';
    document.getElementById('meterKwh').innerText = item.meter_kwh.toFixed(4)+' kWh';

    const statusDot = document.getElementById('statusDot');
    const usageProgress = document.getElementById('usageProgress');

    const percent = Math.min(100, Math.round(item.power_w / 2000 * 100));
    usageProgress.style.width = percent+'%';
    usageProgress.innerText = percent+'%';

    if(item.status==='green'){ statusDot.style.background='green'; usageProgress.className='progress-bar bg-success'; }
    else if(item.status==='yellow'){ statusDot.style.background='#f0ad4e'; usageProgress.className='progress-bar bg-warning'; }
    else{ statusDot.style.background='red'; usageProgress.className='progress-bar bg-danger'; }
}

async function pollLive() {
    try {
        const res = await fetch('api/live.php');
        const json = await res.json();
        buffer.push(json);
        if(buffer.length>MAX_POINTS) buffer.shift();
        liveChart.data.labels = buffer.map(b=>b.time.substr(11));
        liveChart.data.datasets[0].data = buffer.map(b=>b.power_w);
        liveChart.update();
        updateUI(json);
    } catch(e){ console.error(e); }
}

async function loadWeekly() {
    try {
        const res = await fetch('api/weekly.php');
        const json = await res.json();
        weeklyChart.data.labels=json.labels;
        weeklyChart.data.datasets[0].data=json.current_week;
        weeklyChart.data.datasets[1].data=json.previous_week;
        weeklyChart.update();
    } catch(e){ console.error(e); }
}

setInterval(pollLive, POLL_INTERVAL);
pollLive();
loadWeekly();

document.getElementById('forceAlert').addEventListener('click', ()=>{
    alert('This is a test alert!');
});
</script>
</body>
</html>
