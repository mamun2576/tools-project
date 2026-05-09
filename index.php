<?php include "includes/header.php"; ?>

<div style="
--bg:#050816;
--card:rgba(255,255,255,0.04);
--border:rgba(255,255,255,0.08);
--text:#e5e7eb;
--muted:#94a3b8;
--primary:#3b82f6;

font-family:ui-sans-serif,system-ui,Inter,Arial;
background:var(--bg);
color:var(--text);
line-height:1.6;
">

<!-- HERO -->
<section style="
padding:140px 0 70px;
text-align:center;
background:radial-gradient(circle at top,#0b1533,transparent 60%);
">

<h1 style="
font-size:60px;
line-height:1.05;
margin:0;
letter-spacing:-1px;
font-weight:800;
">
All-in-One <span style="color:var(--primary)">SaaS Tools</span>
</h1>

<p style="
color:var(--muted);
max-width:680px;
margin:22px auto;
font-size:18px;
">
Fast calculators, converters, PDF tools & developer utilities.
No signup. Instant results. Built for productivity.
</p>

<a href="#tools" style="
display:inline-block;
background:var(--primary);
padding:14px 28px;
border-radius:14px;
color:white;
text-decoration:none;
font-weight:600;
transition:0.3s;
">
Explore Tools
</a>

</section>

<!-- SEARCH -->
<section style="padding:10px 0 50px;text-align:center;">

<input placeholder="Search tools..."
style="
width:90%;
max-width:720px;
height:58px;
border-radius:16px;
border:1px solid var(--border);
background:rgba(255,255,255,0.03);
color:white;
padding:0 18px;
outline:none;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
">
</section>

<!-- CATEGORIES -->
<section id="tools" style="padding:90px 0;background:rgba(255,255,255,0.02);">

<div style="width:92%;max-width:1200px;margin:auto;">

<h2 style="font-size:34px;margin-bottom:30px;">
Tool Categories
</h2>

<div style="
display:grid;
grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
gap:18px;
">

<!-- CARD -->
<div style="
padding:26px;
background:var(--card);
border:1px solid var(--border);
border-radius:18px;
transition:0.3s;
cursor:pointer;
"
onmouseover="this.style.transform='translateY(-6px)'"
onmouseout="this.style.transform='translateY(0)'"
>
🧮 <b>Calculators</b>
<p style="color:var(--muted);">Finance & health tools</p>
</div>

<div style="
padding:26px;
background:var(--card);
border:1px solid var(--border);
border-radius:18px;
transition:0.3s;
cursor:pointer;
"
onmouseover="this.style.transform='translateY(-6px)'"
onmouseout="this.style.transform='translateY(0)'"
>
💱 <b>Converters</b>
<p style="color:var(--muted);">Currency & units</p>
</div>

<div style="
padding:26px;
background:var(--card);
border:1px solid var(--border);
border-radius:18px;
transition:0.3s;
cursor:pointer;
"
onmouseover="this.style.transform='translateY(-6px)'"
onmouseout="this.style.transform='translateY(0)'"
>
📄 <b>PDF Tools</b>
<p style="color:var(--muted);">Compress & convert</p>
</div>

<div style="
padding:26px;
background:var(--card);
border:1px solid var(--border);
border-radius:18px;
transition:0.3s;
cursor:pointer;
"
onmouseover="this.style.transform='translateY(-6px)'"
onmouseout="this.style.transform='translateY(0)'"
>
💻 <b>Developer Tools</b>
<p style="color:var(--muted);">JSON, Base64 etc</p>
</div>

</div>

</div>

</section>

<!-- POPULAR -->
<section style="padding:80px 0;">

<div style="width:92%;max-width:1200px;margin:auto;">

<h2 style="font-size:34px;margin-bottom:20px;">
Popular Tools
</h2>

<div style="
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:14px;
">

<!-- AGE -->
<a href="tools/calculator/age-calculator.php" style="
text-decoration:none;
color:inherit;
padding:20px;
background:var(--card);
border-radius:14px;
border:1px solid var(--border);
display:block;
transition:0.3s;
"
onmouseover="this.style.transform='translateY(-6px)'"
onmouseout="this.style.transform='translateY(0)'"
>
Age Calculator
</a>

<!-- BMI -->
<a href="tools/calculator/bmi-calculator.php" style="
text-decoration:none;
color:inherit;
padding:20px;
background:var(--card);
border-radius:14px;
border:1px solid var(--border);
display:block;
transition:0.3s;
"
onmouseover="this.style.transform='translateY(-6px)'"
onmouseout="this.style.transform='translateY(0)'"
>
BMI Calculator
</a>

<!-- EMI -->
<a href="tools/calculator/emi-calculator.php" style="
text-decoration:none;
color:inherit;
padding:20px;
background:var(--card);
border-radius:14px;
border:1px solid var(--border);
display:block;
transition:0.3s;
"
onmouseover="this.style.transform='translateY(-6px)'"
onmouseout="this.style.transform='translateY(0)'"
>
EMI Calculator
</a>

<!-- CURRENCY -->
<a href="tools/converter/currency-converter.php" style="
text-decoration:none;
color:inherit;
padding:20px;
background:var(--card);
border-radius:14px;
border:1px solid var(--border);
display:block;
transition:0.3s;
"
onmouseover="this.style.transform='translateY(-6px)'"
onmouseout="this.style.transform='translateY(0)'"
>
Currency Converter
</a>

</div>

</div>

</section>

<!-- WHY -->
<section style="padding:90px 0;background:rgba(34,197,94,0.04);">

<div style="width:92%;max-width:1200px;margin:auto;">

<div style="
display:grid;
grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
gap:18px;
">

<div style="padding:24px;background:var(--card);border-radius:16px;">
⚡ Instant Results
</div>

<div style="padding:24px;background:var(--card);border-radius:16px;">
🔒 Privacy Safe
</div>

<div style="padding:24px;background:var(--card);border-radius:16px;">
📱 Mobile Friendly
</div>

<div style="padding:24px;background:var(--card);border-radius:16px;">
🆓 100% Free
</div>

</div>

</div>

</section>

<!-- BLOG -->
<section style="padding:100px 0;background:rgba(255,255,255,0.02);">

<div style="width:92%;max-width:1200px;margin:auto;">

<h2 style="font-size:34px;margin-bottom:10px;">
Latest Blog
</h2>

<p style="color:var(--muted);margin-bottom:35px;">
Learn productivity tips & tool usage guides
</p>

<div style="
display:grid;
grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:18px;
">

<!-- BLOG CARD -->
<div style="
padding:26px;
background:var(--card);
border:1px solid var(--border);
border-radius:18px;
transition:0.3s;
"
onmouseover="this.style.transform='translateY(-6px)'"
onmouseout="this.style.transform='translateY(0)'">

<h3>How to Calculate EMI</h3>
<p style="color:var(--muted);font-size:14px;">
Understand loan payment formula easily.
</p>

<a href="#" style="
display:inline-block;
margin-top:10px;
color:var(--primary);
text-decoration:none;
font-weight:600;
">
Read More →
</a>

</div>

<!-- BLOG CARD -->
<div style="
padding:26px;
background:var(--card);
border:1px solid var(--border);
border-radius:18px;
transition:0.3s;
"
onmouseover="this.style.transform='translateY(-6px)'"
onmouseout="this.style.transform='translateY(0)'">

<h3>PDF Compression Tips</h3>
<p style="color:var(--muted);font-size:14px;">
Reduce file size without losing quality.
</p>

<a href="#" style="display:inline-block;margin-top:10px;color:var(--primary);text-decoration:none;font-weight:600;">
Read More →
</a>

</div>

<!-- BLOG CARD -->
<div style="
padding:26px;
background:var(--card);
border:1px solid var(--border);
border-radius:18px;
transition:0.3s;
"
onmouseover="this.style.transform='translateY(-6px)'"
onmouseout="this.style.transform='translateY(0)'">

<h3>BMI Explained</h3>
<p style="color:var(--muted);font-size:14px;">
Health metric calculation guide.
</p>

<a href="#" style="display:inline-block;margin-top:10px;color:var(--primary);text-decoration:none;font-weight:600;">
Read More →
</a>

</div>

</div>

</div>

</section>



<?php include "includes/footer.php"; ?>