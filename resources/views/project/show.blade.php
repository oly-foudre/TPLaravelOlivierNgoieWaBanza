<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>{{ $project->title }}</title>

<style>
/* ===== BASE ===== */
body{
margin:0;
font-family:Arial;
background:#0f0f0f;
color:white;
}

.dark-circuit-wrapper{
min-height:100vh;
padding:20px;
}

/* ===== BUTTON RETOUR ===== */
button{
display:flex;
align-items:center;
gap:8px;
padding:10px 15px;
border:none;
cursor:pointer;
background:#132A41;
color:white;
border-radius:8px;
margin-bottom:20px;
}

button:hover{
background:#1d3f63;
}

/* ===== CAROUSEL ===== */
.car-sec{
max-width:1000px;
margin:auto;
}

.img-container{
display:none;
position:relative;
}

.img-container.active{
display:block;
}

.img-container img{
width:100%;
border-radius:10px;
}

/* points */
.points{
text-align:center;
margin-top:10px;
}

.pt{
display:inline-block;
width:12px;
height:12px;
background:#555;
border-radius:50%;
margin:0 5px;
cursor:pointer;
}

.pt.active{
background:#fff;
}

/* ===== GRID INFO ===== */
.project_tools{
margin-top:40px;
text-align:center;
}

.tools_title{
font-size:30px;
margin-bottom:20px;
color:#FFED29;
}

.tools_grid{
display:flex;
gap:20px;
justify-content:center;
flex-wrap:wrap;
}

.tool_card{
background:#132A41;
padding:20px;
border-radius:10px;
width:250px;
}

.tool_card h3{
color:#FFED29;
margin-bottom:10px;
}

/* ===== BUTTON LIVE ===== */
.live-btn{
margin-top:20px;
padding:12px 20px;
background:#EF0806;
border:none;
border-radius:8px;
cursor:pointer;
color:white;
}

.live-btn:hover{
opacity:0.8;
}
</style>

</head>

<body>

<div class="dark-circuit-wrapper">

<!-- RETOUR -->
<a href="/projet">
    <button>⬅ Retour</button>
</a>

<!-- CAROUSEL -->
<section class="car-sec">

<div class="img-container active">
@if($project->carousel_1)
<img src="{{ asset('uploads/' . $project->carousel_1) }}">
@endif
</div>

<div class="img-container">
@if($project->carousel_2)
<img src="{{ asset('uploads/' . $project->carousel_2) }}">
@endif
</div>

<div class="img-container">
@if($project->carousel_3)
<img src="{{ asset('uploads/' . $project->carousel_3) }}">
@endif
</div>

<div class="points">
<span class="pt active" onclick="showSlide(0)"></span>
<span class="pt" onclick="showSlide(1)"></span>
<span class="pt" onclick="showSlide(2)"></span>
</div>

</section>

<!-- INFO -->
<section class="project_tools">

<h2 class="tools_title">{{ $project->title }}</h2>

<div class="tools_grid">

<div class="tool_card">
<h3>Description</h3>
<p>{{ $project->description }}</p>
</div>

<div class="tool_card">
<h3>Technologies</h3>
<p>{{ $project->tools }}</p>
</div>

<div class="tool_card">
<h3>Status</h3>
<p>
@if($project->status == 'valide')
✅ Validé
@else
⏳ En cours
@endif
</p>
</div>

</div>

@if($project->live_demo)
<a href="{{ $project->live_demo }}" target="_blank">
<button class="live-btn">Live Demo</button>
</a>
@endif

</section>

</div>

<script>
let current = 0;

function showSlide(index){
const slides = document.querySelectorAll(".img-container");
const dots = document.querySelectorAll(".pt");

slides.forEach((s,i)=>{
s.classList.remove("active");
dots[i].classList.remove("active");
});

slides[index].classList.add("active");
dots[index].classList.add("active");

current = index;
}
</script>

</body>
</html>