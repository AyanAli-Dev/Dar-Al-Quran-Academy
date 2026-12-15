<!DOCTYPE html>
<html>
<head>
<title>Admission - Dar Al-Quran Academy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark p-3"><div class="container"><b style="color:white">🕌 Dar Al-Quran Academy</b><a href="/" style="color:white">Home</a></div></nav>
<div class="container mt-4" style="max-width:600px">
<h2 class="text-center">Admission Form + Fees</h2>
<p class="text-center">Form bharein, Course chunein, Fees dekhein</p>
<form onsubmit="showReceipt(); return false;">
<label>Student Name</label><input class="form-control mb-2" id="name" required placeholder="Apna naam likhein">
<label>Age</label><input class="form-control mb-2" id="age" required placeholder="Jaise 10">
<label>WhatsApp Number</label><input class="form-control mb-2" id="phone" required placeholder="03xx-xxxxxxx">
<label>Course Chunein</label>
<select class="form-control mb-2" id="course" onchange="updateFees()">
<option value="1200">Nazra Quran - Rs 1,200 / month</option>
<option value="2000">Hifz-e-Quran - Rs 2,000 / month</option>
<option value="1500">Tajweed - Rs 1,500 / month</option>
<option value="2000">Arabic Language - Rs 2,000 / month</option>
</select>
<label>Payment Method</label>
<select class="form-control mb-2" id="payment">
<option>Jazz Cash</option>
<option>Easy Paisa</option>
<option>Bank Transfer</option>
</select>
<div class="alert alert-success">Total Fees: <b>Rs <span id="fees">1200</span> / month</b></div>
<button class="btn btn-success w-100" style="padding:12px">Submit Admission - Get Receipt</button>
</form>
<div id="receipt" style="display:none" class="alert alert-success mt-3 text-center">
<h4>Admission Successful!</h4><p id="receiptText"></p><p>Hum aapko WhatsApp par Free Trial Class ki timing bhejenge.</p>
</div>
</div>
<script>
function updateFees(){ document.getElementById('fees').innerText = document.getElementById('course').value; }
function showReceipt(){
let n=document.getElementById('name').value;
let c=document.getElementById('course').options[document.getElementById('course').selectedIndex].text;
let p=document.getElementById('payment').value;
let f=document.getElementById('fees').innerText;
document.getElementById('receipt').style.display='block';
document.getElementById('receiptText').innerText = n + " - " + c + " - Fees Rs " + f + " - Payment: " + p;
}
</script>
</body>
</html>