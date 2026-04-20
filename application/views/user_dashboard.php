<!DOCTYPE html>
<html>
<head>
<title>Dashboard User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
margin:0;
background: linear-gradient(135deg,#5aa9ff,#cde5ff);
min-height:100vh;
}

/* SIDEBAR */
.sidebar{
width:230px;
height:100vh;
background:#2c3e50;
position:fixed;
top:0;
left:0;
padding-top:20px;
}

.sidebar h4{
color:white;
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
font-weight:bold;
transition:0.2s;
}

.sidebar a:hover{
background:#34495e;
}

/* CONTENT */
.content{
margin-left:230px;
padding:30px;
}

/* CARD */
.card-box{
background:white;
padding:20px;
border-radius:20px;
box-shadow:0 6px 15px rgba(0,0,0,0.15);
}

/* TITLE */
.title-box{
background:white;
padding:15px;
border-radius:15px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
text-align:center;
}

/* CHART */
.chart-box{
background:white;
border-radius:20px;
padding:20px;
box-shadow:0 6px 15px rgba(0,0,0,0.2);
}

/* wrapper */
.chart-wrapper{
height:300px;
}

/* canvas biar tidak meledak */
canvas{
max-height:100% !important;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h4>📚 USER</h4>

<a href="<?php echo base_url('index.php/User'); ?>">
🏠 Dashboard
</a>

<a href="<?php echo base_url('index.php/User/buku'); ?>">
📚 Daftar Buku
</a>

<a href="<?php echo base_url('index.php/User/pinjam'); ?>">
📖 Pinjam Buku
</a>

<a href="<?php echo base_url('index.php/User/riwayat'); ?>">
📜 Riwayat Saya
</a>

<a href="<?php echo base_url('index.php/Auth/logout'); ?>">
🚪 Logout
</a>

</div>

<!-- CONTENT -->

<div class="content">

<div class="title-box mb-4">

<h4>Selamat Datang Zaskia</h4>

<p class="mb-0">
Statistik aktivitas peminjaman Anda
</p>

</div>

<!-- CHART -->
<div class="chart-box">

<h5 class="text-center">
📊 Statistik Peminjaman Anda
</h5>

<!-- wrapper -->
<div class="chart-wrapper">
<canvas id="chartUser"></canvas>
</div>

</div>

</div>

<script>

var ctx = document.getElementById('chartUser').getContext('2d');

var chart = new Chart(ctx, {

type: 'bar',

data: {

labels: ['Dipinjam','Dikembalikan'],

datasets: [{

label: 'Jumlah Buku',

data: [
<?php echo isset($dipinjam) ? $dipinjam : 0; ?>,
<?php echo isset($dikembalikan) ? $dikembalikan : 0; ?>
],

backgroundColor: [
'#ff9966',
'#38ef7d'
]

}]

},

options: {

responsive: true,
maintainAspectRatio: false,

scales: {
y: {
beginAtZero: true,
ticks: {
stepSize: 1
},
suggestedMax: 5   // 🔥 ini biar nggak langsung mentok/full
}
}

}

});

</script>

</body>
</html>