<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Data Siswa</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
  box-sizing:border-box;
  font-family:'Poppins',sans-serif;
}

body{
  margin:0;
  min-height:100vh;
  background:linear-gradient(135deg,#1d4ed8,#60a5fa);
  display:flex;
  justify-content:center;
  align-items:center;
}

/* CONTAINER */
.container{
  width:95%;
  max-width:1000px;
  background:rgba(255,255,255,0.15);
  backdrop-filter:blur(10px);
  border-radius:20px;
  overflow:hidden;
  display:flex;
  box-shadow:0 25px 50px rgba(0,0,0,.3);
}

/* LEFT */
.left{
  width:50%;
  background:white;
  padding:40px;
  overflow-y:auto;
}

/* RIGHT */
.right{
  width:50%;
  background:linear-gradient(135deg,#2563eb,#3b82f6,#60a5fa);
  color:white;
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  text-align:center;
  padding:40px;
}

/* TITLES */
.left h2{
  color:#1d4ed8;
  margin-bottom:5px;
}

.left h3{
  color:#475569;
  margin-bottom:25px;
}

.right i{
  font-size:110px;
  margin-bottom:20px;
  animation:float 4s ease-in-out infinite;
}

@keyframes float{
  0%{transform:translateY(0)}
  50%{transform:translateY(-15px)}
  100%{transform:translateY(0)}
}

/* FORM */
.group{
  margin-bottom:15px;
}

label{
  font-weight:500;
  font-size:14px;
}

input,textarea{
  width:100%;
  padding:11px;
  border-radius:10px;
  border:1px solid #cbd5e1;
  margin-top:6px;
  transition:.3s;
}

input:focus,textarea:focus{
  outline:none;
  border-color:#2563eb;
  box-shadow:0 0 0 3px rgba(37,99,235,.3);
  transform:scale(1.02);
}

/* BUTTON */
button{
  width:100%;
  padding:13px;
  background:linear-gradient(135deg,#2563eb,#60a5fa);
  border:none;
  color:white;
  font-size:15px;
  border-radius:10px;
  cursor:pointer;
  transition:.3s;
}

button:hover{
  transform:translateY(-3px);
  box-shadow:0 12px 20px rgba(0,0,0,.3);
}

/* LINK */
.back{
  display:inline-block;
  margin-bottom:15px;
  color:#2563eb;
  text-decoration:none;
}

.back:hover{
  text-decoration:underline;
}

/* RESPONSIVE */
@media(max-width:768px){
  .container{
    flex-direction:column;
  }
  .left,.right{
    width:100%;
  }
}

</style>
</head>

<body>

<div class="container">

<!-- FORM -->
<div class="left">

<h2>www.agussuratna.net</h2>
<h3>Tambah Data Siswa</h3>

<a href="/siswa" class="back">
<i class="fa-solid fa-arrow-left"></i> Kembali
</a>

<form action="/siswa/store" method="post">
<?php echo e(csrf_field()); ?>


<div class="group">
<label>NIS</label>
<input type="text" name="nis" required>
</div>

<div class="group">
<label>Nama</label>
<input type="text" name="nama" required>
</div>

<div class="group">
<label>Kelas</label>
<input type="text" name="kelas" required>
</div>

<div class="group">
<label>Alamat</label>
<textarea name="alamat" required></textarea>
</div>

<div class="group">
<label>No HP</label>
<input type="number" name="hp" required>
</div>

<button>
<i class="fa-solid fa-floppy-disk"></i> Simpan Data
</button>

</form>

</div>

<!-- DECORATION -->
<div class="right">
<i class="fa-solid fa-school"></i>
<h1>Sistem Informasi Sekolah</h1>
<p>Kelola data siswa secara modern, cepat, dan aman.</p>
</div>

</div>

</body>
</html>
<?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/siswa/tambah.blade.php ENDPATH**/ ?>