@extends('layouts.app')

@section('title', 'Leather Jacket Designer')

@section('content')

<style>
:root{
    --gold:#C8A96A;
    --gold2:#E9D39A;
    --dark:#0E1621;
    --white:#ffffff;
    --bg:#F8F8F6;
}

body{
    background:var(--bg);
    font-family:Inter,sans-serif;
}

.designer-hero{
    position:relative;
    overflow:hidden;
    padding:120px 0;
    background:
    radial-gradient(circle at top right,#f8ecd0 0%,transparent 35%),
    radial-gradient(circle at bottom left,#f5e4b5 0%,transparent 35%),
    #fff;
}

.designer-hero::before{
    content:"";
    position:absolute;
    width:600px;
    height:600px;
    border-radius:50%;
    background:rgba(200,169,106,.08);
    right:-220px;
    top:-180px;
    filter:blur(40px);
}

.gold-line{
    width:80px;
    height:3px;
    background:linear-gradient(to right,var(--gold),var(--gold2));
    margin-bottom:25px;
}

.hero-title{
    font-size:58px;
    font-weight:900;
    color:var(--dark);
    line-height:1.08;
}

.hero-title span{
    color:var(--gold);
}

.hero-desc{
    color:#666;
    font-size:18px;
    max-width:620px;
    line-height:1.9;
    margin-top:25px;
}

.hero-btn{
    background:linear-gradient(135deg,var(--gold),#e6cf8d);
    color:#111;
    padding:18px 40px;
    border-radius:50px;
    font-weight:800;
    margin-top:40px;
    transition:.4s;
    border:none;
}

.hero-btn:hover{
    transform:translateY(-5px);
    box-shadow:0 20px 40px rgba(0,0,0,.15);
}

.hero-card{
    background:#fff;
    border-radius:30px;
    padding:35px;
    box-shadow:0 30px 60px rgba(0,0,0,.08);
}

.hero-card img{
    width:100%;
}

.step-progress{
    margin-top:90px;
}

.progress-item{
    text-align:center;
}

.progress-circle{
    width:65px;
    height:65px;
    border-radius:50%;
    background:#fff;
    border:2px solid var(--gold);
    color:var(--gold);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:22px;
    font-weight:900;
    margin:auto;
    transition:.3s;
}

.progress-item.active .progress-circle{
    background:linear-gradient(135deg,var(--gold),var(--gold2));
    color:#fff;
}

.progress-item p{
    margin-top:12px;
    font-weight:700;
    color:#666;
    font-size:14px;
}

.progress-line{
    height:3px;
    background:#eee;
    margin-top:32px;
}
</style>

<section class="designer-hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<div class="gold-line"></div>

<h1 class="hero-title">
Design Your Own
<span>Luxury Leather Jacket</span>
</h1>

<p class="hero-desc">
Create a premium leather jacket exactly the way you imagine it.
Choose the leather, color, hardware, lining and custom branding,
then preview your masterpiece before production begins.
</p>

<button class="hero-btn">
Start Designing
</button>

</div>

<div class="col-lg-6">

<div class="hero-card">

<img src="{{ asset('images/designer/jacket-preview.png') }}" alt="Jacket">

</div>

</div>

</div>

<div class="step-progress">

<div class="row align-items-center">

<div class="col progress-item active">

<div class="progress-circle">
1
</div>

<p>Style</p>

</div>

<div class="col">
<div class="progress-line"></div>
</div>

<div class="col progress-item">

<div class="progress-circle">
2
</div>

<p>Leather</p>

</div>

<div class="col">
<div class="progress-line"></div>
</div>

<div class="col progress-item">

<div class="progress-circle">
3
</div>

<p>Color</p>

</div>

<div class="col">
<div class="progress-line"></div>
</div>

<div class="col progress-item">

<div class="progress-circle">
4
</div>

<p>Hardware</p>

</div>

<div class="col">
<div class="progress-line"></div>
</div>

<div class="col progress-item">

<div class="progress-circle">
5
</div>

<p>Personalize</p>

</div>

<div class="col">
<div class="progress-line"></div>
</div>

<div class="col progress-item">

<div class="progress-circle">
6
</div>

<p>Preview</p>

</div>

</div>

</div>

</div>

</section>

{{-- ===========================
PART 2 STARTS HERE
=========================== --}}
{{-- ===========================
PART 2 : STYLE + LEATHER
=========================== --}}

<style>
.section-title{
    font-size:42px;
    font-weight:900;
    color:#0E1621;
}

.section-subtitle{
    color:#666;
    font-size:17px;
    margin-bottom:45px;
}

.option-card{
    background:#fff;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 12px 35px rgba(0,0,0,.08);
    transition:.35s;
    cursor:pointer;
    border:2px solid transparent;
    height:100%;
}

.option-card:hover{
    transform:translateY(-8px);
    border-color:#C8A96A;
    box-shadow:0 25px 50px rgba(0,0,0,.12);
}

.option-card.active{
    border:2px solid #C8A96A;
}

.option-card img{
    width:100%;
    height:260px;
    object-fit:cover;
}

.option-card-body{
    padding:22px;
}

.option-card-body h4{
    font-size:22px;
    font-weight:800;
    color:#0E1621;
}

.option-card-body p{
    color:#777;
    margin-top:10px;
    font-size:15px;
    line-height:1.7;
}

.leather-card{
    background:#fff;
    border-radius:20px;
    padding:30px;
    text-align:center;
    cursor:pointer;
    transition:.35s;
    border:2px solid transparent;
    height:100%;
    box-shadow:0 10px 25px rgba(0,0,0,.06);
}

.leather-card:hover{
    transform:translateY(-8px);
    border-color:#C8A96A;
}

.leather-card.active{
    border-color:#C8A96A;
    background:#fffdf8;
}

.leather-icon{
    width:90px;
    height:90px;
    border-radius:50%;
    background:#f8f3e7;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:auto;
    font-size:38px;
}

.leather-card h5{
    margin-top:22px;
    font-size:22px;
    font-weight:800;
}

.leather-card span{
    color:#777;
    display:block;
    margin-top:10px;
}

.next-btn{
    background:linear-gradient(135deg,#C8A96A,#E6CF8D);
    border:none;
    padding:16px 50px;
    border-radius:50px;
    font-weight:800;
    margin-top:40px;
    transition:.35s;
}

.next-btn:hover{
    transform:translateY(-4px);
}
</style>


<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<h2 class="section-title">
Choose Your Jacket Style
</h2>

<p class="section-subtitle">
Select a style that matches your personality and brand.
</p>

</div>


<div class="row g-4">

<div class="col-lg-4">

<div class="option-card active">

<img src="{{ asset('images/designer/biker.jpg') }}">

<div class="option-card-body">

<h4>Biker Jacket</h4>

<p>
Timeless premium biker design crafted for luxury fashion.
</p>

</div>

</div>

</div>


<div class="col-lg-4">

<div class="option-card">

<img src="{{ asset('images/jacket15.jpg') }}">

<div class="option-card-body">

<h4>Bomber Jacket</h4>

<p>
Classic bomber silhouette with modern leather craftsmanship.
</p>

</div>

</div>

</div>


<div class="col-lg-4">

<div class="option-card">

<img src="{{ asset('images/jacket7.jpg') }}">

<div class="option-card-body">

<h4>Cafe Racer</h4>

<p>
Minimal, elegant and crafted for premium everyday wear.
</p>

</div>

</div>

</div>

</div>

</div>

</section>




<section class="py-5 bg-white">

<div class="container">

<div class="text-center mb-5">

<h2 class="section-title">
Select Premium Leather
</h2>

<p class="section-subtitle">
Every jacket starts with genuine premium leather.
</p>

</div>


<div class="row g-4">

<div class="col-lg-3">

<div class="leather-card active">

<div class="leather-icon">
🐄
</div>

<h5>Cow Leather</h5>

<span>Strong, durable & luxurious.</span>

</div>

</div>



<div class="col-lg-3">

<div class="leather-card">

<div class="leather-icon">
🐑
</div>

<h5>Sheep Leather</h5>

<span>Ultra soft with premium comfort.</span>

</div>

</div>



<div class="col-lg-3">

<div class="leather-card">

<div class="leather-icon">
🐃
</div>

<h5>Buffalo Leather</h5>

<span>Heavy duty luxury leather.</span>

</div>

</div>



<div class="col-lg-3">

<div class="leather-card">

<div class="leather-icon">
🐐
</div>

<h5>Goat Leather</h5>

<span>Lightweight and flexible.</span>

</div>

</div>

</div>


<div class="text-center">

<button class="next-btn">

Continue →

</button>

</div>

</div>

</section>

{{-- ===========================}}
PART 3 STARTS HERE
{{-- ===========================
PART 3 : COLORS + HARDWARE + LIVE PREVIEW
=========================== --}}

<style>

.color-box{
    width:65px;
    height:65px;
    border-radius:50%;
    cursor:pointer;
    transition:.35s;
    border:4px solid #fff;
    box-shadow:0 10px 20px rgba(0,0,0,.08);
}

.color-box:hover{
    transform:scale(1.12);
}

.color-box.active{
    outline:3px solid #C8A96A;
}

.hardware-card{
    background:#fff;
    border-radius:18px;
    padding:25px;
    text-align:center;
    transition:.35s;
    cursor:pointer;
    border:2px solid transparent;
    box-shadow:0 10px 25px rgba(0,0,0,.06);
}

.hardware-card:hover{
    border-color:#C8A96A;
    transform:translateY(-6px);
}

.hardware-circle{
    width:75px;
    height:75px;
    border-radius:50%;
    margin:auto;
}

.preview-card{
    background:#fff;
    border-radius:25px;
    padding:40px;
    box-shadow:0 25px 60px rgba(0,0,0,.08);
}

.preview-card img{
    width:100%;
    transition:.4s;
}

.summary-box{
    background:#fff;
    border-radius:22px;
    padding:30px;
    box-shadow:0 15px 35px rgba(0,0,0,.08);
}

.summary-box h3{
    font-weight:900;
    color:#0E1621;
}

.summary-row{
    display:flex;
    justify-content:space-between;
    padding:14px 0;
    border-bottom:1px solid #eee;
}

.price{
    font-size:38px;
    font-weight:900;
    color:#C8A96A;
}

.quote-btn{
    width:100%;
    border:none;
    border-radius:50px;
    padding:16px;
    background:linear-gradient(135deg,#C8A96A,#E6CF8D);
    font-weight:800;
    margin-top:25px;
}

</style>

<section class="py-5">

<div class="container">

<div class="row">

<div class="col-lg-7">

<h2 class="section-title mb-4">
Choose Jacket Color
</h2>

<div class="d-flex gap-4 flex-wrap mb-5">

<div class="color-box active" style="background:#111;"></div>

<div class="color-box" style="background:#5A3B1A;"></div>

<div class="color-box" style="background:#B68A45;"></div>

<div class="color-box" style="background:#FFFFFF;border:1px solid #ddd;"></div>

<div class="color-box" style="background:#6A1B1B;"></div>

<div class="color-box" style="background:#18345C;"></div>

</div>


<h2 class="section-title mb-4">
Choose Hardware
</h2>

<div class="row g-4 mb-5">

<div class="col-md-4">

<div class="hardware-card">

<div class="hardware-circle"
style="background:linear-gradient(135deg,#E5C76B,#B88B27);">
</div>

<h5 class="mt-4 fw-bold">
Gold Hardware
</h5>

</div>

</div>


<div class="col-md-4">

<div class="hardware-card">

<div class="hardware-circle"
style="background:linear-gradient(135deg,#E5E5E5,#8E8E8E);">
</div>

<h5 class="mt-4 fw-bold">
Silver Hardware
</h5>

</div>

</div>


<div class="col-md-4">

<div class="hardware-card">

<div class="hardware-circle"
style="background:#111;">
</div>

<h5 class="mt-4 fw-bold">
Matte Black
</h5>

</div>

</div>

</div>

<div class="preview-card">

<h3 class="fw-bold mb-4">
Live Preview
</h3>
<img src="{{ asset('images/hero.png') }}"
     alt="Hero"
     style="width:400px;height:auto;border:3px solid red;">

</div>

</div>


<div class="col-lg-5">

<div class="summary-box">

<h3>
Design Summary
</h3>

<div class="summary-row">

<span>Style</span>

<b>Biker Jacket</b>

</div>

<div class="summary-row">

<span>Leather</span>

<b>Cow Leather</b>

</div>

<div class="summary-row">

<span>Color</span>

<b>Classic Black</b>

</div>

<div class="summary-row">

<span>Hardware</span>

<b>Gold</b>

</div>

<div class="summary-row">

<span>Size</span>

<b>Medium</b>

</div>

<div class="summary-row">

<span>Estimated Price</span>

</div>

<div class="price">

$289

</div>

<button class="quote-btn">

Request Wholesale Quote

</button>

</div>

</div>

</div>

</div>

</section>

{{-- ===========================
PART 4 STARTS HERE
=========================== --}}
{{-- ===========================
PART 4 : FINAL CUSTOMIZATION
=========================== --}}

<style>

.final-card{
    background:#fff;
    border-radius:25px;
    padding:35px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.upload-box{
    border:2px dashed #C8A96A;
    border-radius:20px;
    padding:40px;
    text-align:center;
    transition:.35s;
    cursor:pointer;
}

.upload-box:hover{
    background:#fffaf0;
}

.ai-box{
    background:linear-gradient(135deg,#FFF8E8,#FFFDF8);
    border-left:5px solid #C8A96A;
    border-radius:18px;
    padding:25px;
}

.ai-box h5{
    font-weight:800;
}

.finish-btn{
    background:linear-gradient(135deg,#C8A96A,#E9D39A);
    border:none;
    color:#111;
    padding:18px 55px;
    border-radius:50px;
    font-weight:800;
    transition:.35s;
}

.finish-btn:hover{
    transform:translateY(-4px);
    box-shadow:0 20px 40px rgba(0,0,0,.15);
}

</style>


<section class="py-5">

<div class="container">

<div class="row g-5">

<div class="col-lg-6">

<div class="final-card">

<h2 class="section-title mb-4">

Personalization

</h2>

<div class="mb-4">

<label class="fw-bold mb-2">

Your Name / Brand

</label>

<input
type="text"
class="form-control form-control-lg"
placeholder="LEGACY LEATHER">

</div>


<div class="mb-4">

<label class="fw-bold mb-2">

Embroidery Text

</label>

<input
type="text"
class="form-control form-control-lg"
placeholder="Premium Since 2026">

</div>


<div class="upload-box">

<h5>

Upload Your Logo

</h5>

<p class="text-muted">

PNG • SVG • AI

</p>

<input
type="file"
class="form-control mt-3">

</div>

</div>

</div>


<div class="col-lg-6">

<div class="ai-box mb-4">

<h5>

✨ AI Design Recommendation

</h5>

<p>

Black Cow Leather with Gold Hardware
is our most luxurious combination for
fashion brands and premium collections.

</p>

</div>


<div class="summary-box">

<h3>

Final Order

</h3>

<div class="summary-row">

<span>Estimated Production</span>

<b>12 Days</b>

</div>

<div class="summary-row">

<span>Minimum Order</span>

<b>50 Pieces</b>

</div>

<div class="summary-row">

<span>Shipping</span>

<b>Worldwide</b>

</div>

<div class="summary-row">

<span>OEM Available</span>

<b>Yes</b>

</div>

<div class="mt-4">

<button class="finish-btn w-100">

Request Wholesale Quote

</button>

</div>

</div>

</div>

</div>

</div>

</section>


<section class="py-5 text-center">

<div class="container">

<h2 class="section-title">

Luxury Begins With Your Design

</h2>

<p class="section-subtitle">

Create your custom leather jacket today and let
Legacy Leather manufacture it with premium craftsmanship.

</p>

<a href="{{ route('quote-builder') }}" class="finish-btn">

Start Your Project

</a>

</div>

</section>


<script>

document.querySelectorAll(".color-box").forEach(box=>{

box.onclick=function(){

document.querySelectorAll(".color-box")
.forEach(x=>x.classList.remove("active"));

this.classList.add("active");

}

});


document.querySelectorAll(".option-card").forEach(card=>{

card.onclick=function(){

document.querySelectorAll(".option-card")
.forEach(x=>x.classList.remove("active"));

this.classList.add("active");

}

});


document.querySelectorAll(".leather-card").forEach(card=>{

card.onclick=function(){

document.querySelectorAll(".leather-card")
.forEach(x=>x.classList.remove("active"));

this.classList.add("active");

}

});


document.querySelectorAll(".hardware-card").forEach(card=>{

card.onclick=function(){

document.querySelectorAll(".hardware-card")
.forEach(x=>x.style.borderColor="transparent");

this.style.borderColor="#C8A96A";

}

});

</script>

@endsection