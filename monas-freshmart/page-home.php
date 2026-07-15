<?php
/*
Template Name: Mona - Home
*/

// Real, server-side login gate — cannot be bypassed from the browser.
if ( ! is_user_logged_in() ) {
	wp_redirect( home_url( '/login/' ) );
	exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mona's FreshMart — Smarter Shopping. Fresher Living.</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
/* ============ TOKENS ============ */
:root{
  --cream:#FBF8F1;
  --white:#FFFFFF;
  --ink:#122A1C;
  --ink-soft:#54695D;
  --green-900:#0E3A22;
  --green-700:#166534;
  --green-600:#1E8449;
  --green-500:#2FA35C;
  --green-100:#E7F2E8;
  --green-050:#F2F8F1;
  --orange-600:#F0620B;
  --orange-500:#FF7A1A;
  --orange-100:#FFE7D2;
  --line:#E7E1D2;
  --shadow: 0 10px 30px -12px rgba(18,42,28,.18);
  --shadow-lg: 0 24px 60px -20px rgba(18,42,28,.28);
  --radius: 18px;
  --radius-sm: 10px;
  --ff-display:'Fraunces', serif;
  --ff-body:'Plus Jakarta Sans', sans-serif;
  --ff-mono:'Space Mono', monospace;
}
*{box-sizing:border-box; margin:0; padding:0;}
html{scroll-behavior:smooth;}
body{
  font-family:var(--ff-body);
  color:var(--ink);
  background:var(--cream);
  -webkit-font-smoothing:antialiased;
  overflow-x:hidden;
}
img{max-width:100%; display:block;}
a{color:inherit; text-decoration:none;}
button{font-family:inherit; cursor:pointer; border:none; background:none;}
input,select,textarea{font-family:inherit; font-size:1rem;}
ul{list-style:none;}
h1,h2,h3,h4{font-family:var(--ff-display); font-weight:600; line-height:1.08; letter-spacing:-.01em;}
.container{width:100%; max-width:1240px; margin:0 auto; padding:0 24px;}
::selection{background:var(--orange-100); color:var(--green-900);}
:focus-visible{outline:3px solid var(--orange-500); outline-offset:2px; border-radius:4px;}

@media (prefers-reduced-motion: reduce){
  *{animation-duration:.01ms !important; animation-iteration-count:1 !important; transition-duration:.01ms !important; scroll-behavior:auto !important;}
}

/* ============ SPLASH LOADER ============ */
#splash{
  position:fixed; inset:0; z-index:9999; background:var(--green-900);
  display:flex; align-items:center; justify-content:center; flex-direction:column; gap:18px;
  transition:opacity .6s ease, visibility .6s ease;
}
#splash.hide{opacity:0; visibility:hidden; pointer-events:none;}
.splash-mark{
  font-family:var(--ff-display); font-weight:600; font-size:2.6rem; color:var(--white);
  display:flex; align-items:center; gap:10px;
}
.splash-mark .dot{width:12px; height:12px; border-radius:50%; background:var(--orange-500); animation:pulse 1s ease-in-out infinite;}
@keyframes pulse{0%,100%{transform:scale(1); opacity:1;} 50%{transform:scale(1.5); opacity:.5;}}
.splash-bar{width:180px; height:3px; background:rgba(255,255,255,.18); border-radius:3px; overflow:hidden;}
.splash-bar span{display:block; height:100%; width:40%; background:var(--orange-500); animation:load 1.1s ease-in-out infinite;}
@keyframes load{0%{transform:translateX(-100%);} 100%{transform:translateX(350%);}}

/* ============ BUTTONS ============ */
.btn{
  display:inline-flex; align-items:center; justify-content:center; gap:8px;
  padding:14px 26px; border-radius:100px; font-weight:700; font-size:.95rem;
  transition:transform .25s ease, box-shadow .25s ease, background .25s ease;
  white-space:nowrap;
}
.btn-primary{background:var(--orange-600); color:var(--white); box-shadow:0 10px 24px -8px rgba(240,98,11,.55);}
.btn-primary:hover{transform:translateY(-2px); box-shadow:0 16px 30px -10px rgba(240,98,11,.6);}
.btn-dark{background:var(--green-900); color:var(--white);}
.btn-dark:hover{background:var(--green-700); transform:translateY(-2px);}
.btn-outline{background:transparent; border:1.5px solid var(--ink); color:var(--ink);}
.btn-outline:hover{background:var(--ink); color:var(--white);}
.btn-ghost{background:var(--green-100); color:var(--green-900);}
.btn-ghost:hover{background:var(--green-500); color:var(--white);}
.btn-sm{padding:9px 18px; font-size:.82rem;}
.btn-block{width:100%;}
.btn:disabled{opacity:.5; cursor:not-allowed; transform:none !important;}

/* ============ STAMP (signature element) ============ */
.stamp{
  font-family:var(--ff-mono); font-size:.68rem; font-weight:700; letter-spacing:.04em;
  border:1.5px dashed currentColor; border-radius:50%;
  width:64px; height:64px; display:flex; align-items:center; justify-content:center;
  text-align:center; line-height:1.15; text-transform:uppercase; transform:rotate(-8deg);
  flex-shrink:0;
}
.stamp.orange{color:var(--orange-600);}
.stamp.green{color:var(--green-600);}

