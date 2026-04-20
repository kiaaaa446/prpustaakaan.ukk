<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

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
padding:20px;
}

/* CARD */
.card-box{
border-radius:20px;
color:white;
padding:20px;
box-shadow:0 6px 15px rgba(0,0,0,0.2);
}

.card-user{
background: linear-gradient(135deg,#36d1dc,#5b86e5);
}

.card-buku{
background: linear-gradient(135deg,#11998e,#38ef7d);
}

.card-transaksi{
background: linear-gradient(135deg,#ff9966,#ff5e62);
}

/* CHART */
.chart-box{
background:white;
border-radius:20px;
padding:20px;
box-shadow:0 6px 15px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h4>ADMIN</h4>

<a href="<?php echo base_url('index.php/Admin'); ?>">
📊 Dashboard
</a>

<a href="<?php echo base_url('index.php/Admin/buku'); ?>">
📚 Kelola Buku
</a>

<a href="<?php echo base_url('index.php/Admin/anggota'); ?>">
👤 Kelola Anggota
</a>

<a href="<?php echo base_url('index.php/Admin/transaksi'); ?>">
🔄 Kelola Transaksi
</a>

<a href="<?php echo base_url('index.php/Admin/laporan'); ?>">
📄 Laporan
</a>

<a href="<?php echo base_url('index.php/Auth/logout'); ?>">
🚪 Logout
</a>

</div>

<!-- CONTENT -->

<div class="content">

<h3 class="mb-4">
📚 Dashboard Admin Perpustakaan
</h3>

<!-- CARD STATISTIK -->

<div class="row text-center">

<div class="col-md-4">

<div class="card-box card-user">

<h5> Jumlah User</h5>

<h2>
<?php echo $jumlah_user; ?>
</h2>

</div>

</div>

<div class="col-md-4">

<div class="card-box card-buku">

<h5> Jumlah Buku</h5>

<h2>
<?php echo $jumlah_buku; ?>
</h2>

</div>

</div>

<div class="col-md-4">

<div class="card-box card-transaksi">

<h5>Transaksi</h5>

<h2>
<?php echo $jumlah_transaksi; ?>
</h2>

</div>

</div>

</div>

<br>

<!-- CHART -->

<div class="chart-box">

<h5 class="text-center">
📊 Statistik Perpustakaan
</h5>

<canvas id="chartDashboard"></canvas>

</div>

</div>

<script>

var ctx = document.getElementById('chartDashboard').getContext('2d');

var chart = new Chart(ctx, {

type: 'bar',

data: {

labels: ['User','Buku','Transaksi'],

datasets: [{

label: 'Data Perpustakaan',

data: [
<?php echo $jumlah_user; ?>,
<?php echo $jumlah_buku; ?>,
<?php echo $jumlah_transaksi; ?>
],

backgroundColor: [

'#36d1dc',
'#38ef7d',
'#ff5e62'

]

}]

},

options: {

responsive:true,

scales: {
y: {
beginAtZero: true,
ticks: {
stepSize: 1
},
suggestedMax: 10
}
}

}

});

</script>

</body>
</html>