<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Dar Al-Quran Academy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{ background:#f6f8f5; font-family: Arial, sans-serif; }
.topbar{ background:#0d5c3f; color:white; padding:12px 0; }
.topbar a{ color:white; text-decoration:none; margin-right:18px; font-weight:bold; }
.hero{ background:#0d5c3f; color:white; padding:30px 0; }
.hero h1{ font-size:32px; font-weight:800; }
.stat-card{ background:white; border-radius:16px; padding:25px; box-shadow:0 5px 20px rgba(0,0,0,.08); text-align:center; height:100%; }
.stat-card h2{ color:#0d5c3f; font-weight:800; font-size:36px; margin:5px 0; }
.stat-card p{ color:#666; font-weight:bold; margin:0; }
.table-card{ background:white; border-radius:16px; padding:25px; box-shadow:0 5px 20px rgba(0,0,0,.08); }
.btn-green{ background:#0d5c3f; color:white; padding:8px 18px; border-radius:30px; text-decoration:none; font-weight:bold; display:inline-block; font-size:14px; }
.btn-green:hover{ background:#09452e; color:white; }
.footer{ background:#0d3a28; color:white; padding:20px 0; margin-top:40px; text-align:center; }
.badge-paid{ background:#d4edda; color:#155724; padding:4px 10px; border-radius:20px; font-weight:bold; font-size:12px; }
.badge-pending{ background:#fff3cd; color:#856404; padding:4px 10px; border-radius:20px; font-weight:bold; font-size:12px; }
.badge-trial{ background:#cce5ff; color:#004085; padding:4px 10px; border-radius:20px; font-weight:bold; font-size:12px; }
</style>
</head>
<body>

<div class="topbar"><div class="container">
<a href="/">Home</a><a href="/teachers.html">Teachers</a><a href="/courses.html">Courses</a><a href="/admission">Admission</a><a href="/admin.html">Admin</a>
</div></div>

<div class="hero"><div class="container">
<h1>Admin Dashboard</h1>
<p>Yahan se poori Academy ka hisaab dekhein - Students, Teachers, Fees, Admissions</p>
</div></div>

<div class="container py-4">
<div class="row g-4">
<div class="col-md-3"><div class="stat-card"><p>Total Students</p><h2 id="totalStudents">0</h2><small style="color:#888;">Active Students</small></div></div>
<div class="col-md-3"><div class="stat-card"><p>Total Teachers</p><h2>7</h2><small style="color:#888;">3 Qari Sahab + 4 Female</small></div></div>
<div class="col-md-3"><div class="stat-card"><p>This Month Fees</p><h2 id="totalFees">Rs 0</h2><small style="color:#888;">Collected</small></div></div>
<div class="col-md-3"><div class="stat-card"><p>Total Courses</p><h2>4</h2><small style="color:#888;">Nazra, Hifz, Tajweed, Arabic</small></div></div>
</div>

<div class="row g-4 mt-2">
<div class="col-md-12"><div class="table-card">
<div style="display:flex; justify-content:space-between; align-items:center;">
<h3 style="color:#0d5c3f; font-weight:800; margin:0;">Recent Admissions</h3>
<a href="/admission" class="btn-green">+ New Admission</a>
</div>
<p style="color:#888; font-size:14px;">Jab koi student admission form bharega, uska naam yahan khud aa jayega.</p>
<div style="overflow-x:auto;">
<table class="table table-hover">
<thead><tr><th>Student Name</th><th>Course</th><th>Fees</th><th>Payment</th><th>WhatsApp</th><th>Status</th></tr></thead>
<tbody id="admissionTable">
<tr><td colspan="6" style="text-align:center; padding:30px; color:#888;">Abhi koi admission nahi aaya.<br>Apna pehla student lane ke liye Admission link share karein.</td></tr>
</tbody>
</table>
</div>

<div class="mt-4 p-3" style="background:#eef6f0; border-radius:10px;">
<h5 style="color:#0d5c3f; font-weight:800;">Admin Ka Kaam Kaise Hoga?</h5>
<p style="margin:0; font-size:14px;"><b>1.</b> Student <b>Admission Form</b> bharega &nbsp; <b>2.</b> Tumko <b>WhatsApp</b> par uska naam, course, timing aayega &nbsp; <b>3.</b> Tum usko <b>Free Trial</b> ki timing doge &nbsp; <b>4.</b> Trial ke baad uska naam yahan <b>Add</b> karoge aur fee <b>Paid</b> kar doge.</p>
</div>

</div></div>
</div>

<div class="row g-4 mt-2">
<div class="col-md-6"><div class="table-card">
<h4 style="color:#0d5c3f; font-weight:800;">Teachers List</h4>
<table class="table"><tr><td><b>Qari Muhammad Ahmad</b> - Nazra & Hifz</td><td>4 PM - 10 PM</td></tr>
<tr><td><b>Qari Usman Ghani</b> - Tajweed & Qirat</td><td>5 PM - 11 PM</td></tr>
<tr><td><b>Maulana Bilal Ahmed</b> - Arabic & Islamic</td><td>4 PM - 10 PM</td></tr>
<tr><td><b>Ustadha Fatima Khan</b> - Girls Only</td><td>4 PM - 10 PM</td></tr>
<tr><td><b>Ustadha Ayesha Siddiqui</b> - Girls Tajweed</td><td>5 PM - 10 PM</td></tr>
<tr><td><b>Ustadha Maryam Noor</b> - Girls Qirat</td><td>4 PM - 9 PM</td></tr>
<tr><td><b>Ustadha Hafsa Ali</b> - Girls Online</td><td>USA / Canada Time</td></tr></table>
</div></div>
<div class="col-md-6"><div class="table-card">
<h4 style="color:#0d5c3f; font-weight:800;">Fees Structure</h4>
<table class="table"><tr><td>Nazra Quran</td><td><b>Rs 1,200 / Month</b></td></tr>
<tr><td>Hifz-e-Quran</td><td><b>Rs 2,000 / Month</b></td></tr>
<tr><td>Tajweed & Qirat</td><td><b>Rs 1,500 / Month</b></td></tr>
<tr><td>Arabic + Islamic Studies</td><td><b>Rs 2,000 / Month</b></td></tr></table>
<p style="font-size:13px; color:#888;"><b>Payment:</b> Jazz Cash | Easy Paisa | Bank Transfer<br><b>Trial:</b> First Class FREE - No Advance Payment</p>
</div></div>
</div>

</div>

<div class="footer"><p><b>Dar Al-Quran Academy</b> - Admin Panel | info@daralquran.com</p></div>
</body>
</html>