/* ============ HEADER ============ */
#site-header{
  position:sticky; top:0; z-index:500; background:rgba(251,248,241,.86);
  backdrop-filter:blur(14px); -webkit-backdrop-filter:blur(14px);
  border-bottom:1px solid var(--line); transition:box-shadow .3s ease, padding .3s ease;
}
#site-header.scrolled{box-shadow:0 6px 24px -12px rgba(18,42,28,.2);}
.header-inner{display:flex; align-items:center; gap:28px; padding:16px 24px;}
.logo{display:flex; align-items:center; gap:10px; font-family:var(--ff-display); font-weight:700; font-size:1.5rem; color:var(--green-900); flex-shrink:0;}
.logo-badge{width:38px; height:38px; border-radius:11px; background:linear-gradient(145deg,var(--green-500),var(--green-700)); display:flex; align-items:center; justify-content:center; color:#fff; font-size:1.15rem;}
.logo small{display:block; font-family:var(--ff-mono); font-size:.6rem; letter-spacing:.08em; color:var(--orange-600); font-weight:700;}
.main-nav{display:flex; gap:6px; flex:1;}
.main-nav a{padding:10px 14px; border-radius:100px; font-weight:600; font-size:.92rem; color:var(--ink-soft); transition:.2s;}
.main-nav a:hover,.main-nav a.active{background:var(--green-100); color:var(--green-900);}
.header-search{
  flex:1; max-width:320px; display:flex; align-items:center; gap:8px;
  background:var(--white); border:1.5px solid var(--line); border-radius:100px; padding:9px 16px;
  transition:border-color .2s;
}
.header-search:focus-within{border-color:var(--green-500);}
.header-search input{border:none; outline:none; background:none; width:100%; font-size:.88rem;}
.header-actions{display:flex; align-items:center; gap:8px; flex-shrink:0;}
.icon-btn{
  position:relative; width:44px; height:44px; border-radius:50%; display:flex; align-items:center; justify-content:center;
  color:var(--ink); transition:.2s; flex-shrink:0;
}
.icon-btn:hover{background:var(--green-100);}
.cart-count{
  position:absolute; top:2px; right:2px; background:var(--orange-600); color:#fff; font-family:var(--ff-mono);
  font-size:.62rem; font-weight:700; min-width:18px; height:18px; border-radius:50%; display:flex; align-items:center; justify-content:center; padding:0 3px;
}
.burger{display:none;}
.delivery-pill{
  display:flex; align-items:center; gap:8px; background:var(--green-050); border:1px solid var(--green-100);
  padding:7px 14px; border-radius:100px; font-size:.78rem; font-weight:600; color:var(--green-700); flex-shrink:0;
}
.delivery-pill .dot{width:7px; height:7px; border-radius:50%; background:var(--green-500); animation:pulse 1.4s infinite;}

/* ============ SECTION SCAFFOLD ============ */
.page{display:none;}
.page.active{display:block; animation:fadein .5s ease;}
@keyframes fadein{from{opacity:0; transform:translateY(8px);} to{opacity:1; transform:translateY(0);}}
section{padding:72px 0;}
.section-head{display:flex; align-items:flex-end; justify-content:space-between; gap:20px; margin-bottom:34px; flex-wrap:wrap;}
.eyebrow{font-family:var(--ff-mono); font-size:.72rem; letter-spacing:.12em; text-transform:uppercase; color:var(--orange-600); font-weight:700; display:flex; align-items:center; gap:8px; margin-bottom:10px;}
.eyebrow::before{content:''; width:20px; height:2px; background:var(--orange-600);}
.section-head h2{font-size:clamp(1.6rem,3vw,2.4rem); color:var(--green-900);}
.section-head p{color:var(--ink-soft); max-width:460px; margin-top:6px;}
.reveal{opacity:0; transform:translateY(24px); transition:opacity .7s ease, transform .7s ease;}
.reveal.in{opacity:1; transform:none;}

/* ============ HERO ============ */
.hero{position:relative; min-height:92vh; display:flex; align-items:center; overflow:hidden; padding:140px 0 80px;}
.hero-bg{position:absolute; inset:0; z-index:0;}
.hero-bg img{
  position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:0;
  animation:kenburns 24s infinite;
}
.hero-bg img:nth-child(1){animation-delay:0s;}
.hero-bg img:nth-child(2){animation-delay:6s;}
.hero-bg img:nth-child(3){animation-delay:12s;}
.hero-bg img:nth-child(4){animation-delay:18s;}
@keyframes kenburns{
  0%{opacity:0; transform:scale(1.08);}
  4%{opacity:1;}
  22%{opacity:1; transform:scale(1.16);}
  26%{opacity:0;}
  100%{opacity:0;}
}
.hero-overlay{position:absolute; inset:0; background:linear-gradient(180deg,rgba(14,58,34,.72) 0%,rgba(14,58,34,.82) 55%,rgba(14,58,34,.94) 100%); z-index:1;}
.hero-content{position:relative; z-index:2; color:#fff; max-width:760px;}
.hero-content .eyebrow{color:var(--orange-500);}
.hero-content .eyebrow::before{background:var(--orange-500);}
.hero-content h1{font-size:clamp(2.4rem,5.6vw,4.4rem); color:#fff; margin-bottom:18px;}
.hero-content h1 em{font-style:normal; color:var(--orange-500);}
.hero-content p.lead{font-size:1.15rem; color:rgba(255,255,255,.86); max-width:520px; margin-bottom:34px;}
.hero-search{
  display:flex; gap:10px; background:#fff; padding:8px; border-radius:100px; max-width:560px; box-shadow:var(--shadow-lg); margin-bottom:24px;
}
.hero-search input{flex:1; border:none; outline:none; padding:12px 18px; border-radius:100px; font-size:.98rem;}
.hero-ctas{display:flex; gap:14px; flex-wrap:wrap; margin-bottom:38px;}
.hero-stats{display:flex; gap:34px; flex-wrap:wrap;}
.hero-stats div strong{display:block; font-family:var(--ff-display); font-size:1.7rem; color:#fff;}
.hero-stats div span{font-size:.78rem; color:rgba(255,255,255,.7); font-family:var(--ff-mono);}

/* live ticker */
.ticker-wrap{position:relative; z-index:2; margin-top:52px; border-top:1px solid rgba(255,255,255,.18); padding-top:18px;}
.ticker{display:flex; align-items:center; gap:10px; color:rgba(255,255,255,.85); font-size:.85rem;}
.ticker .live-dot{width:8px; height:8px; border-radius:50%; background:#4ADE80; animation:pulse 1.2s infinite; flex-shrink:0;}
#ticker-text{font-family:var(--ff-mono); font-size:.8rem;}

/* ============ CATEGORY GRID ============ */
.cat-grid{display:grid; grid-template-columns:repeat(4,1fr); gap:18px;}
.cat-card{
  background:var(--white); border:1px solid var(--line); border-radius:var(--radius); padding:22px 16px; text-align:center;
  transition:transform .3s ease, box-shadow .3s ease, border-color .3s ease; cursor:pointer;
}
.cat-card:hover{transform:translateY(-6px); box-shadow:var(--shadow); border-color:var(--green-500);}
.cat-icon{width:64px; height:64px; margin:0 auto 14px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.8rem;}
.cat-card h4{font-size:.98rem; font-family:var(--ff-body); font-weight:700; margin-bottom:4px;}
.cat-card span{font-size:.76rem; color:var(--ink-soft);}

/* ============ PRODUCT CARD ============ */
.product-row{display:flex; gap:20px; overflow-x:auto; padding-bottom:10px; scroll-snap-type:x mandatory;}
.product-row::-webkit-scrollbar{height:6px;}
.product-row::-webkit-scrollbar-thumb{background:var(--line); border-radius:10px;}
.product-row .product-card{scroll-snap-align:start; flex:0 0 250px;}
.product-grid{display:grid; grid-template-columns:repeat(4,1fr); gap:20px;}
.product-card{
  background:var(--white); border:1px solid var(--line); border-radius:var(--radius); overflow:hidden; position:relative;
  display:flex; flex-direction:column; transition:transform .3s ease, box-shadow .3s ease;
}
.product-card:hover{transform:translateY(-5px); box-shadow:var(--shadow);}
.product-thumb{position:relative; aspect-ratio:1/1; overflow:hidden; background:var(--green-050); cursor:pointer;}
.product-thumb img{width:100%; height:100%; object-fit:cover; transition:transform .5s ease;}
.product-card:hover .product-thumb img{transform:scale(1.08);}
.badge{position:absolute; top:10px; left:10px; background:var(--green-600); color:#fff; font-size:.66rem; font-weight:700; padding:5px 10px; border-radius:100px; font-family:var(--ff-mono); text-transform:uppercase; letter-spacing:.02em; z-index:2;}
.badge.discount{background:var(--orange-600); left:auto; right:10px;}
.badge.out{background:#8a8a8a;}
.wish-btn{position:absolute; bottom:10px; right:10px; width:34px; height:34px; border-radius:50%; background:rgba(255,255,255,.92); display:flex; align-items:center; justify-content:center; z-index:2; transition:.2s;}
.wish-btn:hover{background:#fff; transform:scale(1.1);}
.wish-btn.active svg{fill:var(--orange-600); stroke:var(--orange-600);}
.product-body{padding:16px; display:flex; flex-direction:column; gap:6px; flex:1;}
.product-cat-label{font-family:var(--ff-mono); font-size:.65rem; text-transform:uppercase; letter-spacing:.06em; color:var(--green-600); font-weight:700;}
.product-name{font-weight:700; font-size:.98rem; cursor:pointer; line-height:1.3;}
.product-name:hover{color:var(--green-700);}
.product-unit{font-size:.76rem; color:var(--ink-soft);}
.rating-row{display:flex; align-items:center; gap:6px; font-size:.78rem;}
.stars{color:var(--orange-500); letter-spacing:1px;}
.price-row{display:flex; align-items:baseline; gap:8px; margin-top:4px; font-family:var(--ff-mono);}
.price-now{font-size:1.15rem; font-weight:700; color:var(--green-900);}
.price-mrp{font-size:.82rem; color:#a3a09a; text-decoration:line-through;}
.stock-note{font-size:.72rem; color:var(--orange-600); font-weight:700;}
.add-btn{
  margin-top:8px; display:flex; align-items:center; justify-content:center; gap:8px; padding:11px; border-radius:100px;
  background:var(--green-900); color:#fff; font-weight:700; font-size:.85rem; transition:.25s;
}
.add-btn:hover{background:var(--orange-600);}
.qty-stepper{display:flex; align-items:center; justify-content:space-between; background:var(--green-900); border-radius:100px; padding:4px; margin-top:8px;}
.qty-stepper button{width:30px; height:30px; border-radius:50%; background:rgba(255,255,255,.15); color:#fff; font-size:1rem; font-weight:700;}
.qty-stepper button:hover{background:var(--orange-600);}
.qty-stepper span{color:#fff; font-family:var(--ff-mono); font-weight:700;}

/* Flash deals */
.flash-strip{background:var(--green-900); border-radius:24px; padding:36px; color:#fff; position:relative; overflow:hidden;}
.flash-strip::before{content:''; position:absolute; width:340px; height:340px; background:radial-gradient(circle,rgba(255,122,26,.35),transparent 70%); top:-140px; right:-100px;}
.flash-head{display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px; margin-bottom:26px; position:relative; z-index:1;}
.flash-title{display:flex; align-items:center; gap:14px;}
.flash-title h2{color:#fff; font-size:1.9rem;}
.countdown{display:flex; gap:8px;}
.countdown div{background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.2); border-radius:10px; padding:8px 12px; text-align:center; min-width:56px;}
.countdown div b{display:block; font-family:var(--ff-mono); font-size:1.2rem;}
.countdown div span{font-size:.6rem; text-transform:uppercase; color:rgba(255,255,255,.6);}
.flash-strip .product-grid{position:relative; z-index:1;}
.flash-strip .product-card{background:rgba(255,255,255,.05); border-color:rgba(255,255,255,.14); color:#fff;}
.flash-strip .product-name{color:#fff;}
.flash-strip .product-unit,.flash-strip .rating-row{color:rgba(255,255,255,.7);}
.flash-strip .price-now{color:#fff;}
.flash-strip .add-btn{background:var(--orange-600);}
.flash-strip .add-btn:hover{background:#fff; color:var(--green-900);}

/* AI recipe finder */
.recipe-panel{background:var(--white); border:1px solid var(--line); border-radius:28px; padding:44px; display:grid; grid-template-columns:1fr 1fr; gap:44px; align-items:center;}
.recipe-left h2{font-size:2rem; color:var(--green-900); margin-bottom:12px;}
.recipe-left p{color:var(--ink-soft); margin-bottom:22px;}
.recipe-input{display:flex; gap:10px; background:var(--green-050); border:1.5px solid var(--green-100); border-radius:100px; padding:6px; margin-bottom:16px;}
.recipe-input input{flex:1; background:none; border:none; outline:none; padding:12px 16px;}
.chip-row{display:flex; gap:8px; flex-wrap:wrap;}
.chip{background:var(--green-100); color:var(--green-900); font-size:.78rem; font-weight:700; padding:8px 14px; border-radius:100px; transition:.2s;}
.chip:hover{background:var(--green-600); color:#fff;}
.recipe-result{background:var(--green-050); border-radius:20px; padding:24px; min-height:260px;}
.recipe-result.empty{display:flex; align-items:center; justify-content:center; text-align:center; color:var(--ink-soft); font-size:.9rem; flex-direction:column; gap:10px;}
.recipe-result h4{font-family:var(--ff-display); font-size:1.3rem; color:var(--green-900); margin-bottom:4px;}
.recipe-result .ai-tag{font-family:var(--ff-mono); font-size:.68rem; color:var(--orange-600); font-weight:700; letter-spacing:.06em; text-transform:uppercase; margin-bottom:14px; display:block;}
.ingredient-list{display:flex; flex-direction:column; gap:8px; margin:14px 0 18px;}
.ingredient-list li{display:flex; justify-content:space-between; align-items:center; background:#fff; padding:10px 14px; border-radius:12px; font-size:.85rem; border:1px solid var(--line);}
.ingredient-list li b{font-family:var(--ff-mono);}

/* reviews */
.review-track{display:flex; gap:20px; overflow-x:auto; padding-bottom:10px;}
.review-card{flex:0 0 320px; background:var(--white); border:1px solid var(--line); border-radius:var(--radius); padding:24px; position:relative;}
.review-card .quote-mark{font-family:var(--ff-display); font-size:3rem; color:var(--orange-100); position:absolute; top:6px; right:16px; line-height:1;}
.review-top{display:flex; align-items:center; gap:12px; margin-bottom:12px;}
.avatar{width:44px; height:44px; border-radius:50%; background:var(--green-600); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-family:var(--ff-display);}
.review-card p{font-size:.9rem; color:var(--ink-soft); line-height:1.55;}

/* newsletter */
.newsletter{background:linear-gradient(120deg,var(--green-700),var(--green-900)); border-radius:28px; padding:52px; display:flex; align-items:center; justify-content:space-between; gap:30px; flex-wrap:wrap; color:#fff; position:relative; overflow:hidden;}
.newsletter::after{content:'🥬'; position:absolute; font-size:12rem; opacity:.08; right:-20px; bottom:-50px; transform:rotate(-15deg);}
.newsletter h3{font-size:1.8rem; color:#fff; margin-bottom:6px;}
.newsletter p{color:rgba(255,255,255,.75);}
.newsletter-form{display:flex; gap:10px; background:#fff; padding:6px; border-radius:100px; position:relative; z-index:1;}
.newsletter-form input{border:none; outline:none; padding:12px 16px; min-width:220px; border-radius:100px;}

/* ============ FOOTER ============ */
footer{background:var(--green-900); color:rgba(255,255,255,.72); padding:64px 0 0;}
.footer-grid{display:grid; grid-template-columns:1.4fr 1fr 1fr 1fr 1.2fr; gap:36px; padding-bottom:44px; border-bottom:1px solid rgba(255,255,255,.1);}
.footer-brand .logo{color:#fff;}
.footer-brand p{margin:14px 0 18px; font-size:.86rem; max-width:260px;}
.social-row{display:flex; gap:10px;}
.social-row a{width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,.08); display:flex; align-items:center; justify-content:center; transition:.2s;}
.social-row a:hover{background:var(--orange-600);}
footer h5{color:#fff; font-size:.85rem; text-transform:uppercase; letter-spacing:.05em; margin-bottom:16px; font-family:var(--ff-mono);}
footer ul li{margin-bottom:10px;}
footer ul li a{font-size:.88rem; transition:.2s;}
footer ul li a:hover{color:var(--orange-500); padding-left:4px;}
.footer-bottom{display:flex; justify-content:space-between; align-items:center; padding:22px 0; font-size:.78rem; flex-wrap:wrap; gap:10px;}
.payment-icons{display:flex; gap:8px; font-size:.72rem;}
.payment-icons span{background:rgba(255,255,255,.08); padding:6px 10px; border-radius:6px;}

/* ============ WHATSAPP FLOAT ============ */
.whatsapp-float{
  position:fixed; bottom:26px; right:26px; width:60px; height:60px; border-radius:50%; background:#25D366;
  display:flex; align-items:center; justify-content:center; box-shadow:0 12px 28px -8px rgba(37,211,102,.6); z-index:400;
  transition:transform .25s ease;
}
.whatsapp-float:hover{transform:scale(1.08);}
.whatsapp-float::before{content:''; position:absolute; inset:0; border-radius:50%; border:2px solid #25D366; animation:ripple 2s infinite;}
@keyframes ripple{0%{transform:scale(1); opacity:.7;} 100%{transform:scale(1.6); opacity:0;}}

/* ============ TOAST ============ */
#toast-wrap{position:fixed; top:90px; right:24px; z-index:9000; display:flex; flex-direction:column; gap:10px;}
.toast{background:var(--green-900); color:#fff; padding:14px 20px; border-radius:12px; font-size:.86rem; font-weight:600; box-shadow:var(--shadow-lg); display:flex; align-items:center; gap:10px; animation:toastin .3s ease;}
@keyframes toastin{from{opacity:0; transform:translateX(30px);} to{opacity:1; transform:none;}}

/* ============ PAGE HEADER (inner pages) ============ */
.page-hero{background:var(--green-900); padding:110px 0 50px; color:#fff; position:relative; overflow:hidden;}
.page-hero::after{content:''; position:absolute; width:400px; height:400px; background:radial-gradient(circle,rgba(255,122,26,.25),transparent 70%); top:-160px; right:-80px;}
.breadcrumb{font-family:var(--ff-mono); font-size:.76rem; color:rgba(255,255,255,.6); margin-bottom:10px;}
.breadcrumb span{color:var(--orange-500);}
.page-hero h1{color:#fff; font-size:clamp(1.9rem,4vw,3rem); position:relative; z-index:1;}
.page-hero p{color:rgba(255,255,255,.75); margin-top:10px; max-width:520px;}

/* ============ SHOP LAYOUT ============ */
.shop-layout{display:grid; grid-template-columns:250px 1fr; gap:36px; align-items:start;}
.filter-box{background:var(--white); border:1px solid var(--line); border-radius:var(--radius); padding:22px; position:sticky; top:100px;}
.filter-box h5{font-family:var(--ff-mono); font-size:.72rem; text-transform:uppercase; letter-spacing:.06em; color:var(--green-700); margin:18px 0 12px;}
.filter-box h5:first-child{margin-top:0;}
.filter-check{display:flex; align-items:center; gap:10px; margin-bottom:10px; font-size:.88rem; cursor:pointer;}
.filter-check input{width:17px; height:17px; accent-color:var(--green-600);}
.range-row{display:flex; justify-content:space-between; font-family:var(--ff-mono); font-size:.78rem; margin-top:6px;}
input[type=range]{width:100%; accent-color:var(--orange-600);}
.shop-toolbar{display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:14px;}
.shop-toolbar select{border:1.5px solid var(--line); border-radius:100px; padding:9px 16px; background:#fff;}
.result-count{font-size:.88rem; color:var(--ink-soft);}
.empty-state{text-align:center; padding:60px 20px; color:var(--ink-soft);}
.empty-state .big{font-size:3rem; margin-bottom:14px;}

/* ============ PRODUCT DETAIL ============ */
.pd-grid{display:grid; grid-template-columns:1fr 1.1fr; gap:52px; align-items:flex-start;}
.pd-gallery-main{border-radius:24px; overflow:hidden; aspect-ratio:1/1; background:var(--green-050); margin-bottom:14px; border:1px solid var(--line);}
.pd-gallery-main img{width:100%; height:100%; object-fit:cover;}
.pd-thumbs{display:flex; gap:10px;}
.pd-thumbs img{width:76px; height:76px; object-fit:cover; border-radius:12px; border:2px solid var(--line); cursor:pointer; transition:.2s;}
.pd-thumbs img.active{border-color:var(--green-600);}
.pd-info .product-cat-label{font-size:.72rem;}
.pd-info h1{font-size:2rem; color:var(--green-900); margin:8px 0 10px;}
.pd-rating{display:flex; align-items:center; gap:10px; margin-bottom:18px; font-size:.88rem;}
.pd-rating .stars{font-size:1rem;}
.pd-price-block{display:flex; align-items:baseline; gap:12px; font-family:var(--ff-mono); margin-bottom:6px;}
.pd-price-block .now{font-size:2rem; font-weight:700; color:var(--green-900);}
.pd-price-block .mrp{font-size:1.1rem; color:#a3a09a; text-decoration:line-through;}
.pd-stock{font-size:.85rem; font-weight:700; margin-bottom:22px;}
.pd-stock.in{color:var(--green-600);}
.pd-stock.low{color:var(--orange-600);}
.pd-stock.out{color:#a3a09a;}
.pd-desc{color:var(--ink-soft); font-size:.94rem; line-height:1.7; margin-bottom:24px; padding-bottom:24px; border-bottom:1px solid var(--line);}
.pd-actions{display:flex; align-items:center; gap:16px; margin-bottom:24px;}
.pd-qty{display:flex; align-items:center; border:1.5px solid var(--line); border-radius:100px; overflow:hidden;}
.pd-qty button{width:44px; height:48px; font-size:1.1rem; font-weight:700;}
.pd-qty button:hover{background:var(--green-100);}
.pd-qty span{width:44px; text-align:center; font-family:var(--ff-mono); font-weight:700;}
.pd-meta-row{display:flex; gap:24px; flex-wrap:wrap; font-size:.82rem; color:var(--ink-soft);}
.pd-meta-row div{display:flex; align-items:center; gap:8px;}
.stamp-strip{display:flex; gap:16px; margin-top:24px;}
.cook-section{margin-top:30px; background:var(--green-050); border-radius:24px; padding:28px;}
.cook-section h3{font-family:var(--ff-display); color:var(--green-900); font-size:1.4rem; margin-bottom:4px;}
.cook-section p{color:var(--ink-soft); font-size:.88rem; margin-bottom:16px;}
.video-frame{border-radius:16px; overflow:hidden; aspect-ratio:16/9; border:1px solid var(--line);}
.video-frame iframe,.video-frame video{width:100%; height:100%; border:none; object-fit:cover; background:#0E3A22;}

/* ============ CART ============ */
.cart-layout{display:grid; grid-template-columns:1.7fr 1fr; gap:36px; align-items:flex-start;}
.cart-item{display:flex; gap:16px; background:var(--white); border:1px solid var(--line); border-radius:16px; padding:16px; margin-bottom:14px; align-items:center;}
.cart-item img{width:80px; height:80px; border-radius:12px; object-fit:cover; flex-shrink:0;}
.cart-item-info{flex:1;}
.cart-item-info h4{font-size:.96rem; margin-bottom:4px;}
.cart-item-info span{font-size:.78rem; color:var(--ink-soft);}
.cart-item-price{font-family:var(--ff-mono); font-weight:700; min-width:76px; text-align:right;}
.remove-btn{color:#c0392b; font-size:.76rem; font-weight:700; margin-top:6px;}
.summary-box{background:var(--white); border:1px solid var(--line); border-radius:20px; padding:26px; position:sticky; top:100px;}
.summary-box h3{font-size:1.2rem; margin-bottom:18px;}
.summary-row{display:flex; justify-content:space-between; font-size:.9rem; margin-bottom:12px; color:var(--ink-soft);}
.summary-row.total{font-weight:700; color:var(--ink); font-size:1.1rem; padding-top:14px; border-top:1px solid var(--line); margin-top:14px;}
.progress-msg{background:var(--orange-100); color:var(--orange-600); font-size:.82rem; font-weight:700; padding:12px 14px; border-radius:12px; margin-bottom:18px;}
.progress-msg.unlocked{background:var(--green-100); color:var(--green-700);}
.progress-bar{height:8px; background:var(--green-050); border-radius:10px; overflow:hidden; margin-top:8px;}
.progress-bar span{display:block; height:100%; background:linear-gradient(90deg,var(--orange-500),var(--green-500)); transition:width .4s ease;}

/* ============ CHECKOUT ============ */
.checkout-layout{display:grid; grid-template-columns:1.5fr 1fr; gap:36px; align-items:flex-start;}
.form-card{background:var(--white); border:1px solid var(--line); border-radius:20px; padding:28px; margin-bottom:20px;}
.form-card h3{font-size:1.1rem; margin-bottom:18px; display:flex; align-items:center; gap:10px;}
.form-card h3 .num{width:26px; height:26px; border-radius:50%; background:var(--green-900); color:#fff; font-size:.78rem; display:flex; align-items:center; justify-content:center; font-family:var(--ff-mono);}
.form-grid{display:grid; grid-template-columns:1fr 1fr; gap:16px;}
.form-grid .full{grid-column:1/-1;}
.field label{display:block; font-size:.78rem; font-weight:700; margin-bottom:6px; color:var(--ink-soft);}
.field input,.field select,.field textarea{width:100%; border:1.5px solid var(--line); border-radius:12px; padding:12px 14px; outline:none; transition:.2s;}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--green-600);}
.pay-option{display:flex; align-items:center; gap:14px; border:1.5px solid var(--green-600); background:var(--green-050); border-radius:14px; padding:16px; margin-bottom:10px;}
.pay-option.disabled{opacity:.45; border-color:var(--line); background:transparent;}
.pay-option .radio{width:20px; height:20px; border-radius:50%; border:2px solid var(--green-600); flex-shrink:0; display:flex; align-items:center; justify-content:center;}
.pay-option .radio.checked::after{content:''; width:10px; height:10px; border-radius:50%; background:var(--green-600);}
.pay-option strong{display:block; font-size:.92rem;}
.pay-option span{font-size:.78rem; color:var(--ink-soft);}

/* ============ STATIC CONTENT PAGES ============ */
.static-content{max-width:820px; margin:0 auto;}
.static-content h2{color:var(--green-900); font-size:1.4rem; margin:32px 0 12px;}
.static-content h2:first-child{margin-top:0;}
.static-content p,.static-content li{color:var(--ink-soft); font-size:.94rem; line-height:1.75; margin-bottom:10px;}
.static-content ul{padding-left:22px; list-style:disc;}
.updated-tag{font-family:var(--ff-mono); font-size:.75rem; color:var(--orange-600); margin-bottom:24px; display:inline-block; background:var(--orange-100); padding:6px 14px; border-radius:100px;}

/* about */
.about-hero{display:grid; grid-template-columns:1fr 1fr; gap:50px; align-items:center;}
.about-hero img{border-radius:26px;}
.stat-grid{display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-top:20px;}
.stat-card{background:var(--white); border:1px solid var(--line); border-radius:18px; padding:24px; text-align:center;}
.stat-card strong{display:block; font-family:var(--ff-display); font-size:2rem; color:var(--green-700);}
.stat-card span{font-size:.8rem; color:var(--ink-soft);}
.value-grid{display:grid; grid-template-columns:repeat(3,1fr); gap:22px; margin-top:20px;}
.value-card{background:var(--white); border:1px solid var(--line); border-radius:20px; padding:26px;}
.value-card .ic{font-size:1.8rem; margin-bottom:12px;}
.value-card h4{font-size:1.05rem; margin-bottom:8px;}
.value-card p{font-size:.86rem; color:var(--ink-soft); line-height:1.6;}

/* achievements */
.achievement-feature{width:100%; border-radius:22px; overflow:hidden; background:var(--white); border:1px solid var(--line); box-shadow:var(--shadow); padding:14px;}
.achievement-feature img{width:100%; height:auto; display:block; border-radius:14px;}
.achievement-feature-caption{color:var(--ink-soft); font-size:.94rem; line-height:1.7; max-width:760px; margin-top:18px;}

/* contact */
.contact-grid{display:grid; grid-template-columns:1fr 1.1fr; gap:44px;}
.contact-info-card{background:var(--green-900); color:#fff; border-radius:24px; padding:34px; margin-bottom:16px;}
.contact-info-card h4{font-family:var(--ff-display); font-size:1.15rem; margin-bottom:4px;}
.contact-info-card p{color:rgba(255,255,255,.7); font-size:.85rem;}
.contact-row{display:flex; gap:14px; margin-bottom:20px; align-items:flex-start;}
.contact-row .ic{width:40px; height:40px; border-radius:12px; background:var(--green-100); display:flex; align-items:center; justify-content:center; flex-shrink:0;}
.map-box{border-radius:20px; overflow:hidden; height:180px; background:linear-gradient(135deg,var(--green-100),var(--green-050)); display:flex; align-items:center; justify-content:center; color:var(--green-700); font-family:var(--ff-mono); font-size:.8rem; border:1px solid var(--line);}

/* misc icons svg */
.i{width:20px; height:20px; stroke:currentColor; fill:none; stroke-width:2; stroke-linecap:round; stroke-linejoin:round;}

/* ============ RESPONSIVE ============ */
@media(max-width:1080px){
  .cat-grid{grid-template-columns:repeat(4,1fr);}
  .product-grid{grid-template-columns:repeat(3,1fr);}
  .shop-layout{grid-template-columns:1fr;}
  .filter-box{position:static;}
  .pd-grid,.about-hero,.contact-grid,.cart-layout,.checkout-layout{grid-template-columns:1fr;}
  .recipe-panel{grid-template-columns:1fr;}
  .footer-grid{grid-template-columns:1fr 1fr; row-gap:34px;}
}
@media(max-width:860px){
  .main-nav,.header-search,.delivery-pill{display:none;}
  .burger{display:flex; width:44px; height:44px; align-items:center; justify-content:center; border-radius:50%;}
  .burger:hover{background:var(--green-100);}
  .cat-grid{grid-template-columns:repeat(2,1fr);}
  .product-grid{grid-template-columns:repeat(2,1fr);}
  .stat-grid,.value-grid{grid-template-columns:1fr 1fr;}
  .form-grid{grid-template-columns:1fr;}
  .hero-stats{gap:20px;}
  .hero{min-height:auto; padding:130px 0 60px;}
  .achievement-feature{padding:8px;}
  .achievement-feature img{border-radius:10px;}
}
@media(max-width:560px){
  .container{padding:0 16px;}
  section{padding:52px 0;}
  .cat-grid{grid-template-columns:repeat(2,1fr); gap:12px;}
  .product-grid{grid-template-columns:repeat(2,1fr); gap:12px;}
  .stat-grid,.value-grid{grid-template-columns:1fr;}
  .recipe-panel{padding:24px;}
  .newsletter{padding:30px; flex-direction:column; text-align:center;}
  .newsletter-form{width:100%;}
  .newsletter-form input{min-width:0; flex:1;}
  .flash-strip{padding:22px;}
  .whatsapp-float{width:52px; height:52px; bottom:18px; right:18px;}
}

/* mobile nav drawer */
.mobile-nav{position:fixed; top:0; right:-320px; width:300px; height:100%; background:#fff; z-index:1000; box-shadow:var(--shadow-lg); transition:right .35s ease; padding:24px; overflow-y:auto;}
.mobile-nav.open{right:0;}
.mobile-nav a{display:block; padding:14px 8px; font-weight:600; border-bottom:1px solid var(--line);}
.mobile-nav a.mobile-logout{color:#c0392b;}
.mobile-nav-close{width:36px; height:36px; border-radius:50%; background:var(--green-100); display:flex; align-items:center; justify-content:center; margin-bottom:18px;}
.scrim{position:fixed; inset:0; background:rgba(18,42,28,.5); z-index:900; opacity:0; visibility:hidden; transition:.3s;}
.scrim.show{opacity:1; visibility:visible;}
.mobile-search{display:flex; gap:8px; background:var(--green-050); border-radius:100px; padding:8px; margin-bottom:16px;}
.mobile-search input{flex:1; border:none; background:none; outline:none; padding:8px 12px;}
</style>
</head>
<body>

<div id="splash">
  <div class="splash-mark"><span class="dot"></span>Mona's FreshMart</div>
  <div class="splash-bar"><span></span></div>
</div>

<div id="toast-wrap"></div>
<div class="scrim" id="scrim"></div>

<!-- ============ MOBILE NAV ============ -->
<nav class="mobile-nav" id="mobileNav">
  <button class="mobile-nav-close" id="closeMobileNav">✕</button>
  <div class="mobile-search"><span>🔍</span><input placeholder="Search groceries..." id="mobileSearchInput"></div>
  <a href="#" data-page="home">Home</a>
  <a href="#" data-page="shop">Shop</a>
  <a href="#" data-page="categories">Categories</a>
  <a href="#" data-page="about">About Us</a>
  <a href="#" data-page="contact">contact Us</a>
  <a href="#" data-page="achievements">Achievements</a>
  <a href="#" data-page="cart">Cart</a>
  <a href="#" id="mobileLogoutBtn" class="mobile-logout">Logout</a>
</nav>

<!-- ============ HEADER ============ -->
<header id="site-header">
  <div class="header-inner container">
    <button class="icon-btn burger" id="burgerBtn" aria-label="Open menu">
      <svg class="i" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <a href="#" class="logo" data-page="home"><span class="logo-badge">🌿</span><span>Mona's FreshMart<small>SMARTER SHOPPING</small></span></a>
    <nav class="main-nav" id="mainNav">
      <a href="#" data-page="home" class="active">Home</a>
      <a href="#" data-page="shop">Shop</a>
      <a href="#" data-page="categories">Categories</a>
      <a href="#" data-page="about">About Us</a>
      <a href="#" data-page="contact">contact</a>
      <a href="#" data-page="achievements">Achievements</a>
    </nav>
    <div class="header-search">
      <svg class="i" viewBox="0 0 24 24" width="16" height="16"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input id="headerSearchInput" placeholder="Search for atta, milk, biryani...">
    </div>
    <div class="delivery-pill"><span class="dot"></span>Delivery in <b>10 mins</b></div>
    <div class="header-actions">
      <button class="icon-btn" id="wishBtn" aria-label="Wishlist">
        <svg class="i" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6z"/></svg>
      </button>
      <button class="icon-btn" data-page="cart" aria-label="Cart">
        <svg class="i" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        <span class="cart-count" id="cartCount">0</span>
      </button>
      <button class="icon-btn" id="logoutBtn" aria-label="Logout" title="Logout">
        <svg class="i" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      </button>
    </div>
  </div>
</header>

<!-- ============ HOME PAGE ============ -->
<main>
<section class="page active" id="page-home">

  <div class="hero">
    <div class="hero-bg" id="heroBg"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
      <div class="eyebrow">Mona's FreshMart</div>
      <h1>Groceries that reach you <em>before</em> the ice melts.</h1>
      <p class="lead">Smarter Shopping. Fresher Living. Hand-picked fruits, vegetables & daily essentials, delivered in minutes — curated by Mona's FreshMart for what your kitchen actually needs.</p>
      <div class="hero-search">
        <input id="heroSearchInput" placeholder="Search 'tomatoes', 'milk', 'paneer'...">
        <button class="btn btn-primary" id="heroSearchBtn">Search</button>
      </div>
      <div class="hero-ctas">
        <button class="btn btn-primary" data-page="shop">Shop Now</button>
        <button class="btn btn-outline" style="color:#fff;border-color:rgba(255,255,255,.5)" onclick="document.getElementById('recipeFinder').scrollIntoView({behavior:'smooth'})">Try AI Recipe Finder →</button>
      </div>
      <div class="hero-stats">
        <div><strong>12k+</strong><span>Daily Orders</span></div>
        <div><strong>10 min</strong><span>Avg Delivery</span></div>
        <div><strong>4.8★</strong><span>App Rating</span></div>
        <div><strong>500+</strong><span>Fresh Products</span></div>
      </div>
      <div class="ticker-wrap">
        <div class="ticker"><span class="live-dot"></span><span id="ticker-text">Loading live orders…</span></div>
      </div>
    </div>
  </div>

  <section>
    <div class="container">
      <div class="section-head reveal">
        <div><div class="eyebrow">Browse</div><h2>Shop by Category</h2></div>
        <p>Eight curated aisles, restocked every morning at dawn.</p>
      </div>
      <div class="cat-grid reveal" id="catGrid"></div>
    </div>
  </section>

  <section style="padding-top:0">
    <div class="container">
      <div class="section-head reveal">
        <div><div class="eyebrow">Handpicked Today</div><h2>Today's Fresh Picks</h2></div>
        <button class="btn btn-ghost btn-sm" data-page="shop">View All</button>
      </div>
      <div class="product-row reveal" id="freshPicksRow"></div>
    </div>
  </section>

  <section style="padding-top:0; background:var(--green-050)">
    <div class="container">
      <div class="section-head reveal">
        <div><div class="eyebrow">Loved by Regulars</div><h2>Best Sellers</h2></div>
        <button class="btn btn-ghost btn-sm" data-page="shop">View All</button>
      </div>
      <div class="product-grid reveal" id="bestSellersGrid"></div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="flash-strip reveal">
        <div class="flash-head">
          <div class="flash-title">
            <div class="stamp orange" style="color:#fff; border-color:rgba(255,255,255,.5)">HOT<br>DEAL</div>
            <div><h2>⚡ Flash Deals</h2><p style="color:rgba(255,255,255,.7); font-size:.85rem">Grab them before the timer runs out</p></div>
          </div>
          <div class="countdown" id="countdownWrap">
            <div><b id="cd-h">03</b><span>Hrs</span></div>
            <div><b id="cd-m">00</b><span>Min</span></div>
            <div><b id="cd-s">00</b><span>Sec</span></div>
          </div>
        </div>
        <div class="product-grid" id="flashDealsGrid"></div>
      </div>
    </div>
  </section>

  <section id="recipeFinder">
    <div class="container">
      <div class="recipe-panel reveal">
        <div class="recipe-left">
          <div class="eyebrow">Demo Feature</div>
          <h2>AI Recipe Finder 🤖</h2>
          <p>Tell Mona's FreshMart what you're craving. We'll build the entire grocery list — ready to add to your cart in one tap.</p>
          <div class="recipe-input">
            <input id="recipeInput" placeholder="Try 'Chicken Biryani' or 'Palak Paneer'...">
            <button class="btn btn-primary btn-sm" id="recipeSearchBtn">Find Recipe</button>
          </div>
          <div class="chip-row">
            <button class="chip" data-recipe="chicken biryani">Chicken Biryani</button>
            <button class="chip" data-recipe="paneer butter masala">Paneer Butter Masala</button>
            <button class="chip" data-recipe="veg fried rice">Veg Fried Rice</button>
            <button class="chip" data-recipe="palak paneer">Palak Paneer</button>
            <button class="chip" data-recipe="tomato soup">Tomato Soup</button>
            <button class="chip" data-recipe="carrot halwa">Carrot Halwa</button>
          </div>
        </div>
        <div class="recipe-result empty" id="recipeResult">
          <div style="font-size:2.4rem">🍲</div>
          <p>Search a recipe or tap a suggestion to generate<br>your instant shopping list.</p>
        </div>
      </div>
    </div>
  </section>

  <section style="background:var(--green-050)">
    <div class="container">
      <div class="section-head reveal">
        <div><div class="eyebrow">Real Feedback</div><h2>What Our Customers Say</h2></div>
      </div>
      <div class="review-track reveal" id="reviewTrack"></div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="newsletter reveal">
        <div>
          <h3>Get 20% off your first order</h3>
          <p>Weekly fresh drops, recipe ideas & AI-picked deals — straight to your inbox.</p>
        </div>
        <form class="newsletter-form" id="newsletterForm">
          <input type="email" required placeholder="you@example.com">
          <button class="btn btn-primary" type="submit">Subscribe</button>
        </form>
      </div>
    </div>
  </section>

</section>

<!-- ============ SHOP PAGE ============ -->
<section class="page" id="page-shop">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">Home / <span>Shop</span></div>
      <h1>All Groceries</h1>
      <p>Fresh produce, pantry staples & daily essentials — all in one aisle.</p>
    </div>
  </div>
  <section>
    <div class="container">
      <div class="shop-layout">
        <aside class="filter-box">
          <h5>Categories</h5>
          <div id="filterCats"></div>
          <h5>Price Range</h5>
          <input type="range" id="priceRange" min="0" max="1000" value="1000">
          <div class="range-row"><span>₹0</span><span id="priceRangeVal">₹1000</span></div>
          <h5>Availability</h5>
          <label class="filter-check"><input type="checkbox" id="inStockOnly"><span>In stock only</span></label>
          <button class="btn btn-dark btn-sm btn-block" style="margin-top:20px" id="clearFilters">Clear Filters</button>
        </aside>
        <div>
          <div class="shop-toolbar">
            <div class="result-count" id="resultCount">Showing all products</div>
            <select id="sortSelect">
              <option value="pop">Sort: Popularity</option>
              <option value="low">Price: Low to High</option>
              <option value="high">Price: High to Low</option>
              <option value="rating">Rating</option>
            </select>
          </div>
          <div class="product-grid" id="shopGrid"></div>
        </div>
      </div>
    </div>
  </section>
</section>

<!-- ============ CATEGORIES PAGE ============ -->
<section class="page" id="page-categories">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">Home / <span>Categories</span></div>
      <h1>Shop by Category</h1>
      <p>Eight aisles. Everything your kitchen needs, sorted the way you'd walk a store.</p>
    </div>
  </div>
  <section><div class="container"><div class="cat-grid" id="catGridFull" style="grid-template-columns:repeat(4,1fr)"></div></div></section>
</section>

<!-- ============ PRODUCT DETAIL PAGE ============ -->
<section class="page" id="page-product">
  <div class="container" style="padding-top:110px; padding-bottom:20px">
    <div class="breadcrumb">Home / Shop / <span id="pdBreadcrumb">Product</span></div>
  </div>
  <section style="padding-top:0">
    <div class="container">
      <div class="pd-grid" id="pdRoot"></div>
      <div class="cook-section" id="cookSection"></div>
      <div style="margin-top:60px">
        <div class="section-head"><div><div class="eyebrow">You may also like</div><h2>Related Products</h2></div></div>
        <div class="product-row" id="pdRelated"></div>
      </div>
    </div>
  </section>
</section>

<!-- ============ ABOUT PAGE ============ -->
<section class="page" id="page-about">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">Home / <span>About Us</span></div>
      <h1>Welcome to Mona's FreshMart.</h1>
      <p>aAt Mona's FreshMart, we are dedicated to delivering fresh, high-quality groceries directly to your doorstep. Our AI-powered shopping experience helps customers discover the best products, receive personalized recommendations, and enjoy fast, reliable delivery. We are committed to making grocery shopping simple, convenient, and affordable for every family..</p>
    </div>
  </div>
  <section>
    <div class="container">
      <div class="about-hero reveal">
        <div>
          <div class="eyebrow">Our Story</div>
          <h2 style="font-size:2rem; color:var(--green-900); margin-bottom:16px">delivering Freshness with AI powered Grocery Shopping</h2>
          <p style="color:var(--ink-soft); line-height:1.8; margin-bottom:14px">Mona's FreshMart is an online grocery platform that brings fresh things to your doorstep. our mission is to make grocery shopping faster smarter , and more convenient for every family.</p>
          <p style="color:var(--ink-soft); line-height:1.8">Today, our riders, packers and quality checkers move thousands of orders a day, but the mission hasn't changed: smarter shopping, fresher living, for every kitchen we reach.</p>
          <div class="stat-grid">
            <div class="stat-card"><strong>2021</strong><span>Founded</span></div>
            <div class="stat-card"><strong>40+</strong><span>Cities</span></div>
            <div class="stat-card"><strong>3.2M</strong><span>Happy Customers</span></div>
            <div class="stat-card"><strong>98%</strong><span>On-time Delivery</span></div>
          </div>
        </div>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/grocerystore-fresh.jpg" alt="Mona's FreshMart warehouse team sorting fresh produce">
      </div>
    </div>
  </section>
  <section style="background:var(--green-050)">
    <div class="container">
      <div class="section-head reveal"><div><div class="eyebrow">What We Stand For</div><h2>Our Values</h2></div></div>
      <div class="value-grid reveal">
        <div class="value-card"><div class="ic">🌱</div><h4>Freshness First</h4><p>Sourced daily from local farms and trusted suppliers — nothing sits in a warehouse longer than a day.</p></div>
        <div class="value-card"><div class="ic">🤖</div><h4>Smarter, Not Just Faster</h4><p>Our AI engine learns what your kitchen needs before you do — from restock reminders to recipe planning.</p></div>
        <div class="value-card"><div class="ic">🤝</div><h4>Fair to Everyone</h4><p>Fair farmer pricing, fair rider pay, fair prices for you. Growth that doesn't cut corners.</p></div>
      </div>
    </div>
  </section>
</section>

<!-- ============ CONTACT PAGE ============ -->
<section class="page" id="page-contact">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">Home / <span>Contact Us</span></div>
      <h1>We'd love to hear from you</h1>
      <p>Questions about an order, a partnership idea, or just feedback — reach out any time.</p>
    </div>
  </div>
  <section>
    <div class="container">
      <div class="contact-grid">
        <div>
          <div class="contact-info-card">
            <div class="contact-row"><div class="ic">📍</div><div><h4>Our Address</h4><p>Mona's FreshMart HQ, Near Shivani Engineering college,tiruchirapalli, Tamil Nadu 620001</p></div></div>
            <div class="contact-row"><div class="ic">📞</div><div><h4>Call Us</h4><p>+91 9843677001 (9 AM – 11 PM, all days)</p></div></div>
            <div class="contact-row"><div class="ic">✉️</div><div><h4>Email</h4><p>priyabalakrishnan753@gmail.com</p></div></div>
            <div class="contact-row"><div class="ic">💬</div><div><h4>WhatsApp Support</h4><p>Tap the green button in the corner, any time.</p></div></div>
          </div>
          <div class="map-box">🗺️ Map placeholder — Orchard Business Park, tiruchirapalli</div>
        </div>
        <div class="form-card">
          <h3>Send us a message</h3>
          <form id="contactForm">
            <div class="form-grid">
              <div class="field"><label>Full Name</label><input required placeholder="Your name"></div>
              <div class="field"><label>Phone Number</label><input required placeholder="+91"></div>
              <div class="field full"><label>Email Address</label><input type="email" required placeholder="you@example.com"></div>
              <div class="field full"><label>Message</label><textarea rows="5" required placeholder="How can we help?"></textarea></div>
            </div>
            <button class="btn btn-primary btn-block" style="margin-top:18px" type="submit">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</section>

<!-- ============ ACHIEVEMENTS PAGE ============ -->
<section class="page" id="page-achievements">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">Home / <span>Achievements</span></div>
      <h1>Our Achievements</h1>
      <p>Proud milestones and press recognition on our journey to smarter, fresher grocery shopping.</p>
    </div>
  </div>
  <section>
    <div class="container">
      <span class="eyebrow" style="display:block; margin-bottom:10px">Featured In The Press</span>
      <h2 style="font-size:1.9rem; color:var(--green-900); margin-bottom:18px; max-width:720px">The Daily Chronicle: "Young Founder Brings Fresh Vision to Online Grocery Shopping"</h2>
      <div class="achievement-feature reveal">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/achievement-feature.jpg" alt="The Daily Chronicle newspaper feature: 'Young Founder Brings Fresh Vision to Online Grocery Shopping' — Mona's FreshMart founder spotlight" loading="lazy">
      </div>
      <p class="achievement-feature-caption">📰 As featured in <strong>The Daily Chronicle</strong> — Business &amp; Entrepreneurship, Friday, July 11, 2026. Mona's FreshMart was spotlighted for its mission to make fresh, quality groceries fast, reliable and accessible for every home.</p>

      <div class="section-head reveal" style="margin-top:56px">
        <div><div class="eyebrow">Milestones</div><h2>Growing, Together With You</h2></div>
      </div>
      <div class="stat-grid reveal">
        <div class="stat-card"><strong>2021</strong><span>Founded</span></div>
        <div class="stat-card"><strong>40+</strong><span>Cities Served</span></div>
        <div class="stat-card"><strong>3.2M</strong><span>Happy Customers</span></div>
        <div class="stat-card"><strong>98%</strong><span>On-time Delivery</span></div>
      </div>

      <div class="section-head reveal" style="margin-top:56px">
        <div><div class="eyebrow">Recognition</div><h2>Awards &amp; Highlights</h2></div>
      </div>
      <div class="value-grid reveal">
        <div class="value-card"><div class="ic">🏆</div><h4>Best Local Grocery Innovation</h4><p>Recognised in a local business feature for our AI-powered shopping experience and rapid delivery model.</p></div>
        <div class="value-card"><div class="ic">🌱</div><h4>Farm-Direct Sourcing Impact</h4><p>Highlighted for fair pricing to local farmers and consistently fresh, quality produce.</p></div>
        <div class="value-card"><div class="ic">🚀</div><h4>3.2M+ Customers Served</h4><p>Trusted by households across 40+ cities for smarter, faster grocery shopping.</p></div>
      </div>
    </div>
  </section>
</section>

<!-- ============ CART PAGE ============ -->
<section class="page" id="page-cart">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">Home / <span>Your Cart</span></div>
      <h1>Your Cart</h1>
      <p id="cartHeroSub">Review your items before checkout.</p>
    </div>
  </div>
  <section>
    <div class="container">
      <div class="cart-layout" id="cartLayout">
        <div id="cartItemsWrap"></div>
        <div class="summary-box">
          <h3>Order Summary</h3>
          <div id="progressMsgWrap"></div>
          <div class="summary-row"><span>Subtotal</span><span id="sumSubtotal">₹0</span></div>
          <div class="summary-row"><span>Delivery Fee</span><span id="sumDelivery">₹0</span></div>
          <div class="summary-row"><span>Handling Charge</span><span>₹5</span></div>
          <div class="summary-row total"><span>Total</span><span id="sumTotal">₹0</span></div>
          <button class="btn btn-primary btn-block" style="margin-top:16px" id="checkoutBtn" data-page="checkout">Proceed to Checkout</button>
        </div>
      </div>
    </div>
  </section>
</section>

<!-- =========== CHECKOUT PAGE =========== -->
<section class="page" id="page-checkout">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">Home / Cart / <span>Checkout</span></div>
      <h1>Checkout</h1>
      <p>Cash on Delivery only — pay when your order arrives.</p>
    </div>
  </div>
  <section>
    <div class="container">
      <div class="checkout-layout">
        <div>
          <div class="form-card">
            <h3><span class="num">1</span>Delivery Address</h3>
            <form id="checkoutForm">
              <div class="form-grid">
                <div class="field"><label>Full Name</label><input id="coName" required placeholder="Your name"></div>
                <div class="field"><label>Phone Number</label><input id="coPhone" required placeholder="+91"></div>
                <div class="field full"><label>Email Address</label><input id="coEmail" type="email" required placeholder="you@example.com"></div>
                <div class="field full"><label>Address / Flat / Street</label><input id="coAddress" required placeholder="House no, street, area"></div>
                <div class="field"><label>City</label><input id="coCity" required value="Bengaluru"></div>
                <div class="field"><label>Pincode</label><input id="coPincode" required placeholder="560001"></div>
              </div>
            </form>
          </div>
          <div class="form-card">
            <h3><span class="num">2</span>Payment Method</h3>
            <div class="pay-option"><div class="radio checked"></div><div><strong>Cash on Delivery</strong><span>Pay with cash when your order is delivered</span></div></div>
            <div class="pay-option disabled"><div class="radio"></div><div><strong>UPI / Cards</strong><span>Coming soon</span></div></div>
          </div>
        </div>
        <div class="summary-box">
          <h3>Order Summary</h3>
          <div id="checkoutSummaryItems" style="max-height:220px; overflow-y:auto; margin-bottom:14px"></div>
          <div class="summary-row"><span>Subtotal</span><span id="coSubtotal">₹0</span></div>
          <div class="summary-row"><span>Delivery Fee</span><span id="coDelivery">₹0</span></div>
          <div class="summary-row"><span>Handling Charge</span><span>₹5</span></div>
          <div class="summary-row total"><span>Total</span><span id="coTotal">₹0</span></div>
          <button class="btn btn-primary btn-block" style="margin-top:16px" id="placeOrderBtn">Place Order (COD)</button>
        </div>
      </div>
    </div>
  </section>
</section>

<!-- ============ PRIVACY POLICY ============ -->
<section class="page" id="page-privacy">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">Home / <span>Privacy Policy</span></div>
      <h1>Privacy Policy</h1>
    </div>
  </div>
  <section><div class="container static-content">
    <span class="updated-tag">Last updated: July 2026</span>
    <h2>1. What We Collect</h2>
    <p>When you use Mona's FreshMart, we collect information you give us directly — like your name, delivery address, phone number, and order history — along with basic device and usage data that helps us keep the app fast and reliable.</p>
    <h2>2. How We Use It</h2>
    <p>We use your information to process orders, provide delivery updates, personalize your shopping experience through our AI recommendation engine, and improve our services over time. We never sell your personal data to third parties.</p>
    <h2>3. AI Recipe Finder & Recommendations</h2>
    <p>Our AI Recipe Finder uses your search terms and order history to suggest relevant ingredients and products. This demo feature uses locally stored sample data and does not transmit your searches to an external AI service.</p>
    <h2>4. Data Security</h2>
    <p>We apply industry-standard safeguards to protect your data, including encrypted transmission and restricted internal access. No online system is 100% secure, but we work continuously to keep your information safe.</p>
    <h2>5. Your Choices</h2>
    <ul>
      <li>You may request a copy of the data we hold about you.</li>
      <li>You may ask us to correct or delete your information at any time.</li>
      <li>You can opt out of marketing emails via the unsubscribe link in any newsletter.</li>
    </ul>
    <h2>6. Contact Us</h2>
    <p>For any privacy-related questions, reach us at privacy@freshgo.ai or through the Contact Us page.</p>
  </div></section>
</section>

<!-- ============ TERMS ============ -->
<section class="page" id="page-terms">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">Home / <span>Terms & Conditions</span></div>
      <h1>Terms & Conditions</h1>
    </div>
  </div>
  <section><div class="container static-content">
    <span class="updated-tag">Last updated: July 2026</span>
    <h2>1. Using Mona's FreshMart</h2>
    <p>By placing an order on Mona's FreshMart, you confirm that the delivery details provided are accurate and that you are authorized to place the order at the given address.</p>
    <h2>2. Orders & Availability</h2>
    <p>All products are subject to availability. In the rare case an item is out of stock after you order, our team will contact you to offer a substitute or a refund adjustment for that item.</p>
    <h2>3. Pricing</h2>
    <p>Prices displayed include applicable taxes unless stated otherwise. Delivery and handling charges are shown clearly at checkout before you confirm your order.</p>
    <h2>4. Cash on Delivery</h2>
    <p>Mona's FreshMart currently supports Cash on Delivery (COD) only. Please keep the exact order amount ready for a smoother handover with your delivery partner.</p>
    <h2>5. Cancellations & Returns</h2>
    <p>Orders can be cancelled free of charge before they are packed. For perishable items, replacements or refunds are handled case-by-case if the product received does not meet our freshness standard.</p>
    <h2>6. Delivery Windows</h2>
    <p>Our 10-minute delivery promise applies to serviceable pin codes under normal conditions. Weather, traffic, or high demand may occasionally extend this window.</p>
    <h2>7. Changes to These Terms</h2>
    <p>We may update these terms occasionally to reflect new features or legal requirements. Continued use of FreshGo AI after changes means you accept the revised terms.</p>
  </div></section>
</section>

</main>

<!-- ============ FOOTER ============ -->
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="logo"><span class="logo-badge">🌿</span><span>Mona's FreshMart</span></div>
        <p>Smarter Shopping. Fresher Living. AI-curated groceries delivered to your door in minutes, from farms and dairies you can trust.</p>
        <div class="social-row">
          <a href="#" aria-label="Instagram">📷</a>
          <a href="#" aria-label="Facebook">📘</a>
          <a href="#" aria-label="Twitter">🐦</a>
          <a href="#" aria-label="YouTube">▶️</a>
        </div>
      </div>
      <div><h5>Shop</h5><ul>
        <li><a href="#" data-page="shop">All Products</a></li>
        <li><a href="#" data-page="categories">Categories</a></li>
        <li><a href="#" onclick="showToast('⚡ Check the Flash Deals section on Home!')">Flash Deals</a></li>
        <li><a href="#" data-page="home" onclick="setTimeout(()=>document.getElementById('recipeFinder').scrollIntoView({behavior:'smooth'}),100)">AI Recipe Finder</a></li>
      </ul></div>
      <div><h5>Company</h5><ul>
        <li><a href="#" data-page="about">About Us</a></li>
        <li><a href="#" data-page="contact">Contact Us</a></li>
        <li><a href="#" onclick="showToast('Careers page coming soon!')">Careers</a></li>
        <li><a href="#" onclick="showToast('Press kit coming soon!')">Press</a></li>
      </ul></div>
      <div><h5>Support</h5><ul>
        <li><a href="#" data-page="privacy">Privacy Policy</a></li>
        <li><a href="#" data-page="terms">Terms & Conditions</a></li>
        <li><a href="#" data-page="contact">Help Center</a></li>
        <li><a href="#" data-page="cart">Track Order</a></li>
      </ul></div>
      <div><h5>Get the App</h5>
        <p style="font-size:.86rem; margin-bottom:14px">Order faster with the Mona's FreshMart app.</p>
        <div style="display:flex; flex-direction:column; gap:10px">
          <span class="stamp green" style="color:rgba(255,255,255,.8); width:auto; height:auto; border-radius:10px; padding:10px 14px; display:flex; transform:none;">📱 App Store</span>
          <span class="stamp green" style="color:rgba(255,255,255,.8); width:auto; height:auto; border-radius:10px; padding:10px 14px; display:flex; transform:none;">▶️ Google Play</span>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 Mona's FreshMart. All rights reserved.</span>
      <div class="payment-icons"><span>💵 Cash on Delivery</span><span>🔒 Secure Checkout</span></div>
    </div>
  </div>
</footer>

<a href="https://wa.me/9843677001" target="_blank" class="whatsapp-float" aria-label="Chat on WhatsApp">
  <svg width="30" height="30" viewBox="0 0 24 24" fill="#fff"><path d="M17.6 6.3A8.9 8.9 0 0 0 12 4a8.9 8.9 0 0 0-7.7 13.4L3 21l3.7-1.3A8.9 8.9 0 0 0 12 20.9a8.9 8.9 0 0 0 8.9-8.9 8.9 8.9 0 0 0-3.3-5.7zm-5.6 13.4a7.4 7.4 0 0 1-3.8-1l-.3-.2-2.3.8.8-2.2-.2-.3a7.4 7.4 0 1 1 13.8-3.7 7.4 7.4 0 0 1-7.4 6.6zm4-5.5c-.2-.1-1.3-.6-1.5-.7-.2-.1-.4-.1-.5.1-.1.2-.6.7-.7.9-.1.1-.3.1-.5 0-.2-.1-1-.4-1.9-1.2-.7-.6-1.2-1.4-1.3-1.6-.1-.2 0-.3.1-.4l.4-.4c.1-.1.2-.2.2-.4.1-.1 0-.3 0-.4-.1-.1-.5-1.3-.7-1.7-.2-.5-.4-.4-.5-.4h-.5c-.1 0-.4.1-.6.3-.2.2-.8.8-.8 2s.9 2.3 1 2.4c.1.2 1.7 2.6 4.1 3.6.6.2 1 .4 1.4.5.6.2 1.1.1 1.5.1.5-.1 1.3-.5 1.5-1 .2-.5.2-1 .1-1-.1-.1-.2-.1-.4-.2z"/></svg>
</a>

<script>
/* ================= DATA ================= */
const CATS = [
  {id:'fruits', name:'Fruits', icon:'🍎', color:'#FFE7D2', img:'orange,fruit'},
  {id:'vegetables', name:'Vegetables', icon:'🥦', color:'#E7F2E8', img:'vegetable,fresh'},
  {id:'dairy', name:'Dairy', icon:'🥛', color:'#EAF3FF', img:'milk,dairy'},
  {id:'bakery', name:'Bakery', icon:'🍞', color:'#FFF3D6', img:'bread,bakery'},
  {id:'beverages', name:'Beverages', icon:'🥤', color:'#FFE3E3', img:'juice,drink'},
  {id:'snacks', name:'Snacks', icon:'🍿', color:'#F3E8FF', img:'chips,snack'},
  {id:'rice-pulses', name:'Rice & Pulses', icon:'🌾', color:'#F1EBDD', img:'rice,grain'},
  {id:'cooking-essentials', name:'Cooking Essentials', icon:'🧂', color:'#E7F2E8', img:'spices,cooking'},
];

let uid=1;
const P = (name,cat,price,mrp,unit,rating,reviews,stock,tag,img,desc)=>({
  id:uid++, name, cat, price, mrp, unit, rating, reviews, stock, tag, img, desc
});

const PRODUCTS = [
  // Fruits
  P('Alphonso Mango','fruits',249,299,'1 kg',4.7,412,22,'Bestseller','mango,fruit','Sweet, fibre-free Alphonso mangoes ripened naturally — the king of fruits, straight from Ratnagiri orchards.'),
  P('Robusta Banana','fruits',49,59,'6 pcs',4.5,689,60,'Fresh','banana,fruit','Perfectly ripe Robusta bananas, rich in potassium — a great everyday energy snack.'),
  P('Shimla Apple','fruits',179,220,'1 kg',4.6,301,34,'','apple,red','Crisp and juicy Shimla apples picked at peak sweetness from the hills of Himachal.'),
  P('Green Grapes','fruits',89,110,'500 g',4.4,178,0,'','grapes,green','Seedless green grapes, chilled and ready to snack — naturally sweet with a tangy finish.'),
  P('Fresh Orange','fruits',99,129,'1 kg',4.5,240,41,'','orange,citrus','Juicy Nagpur oranges packed with Vitamin C, perfect for fresh juice or a quick snack.'),
  P('Watermelon','fruits',59,79,'1 pc (approx 2kg)',4.3,156,15,'Fresh','watermelon,fruit','Sweet, chilled watermelon — the ultimate summer refresher.'),

  // Vegetables
  P('Fresh Tomato','vegetables',35,45,'1 kg',4.5,520,80,'Bestseller','tomato,red','Farm-fresh, deep-red tomatoes — ideal for curries, salads and homemade pasta sauce.'),
  P('Baby Spinach','vegetables',29,35,'250 g',4.6,201,26,'Organic','spinach,green','Tender, pesticide-free baby spinach leaves, washed and ready to cook.'),
  P('Carrot','vegetables',39,49,'500 g',4.4,189,55,'','carrot,orange','Crunchy, sweet carrots grown in nutrient-rich soil — great raw, roasted or in halwa.'),
  P('Onion','vegetables',33,40,'1 kg',4.3,610,90,'Bestseller','onion,red','Everyday-essential red onions, firm and long-lasting in your pantry.'),
  P('Capsicum','vegetables',45,55,'500 g',4.4,133,38,'','capsicum,bellpepper','Crisp, colourful capsicum with a mild sweetness — great for stir-fries and rice.'),
  P('French Beans','vegetables',42,50,'250 g',4.3,97,29,'','greenbeans,vegetable','Tender French beans, hand-picked and trimmed — cooks up crisp-tender in minutes.'),
  P('Garlic','vegetables',59,70,'250 g',4.6,244,48,'','garlic,bulb','Aromatic, plump garlic bulbs — the base of nearly every great Indian curry.'),
  P('Ginger','vegetables',54,65,'250 g',4.5,166,33,'','ginger,root','Fresh, fibrous ginger root with a strong aromatic kick, perfect for tea and tempering.'),
  P('Potato','vegetables',28,35,'1 kg',4.4,455,100,'Bestseller','potato,vegetable','All-purpose potatoes — smooth-skinned, low-waste, and great for every recipe.'),
  P('Cucumber','vegetables',32,40,'500 g',4.2,88,44,'','cucumber,green','Cool, crisp cucumbers — perfect for salads, raita, and hydration on hot days.'),

  // Dairy
  P('Paneer (Cottage Cheese)','dairy',89,99,'200 g',4.7,378,40,'Bestseller','paneer,cheese','Soft, fresh paneer made daily from full-cream milk — melts beautifully into curries.'),
  P('Salted Butter','dairy',56,62,'100 g',4.6,290,52,'','butter,dairy','Creamy, churned-daily salted butter for your toast, parathas and gravies.'),
  P('Fresh Cream','dairy',65,75,'200 ml',4.5,140,25,'','cream,dairy','Rich dairy cream that adds silkiness to soups, curries and desserts.'),
  P('Curd (Yogurt)','dairy',40,45,'400 g',4.6,320,60,'','yogurt,curd','Thick, set curd cultured fresh every morning — mild and creamy.'),
  P('Toned Milk','dairy',30,32,'500 ml',4.5,610,120,'Bestseller','milk,bottle','Farm-fresh toned milk, pasteurized and chilled for daily delivery.'),
  P('Cheese Slices','dairy',119,140,'10 slices',4.4,205,18,'','cheese,slices','Meltable cheese slices for sandwiches, burgers and quick snacks.'),

  // Bakery
  P('Brown Bread','bakery',45,50,'400 g',4.4,266,30,'','bread,brown','Soft, fibre-rich brown bread baked fresh every morning.'),
  P('Burger Buns','bakery',55,65,'4 pcs',4.3,112,22,'','bunbread,burger','Fluffy, lightly toasted burger buns — perfect for weekend cookouts.'),
  P('Butter Croissant','bakery',129,150,'2 pcs',4.6,98,12,'New','croissant,pastry','Flaky, buttery croissants baked fresh — a cafe favourite at home.'),
  P('Choco Chip Cookies','bakery',99,120,'200 g',4.5,180,26,'','cookies,chocolate','Crunchy-on-the-outside, chewy-inside chocolate chip cookies.'),

  // Beverages
  P('Fresh Orange Juice','beverages',89,99,'1 L',4.5,144,20,'','orangejuice,drink','100% fresh-squeezed orange juice — no added sugar, no preservatives.'),
  P('Cola Soft Drink','beverages',40,45,'750 ml',4.2,300,50,'','cola,soda','Chilled and fizzy — the classic soft drink for any occasion.'),
  P('Iced Tea','beverages',60,70,'500 ml',4.3,88,18,'','icedtea,drink','Refreshing lemon iced tea, lightly sweetened and served chilled.'),
  P('Coconut Water','beverages',49,59,'500 ml',4.6,210,34,'Organic','coconutwater,drink','Pure, natural coconut water packed with electrolytes.'),

  // Snacks
  P('Potato Chips','snacks',30,35,'52 g',4.3,410,70,'Bestseller','chips,potato','Crispy, perfectly salted potato chips — the go-to evening snack.'),
  P('Namkeen Mix','snacks',65,75,'200 g',4.4,155,40,'','namkeen,snack','A crunchy, spiced Indian namkeen mix — great with evening chai.'),
  P('Butter Popcorn','snacks',49,60,'70 g',4.2,120,22,'','popcorn,snack','Light, buttery popcorn for movie nights and lazy afternoons.'),
  P('Nacho Chips','snacks',75,90,'150 g',4.4,96,17,'New','nachos,chips','Crunchy corn nachos, ready to pair with your favourite dip.'),

  // Rice & Pulses
  P('Basmati Rice','rice-pulses',189,220,'1 kg',4.7,340,45,'Bestseller','basmatirice,rice','Long-grain, aromatic basmati rice — aged for the perfect biryani and pulao.'),
  P('Toor Dal','rice-pulses',145,165,'1 kg',4.5,210,38,'','lentils,dal','Protein-rich toor dal, cleaned and polished, cooks soft every time.'),
  P('Moong Dal','rice-pulses',135,155,'1 kg',4.5,166,33,'','moongdal,lentils','Split yellow moong dal — light, nutritious, and quick to cook.'),
  P('Chana Dal','rice-pulses',120,140,'1 kg',4.4,102,29,'','chickpeas,dal','Split Bengal gram, great for dal, snacks and traditional sweets.'),

  // Cooking Essentials
  P('Sunflower Cooking Oil','cooking-essentials',159,180,'1 L',4.5,280,50,'','cookingoil,bottle','Light, heart-healthy sunflower oil for everyday cooking.'),
  P('Biryani Masala','cooking-essentials',85,95,'100 g',4.6,190,24,'Bestseller','spices,masala','A signature blend of whole spices for restaurant-style biryani at home.'),
  P('Iodised Salt','cooking-essentials',25,28,'1 kg',4.5,500,90,'','salt,kitchen','Free-flowing iodised salt for everyday cooking.'),
  P('White Sugar','cooking-essentials',48,52,'1 kg',4.4,320,80,'','sugar,kitchen','Fine, refined white sugar for tea, baking and desserts.'),
  P('Pure Ghee','cooking-essentials',299,340,'500 ml',4.7,255,20,'Bestseller','ghee,butter','Aromatic, slow-cooked pure cow ghee — a spoonful elevates any dish.'),
  P('Fresh Mint Leaves','cooking-essentials',15,20,'50 g',4.3,64,28,'','mint,herb','Fragrant fresh mint leaves for chutneys, biryani and cool drinks.'),
  P('Chicken Breast','cooking-essentials',249,280,'500 g',4.5,142,16,'','chicken,meat','Fresh, hygienically packed boneless chicken breast.'),
  P('Spring Onion','cooking-essentials',25,30,'100 g',4.2,58,32,'','springonion,herb','Crisp spring onions for garnishing fried rice, soups and salads.'),
  P('Soy Sauce','cooking-essentials',95,110,'200 ml',4.4,110,24,'','soysauce,bottle','Rich, savoury soy sauce — a staple for Indo-Chinese cooking.'),
];
// mark one out of stock explicitly already set (Green Grapes stock 0)

/* ================= WORDPRESS / WOOCOMMERCE INTEGRATION ================= */
// 1) Set this to your live WordPress site URL (must have WooCommerce active).
//    Leave as null to keep the site running in local-only demo mode.
const WC_SITE_URL = 'http://localhost/wordpress'; // e.g. 'https://shop.freshgo.ai'

// 2) After creating matching products inside WooCommerce (Products > Add New),
//    map each local product id (from PRODUCTS above, in the same order they're
//    defined) to the real WooCommerce product ID shown in wp-admin.
//    Example: local product id 1 = "Alphonso Mango" -> WooCommerce product id 214
const WC_PRODUCT_ID_MAP = {
  1: 22,
  2: 23,
  3: 24,
  4: 25,
  5: 26,
  6: 27,
  7: 28,
  8: 29,
  9: 30,
  10: 31,
  11: 32,
  12: 33,
  13: 34,
  14: 35,
  15: 36,
  16: 37,
  17: 38,
  18: 39,
  19: 40,
  20: 41,
  21: 42,
  22: 43,
  23: 44,
  24: 45,
  25: 46,
  26: 47,
  27: 48,
  28: 49,
  29: 50,
  30: 51,
  31: 52,
  32: 53,
  33: 54,
  34: 55,
  35: 56,
  36: 57,
  37: 58,
  38: 59,
  39: 60,
  40: 61,
  41: 62,
  42: 63,
  43: 64,
  44: 65,
  45: 66,
  46: 67,
  47: 68,
};

function imgUrl(keyword,id,w=500,h=500){ return `<?php echo get_template_directory_uri(); ?>/assets/images/${keyword.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'')}.jpg`; }
function productImg(p,w,h){ return imgUrl(p.img,p.id,w,h); }

const FLASH_IDS = PRODUCTS.filter(p=>p.mrp-p.price>=20 && p.stock>0).slice(0,4).map(p=>p.id);
const FRESH_IDS = PRODUCTS.filter(p=>p.tag==='Fresh' || p.cat==='fruits' || p.cat==='vegetables').slice(0,8).map(p=>p.id);
const BEST_IDS = PRODUCTS.filter(p=>p.tag==='Bestseller').slice(0,8).map(p=>p.id);

const RECIPES = {
  'chicken biryani': {title:'Chicken Biryani', emoji:'🍛', items:['Basmati Rice','Onion','Curd (Yogurt)','Biryani Masala','Fresh Mint Leaves','Chicken Breast','Ginger','Garlic']},
  'paneer butter masala': {title:'Paneer Butter Masala', emoji:'🧈', items:['Paneer (Cottage Cheese)','Fresh Tomato','Salted Butter','Fresh Cream','Onion','Ginger','Garlic']},
  'veg fried rice': {title:'Veg Fried Rice', emoji:'🍚', items:['Basmati Rice','Carrot','French Beans','Capsicum','Spring Onion','Soy Sauce']},
  'palak paneer': {title:'Palak Paneer', emoji:'🥬', items:['Baby Spinach','Paneer (Cottage Cheese)','Garlic','Fresh Cream','Onion']},
  'tomato soup': {title:'Tomato Soup', emoji:'🍅', items:['Fresh Tomato','Salted Butter','Fresh Cream','Garlic']},
  'carrot halwa': {title:'Carrot Halwa', emoji:'🥕', items:['Carrot','Toned Milk','White Sugar','Pure Ghee']},
};

const REVIEWS = [
  {name:'Aditi Sharma', loc:'Bengaluru', rating:5, text:'The AI Recipe Finder is genuinely useful — searched Palak Paneer and had every ingredient in my cart in 10 seconds.'},
  {name:'Rohan Mehta', loc:'Mumbai', rating:5, text:'Delivery actually arrives in the promised window. Produce quality has been consistently better than my local store.'},
  {name:'Kavya Reddy', loc:'Hyderabad', rating:4, text:'Love the free delivery nudge in the cart — it\'s a nice little push to plan the whole week\'s groceries at once.'},
  {name:'Imran Khan', loc:'Delhi', rating:5, text:'COD only is perfect for my parents who still prefer paying cash. Packaging is neat and nothing arrives crushed.'},
  {name:'Priya Nair', loc:'Chennai', rating:4, text:'The Flash Deals section has become my Tuesday ritual. Great prices on dairy and bakery items.'},
  {name:'Vikram Singh', loc:'Pune', rating:5, text:'Clean app, fast checkout, and the cook-with-this-product videos actually helped me use vegetables I usually ignore.'},
];

/* ================= STATE ================= */
let cart = {}; // id -> qty
let currentPD = null;
let activeFilters = {cats:new Set(), maxPrice:1000, inStockOnly:false, search:''};
const FREE_DELIVERY_THRESHOLD = 299;
const DELIVERY_FEE = 25;

/* ================= UTIL ================= */
function fmt(n){ return '₹'+n.toLocaleString('en-IN'); }
function starString(r){ const full=Math.round(r); return '★★★★★'.slice(0,full)+'☆☆☆☆☆'.slice(0,5-full); }
function findProduct(id){ return PRODUCTS.find(p=>p.id===id); }
function catInfo(id){ return CATS.find(c=>c.id===id); }

function showToast(msg){
  const wrap=document.getElementById('toast-wrap');
  const t=document.createElement('div');
  t.className='toast'; t.innerHTML=`<span>✅</span><span>${msg}</span>`;
  wrap.appendChild(t);
  setTimeout(()=>{ t.style.opacity='0'; t.style.transform='translateX(30px)'; t.style.transition='.3s'; setTimeout(()=>t.remove(),300); },2600);
}

/* ================= NAVIGATION ================= */
function goPage(pageId, payload){
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  const target = document.getElementById('page-'+pageId);
  if(target) target.classList.add('active');
  document.querySelectorAll('.main-nav a').forEach(a=>a.classList.toggle('active', a.dataset.page===pageId));
  window.scrollTo({top:0, behavior:'instant' in window ? 'instant':'auto'});
  closeMobileNav();

  if(pageId==='product' && payload) renderProductDetail(payload);
  if(pageId==='shop') renderShopGrid();
  if(pageId==='cart') renderCart();
  if(pageId==='checkout') renderCheckout();
  observeReveals();
}
document.body.addEventListener('click', (e)=>{
  const el = e.target.closest('[data-page]');
  if(el){
    e.preventDefault();
    goPage(el.dataset.page, el.dataset.payload ? JSON.parse(el.dataset.payload) : null);
  }
});

/* ================= MOBILE NAV ================= */
const mobileNav=document.getElementById('mobileNav'), scrim=document.getElementById('scrim');
function openMobileNav(){ mobileNav.classList.add('open'); scrim.classList.add('show'); }
function closeMobileNav(){ mobileNav.classList.remove('open'); scrim.classList.remove('show'); }
document.getElementById('burgerBtn').onclick = openMobileNav;
document.getElementById('closeMobileNav').onclick = closeMobileNav;
scrim.onclick = closeMobileNav;

/* ================= HEADER SCROLL ================= */
const header=document.getElementById('site-header');
window.addEventListener('scroll', ()=>{ header.classList.toggle('scrolled', window.scrollY>10); });

/* ================= LOGOUT ================= */
function monaLogout(){
  window.location.href = '<?php echo esc_url( wp_logout_url( home_url( "/login/" ) ) ); ?>';
}
document.getElementById('logoutBtn').addEventListener('click', monaLogout);
document.getElementById('mobileLogoutBtn').addEventListener('click', (e)=>{ e.preventDefault(); monaLogout(); });

/* ================= HERO BG ================= */
(function initHeroBg(){
  const wrap=document.getElementById('heroBg');
  const keys=['freshvegetables','fruitmarket','grocerystore','organicproduce'];
  keys.forEach((k,i)=>{
    const img=document.createElement('img');
    img.src=`<?php echo get_template_directory_uri(); ?>/assets/images/${k.toLowerCase()}.jpg`;
    img.alt='';
    wrap.appendChild(img);
  });
})();

/* ================= LIVE TICKER ================= */
const cities=['Mumbai','Delhi','Bengaluru','Pune','Chennai','Hyderabad','Kolkata','Ahmedabad'];
const tickerItems=['Alphonso Mango 1kg','Paneer 200g','Basmati Rice 1kg','Fresh Tomato 1kg','Toned Milk 500ml','Biryani Masala','Brown Bread'];
let tIndex=0;
function tickProduct(){
  const el=document.getElementById('ticker-text');
  const city=cities[Math.floor(Math.random()*cities.length)];
  const item=tickerItems[Math.floor(Math.random()*tickerItems.length)];
  const mins=Math.floor(Math.random()*8)+1;
  el.style.opacity=0;
  setTimeout(()=>{
    el.textContent = `Someone in ${city} just ordered ${item} — ${mins} min ago`;
    el.style.transition='opacity .4s'; el.style.opacity=1;
  },300);
}
tickProduct();
setInterval(tickProduct, 3800);

/* ================= RENDER: CATEGORIES ================= */
function catCardHTML(c){
  return `<div class="cat-card" data-page="shop" data-payload='{"cat":"${c.id}"}' onclick="prefilterCat('${c.id}')">
    <div class="cat-icon" style="background:${c.color}">${c.icon}</div>
    <h4>${c.name}</h4>
    <span>${PRODUCTS.filter(p=>p.cat===c.id).length} items</span>
  </div>`;
}
function prefilterCat(catId){ activeFilters.cats = new Set([catId]); }
document.getElementById('catGrid').innerHTML = CATS.map(catCardHTML).join('');
document.getElementById('catGridFull').innerHTML = CATS.map(c=>`
  <div class="cat-card" style="text-align:left; padding:0; overflow:hidden;" data-page="shop" onclick="prefilterCat('${c.id}')">
    <img src="${imgUrl(c.img, 800+CATS.indexOf(c), 400, 240)}" style="width:100%; height:140px; object-fit:cover" alt="${c.name}" loading="lazy">
    <div style="padding:18px">
      <div class="cat-icon" style="background:${c.color}; margin:0 0 10px">${c.icon}</div>
      <h4>${c.name}</h4><span>${PRODUCTS.filter(p=>p.cat===c.id).length} items available</span>
    </div>
  </div>`).join('');

/* ================= RENDER: PRODUCT CARD ================= */
function productCardHTML(p){
  const disc = Math.round((1-p.price/p.mrp)*100);
  const inCart = cart[p.id]||0;
  const stockLabel = p.stock===0 ? '' : (p.stock<10 ? `<div class="stock-note">Only ${p.stock} left</div>` : '');
  return `<div class="product-card">
    <div class="product-thumb" data-page="product" data-payload='{"id":${p.id}}'>
      <img src="${productImg(p,400,400)}" alt="${p.name}" loading="lazy">
      ${p.tag ? `<span class="badge">${p.tag}</span>`:''}
      ${disc>0 ? `<span class="badge discount">-${disc}%</span>`:''}
      ${p.stock===0 ? `<span class="badge out" style="left:10px; right:auto;">Out of Stock</span>`:''}
      <button class="wish-btn" onclick="event.stopPropagation(); this.classList.toggle('active')" aria-label="Wishlist">
        <svg width="16" height="16" viewBox="0 0 24 24" stroke="#122A1C" stroke-width="2" fill="none"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6z"/></svg>
      </button>
    </div>
    <div class="product-body">
      <span class="product-cat-label">${catInfo(p.cat)?.name||''}</span>
      <div class="product-name" data-page="product" data-payload='{"id":${p.id}}'>${p.name}</div>
      <span class="product-unit">${p.unit}</span>
      <div class="rating-row"><span class="stars">${starString(p.rating)}</span><span style="color:var(--ink-soft)">${p.rating} (${p.reviews})</span></div>
      <div class="price-row"><span class="price-now">${fmt(p.price)}</span>${p.mrp>p.price?`<span class="price-mrp">${fmt(p.mrp)}</span>`:''}</div>
      ${stockLabel}
      ${p.stock===0
        ? `<button class="add-btn" disabled style="background:#c9c5b8">Notify Me</button>`
        : inCart>0
          ? `<div class="qty-stepper" data-qty-for="${p.id}">
               <button onclick="changeQty(${p.id},-1)">−</button><span>${inCart}</span><button onclick="changeQty(${p.id},1)">+</button>
             </div>`
          : `<button class="add-btn" onclick="addToCart(${p.id})"><svg class="i" width="15" height="15" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>Add to Cart</button>`
      }
    </div>
  </div>`;
}

function refreshAllProductCards(){
  ['freshPicksRow','bestSellersGrid','flashDealsGrid','shopGrid','pdRelated'].forEach(id=>{
    const el=document.getElementById(id);
    if(el && el.dataset.ids) renderIntoContainer(id, JSON.parse(el.dataset.ids));
  });
  if(currentPD) updatePDActions();
}
function renderIntoContainer(containerId, ids){
  const el=document.getElementById(containerId);
  el.dataset.ids = JSON.stringify(ids);
  el.innerHTML = ids.map(id=>productCardHTML(findProduct(id))).join('');
}

renderIntoContainer('freshPicksRow', FRESH_IDS);
renderIntoContainer('bestSellersGrid', BEST_IDS);
renderIntoContainer('flashDealsGrid', FLASH_IDS);

/* ================= CART LOGIC ================= */
function addToCart(id, qty=1){
  cart[id] = (cart[id]||0)+qty;
  updateCartCount();
  refreshAllProductCards();
  showToast(`${findProduct(id).name} added to cart`);
}
function changeQty(id, delta){
  cart[id] = (cart[id]||0)+delta;
  if(cart[id]<=0) delete cart[id];
  updateCartCount();
  refreshAllProductCards();
  renderCart();
  renderCheckout();
}
function cartCountTotal(){ return Object.values(cart).reduce((a,b)=>a+b,0); }
function updateCartCount(){ document.getElementById('cartCount').textContent = cartCountTotal(); }
function cartSubtotal(){ return Object.entries(cart).reduce((sum,[id,qty])=>sum+findProduct(+id).price*qty,0); }

/* ================= SHOP PAGE ================= */
document.getElementById('filterCats').innerHTML = CATS.map(c=>`
  <label class="filter-check"><input type="checkbox" value="${c.id}" class="catFilterChk"><span>${c.icon} ${c.name}</span></label>
`).join('');

function renderShopGrid(){
  document.querySelectorAll('.catFilterChk').forEach(chk=>{
    chk.checked = activeFilters.cats.has(chk.value);
  });
  document.getElementById('priceRange').value = activeFilters.maxPrice;
  document.getElementById('priceRangeVal').textContent = fmt(activeFilters.maxPrice);
  document.getElementById('inStockOnly').checked = activeFilters.inStockOnly;

  let list = PRODUCTS.filter(p=>{
    if(activeFilters.cats.size && !activeFilters.cats.has(p.cat)) return false;
    if(p.price>activeFilters.maxPrice) return false;
    if(activeFilters.inStockOnly && p.stock===0) return false;
    if(activeFilters.search && !p.name.toLowerCase().includes(activeFilters.search.toLowerCase())) return false;
    return true;
  });
  const sort = document.getElementById('sortSelect').value;
  if(sort==='low') list.sort((a,b)=>a.price-b.price);
  else if(sort==='high') list.sort((a,b)=>b.price-a.price);
  else if(sort==='rating') list.sort((a,b)=>b.rating-a.rating);

  document.getElementById('resultCount').textContent = `Showing ${list.length} of ${PRODUCTS.length} products`;
  const grid = document.getElementById('shopGrid');
  grid.dataset.ids = JSON.stringify(list.map(p=>p.id));
  grid.innerHTML = list.length ? list.map(productCardHTML).join('') :
    `<div class="empty-state" style="grid-column:1/-1"><div class="big">🧺</div><h3>No products match your filters</h3><p>Try clearing a filter or searching another term.</p></div>`;
}
document.getElementById('filterCats').addEventListener('change', e=>{
  if(e.target.classList.contains('catFilterChk')){
    e.target.checked ? activeFilters.cats.add(e.target.value) : activeFilters.cats.delete(e.target.value);
    renderShopGrid();
  }
});
document.getElementById('priceRange').addEventListener('input', e=>{
  activeFilters.maxPrice = +e.target.value;
  document.getElementById('priceRangeVal').textContent = fmt(activeFilters.maxPrice);
  renderShopGrid();
});
document.getElementById('inStockOnly').addEventListener('change', e=>{ activeFilters.inStockOnly=e.target.checked; renderShopGrid(); });
document.getElementById('sortSelect').addEventListener('change', renderShopGrid);
document.getElementById('clearFilters').addEventListener('click', ()=>{
  activeFilters = {cats:new Set(), maxPrice:1000, inStockOnly:false, search:activeFilters.search};
  renderShopGrid();
});

/* ================= SEARCH ================= */
function doSearch(term){
  activeFilters.search = term;
  activeFilters.cats = new Set();
  goPage('shop');
}
document.getElementById('headerSearchInput').addEventListener('keydown', e=>{ if(e.key==='Enter') doSearch(e.target.value); });
document.getElementById('heroSearchBtn').addEventListener('click', ()=>doSearch(document.getElementById('heroSearchInput').value));
document.getElementById('heroSearchInput').addEventListener('keydown', e=>{ if(e.key==='Enter') doSearch(e.target.value); });
document.getElementById('mobileSearchInput').addEventListener('keydown', e=>{ if(e.key==='Enter') doSearch(e.target.value); });

/* ================= PRODUCT DETAIL ================= */
function renderProductDetail(payload){
  const p = findProduct(payload.id);
  currentPD = p.id;
  document.getElementById('pdBreadcrumb').textContent = p.name;
  const disc = Math.round((1-p.price/p.mrp)*100);
  const stockClass = p.stock===0?'out':(p.stock<10?'low':'in');
  const stockText = p.stock===0?'Out of Stock':(p.stock<10?`Only ${p.stock} left in stock`:'In Stock');
  const imgs = [productImg(p,700,700), imgUrl(p.img,p.id+500,700,700), imgUrl(p.img,p.id+900,700,700)];

  document.getElementById('pdRoot').innerHTML = `
    <div>
      <div class="pd-gallery-main"><img id="pdMainImg" src="${imgs[0]}" alt="${p.name}"></div>
      <div class="pd-thumbs">
        ${imgs.map((src,i)=>`<img src="${src}" class="${i===0?'active':''}" onclick="document.getElementById('pdMainImg').src=this.src; document.querySelectorAll('.pd-thumbs img').forEach(t=>t.classList.remove('active')); this.classList.add('active')">`).join('')}
      </div>
    </div>
    <div class="pd-info">
      <span class="product-cat-label">${catInfo(p.cat)?.name}</span>
      <h1>${p.name}</h1>
      <div class="pd-rating"><span class="stars">${starString(p.rating)}</span><b>${p.rating}</b><span style="color:var(--ink-soft)">(${p.reviews} reviews)</span>${p.tag?`<span class="badge" style="position:static">${p.tag}</span>`:''}</div>
      <div class="pd-price-block"><span class="now">${fmt(p.price)}</span>${p.mrp>p.price?`<span class="mrp">${fmt(p.mrp)}</span><span style="color:var(--orange-600); font-weight:700">${disc}% OFF</span>`:''}</div>
      <div class="pd-stock ${stockClass}">${stockText}</div>
      <p class="pd-desc">${p.desc} Unit: <strong>${p.unit}</strong>.</p>
      <div class="pd-actions" id="pdActions"></div>
      <div class="pd-meta-row">
        <div>🚚 10-min delivery</div>
        <div>↩️ Easy replacement</div>
        <div>💵 Cash on Delivery</div>
      </div>
      <div class="stamp-strip">
        <div class="stamp green">100%<br>FRESH</div>
        ${disc>0?`<div class="stamp orange">${disc}%<br>OFF</div>`:''}
        <div class="stamp green">QUALITY<br>CHECKED</div>
      </div>
    </div>
  `;
  updatePDActions();

  const recipeMap = {
    'Fresh Tomato':'tomato soup', 'Basmati Rice':'veg fried rice', 'Paneer (Cottage Cheese)':'paneer butter masala',
    'Baby Spinach':'palak paneer', 'Carrot':'carrot halwa', 'Chicken Breast':'chicken biryani'
  };
  const rKey = recipeMap[p.name] || 'paneer butter masala';
  const rec = RECIPES[rKey];
  document.getElementById('cookSection').innerHTML = `
    <h3>${rec.emoji} Cook with this Product</h3>
    <p>See how ${p.name.toLowerCase()} comes together in a real kitchen — ${rec.title}.</p>
    <div class="video-frame"><video src="<?php echo get_template_directory_uri(); ?>/assets/videos/mona ai vedio.mp4" title="${rec.title} recipe video" controls muted loop playsinline></video></div>
  `;

  const related = PRODUCTS.filter(x=>x.cat===p.cat && x.id!==p.id).slice(0,6).map(x=>x.id);
  renderIntoContainer('pdRelated', related.length?related:PRODUCTS.filter(x=>x.id!==p.id).slice(0,6).map(x=>x.id));
  window.scrollTo({top:0});
}
function updatePDActions(){
  if(!currentPD) return;
  const p = findProduct(currentPD);
  const inCart = cart[p.id]||0;
  const wrap = document.getElementById('pdActions');
  if(!wrap) return;
  if(p.stock===0){ wrap.innerHTML = `<button class="btn btn-dark" disabled style="opacity:.5">Out of Stock</button>`; return; }
  if(inCart>0){
    wrap.innerHTML = `
      <div class="pd-qty"><button onclick="changeQty(${p.id},-1); updatePDActions()">−</button><span>${inCart}</span><button onclick="changeQty(${p.id},1); updatePDActions()">+</button></div>
      <button class="btn btn-primary" data-page="cart">Go to Cart</button>`;
  } else {
    wrap.innerHTML = `
      <div class="pd-qty"><button onclick="pdTempQty(-1)">−</button><span id="pdTempQtyVal">1</span><button onclick="pdTempQty(1)">+</button></div>
      <button class="btn btn-primary" onclick="addToCart(${p.id}, window.__pdTempQty||1); window.__pdTempQty=1; updatePDActions()">Add to Cart</button>`;
  }
}
window.__pdTempQty=1;
function pdTempQty(d){ window.__pdTempQty = Math.max(1,(window.__pdTempQty||1)+d); document.getElementById('pdTempQtyVal').textContent=window.__pdTempQty; }

/* ================= AI RECIPE FINDER ================= */
function runRecipeSearch(term){
  const key = term.trim().toLowerCase();
  const result = document.getElementById('recipeResult');
  const match = Object.keys(RECIPES).find(k=>k===key || k.includes(key) || key.includes(k));
  if(!match){
    result.classList.add('empty');
    result.innerHTML = `<div style="font-size:2.4rem">🤔</div><p>No demo recipe found for "${term}".<br>Try: Chicken Biryani, Paneer Butter Masala, Veg Fried Rice, Palak Paneer, Tomato Soup, Carrot Halwa.</p>`;
    return;
  }
  const rec = RECIPES[match];
  const items = rec.items.map(name=>PRODUCTS.find(p=>p.name===name)).filter(Boolean);
  result.classList.remove('empty');
  result.innerHTML = `
    <span class="ai-tag">🤖 AI Generated Grocery List</span>
    <h4>${rec.emoji} ${rec.title}</h4>
    <p style="font-size:.82rem; color:var(--ink-soft); margin-bottom:6px">${items.length} ingredients found in-store</p>
    <ul class="ingredient-list">
      ${items.map(p=>`<li><span>${p.name} <span style="color:var(--ink-soft)">(${p.unit})</span></span><b>${fmt(p.price)}</b></li>`).join('')}
    </ul>
    <button class="btn btn-primary btn-block" id="addAllBtn">Add All ${items.length} to Cart</button>
  `;
  document.getElementById('addAllBtn').onclick = ()=>{
    items.forEach(p=>{ if(!cart[p.id]) cart[p.id]=1; });
    updateCartCount(); refreshAllProductCards();
    showToast(`${rec.title} ingredients added to cart!`);
  };
}
document.getElementById('recipeSearchBtn').onclick = ()=>runRecipeSearch(document.getElementById('recipeInput').value||'');
document.getElementById('recipeInput').addEventListener('keydown', e=>{ if(e.key==='Enter') runRecipeSearch(e.target.value); });
document.querySelectorAll('.chip').forEach(chip=>{
  chip.addEventListener('click', ()=>{
    document.getElementById('recipeInput').value = chip.dataset.recipe;
    runRecipeSearch(chip.dataset.recipe);
  });
});

/* ================= REVIEWS ================= */
document.getElementById('reviewTrack').innerHTML = REVIEWS.map(r=>`
  <div class="review-card">
    <span class="quote-mark">"</span>
    <div class="review-top">
      <div class="avatar">${r.name.split(' ').map(n=>n[0]).join('')}</div>
      <div><strong style="font-size:.92rem">${r.name}</strong><div style="font-size:.76rem; color:var(--ink-soft)">${r.loc}</div></div>
    </div>
    <div class="stars" style="margin-bottom:8px">${starString(r.rating)}</div>
    <p>${r.text}</p>
  </div>
`).join('');

/* ================= FLASH DEAL COUNTDOWN ================= */
let dealEnd = Date.now() + (3*3600+0*60+0)*1000;
function tickCountdown(){
  let diff = dealEnd - Date.now();
  if(diff<0){ dealEnd = Date.now()+3*3600*1000; diff=3*3600*1000; }
  const h = Math.floor(diff/3600000);
  const m = Math.floor((diff%3600000)/60000);
  const s = Math.floor((diff%60000)/1000);
  document.getElementById('cd-h').textContent = String(h).padStart(2,'0');
  document.getElementById('cd-m').textContent = String(m).padStart(2,'0');
  document.getElementById('cd-s').textContent = String(s).padStart(2,'0');
}
tickCountdown(); setInterval(tickCountdown,1000);

/* ================= CART PAGE ================= */
function renderCart(){
  const ids = Object.keys(cart);
  const wrap = document.getElementById('cartItemsWrap');
  const heroSub = document.getElementById('cartHeroSub');
  if(!ids.length){
    wrap.innerHTML = `<div class="empty-state"><div class="big">🛒</div><h3>Your cart is empty</h3><p>Looks like you haven't added anything yet.</p><button class="btn btn-primary" style="margin-top:16px" data-page="shop">Start Shopping</button></div>`;
    heroSub.textContent = 'Your cart is currently empty.';
  } else {
    heroSub.textContent = `${cartCountTotal()} item(s) in your cart.`;
    wrap.innerHTML = ids.map(id=>{
      const p = findProduct(+id); const qty = cart[id];
      return `<div class="cart-item">
        <img src="${productImg(p,160,160)}" alt="${p.name}">
        <div class="cart-item-info">
          <h4>${p.name}</h4><span>${p.unit} · ${fmt(p.price)} each</span>
          <div class="qty-stepper" style="width:110px; margin-top:8px; background:var(--green-050)">
            <button style="background:var(--green-900); color:#fff" onclick="changeQty(${p.id},-1)">−</button>
            <span style="color:var(--ink)">${qty}</span>
            <button style="background:var(--green-900); color:#fff" onclick="changeQty(${p.id},1)">+</button>
          </div>
        </div>
        <div>
          <div class="cart-item-price">${fmt(p.price*qty)}</div>
          <div class="remove-btn" onclick="removeFromCart(${p.id})" style="cursor:pointer; text-align:right">Remove</div>
        </div>
      </div>`;
    }).join('');
  }
  const subtotal = cartSubtotal();
  const delivery = subtotal>0 ? (subtotal>=FREE_DELIVERY_THRESHOLD?0:DELIVERY_FEE) : 0;
  const total = subtotal + delivery + (subtotal>0?5:0);
  document.getElementById('sumSubtotal').textContent = fmt(subtotal);
  document.getElementById('sumDelivery').textContent = delivery===0? 'FREE' : fmt(delivery);
  document.getElementById('sumTotal').textContent = fmt(total);
  document.getElementById('checkoutBtn').disabled = subtotal===0;

  const pmWrap = document.getElementById('progressMsgWrap');
  if(subtotal===0){ pmWrap.innerHTML=''; }
  else if(subtotal < FREE_DELIVERY_THRESHOLD){
    const remaining = FREE_DELIVERY_THRESHOLD - subtotal;
    const pct = Math.min(100, Math.round(subtotal/FREE_DELIVERY_THRESHOLD*100));
    pmWrap.innerHTML = `<div class="progress-msg">Add ₹${remaining} more to unlock FREE Delivery.<div class="progress-bar"><span style="width:${pct}%"></span></div></div>`;
  } else {
    pmWrap.innerHTML = `<div class="progress-msg unlocked">🎉 You've unlocked FREE Delivery!</div>`;
  }
}
function removeFromCart(id){ delete cart[id]; updateCartCount(); refreshAllProductCards(); renderCart(); renderCheckout(); showToast('Item removed from cart'); }

/* ================= CHECKOUT ================= */
function renderCheckout(){
  const ids = Object.keys(cart);
  const itemsWrap = document.getElementById('checkoutSummaryItems');
  itemsWrap.innerHTML = ids.length ? ids.map(id=>{
    const p=findProduct(+id), qty=cart[id];
    return `<div style="display:flex; justify-content:space-between; font-size:.84rem; padding:8px 0; border-bottom:1px solid var(--line)">
      <span>${p.name} <span style="color:var(--ink-soft)">× ${qty}</span></span><b style="font-family:var(--ff-mono)">${fmt(p.price*qty)}</b>
    </div>`;
  }).join('') : `<p style="color:var(--ink-soft); font-size:.86rem">Your cart is empty.</p>`;

  const subtotal = cartSubtotal();
  const delivery = subtotal>0 ? (subtotal>=FREE_DELIVERY_THRESHOLD?0:DELIVERY_FEE) : 0;
  const total = subtotal + delivery + (subtotal>0?5:0);
  document.getElementById('coSubtotal').textContent = fmt(subtotal);
  document.getElementById('coDelivery').textContent = delivery===0?'FREE':fmt(delivery);
  document.getElementById('coTotal').textContent = fmt(total);
  document.getElementById('placeOrderBtn').disabled = subtotal===0;
}
/* ---- WooCommerce Store API helpers ----
   Docs: https://github.com/woocommerce/woocommerce/tree/trunk/plugins/woocommerce/src/StoreApi
   Uses cookies for session + a rotating "Nonce" header for write requests. */
async function wcStoreApi(path, options = {}) {
  const res = await fetch(`${WC_SITE_URL}/wp-json/wc/store/v1/${path}`, {
    credentials: 'include',
    ...options,
    headers: { 'Content-Type': 'application/json', ...(options.headers || {}) },
  });
  const nonce = res.headers.get('Nonce');
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.message || `WooCommerce request failed (${res.status})`);
  return { data, nonce };
}

async function wcPlaceOrder(cartObj, billing) {
  // 1. Get a fresh nonce + make sure the WC session/cart is clean
  let { nonce } = await wcStoreApi('cart');

  // 2. Add every locally-selected item to the real WooCommerce cart
  for (const [localId, qty] of Object.entries(cartObj)) {
    const wcId = WC_PRODUCT_ID_MAP[localId];
    if (!wcId) throw new Error(`No WooCommerce product mapped for local product id ${localId}. Fill in WC_PRODUCT_ID_MAP.`);
    const result = await wcStoreApi('cart/add-item', {
      method: 'POST',
      headers: { Nonce: nonce },
      body: JSON.stringify({ id: wcId, quantity: qty }),
    });
    nonce = result.nonce || nonce;
  }

  // 3. Checkout — Cash on Delivery ("cod") matches this site's payment option
  const address = {
    first_name: billing.name.split(' ')[0] || billing.name,
    last_name: billing.name.split(' ').slice(1).join(' ') || '-',
    address_1: billing.address,
    city: billing.city,
    postcode: billing.pincode,
    country: 'IN',
    phone: billing.phone,
    email: billing.email,
  };
  const { data: order } = await wcStoreApi('checkout', {
    method: 'POST',
    headers: { Nonce: nonce },
    body: JSON.stringify({
      billing_address: address,
      shipping_address: address,
      payment_method: 'cod',
    }),
  });
  return order; // contains order.id, order.order_key, order.status, etc.
}

document.getElementById('placeOrderBtn').addEventListener('click', async ()=>{
  const form = document.getElementById('checkoutForm');
  if(!form.checkValidity()){ form.reportValidity(); return; }
  if(cartSubtotal()===0){ showToast('Your cart is empty'); return; }

  if (!WC_SITE_URL) {
    // Local-only demo mode — no WordPress site configured yet.
    cart = {};
    updateCartCount();
    showToast('🎉 Order placed successfully! Pay cash on delivery. (Demo mode — set WC_SITE_URL to send real orders to WordPress.)');
    goPage('home');
    return;
  }

  const btn = document.getElementById('placeOrderBtn');
  btn.disabled = true; btn.textContent = 'Placing order...';
  try {
    const billing = {
      name: document.getElementById('coName').value,
      phone: document.getElementById('coPhone').value,
      email: document.getElementById('coEmail').value,
      address: document.getElementById('coAddress').value,
      city: document.getElementById('coCity').value,
      pincode: document.getElementById('coPincode').value,
    };
    const order = await wcPlaceOrder(cart, billing);
    cart = {};
    updateCartCount();
    showToast(`🎉 Order #${order.order_number || order.id} placed! It's now visible in WooCommerce admin.`);
    goPage('home');
  } catch (err) {
    console.error(err);
    showToast(`Order failed: ${err.message}`);
  } finally {
    btn.disabled = false; btn.textContent = 'Place Order (COD)';
  }
});

/* ================= FORMS (demo) ================= */
document.getElementById('newsletterForm').addEventListener('submit', e=>{ e.preventDefault(); showToast('Subscribed! Watch your inbox for 20% off.'); e.target.reset(); });
document.getElementById('contactForm').addEventListener('submit', e=>{ e.preventDefault(); showToast("Message sent! We'll get back to you shortly."); e.target.reset(); });
document.getElementById('wishBtn').addEventListener('click', ()=>showToast('Wishlist feature coming soon!'));

/* ================= SCROLL REVEAL ================= */
function observeReveals(){
  const els = document.querySelectorAll('.reveal:not(.in)');
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(en=>{ if(en.isIntersecting){ en.target.classList.add('in'); io.unobserve(en.target); } });
  }, {threshold:.12});
  els.forEach(el=>io.observe(el));
}
observeReveals();

/* ================= INIT ================= */
goPage('home');
updateCartCount();
renderShopGrid();
window.addEventListener('load', ()=>{
  setTimeout(()=>document.getElementById('splash').classList.add('hide'), 500);
});
setTimeout(()=>document.getElementById('splash').classList.add('hide'), 2200);
</script>
</body>
</html>