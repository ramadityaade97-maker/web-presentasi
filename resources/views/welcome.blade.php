<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Presentasi profil PT IndoApps Solusindo - sejarah perusahaan, visi & misi, produk, dan fakta menarik.">
<title>Profil Perusahaan - PT IndoApps Solusindo</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

<style>
/* =========================================================
   1. VARIABEL & RESET
   ========================================================= */
:root{
  --primary:#8CCCF2;
  --secondary:#DDF2FF;
  --bg:#F5FAFE;
  --surface:#FFFFFF;
  --accent:#4DA8DA;
  --navy:#173B5E;
  --text:#334155;
  --muted:#64748B;
  --border:#E2EDF5;

  --sidebar-w:260px;
  --sidebar-collapsed:76px;
  --topbar-h:64px;
  --radius:12px;
  --radius-sm:10px;
  --ease:cubic-bezier(.4,0,.2,1);
  --dur:250ms;
  --shadow-xs:0 1px 2px rgba(23,59,94,.05);
  --shadow-sm:0 2px 10px rgba(23,59,94,.06);
  --font-body:"Inter",system-ui,-apple-system,"Segoe UI",sans-serif;
  --font-head:"Plus Jakarta Sans","Inter",system-ui,sans-serif;
}

*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:88px}
body{
  margin:0;
  background:var(--bg);
  color:var(--text);
  font-family:var(--font-body);
  font-size:15.5px;
  line-height:1.7;
  -webkit-font-smoothing:antialiased;
}
img{max-width:100%;display:block}
a{color:var(--accent);text-decoration:none}
a:hover{text-decoration:underline}
button{font-family:inherit;cursor:pointer}
h1,h2,h3,h4{font-family:var(--font-head);color:var(--navy);line-height:1.35;margin:0}
p{margin:0 0 1rem}
ul,ol{margin:0 0 1rem;padding-left:1.35rem}
li{margin-bottom:.4rem}
hr.divider{border:0;border-top:1px solid var(--border);margin:2rem 0}
code{
  font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;
  font-size:.88em;background:var(--bg);
  border:1px solid var(--border);border-radius:5px;
  padding:1px 6px;color:var(--navy);
}

/* =========================================================
   3. SIDEBAR
   ========================================================= */
.sidebar{
  position:fixed;top:0;left:0;bottom:0;width:var(--sidebar-w);
  background:var(--surface);
  border-right:1px solid var(--border);
  display:flex;flex-direction:column;
  z-index:1000;
  transition:width var(--dur) var(--ease),transform var(--dur) var(--ease);
}
.sidebar__head{
  padding:20px 18px 16px;
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;gap:12px;
  min-height:78px;
}
.brand{display:flex;align-items:center;gap:12px;min-width:0}
.brand__logo{
  position:relative;
  width:40px;height:40px;flex:0 0 40px;
  border-radius:11px;
  background:var(--secondary);
  border:1px solid var(--primary);
  display:grid;place-items:center;
  color:var(--navy);
  padding:0;cursor:pointer;
  overflow:hidden;
  transition:box-shadow var(--dur) var(--ease),transform var(--dur) var(--ease);
}
.brand__logo:hover{box-shadow:0 0 0 3px var(--secondary);transform:translateY(-1px)}
.brand__logo:focus-visible{outline:2px solid var(--accent);outline-offset:3px}
.brand__avatar{
  position:relative;width:100%;height:100%;
  border-radius:inherit;overflow:hidden;
  display:grid;place-items:center;
  background:var(--secondary);
}
.brand__avatar img{
  position:absolute;inset:0;
  width:100%;height:100%;
  object-fit:cover;object-position:center top;
}
.brand__avatar img.brand__mark{
  object-fit:cover;object-position:center top;
}
.brand__avatar svg.fallback{width:22px;height:22px;color:var(--navy)}
.brand__view{
  position:absolute;inset:0;z-index:2;
  display:grid;place-items:center;
  background:rgba(23,59,94,.55);
  color:#fff;opacity:0;
  transition:opacity var(--dur) var(--ease);
}
.brand__view svg{width:18px;height:18px}
.brand__logo:hover .brand__view,
.brand__logo:focus-visible .brand__view{opacity:1}
.brand__text{min-width:0;overflow:hidden}
.brand__title{
  font-family:var(--font-head);font-weight:800;font-size:14px;
  color:var(--navy);letter-spacing:.02em;white-space:nowrap;
}
.brand__sub{
  font-size:11.5px;color:var(--muted);white-space:nowrap;
  overflow:hidden;text-overflow:ellipsis;
}
.sidebar__collapse{
  margin-left:auto;flex:0 0 auto;
  width:28px;height:28px;border-radius:8px;
  border:1px solid var(--border);background:var(--surface);
  color:var(--muted);display:grid;place-items:center;
  transition:background var(--dur) var(--ease),color var(--dur) var(--ease);
}
.sidebar__collapse:hover{background:var(--secondary);color:var(--navy)}
.sidebar__collapse svg{width:14px;height:14px}

.sidebar__search{
  margin:14px 14px 6px;
  display:flex;align-items:center;gap:8px;
  width:calc(100% - 28px);
  padding:9px 12px;
  background:var(--bg);
  border:1px solid var(--border);
  border-radius:var(--radius-sm);
  color:var(--muted);font-size:13px;
  transition:border-color var(--dur) var(--ease),background var(--dur) var(--ease);
}
.sidebar__search:hover{border-color:var(--primary);background:var(--secondary)}
.sidebar__search svg{width:15px;height:15px;flex:0 0 15px}
.sidebar__search span{white-space:nowrap;overflow:hidden}

.sidebar__nav{
  flex:1;overflow-y:auto;overflow-x:hidden;
  padding:10px 12px 24px;
  scrollbar-width:thin;
  scrollbar-color:var(--primary) transparent;
}
.sidebar__nav::-webkit-scrollbar{width:6px}
.sidebar__nav::-webkit-scrollbar-thumb{background:var(--primary);border-radius:6px}

.nav-label{
  font-size:10.5px;font-weight:700;letter-spacing:.12em;
  text-transform:uppercase;color:var(--muted);
  padding:14px 10px 6px;
}
.nav-item{margin-bottom:2px}
.nav-link{
  display:flex;align-items:center;gap:11px;
  padding:9px 11px;
  border-radius:var(--radius-sm);
  color:var(--text);
  font-size:13.5px;font-weight:500;
  transition:background var(--dur) var(--ease),color var(--dur) var(--ease);
  position:relative;
}
.nav-link:hover{background:var(--bg);text-decoration:none;color:var(--navy)}
.nav-link.is-active{background:var(--secondary);color:var(--navy);font-weight:600}
.nav-link.is-active::before{
  content:"";position:absolute;left:0;top:50%;transform:translateY(-50%);
  width:3px;height:18px;border-radius:0 3px 3px 0;background:var(--accent);
}
.nav-ico{
  flex:0 0 18px;width:18px;height:18px;
  display:grid;place-items:center;color:var(--accent);
}
.nav-ico svg{width:17px;height:17px}
.nav-text{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.nav-caret{
  margin-left:auto;width:14px;height:14px;flex:0 0 14px;
  color:var(--muted);transition:transform var(--dur) var(--ease);
}
.nav-item.is-open>.nav-link .nav-caret{transform:rotate(90deg)}

.nav-sub{
  list-style:none;margin:2px 0 6px;padding:0 0 0 30px;
  max-height:0;overflow:hidden;
  transition:max-height 300ms var(--ease);
}
.nav-item.is-open>.nav-sub{max-height:640px}
.nav-sub a{
  display:block;padding:6px 10px;margin:1px 0;
  font-size:12.8px;color:var(--muted);
  border-left:1px solid var(--border);
  line-height:1.45;
  transition:color var(--dur) var(--ease),border-color var(--dur) var(--ease);
}
.nav-sub a:hover{color:var(--navy);border-color:var(--accent);text-decoration:none}
.nav-sub a.is-active{color:var(--navy);font-weight:600;border-color:var(--accent);background:var(--secondary);border-radius:0 6px 6px 0}

.sidebar__foot{
  padding:12px 18px;border-top:1px solid var(--border);
  font-size:11.5px;color:var(--muted);
}

/* collapsed sidebar */
body.sb-collapsed .sidebar{width:var(--sidebar-collapsed)}
body.sb-collapsed .main{margin-left:var(--sidebar-collapsed)}
body.sb-collapsed .brand__text,
body.sb-collapsed .sidebar__search span,
body.sb-collapsed .nav-text,
body.sb-collapsed .nav-caret,
body.sb-collapsed .nav-label,
body.sb-collapsed .sidebar__foot,
body.sb-collapsed .nav-sub{display:none}
body.sb-collapsed .sidebar__head{justify-content:center;padding:20px 10px 16px;flex-direction:column;gap:10px}
body.sb-collapsed .sidebar__collapse{margin-left:0}
body.sb-collapsed .nav-link{justify-content:center;padding:11px 0}
body.sb-collapsed .sidebar__search{justify-content:center;padding:9px 0;width:calc(100% - 28px)}
body.sb-collapsed .sidebar__nav{padding:10px 12px}
body.sb-collapsed .sidebar__collapse svg{transform:rotate(180deg)}

.overlay{
  position:fixed;inset:0;background:rgba(23,59,94,.35);
  opacity:0;visibility:hidden;z-index:990;
  transition:opacity var(--dur) var(--ease),visibility var(--dur) var(--ease);
}
.overlay.is-on{opacity:1;visibility:visible}

/* =========================================================
   4. MAIN / TOPBAR
   ========================================================= */
.main{
  margin-left:var(--sidebar-w);
  min-height:100vh;
  transition:margin-left var(--dur) var(--ease);
}
.topbar{
  position:sticky;top:0;z-index:800;
  height:var(--topbar-h);
  display:flex;align-items:center;gap:14px;
  padding:0 26px;
  background:rgba(245,250,254,.92);
  backdrop-filter:blur(8px);
  border-bottom:1px solid var(--border);
}
.icon-btn{
  width:38px;height:38px;flex:0 0 38px;
  border-radius:10px;border:1px solid var(--border);
  background:var(--surface);color:var(--navy);
  display:grid;place-items:center;
  transition:background var(--dur) var(--ease),border-color var(--dur) var(--ease);
}
.icon-btn:hover{background:var(--secondary);border-color:var(--primary)}
.icon-btn svg{width:17px;height:17px}
.menu-btn{display:none}

.breadcrumb{
  display:flex;align-items:center;gap:8px;
  font-size:12.8px;color:var(--muted);min-width:0;
}
.breadcrumb strong{color:var(--navy);font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.breadcrumb .sep{color:var(--primary)}

.topbar__actions{margin-left:auto;display:flex;align-items:center;gap:8px}
.btn{
  display:inline-flex;align-items:center;gap:8px;
  height:38px;padding:0 15px;
  border-radius:10px;border:1px solid var(--border);
  background:var(--surface);color:var(--navy);
  font-size:13px;font-weight:600;
  transition:background var(--dur) var(--ease),border-color var(--dur) var(--ease),color var(--dur) var(--ease);
}
.btn:hover{background:var(--secondary);border-color:var(--primary);text-decoration:none}
.btn svg{width:16px;height:16px}
.btn--primary{background:var(--accent);border-color:var(--accent);color:#fff}
.btn--primary:hover{background:var(--navy);border-color:var(--navy);color:#fff}
.btn__label{white-space:nowrap}

/* =========================================================
   5. KONTEN
   ========================================================= */
.content{
  max-width:940px;
  margin:0 auto;
  padding:34px 26px 90px;
  transition:max-width var(--dur) var(--ease);
}
.section{margin-bottom:30px;scroll-margin-top:88px}
.js .section.reveal{opacity:0;transform:translateY(14px)}
.js .section.reveal.is-in{opacity:1;transform:none;transition:opacity 550ms var(--ease),transform 550ms var(--ease)}

.card{
  background:var(--surface);
  border:1px solid var(--border);
  border-radius:var(--radius);
  box-shadow:var(--shadow-xs);
  padding:34px 38px;
}
.card--flush{padding:0;overflow:hidden}

.sec-head{margin-bottom:22px}
.badge{
  display:inline-flex;align-items:center;gap:6px;
  background:var(--secondary);color:var(--navy);
  border:1px solid var(--primary);
  padding:4px 11px;border-radius:999px;
  font-size:11px;font-weight:700;letter-spacing:.09em;
  text-transform:uppercase;margin-bottom:10px;
}
.sec-head h2{font-size:26px;font-weight:800;letter-spacing:-.01em}
.sec-head h2 .num{color:var(--accent);margin-right:8px}
.sec-lead{
  color:var(--muted);font-size:14.5px;margin-top:8px;
  padding-left:14px;border-left:3px solid var(--primary);
}

h3.sub{
  font-size:17.5px;font-weight:700;margin:30px 0 12px;
  padding-bottom:8px;border-bottom:1px solid var(--border);
  display:flex;align-items:baseline;gap:10px;scroll-margin-top:92px;
}
h3.sub .code{
  font-family:var(--font-body);font-size:12px;font-weight:700;
  color:#fff;background:var(--accent);
  padding:2px 8px;border-radius:6px;letter-spacing:.04em;
  flex:0 0 auto;
}
h4.sub-sub{font-size:15.5px;font-weight:700;margin:22px 0 8px}

/* quote block */
.quote{
  background:var(--secondary);
  border-left:4px solid var(--accent);
  border-radius:0 var(--radius-sm) var(--radius-sm) 0;
  padding:16px 20px;margin:20px 0;
  font-size:14.5px;color:var(--navy);
}
.quote strong{display:block;font-family:var(--font-head);font-size:12px;letter-spacing:.08em;text-transform:uppercase;margin-bottom:5px;color:var(--accent)}

/* info list / profil table */
.kv{
  width:100%;border-collapse:collapse;margin:18px 0 6px;font-size:14.5px;
}
.kv th,.kv td{padding:11px 14px;text-align:left;border-bottom:1px solid var(--border);vertical-align:top}
.kv th{width:38%;font-weight:600;color:var(--navy);background:var(--bg)}
.kv tr:last-child th,.kv tr:last-child td{border-bottom:0}

/* tabel data */
.table-wrap{
  margin:20px 0;border:1px solid var(--border);
  border-radius:var(--radius-sm);overflow:hidden;background:var(--surface);
}
.table-scroll{overflow-x:auto}
table.data{width:100%;border-collapse:collapse;font-size:14px;min-width:560px}
table.data caption{
  caption-side:top;text-align:left;
  background:var(--navy);color:#fff;
  font-family:var(--font-head);font-weight:600;font-size:13.5px;
  padding:11px 15px;
}
table.data th,table.data td{padding:11px 15px;border-bottom:1px solid var(--border);text-align:left}
table.data thead th{
  background:var(--secondary);color:var(--navy);
  font-size:12.5px;text-transform:uppercase;letter-spacing:.05em;
}
table.data tbody tr:nth-child(even){background:var(--bg)}
table.data tbody tr:last-child td{border-bottom:0}
table.data td.center,table.data th.center{text-align:center}

/* placeholder gambar */
.figure{margin:24px 0}
.fig-box{
  border:1.5px dashed var(--primary);
  background:var(--secondary);
  border-radius:var(--radius-sm);
  min-height:210px;
  display:grid;place-items:center;
  padding:26px;text-align:center;
  color:var(--navy);
}
.fig-box .ph-ico{width:44px;height:44px;margin:0 auto 10px;color:var(--accent)}
.fig-box .ph-txt{font-size:13.5px;font-weight:600}
.fig-box .ph-sub{font-size:12.5px;color:var(--muted);margin-top:4px}
.fig-box--wide{min-height:280px}
/* logo perusahaan */
.figure--logo{max-width:430px;margin-left:auto;margin-right:auto}
.fig-box--logo{
  min-height:0;padding:34px 28px;
  background:#fff;border-style:solid;border-color:#E2E8F2;
}
.fig-box--logo img{
  display:block;max-width:100%;width:290px;height:auto;margin:0 auto;
}
figcaption{
  font-size:12.8px;color:var(--muted);
  text-align:center;margin-top:9px;line-height:1.6;
}
figcaption b{color:var(--navy);font-weight:600}

/* contoh karya / screenshot produk */
.works{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:18px}
.works .figure{margin:0}
.figure--work{max-width:520px;margin-left:auto;margin-right:auto}
.works .figure--work{max-width:none}
.fig-box--work{
  min-height:160px;padding:0;overflow:hidden;
  background:#0F172A;border-style:solid;border-color:var(--border);
}
.fig-box--work img{display:block;width:100%;height:auto}

/* dokumentasi deskripsi tugas */
.illus-note{
  display:flex;gap:10px;align-items:flex-start;
  background:var(--secondary);border:1px solid var(--primary);
  border-radius:var(--radius-sm);padding:12px 15px;
  font-size:13px;color:var(--navy);margin:0 0 20px;
}
.illus-note svg{flex:0 0 18px;width:18px;height:18px;color:var(--accent);margin-top:3px}
.task-card{
  background:var(--bg);border:1px solid var(--border);
  border-radius:var(--radius-sm);padding:20px 22px;margin:16px 0 24px;
}
.task-card__eyebrow{
  display:inline-block;font-family:var(--font-head);
  font-size:10.5px;font-weight:800;letter-spacing:.12em;
  text-transform:uppercase;color:var(--accent);margin-bottom:6px;
}
.task-card h4{font-size:17px;margin-bottom:10px}
.task-card p{font-size:14.5px;margin-bottom:10px}
.task-card p:last-child{margin-bottom:0}
.task-card .kv{
  margin-top:14px;background:var(--surface);
  border:1px solid var(--border);border-radius:var(--radius-sm);overflow:hidden;
}
.steps--doc li{padding-bottom:26px}
.work-step__title{
  display:block;font-family:var(--font-head);
  font-size:15.5px;font-weight:700;color:var(--navy);
}
.work-step__text{font-size:14px;color:var(--muted);margin:4px 0 0}
.figure--doc{margin:14px 0 0}
.fig-box--doc{
  min-height:0;padding:8px;border-style:solid;
  border-color:var(--border);background:#fff;border-radius:var(--radius-sm);
}
.fig-box--doc img{width:100%;height:auto;border-radius:7px}
.figure--doc figcaption{margin-top:8px;font-size:12.5px}

/* galeri */
.gallery{
  display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:18px;
}
.gallery .fig-box{min-height:150px;padding:16px;margin:0}
.gallery figcaption{text-align:left}

/* grid dua kolom */
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:22px}
.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.mini-card{
  background:var(--bg);border:1px solid var(--border);
  border-radius:var(--radius-sm);padding:18px 20px;
}
.mini-card h4{font-size:14.5px;margin-bottom:6px}
.mini-card p{font-size:13.5px;color:var(--muted);margin:0}
.mini-card .ico{
  width:34px;height:34px;border-radius:9px;background:var(--secondary);
  display:grid;place-items:center;color:var(--accent);margin-bottom:10px;
}
.mini-card .ico svg{width:18px;height:18px}

/* poin / daftar bernomor */
.points{list-style:none;padding:0;margin:16px 0}
.points li{
  position:relative;padding-left:30px;margin-bottom:12px;
}
.points li::before{
  content:"";position:absolute;left:0;top:8px;
  width:16px;height:16px;border-radius:5px;
  background:var(--secondary);border:1px solid var(--primary);
}
.points li::after{
  content:"";position:absolute;left:5px;top:13px;
  width:6px;height:6px;border-radius:2px;background:var(--accent);
}
.steps{counter-reset:step;list-style:none;padding:0;margin:16px 0}
.steps li{
  counter-increment:step;position:relative;
  padding:0 0 16px 44px;margin:0;
  border-left:2px solid var(--border);margin-left:15px;
}
.steps li:last-child{border-left-color:transparent;padding-bottom:0}
.steps li::before{
  content:counter(step);position:absolute;left:-16px;top:-2px;
  width:30px;height:30px;border-radius:50%;
  background:var(--accent);color:#fff;
  display:grid;place-items:center;
  font-size:13px;font-weight:700;
}

/* chips produk & statistik sorotan */
.chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}
.chip{
  display:inline-flex;align-items:center;gap:6px;
  font-size:11.5px;font-weight:700;letter-spacing:.04em;
  color:var(--navy);background:var(--secondary);
  border:1px solid var(--primary);padding:3px 10px;border-radius:999px;
}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin:18px 0 8px}
.stat{
  background:var(--bg);border:1px solid var(--primary);
  border-radius:var(--radius-sm);box-shadow:var(--shadow-xs);
  padding:20px 14px;text-align:center;
}
.stat b{
  display:block;font-family:var(--font-head);
  font-size:30px;font-weight:800;color:var(--accent);
  line-height:1.05;letter-spacing:-.02em;
}
.stat span{display:block;margin-top:6px;font-size:12.5px;color:var(--muted);line-height:1.5}

/* galeri tim */
.team{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:16px}
.team-card{
  display:flex;align-items:center;gap:11px;min-width:0;
  background:var(--bg);border:1px solid var(--border);
  border-radius:var(--radius-sm);padding:11px 13px;
  transition:border-color var(--dur) var(--ease),transform var(--dur) var(--ease),box-shadow var(--dur) var(--ease);
}
.team-card:hover{border-color:var(--primary);transform:translateY(-1px);box-shadow:var(--shadow-sm)}
.team-card--lead{background:var(--secondary);border-color:var(--primary)}
.team-ava{
  flex:0 0 38px;width:38px;height:38px;border-radius:50%;
  background:var(--secondary);border:1px solid var(--primary);
  display:grid;place-items:center;
  font-family:var(--font-head);font-weight:800;font-size:12.5px;color:var(--navy);
}
.team-card--lead .team-ava{background:#fff}
.team-card__body{min-width:0}
.team-card h4{
  font-size:13.5px;font-weight:700;color:var(--navy);
  line-height:1.35;margin-bottom:2px;
}
.team-card p{font-size:11.8px;color:var(--muted);margin:0;line-height:1.45}

/* cover */
.cover{
  background:linear-gradient(180deg,#FFFFFF 0%,#F7FBFF 100%);
  border:1px solid var(--border);
  border-radius:var(--radius);
  overflow:hidden;
}
.cover__top{
  background:var(--navy);color:#fff;
  padding:34px 38px;
  text-align:center;
}
.cover__rule{height:4px;background:var(--primary);width:100%}
.cover__logo{
  width:88px;height:88px;margin:0 auto 16px;
  border-radius:20px;background:#fff;border:3px solid var(--primary);
  display:grid;place-items:center;color:var(--navy);
}
.cover__logo svg{width:46px;height:46px}
.cover__school{
  font-size:13px;letter-spacing:.16em;text-transform:uppercase;
  color:var(--primary);font-weight:600;
}
.cover__title{
  font-size:29px;font-weight:800;color:#fff;margin:12px 0 6px;letter-spacing:-.01em;
}
.cover__sub{font-size:14px;color:#C7E6F8}
.cover__body{padding:34px 38px}
.cover__instansi{
  text-align:center;padding-bottom:22px;margin-bottom:22px;
  border-bottom:1px dashed var(--border);
}
.cover__instansi .lbl{font-size:11.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--muted)}
.cover__instansi .val{
  font-family:var(--font-head);font-size:20px;font-weight:700;
  color:var(--navy);margin-top:5px;
}
.cover__meta{
  display:grid;grid-template-columns:1fr 1fr;gap:0 30px;
  font-size:14.5px;
}
.cover__meta div{
  display:flex;justify-content:space-between;gap:14px;
  padding:10px 0;border-bottom:1px solid var(--border);
}
.cover__meta span{color:var(--muted)}
.cover__meta b{color:var(--navy);font-weight:600;text-align:right}
.cover__illus{margin-top:26px}
.cover__foot{
  text-align:center;padding:16px;background:var(--secondary);
  font-size:13px;color:var(--navy);font-weight:600;letter-spacing:.05em;
}

/* tanda tangan */
.sign{
  display:flex;justify-content:space-between;gap:30px;
  margin-top:34px;padding-top:22px;border-top:1px solid var(--border);
  font-size:14px;flex-wrap:wrap;
}
.sign__box{text-align:center;min-width:210px}
.sign__box .role{color:var(--muted);font-size:13px}
.sign__box .name{font-weight:700;color:var(--navy);margin-top:2px}
.sign__box .nip{font-size:12.5px;color:var(--muted)}
.sign__space{height:74px;border-bottom:1px dashed var(--muted);margin-bottom:8px}

/* daftar isi */
.toc{list-style:none;padding:0;margin:0}
.toc li{margin:0}
.toc a{
  display:flex;align-items:baseline;gap:10px;
  padding:8px 6px;border-radius:8px;color:var(--text);
  font-size:14.5px;
}
.toc a:hover{background:var(--secondary);text-decoration:none;color:var(--navy)}
.toc .toc-num{
  flex:0 0 66px;color:var(--accent);font-weight:700;font-size:13.5px;
}
.toc .toc-txt{flex:1}
.toc .toc-dots{flex:1;border-bottom:1px dotted var(--border);min-width:24px;transform:translateY(-4px)}
.toc .toc-page{font-weight:600;color:var(--navy);font-size:13.5px}
.toc .lvl-2 a{padding-left:24px;font-size:13.6px;color:var(--muted)}
.toc .lvl-2 .toc-num{flex-basis:56px}
.toc .lvl-1>a{font-weight:700;color:var(--navy);font-family:var(--font-head)}

.toc-mini{list-style:none;padding:0;margin:14px 0 0;columns:2;column-gap:34px}
.toc-mini li{break-inside:avoid;margin-bottom:7px;font-size:13.5px}
.toc-mini a{display:flex;gap:8px;color:var(--muted)}
.toc-mini a:hover{color:var(--navy);text-decoration:none}
.toc-mini .n{color:var(--accent);font-weight:700;flex:0 0 auto}

/* daftar pustaka */
.ref{list-style:none;padding:0;margin:0}
.ref li{
  padding:14px 0 14px 34px;border-bottom:1px solid var(--border);
  position:relative;font-size:14.5px;
}
.ref li:last-child{border-bottom:0}
.ref li::before{
  content:attr(data-i);position:absolute;left:0;top:14px;
  width:24px;height:24px;border-radius:7px;
  background:var(--secondary);color:var(--navy);
  display:grid;place-items:center;font-size:12px;font-weight:700;
}

/* lampiran */
.attach{
  display:flex;gap:16px;align-items:flex-start;
  padding:16px 18px;border:1px solid var(--border);
  border-radius:var(--radius-sm);margin-bottom:12px;
  background:var(--surface);
  transition:border-color var(--dur) var(--ease),background var(--dur) var(--ease);
}
.attach:hover{border-color:var(--primary);background:#FCFEFF}
.attach__ico{
  flex:0 0 42px;width:42px;height:42px;border-radius:10px;
  background:var(--secondary);color:var(--accent);
  display:grid;place-items:center;
}
.attach__ico svg{width:20px;height:20px}
.attach__body{flex:1;min-width:0}
.attach__body h4{font-size:14.5px;margin-bottom:3px}
.attach__body p{font-size:13px;color:var(--muted);margin:0}
.attach__tag{
  flex:0 0 auto;font-size:11px;font-weight:700;letter-spacing:.06em;
  background:var(--bg);border:1px solid var(--border);
  color:var(--muted);padding:3px 9px;border-radius:999px;
}

/* =========================================================
   6. SEARCH MODAL
   ========================================================= */
.search-modal{
  position:fixed;inset:0;z-index:1300;
  background:rgba(23,59,94,.4);
  backdrop-filter:blur(3px);
  display:none;align-items:flex-start;justify-content:center;
  padding:9vh 20px 20px;
}
.search-modal.is-on{display:flex}
.search-box{
  width:100%;max-width:560px;background:var(--surface);
  border:1px solid var(--border);border-radius:14px;
  box-shadow:0 20px 50px rgba(23,59,94,.18);
  overflow:hidden;animation:pop .22s var(--ease);
}
@keyframes pop{from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:none} }
.search-box__head{
  display:flex;align-items:center;gap:10px;
  padding:14px 16px;border-bottom:1px solid var(--border);
}
.search-box__head svg{width:18px;height:18px;color:var(--accent);flex:0 0 18px}
.search-box__head input{
  flex:1;border:0;outline:0;font-size:15px;font-family:inherit;
  color:var(--navy);background:transparent;
}
.search-box__head input::placeholder{color:var(--muted)}
.kbd{
  font-size:10.5px;font-weight:700;color:var(--muted);
  background:var(--bg);border:1px solid var(--border);
  padding:2px 6px;border-radius:5px;
}
.search-results{max-height:52vh;overflow-y:auto;padding:8px}
.search-results li{list-style:none}
.search-results a{
  display:block;padding:10px 12px;border-radius:9px;
  color:var(--text);font-size:14px;
}
.search-results a:hover,.search-results a.is-cursor{background:var(--secondary);text-decoration:none}
.search-results .r-cap{
  display:block;font-size:11px;color:var(--accent);
  font-weight:700;letter-spacing:.06em;text-transform:uppercase;margin-bottom:2px;
}
.search-empty{padding:26px;text-align:center;color:var(--muted);font-size:14px}

/* =========================================================
   6b. MODAL PROFIL PESERTA PKL
   ========================================================= */
.profile-modal{
  position:fixed;inset:0;z-index:1350;
  background:rgba(23,59,94,.45);
  backdrop-filter:blur(3px);
  display:none;align-items:center;justify-content:center;
  padding:24px;
}
.profile-modal.is-on{display:flex}
.profile-card{
  width:100%;max-width:640px;max-height:88vh;overflow-y:auto;
  background:var(--surface);
  border:1px solid var(--border);
  border-radius:16px;
  box-shadow:0 24px 60px rgba(23,59,94,.22);
  animation:pop .24s var(--ease);
  scrollbar-width:thin;
  scrollbar-color:var(--primary) transparent;
}
.profile-card__head{
  display:flex;align-items:center;gap:18px;
  padding:24px 26px;
  background:var(--navy);color:#fff;
  border-radius:16px 16px 0 0;
  position:relative;
}
.profile-pic{
  position:relative;flex:0 0 78px;width:78px;height:78px;
  border-radius:50%;overflow:hidden;
  border:3px solid var(--primary);
  background:var(--secondary);
  display:grid;place-items:center;
}
.profile-pic img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center top}
.profile-pic svg.fallback{width:36px;height:36px;color:var(--navy)}
.profile-card__id{min-width:0;flex:1}
.profile-card__id h3{
  font-size:19px;font-weight:800;color:#fff;
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.profile-card__id p{
  margin:3px 0 8px;font-size:13px;color:#BFE3F7;
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.profile-tag{
  display:inline-flex;align-items:center;gap:6px;
  background:rgba(140,204,242,.18);
  border:1px solid rgba(140,204,242,.5);
  color:#DDF2FF;
  padding:3px 10px;border-radius:999px;
  font-size:11px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;
}
.profile-close{
  position:absolute;top:16px;right:16px;
  width:34px;height:34px;border-radius:9px;
  border:1px solid rgba(255,255,255,.28);
  background:rgba(255,255,255,.08);color:#fff;
  display:grid;place-items:center;
  transition:background var(--dur) var(--ease);
}
.profile-close:hover{background:rgba(255,255,255,.22)}
.profile-close svg{width:16px;height:16px}
.profile-card__body{padding:24px 26px 6px}
.profile-group{margin-bottom:22px}
.profile-group__title{
  display:flex;align-items:center;gap:9px;
  font-family:var(--font-head);font-size:12px;font-weight:700;
  letter-spacing:.11em;text-transform:uppercase;color:var(--accent);
  margin-bottom:4px;
}
.profile-group__title::after{content:"";flex:1;height:1px;background:var(--border)}
.profile-card__body .kv{margin-top:8px}
.profile-card__body .kv th{width:40%;font-size:13.5px}
.profile-card__body .kv td{font-size:14px;color:var(--text)}
.profile-card__foot{
  display:flex;justify-content:space-between;align-items:center;gap:14px;
  padding:16px 26px 22px;flex-wrap:wrap;
}
.profile-note{font-size:12.5px;color:var(--muted);flex:1;min-width:200px}

/* =========================================================
   7. PRESENTATION MODE
   ========================================================= */
.present-bar{
  position:fixed;left:0;right:0;bottom:0;z-index:1100;
  background:var(--navy);color:#fff;
  padding:12px 20px;
  display:none;align-items:center;gap:16px;
  box-shadow:0 -6px 24px rgba(23,59,94,.2);
}
.present-bar__info{min-width:0;flex:1}
.present-bar__step{font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:var(--primary)}
.present-bar__title{
  font-family:var(--font-head);font-weight:700;font-size:14.5px;
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.present-bar__nav{display:flex;gap:8px;align-items:center}
.pbtn{
  width:40px;height:40px;border-radius:10px;
  border:1px solid rgba(255,255,255,.28);
  background:rgba(255,255,255,.08);color:#fff;
  display:grid;place-items:center;
  transition:background var(--dur) var(--ease);
}
.pbtn:hover:not(:disabled){background:rgba(255,255,255,.2)}
.pbtn:disabled{opacity:.35;cursor:not-allowed}
.pbtn svg{width:17px;height:17px}
.present-bar__exit{
  border:1px solid rgba(255,255,255,.28);background:transparent;
  color:#fff;border-radius:10px;height:40px;padding:0 15px;
  font-size:13px;font-weight:600;
}
.present-bar__exit:hover{background:rgba(255,255,255,.12)}
.present-hint{
  position:fixed;left:50%;top:82px;transform:translateX(-50%);
  z-index:1090;background:var(--navy);color:#fff;
  font-size:12.5px;padding:8px 16px;border-radius:999px;
  box-shadow:var(--shadow-sm);display:none;
}

body.presenting .sidebar,
body.presenting .topbar{display:none}
body.presenting .main{margin-left:0}
body.presenting .content{max-width:1100px;padding-bottom:120px}
body.presenting .present-bar{display:flex}
body.presenting .present-hint{display:block;animation:fadeaway 4s var(--ease) forwards}
@keyframes fadeaway{0%,70%{opacity:1} 100%{opacity:0;visibility:hidden} }

/* =========================================================
   8. RESPONSIVE
   ========================================================= */
@media (max-width:1100px){
  .content{max-width:100%}
  .gallery{grid-template-columns:repeat(2,1fr)}
  .team{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:900px){
  .sidebar{transform:translateX(-100%);width:280px;box-shadow:var(--shadow-sm)}
  .sidebar.is-open{transform:none}
  body.sb-collapsed .sidebar{width:280px}
  body.sb-collapsed .brand__text,
  body.sb-collapsed .sidebar__search span,
  body.sb-collapsed .nav-text,
  body.sb-collapsed .nav-label,
  body.sb-collapsed .sidebar__foot,
  body.sb-collapsed .nav-sub{display:block}
  body.sb-collapsed .nav-caret{display:block}
  body.sb-collapsed .sidebar__head{flex-direction:row;justify-content:flex-start;padding:20px 18px 16px}
  body.sb-collapsed .sidebar__collapse{margin-left:auto}
  body.sb-collapsed .nav-link{justify-content:flex-start;padding:9px 11px}
  body.sb-collapsed .sidebar__search{justify-content:flex-start;padding:9px 12px}
  .main{margin-left:0}
  .menu-btn{display:grid}
  .card{padding:26px 22px}
  .cover__top,.cover__body{padding:26px 22px}
  .cover__title{font-size:24px}
  .sec-head h2{font-size:22px}
  .grid-2,.grid-3{grid-template-columns:1fr}
  .stats{grid-template-columns:repeat(2,1fr)}
  .cover__meta{grid-template-columns:1fr}
  .toc-mini{columns:1}
  .task-card{padding:16px 18px}
}
@media (max-width:640px){
  body{font-size:15px}
  .profile-modal{padding:12px}
  .profile-card{max-height:92vh;border-radius:14px}
  .profile-card__head{flex-direction:column;text-align:center;gap:12px;padding:46px 18px 20px}
  .profile-card__id h3{font-size:17px;white-space:normal}
  .profile-card__id p{white-space:normal}
  .profile-close{top:12px;right:12px}
  .profile-card__body{padding:20px 16px 4px}
  .profile-card__foot{padding:14px 16px 20px}
  .kv th,.kv td{display:block;width:auto}
  .kv th{border-bottom:0;padding-bottom:0}
  .kv tr:last-child td{border-bottom:0}
  .topbar{padding:0 14px;gap:9px}
  .btn__label{display:none}
  .btn{padding:0;width:38px;justify-content:center}
  .breadcrumb .crumb-hide{display:none}
  .content{padding:22px 14px 80px}
  .card{padding:22px 16px;border-radius:10px}
  .gallery{grid-template-columns:1fr 1fr;gap:10px}
  .works{grid-template-columns:1fr;gap:14px}
  .team{grid-template-columns:1fr}
  .team-card h4{font-size:13px}
  .sign{flex-direction:column;gap:22px}
  .toc .toc-dots{display:none}
  .toc .toc-num{flex-basis:52px}
  .present-bar{padding:10px 12px;gap:10px}
  .present-bar__exit{padding:0 10px;font-size:12px}
  h3.sub{font-size:16px;flex-wrap:wrap}
  .illus-note{padding:10px 12px;font-size:12.5px}
  .task-card{padding:14px}
  .work-step__title{font-size:14.5px}
  .fig-box--doc{padding:5px}
  .figure--doc figcaption{font-size:12px}
}

/* =========================================================
   9. PRINT / EXPORT PDF
   ========================================================= */
@media print{
  @page{size:A4;margin:16mm 15mm}
  html{scroll-behavior:auto}
  body{
    background:#fff;color:#000;font-size:11.5pt;line-height:1.6;
  }
  .sidebar,.topbar,.overlay,.search-modal,.profile-modal,
  .present-bar,.present-hint,.sidebar__search,.no-print{display:none !important}
  .main{margin-left:0 !important}
  .content{max-width:100% !important;padding:0 !important;margin:0 !important}
  .section{margin-bottom:14pt;opacity:1 !important;transform:none !important;page-break-inside:auto}
  .js .section.reveal{opacity:1 !important;transform:none !important}
  .card,.cover{
    border:1px solid #c9d7e3 !important;
    box-shadow:none !important;padding:16pt 18pt !important;
    page-break-inside:auto;
  }
  .cover__top{background:#173B5E !important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
  h2,h3,h4{page-break-after:avoid;color:#173B5E !important}
  h3.sub{page-break-after:avoid}
  table,.figure,.quote,.attach,.mini-card,.steps li,.team-card{page-break-inside:avoid}
  .table-scroll{overflow:visible !important}
  table.data{min-width:0 !important;font-size:9.5pt}
  .fig-box--doc{min-height:0 !important;background:#fff !important;border:1px solid #c9d7e3 !important}
  .fig-box--doc img{max-height:80mm;width:auto;max-width:100%;margin:0 auto}
  .task-card{border:1px solid #c9d7e3 !important;background:#fff !important}
  table.data caption,.badge,.mini-card .ico,.attach__ico,.steps li::before,.stat,.task-card__eyebrow{
    -webkit-print-color-adjust:exact;print-color-adjust:exact;
  }
  table.data thead{display:table-header-group}
  table.data tr{page-break-inside:avoid}
  .gallery{grid-template-columns:repeat(3,1fr)}
  .fig-box{min-height:120pt;background:#EEF6FD !important;border:1px dashed #4DA8DA !important}
  .fig-box--logo{min-height:0;background:#fff !important;border:1px solid #E2E8F2 !important}
  .fig-box--work{min-height:0 !important;background:#fff !important;border:1px solid #c9d7e3 !important}
  .fig-box--work img{max-height:95mm;width:auto;max-width:100%;margin:0 auto}
  a{color:#173B5E !important;text-decoration:none}
  .section.reveal{opacity:1 !important;transform:none !important}
}
</style>
</head>
<body>
<div class="overlay" id="overlay"></div>
<aside class="sidebar" id="sidebar" aria-label="Daftar isi profil perusahaan">
  <div class="sidebar__head">
    <div class="brand">
      <button class="brand__logo" id="btnProfile" type="button"
              title="Lihat profil data diri peserta PKL"
              aria-label="Lihat profil data diri peserta PKL">
        <span class="brand__avatar">
          <svg class="fallback" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.4 2.4 4.6-5.2"/></svg>
          <img class="brand__mark" src="assets/images/foto-siswa.jpg" alt="Foto I Putu Gede Septyadi Ramaditya Nugraha" onerror="this.remove()">
        </span>
        <span class="brand__view" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
        </span>
      </button>
      <div class="brand__text">
        <div class="brand__title">ADE RAMADITYA</div>
        <div class="brand__sub">PT INDO APPS SOLUSINDO</div>
      </div>
    </div>
    <button class="sidebar__collapse" id="btnCollapse" type="button" title="Ciutkan sidebar" aria-label="Ciutkan sidebar">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
  </div>

  <button class="sidebar__search" id="btnSearch" type="button">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
    <span>Cari bagian profil...</span>
  </button>

  <nav class="sidebar__nav" id="sidebarNav">
    <div class="nav-label">Profil Perusahaan</div>

    <div class="nav-item" data-group>
      <a class="nav-link" href="#sejarah" data-target="sejarah">
        <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg></span>
        <span class="nav-text">Sejarah Perusahaan</span>
        <svg class="nav-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
      </a>
      <ul class="nav-sub">
        <li><a href="#sejarah-singkat" data-target="sejarah-singkat">1.1 Sekilas Tentang IndoApps</a></li>
        <li><a href="#sejarah-perkembangan" data-target="sejarah-perkembangan">1.2 Tiga Fase Perkembangan</a></li>
      </ul>
    </div>

    <div class="nav-item" data-group>
      <a class="nav-link" href="#visi-misi" data-target="visi-misi">
        <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg></span>
        <span class="nav-text">Visi &amp; Misi</span>
        <svg class="nav-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
      </a>
      <ul class="nav-sub">
        <li><a href="#visi" data-target="visi">2.1 Visi Perusahaan</a></li>
        <li><a href="#misi" data-target="misi">2.2 Misi Perusahaan</a></li>
      </ul>
    </div>

    <div class="nav-item" data-group>
      <a class="nav-link" href="#produk" data-target="produk">
        <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/><path d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/></svg></span>
        <span class="nav-text">Produk Perusahaan</span>
        <svg class="nav-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
      </a>
      <ul class="nav-sub">
        <li><a href="#produk-web" data-target="produk-web">3.1 Produk Web Apps</a></li>
        <li><a href="#produk-mobile" data-target="produk-mobile">3.2 Produk Mobile Apps</a></li>
        <li><a href="#produk-desktop" data-target="produk-desktop">3.3 Produk Desktop Apps</a></li>
        <li><a href="#produk-iot" data-target="produk-iot">3.4 Produk IoT &amp; Enterprise</a></li>
        <li><a href="#produk-marketing" data-target="produk-marketing">3.5 Marketing &amp; Videography</a></li>
        <li><a href="#produk-support" data-target="produk-support">3.6 SEO, Domain &amp; Hosting</a></li>
        <li><a href="#portofolio" data-target="portofolio">3.7 Portofolio Proyek</a></li>
      </ul>
    </div>

    <div class="nav-label">Sorotan</div>

    <div class="nav-item" data-group>
      <a class="nav-link" href="#fakta-menarik" data-target="fakta-menarik">
        <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.5 5.2 5.5.8-4 3.9.9 5.6L12 16l-4.9 2.5.9-5.6-4-3.9 5.5-.8z"/></svg></span>
        <span class="nav-text">Fakta Menarik</span>
        <svg class="nav-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
      </a>
      <ul class="nav-sub">
        <li><a href="#angka-kunci" data-target="angka-kunci">4.1 Angka Kunci</a></li>
        <li><a href="#keunggulan" data-target="keunggulan">4.2 Mengapa Memilih IndoApps</a></li>
        <li><a href="#proses-kerja" data-target="proses-kerja">4.3 Proses Kerja Lima Langkah</a></li>
        <li><a href="#hal-unik" data-target="hal-unik">4.4 Hal Unik yang Menarik</a></li>
      </ul>
    </div>

    <div class="nav-item" data-group>
      <a class="nav-link" href="#tim" data-target="tim">
        <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="3.4"/><path d="M21 21v-2a4 4 0 0 0-3-3.8"/></svg></span>
        <span class="nav-text">Tim Profesional</span>
        <svg class="nav-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
      </a>
      <ul class="nav-sub">
        <li><a href="#kenal-tim" data-target="kenal-tim">5.1 Kenal Timnya</a></li>
        <li><a href="#peran-tim" data-target="peran-tim">5.2 Sebaran Peran</a></li>
        <li><a href="#galeri-tim" data-target="galeri-tim">5.3 Galeri Tim</a></li>
        <li><a href="#peran-unik" data-target="peran-unik">5.4 Peran Paling Unik</a></li>
      </ul>
    </div>

    <div class="nav-item" data-group>
      <a class="nav-link" href="#unik" data-target="unik">
        <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6"/><path d="M10 21h4"/><path d="M12 3a6 6 0 0 0-3.6 10.8c.6.5.9 1.2.9 1.9V16h5.4v-.3c0-.7.3-1.4.9-1.9A6 6 0 0 0 12 3z"/></svg></span>
        <span class="nav-text">Fakta Unik</span>
        <svg class="nav-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
      </a>
      <ul class="nav-sub">
        <li><a href="#tahukah-anda" data-target="tahukah-anda">6.1 Tahukah Anda?</a></li>
        <li><a href="#artikel" data-target="artikel">6.2 Artikel Terbaru Blog</a></li>
        <li><a href="#fitur-unik" data-target="fitur-unik">6.3 Cara Pesan &amp; Lacak Proyek</a></li>
      </ul>
    </div>

    <div class="nav-label">Proyek Saya</div>

    <div class="nav-item" data-group>
      <a class="nav-link" href="#proyek-mandiri" data-target="proyek-mandiri">
        <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6l-4 6 4 6M16 6l4 6-4 6"/></svg></span>
        <span class="nav-text">Proyek Mandiri &amp; Solusi</span>
        <svg class="nav-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
      </a>
      <ul class="nav-sub">
        <li><a href="#proyek-gambaran" data-target="proyek-gambaran">7.1 Gambaran Umum Proyek</a></li>
        <li><a href="#proyek-masalah" data-target="proyek-masalah">7.2 Masalah &amp; Solusi</a></li>
        <li><a href="#proyek-proses" data-target="proyek-proses">7.3 Proses Pengerjaan</a></li>
        <li><a href="#proyek-hasil" data-target="proyek-hasil">7.4 Hasil &amp; Manfaat</a></li>
      </ul>
    </div>

    <div class="nav-label">Dokumentasi Instalasi</div>

    <div class="nav-item" data-group>
      <a class="nav-link" href="#deskripsi-tugas" data-target="deskripsi-tugas">
        <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 17v3h16v-3"/></svg></span>
        <span class="nav-text">Deskripsi Tugas</span>
        <svg class="nav-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
      </a>
      <ul class="nav-sub">
        <li><a href="#tugas-1-xampp" data-target="tugas-1-xampp">8.1 Tugas 1: Instalasi XAMPP</a></li>
        <li><a href="#langkah-xampp" data-target="langkah-xampp">8.2 Langkah Instalasi XAMPP</a></li>
        <li><a href="#tugas-2-laravel" data-target="tugas-2-laravel">8.3 Tugas 2: Instalasi Laravel</a></li>
        <li><a href="#langkah-laravel" data-target="langkah-laravel">8.4 Langkah Instalasi Laravel</a></li>
      </ul>
    </div>
  </nav>

  <div class="sidebar__foot">Tahun Pelajaran [TAHUN PELAJARAN]</div>
</aside>
<div class="main" id="main">
  <header class="topbar no-print">
    <button class="icon-btn menu-btn" id="btnMenu" type="button" aria-label="Buka menu">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>

    <div class="breadcrumb">
      <span class="crumb-hide">Profil Perusahaan</span>
      <span class="sep crumb-hide">/</span>
      <strong id="crumbCurrent">Sejarah Perusahaan</strong>
    </div>

    <div class="topbar__actions">
      <button class="btn" id="btnSearchTop" type="button" title="Cari bagian">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <span class="btn__label">Cari</span>
      </button>
      <button class="btn" id="btnPresent" type="button" title="Mode presentasi (P)">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M12 16v4M8 20h8"/></svg>
        <span class="btn__label">Presentasi</span>
      </button>
      <button class="btn btn--primary" id="btnPrint" type="button" title="Cetak / simpan sebagai PDF">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6"/><rect x="4" y="9" width="16" height="8" rx="2"/><path d="M8 17h8v4H8z"/></svg>
        <span class="btn__label">Cetak / PDF</span>
      </button>
    </div>
  </header>
  <main class="content" id="content">

    <!-- ================= SEJARAH PERUSAHAAN ================= -->
  <section class="section reveal" id="sejarah" data-chapter="1" data-title="Sejarah Perusahaan">
    <div class="card">
      <div class="sec-head">
        <span class="badge">Bagian 1</span>
        <h2 data-toc="SEJARAH PERUSAHAAN" data-num="1"><span class="num">1.</span>SEJARAH PERUSAHAAN</h2>
        <p class="sec-lead">Jejak langkah PT IndoApps Solusindo &mdash; dari tim pengembang web di Denpasar menjadi mitra transformasi digital bagi ratusan bisnis dan institusi di Bali.</p>
      </div>

      <h3 class="sub" id="sejarah-singkat" data-toc="1.1 Sekilas Tentang IndoApps" data-num="1.1"><span class="code">1.1</span> Sekilas Tentang IndoApps</h3>
      <p><strong>PT IndoApps Solusindo</strong> adalah perusahaan teknologi informasi yang bergerak di bidang pengembangan aplikasi dan solusi digital, berlokasi di <strong>Jl. Ganetri IV No. 4, Tonja, Denpasar Utara, Bali 80235</strong>. Perusahaan ini berdiri dan dipimpin oleh <strong>Prof.Dr.I Nengah Laba</strong> sebagai Founder &amp; CEO yang sekaligus berperan sebagai Lead Consultant bagi para klien.</p>
      <p>Semboyan yang selalu ditonjolkan IndoApps adalah <strong>&ldquo;Indo Apps Solusindo Bergerak Memberi Solusi&rdquo;</strong>. Berawal dari layanan pembuatan website, kini perusahaan mengembangkan sembilan kategori layanan digital web, mobile, desktop, IoT, enterprise software, digital marketing, videografi, SEO, hingga domain hosting &mdash; dengan didukung tim berjumlah 22 profesional dari beragam keahlian: konsultan, UI/UX designer, web &amp; apps developer, hingga IT support.</p>

      <figure class="figure figure--logo">
        <div class="fig-box fig-box--logo">
          <img src="assets/logo/logo-perusahaan.png" alt="Logo IndoApps">
        </div>
        <figcaption>Logo resmi PT IndoApps Solusindo</figcaption>
      </figure>

      <table class="kv">
        <tr><th>Nama Perusahaan</th><td>PT. IndoApps Solusindo</td></tr>
        <tr><th>Pendiri / CEO</th><td>Prof. Dr. I Nengah Laba</td></tr>
        <tr><th>Alamat Kantor</th><td>Jl. Ganetri IV No. 4, Tonja, Denpasar Utara, Bali 80235</td></tr>
        <tr><th>Telepon</th><td>+62 821-8189-896</td></tr>
        <tr><th>Email</th><td>partners@indoapps.id</td></tr>
        <tr><th>Website</th><td>www.indoapps.id</td></tr>
        <tr><th>Bidang Usaha</th><td>Pengembangan web, mobile &amp; desktop apps, IoT, digital marketing, videografi, SEO, domain &amp; hosting</td></tr>
        <tr><th>Jumlah Tim</th><td>22 orang profesional</td></tr>
      </table>

      <h3 class="sub" id="sejarah-perkembangan" data-toc="1.2 Tiga Fase Perkembangan Layanan" data-num="1.2"><span class="code">1.2</span> Tiga Fase Perkembangan Layanan</h3>
      <div class="grid-3">
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01"/></svg></div>
          <h4>Fase 1 &mdash; Web First</h4>
          <p>Awal mula dari layanan landing page, company profile, dan website e-commerce untuk bisnis kecil menengah di Bali.</p>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2.5" width="10" height="19" rx="2.4"/><path d="M11 18.5h2"/></svg></div>
          <h4>Fase 2 &mdash; Multi Platform</h4>
          <p>Menjangkau mobile apps, desktop apps, IoT, dan enterprise software untuk kebutuhan operasional perusahaan berskala besar.</p>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></div>
          <h4>Fase 3 &mdash; Growth &amp; AI</h4>
          <p>Fokus pada pertumbuhan bisnis: digital marketing, SEO, hingga dashboard analitik berbasis kecerdasan buatan.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= VISI & MISI ================= -->
  <section class="section reveal" id="visi-misi" data-chapter="2" data-title="Visi &amp; Misi">
    <div class="card">
      <div class="sec-head">
        <span class="badge">Bagian 2</span>
        <h2 data-toc="VISI DAN MISI PERUSAHAAN" data-num="2"><span class="num">2.</span>VISI DAN MISI PERUSAHAAN</h2>
        <p class="sec-lead">Arah, tujuan, dan komitmen yang mendasari setiap solusi digital yang dibangun oleh PT IndoApps Solusindo.</p>
      </div>

      <h3 class="sub" id="visi" data-toc="2.1 Visi Perusahaan" data-num="2.1"><span class="code">2.1</span> Visi Perusahaan</h3>
      <div class="grid-2">
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg></div>
          <h4>VISI</h4>
          <p>Menjadi penyedia solusi teknologi informasi dan aplikasi terdepan untuk mendorong transformasi digital serta menjadikan klien lebih terkoneksi, inovatif dan efisien. </p>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M7 15l3-3-3-3M13 15l3-3-3-3"/><rect x="3" y="4" width="18" height="16" rx="2.4"/></svg></div>
          <h4>SEMBOYAN</h4>
          <p><strong>&ldquo;Indo Apps Solusindo Bergerak Memberi Solusi.&rdquo;</strong><br>Solusi digital yang inovatif, efektif, dan tepat guna bukan sekadar teknologi, melainkan dampak nyata bagi bisnis.</p>
        </div>
      </div>

      <h3 class="sub" id="misi" data-toc="2.2 Misi Perusahaan" data-num="2.2"><span class="code">2.2</span> Misi Perusahaan</h3>
      <p>Berikut komitmen yang dinyatakan IndoApps dalam menghadirkan layanannya:</p>
      <ol>
        <li>Mengembangkan <strong>aplikasi dan sistem teknologi informasi yang inovatif</strong> untuk memenuhi kebutuhan klien. </li>
        <li>Memberikan <strong>layanan berkualitas</strong> untuk mendukung pelanggan dalam mencapai <strong>kesuksesan.</strong> </li>
        <li>Menjadi <strong>pusat keunggulan</strong> dalam penelitian dan pengembangan <strong>teknologi informasi.</strong></li>
        <li>Mendorong <strong>pertumbuhan profesional</strong> pemangku kepentingan.</li>
        <li>Memberikan <strong>kontribusi positif</strong> kepada sekolah, perguruan tinggi dan komunitas melalui <strong>kolaborasi.</strong> </li>
        <li>Mendorong gerakan <strong>teknologi ramah lingkungan.</strong></li>
      </ol>

      <div class="quote">
        <strong>Catatan Pengisian</strong>
        Visi dan misi di atas disusun dari pernyataan resmi perusahaan pada situs <b>www.indoapps.id</b> (deskripsi perusahaan, semboyan, dan keunggulan layanan). Bila pihak perusahaan memiliki dokumen visi &amp; misi resmi, ganti teks di atas dengan kutipan persis dari dokumen tersebut.
      </div>
    </div>
  </section>

  <!-- ================= PRODUK PERUSAHAAN ================= -->
  <section class="section reveal" id="produk" data-chapter="3" data-title="Produk Perusahaan">
    <div class="card">
      <div class="sec-head">
        <span class="badge">Bagian 3</span>
        <h2 data-toc="PRODUK PERUSAHAAN" data-num="3"><span class="num">3.</span>PRODUK PERUSAHAAN</h2>
        <p class="sec-lead">Katalog produk IndoApps: 16 produk siap pakai yang terbagi dalam 9 kategori layanan digital &mdash; masing-masing tersedia dalam tiga pilihan paket.</p>
      </div>

      <h3 class="sub" id="produk-web" data-toc="3.1 Produk Web Apps" data-num="3.1"><span class="code">3.1</span> Produk Web Apps</h3>
      <p>Pembangunan website profesional dari landing page hingga web application kompleks.</p>
      <div class="grid-3">
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/></svg></div>
          <h4>Landing Page</h4>
          <p>Halaman tunggal yang fokus pada satu tujuan: promosi produk, kampanye, atau pengumpulan calon pelanggan.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-5h6v5"/></svg></div>
          <h4>Company Profile</h4>
          <p>Website profil perusahaan yang menampilkan identitas, layanan, portofolio, dan kontak bisnis Anda.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18l-2 9H5z"/><circle cx="9" cy="19" r="1.6"/><circle cx="17" cy="19" r="1.6"/></svg></div>
          <h4>E-Commerce</h4>
          <p>Toko daring lengkap dengan katalog produk, keranjang belanja, pembayaran online, dan manajemen pesanan.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
      </div>

      <div class="works">
        <figure class="figure figure--work">
          <div class="fig-box fig-box--work">
            <img src="assets/images/karya/cafe-fratello.png" alt="Tampilan website Cafe Fratello Kerobokan" loading="lazy" onerror="this.closest('figure').remove()">
          </div>
          <figcaption>Cafe Fratello Kerobokan &mdash; contoh karya <b>Web Development</b> pada produk Website (company profile restoran).</figcaption>
        </figure>
        <figure class="figure figure--work">
          <div class="fig-box fig-box--work">
            <img src="assets/images/karya/indo-tour.png" alt="Tampilan website Indo Tour" loading="lazy" onerror="this.closest('figure').remove()">
          </div>
          <figcaption>Indo Tour &mdash; contoh karya <b>Web Design</b> pada produk Website (landing page agen perjalanan).</figcaption>
        </figure>
      </div>

      <h3 class="sub" id="produk-mobile" data-toc="3.2 Produk Mobile Apps" data-num="3.2"><span class="code">3.2</span> Produk Mobile Apps</h3>
      <p>Aplikasi mobile Android dan iOS yang dirancang untuk kebutuhan bisnis Anda.</p>
      <div class="grid-2">
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2.5" width="10" height="19" rx="2.4"/><path d="M11 18.5h2"/></svg></div>
          <h4>Company App</h4>
          <p>Aplikasi resmi perusahaan untuk katalog, loyalty, notifikasi promo, dan kanal komunikasi dengan pelanggan.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16V7h11v9"/><path d="M14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg></div>
          <h4>Delivery App</h4>
          <p>Sistem pesan-antar dengan pelacakan order, penugasan kurir, dan pemantauan status pengantaran real-time.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
      </div>

      <figure class="figure figure--work">
        <div class="fig-box fig-box--work">
          <img src="assets/images/karya/bumdes-paksebali.png" alt="Tampilan aplikasi mobile BUMDES Desa Paksebali Klungkung" loading="lazy" onerror="this.closest('figure').remove()">
        </div>
        <figcaption>BUMDES Desa Paksebali Klungkung &mdash; contoh karya <b>Apps Development</b> pada produk Aplikasi Mobile (aplikasi BUMDES desa).</figcaption>
      </figure>

      <h3 class="sub" id="produk-desktop" data-toc="3.3 Produk Desktop Apps" data-num="3.3"><span class="code">3.3</span> Produk Desktop Apps</h3>
      <p>Aplikasi desktop custom untuk kebutuhan operasional perusahaan Anda.</p>
      <div class="grid-2">
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M12 16v4M8 20h8"/></svg></div>
          <h4>Inventory Management</h4>
          <p>Pengelolaan stok, barang masuk-keluar, dan laporan persediaan agar rantai persediaan terpantau rapi.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="8" r="3.4"/><path d="M3 20c0-3.5 3.1-5.6 7-5.6"/><rect x="15" y="13" width="6" height="7" rx="1.6"/><path d="M17 13v-2h2v2"/></svg></div>
          <h4>HR Management</h4>
          <p>Data karyawan, absensi, cuti, dan penggajian dalam satu sistem yang terpusat dan mudah dijalankan.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
      </div>

      <figure class="figure figure--work">
        <div class="fig-box fig-box--work">
          <img src="assets/images/karya/ecommerce-dev-launching.png" alt="Contoh karya E-Commerce Dev pada produk Desktop Apps" loading="lazy" onerror="this.closest('figure').remove()">
        </div>
        <figcaption>E-Commerce Dev &mdash; contoh karya <b>Desktop Apps</b> untuk pengembangan aplikasi bisnis dan peluncuran produk digital.</figcaption>
      </figure>

      <h3 class="sub" id="produk-iot" data-toc="3.4 Produk IoT & Enterprise" data-num="3.4"><span class="code">3.4</span> Produk IoT &amp; Enterprise</h3>
      <p>Solusi Internet of Things untuk otomasi dan monitoring, ditambah software enterprise untuk skala besar.</p>
      <div class="grid-3">
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.6"/></svg></div>
          <h4>Smart Monitoring</h4>
          <p>Pemantauan perangkat dan lingkungan secara real-time untuk kendali operasional yang lebih cepat.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l9-7 9 7"/><path d="M6 10v10h12V10"/><path d="M10 20v-5h4v5"/></svg></div>
          <h4>Smart Home / Office</h4>
          <p>Otomasi peralatan dan pencahayaan berbasis jaringan untuk kenyamanan serta efisiensi energi.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/></svg></div>
          <h4>Enterprise Software</h4>
          <p>Software enterprise custom untuk mengelola proses bisnis berskala besar secara terintegrasi.</p>
          <div class="chips"><span class="chip">Kustom sesuai kebutuhan</span></div>
        </div>
      </div>

      <figure class="figure figure--work">
        <div class="fig-box fig-box--work">
          <img src="assets/images/karya/network-engineer.png" alt="Materi solusi network engineer: konfigurasi protokol jaringan dan LAN" loading="lazy" onerror="this.closest('figure').remove()">
        </div>
        <figcaption>Network Engineer &mdash; contoh karya <b>IoT Development</b> pada produk IoT &amp; Enterprise (perancangan &amp; pemeliharaan jaringan).</figcaption>
      </figure>

      <h3 class="sub" id="produk-marketing" data-toc="3.5 Produk Digital Marketing & Videography" data-num="3.5"><span class="code">3.5</span> Produk Digital Marketing &amp; Videography</h3>
      <div class="grid-2">
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10v4h4l5 4V6L7 10z"/><path d="M16 8.5a5 5 0 0 1 0 7"/></svg></div>
          <h4>Social Media Management</h4>
          <p>Pengelolaan konten dan interaksi media sosial agar brand bisnis hadir secara konsisten.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></div>
          <h4>Google Ads</h4>
          <p>Iklan berbayar yang terukur untuk mendatangkan pengunjung dan calon pelanggan berkualitas.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="13" height="12" rx="2"/><path d="M16 10l5-3v10l-5-3"/></svg></div>
          <h4>Company Profile Video</h4>
          <p>Video profil perusahaan profesional untuk branding, presentasi, dan media sosial resmi.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><circle cx="12" cy="13.5" r="3.2"/><path d="M9 7l1.5-2h3L15 7"/></svg></div>
          <h4>Product Video</h4>
          <p>Video produk yang menonjolkan fitur dan keunggulan untuk mendukung kampanye penjualan.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
      </div>

      <figure class="figure figure--work">
        <div class="fig-box fig-box--work">
          <img src="assets/images/karya/photoshoot-bangli.png" alt="Karya videografi Photoshoot Location in Bangli" loading="lazy" onerror="this.closest('figure').remove()">
        </div>
        <figcaption>Photoshoot Location in Bangli &mdash; contoh karya <b>Videography</b> pada produk Digital Marketing &amp; Videography.</figcaption>
      </figure>

      <h3 class="sub" id="produk-support" data-toc="3.6 Produk SEO, Domain & Hosting" data-num="3.6"><span class="code">3.6</span> Produk SEO, Domain &amp; Hosting</h3>
      <div class="grid-3">
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></div>
          <h4>SEO Basic</h4>
          <p>Optimasi mesin pencari untuk meningkatkan visibilitas dan traffic organik website bisnis.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 2.5 15.3 0 18M12 3c-2.5 2.7-2.5 15.3 0 18"/></svg></div>
          <h4>Domain Registration</h4>
          <p>Pendaftaran nama domain resmi sebagai identitas digital brand Anda di internet.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/><path d="M7 7h.01M7 17h.01"/></svg></div>
          <h4>Web Hosting</h4>
          <p>Layanan hosting dan email yang menjamin website tetap cepat, aman, dan selalu daring.</p>
          <div class="chips"><span class="chip">3 pilihan paket</span></div>
        </div>
      </div>

      <div class="works">
        <figure class="figure figure--work">
          <div class="fig-box fig-box--work">
            <img src="assets/images/karya/jaringan-komputer-it-support.png" alt="Contoh layanan jaringan komputer dan IT Support" loading="lazy" onerror="this.closest('figure').remove()">
          </div>
          <figcaption>Jaringan Komputer &amp; IT Support &mdash; dukungan infrastruktur yang melengkapi layanan <b>SEO, Domain &amp; Hosting</b>.</figcaption>
        </figure>
        <figure class="figure figure--work">
          <div class="fig-box fig-box--work">
            <img src="assets/images/karya/domain-hosting.png" alt="Contoh penawaran paket Domain dan Hosting" loading="lazy" onerror="this.closest('figure').remove()">
          </div>
          <figcaption>Domain &amp; Hosting &mdash; contoh paket identitas digital dan hosting untuk website bisnis.</figcaption>
        </figure>
      </div>

      <h3 class="sub" id="portofolio" data-toc="3.7 Portofolio Proyek" data-num="3.7"><span class="code">3.7</span> Portofolio Proyek</h3>
      <p>Sebagian proyek unggulan yang telah dikerjakan IndoApps untuk klien di Bali dan luar Bali:</p>
      <div class="table-wrap">
        <div class="table-scroll">
          <table class="data" data-fig-table>
            <caption>Portofolio Proyek PT IndoApps Solusindo</caption>
            <thead>
              <tr>
                <th class="center" style="width:52px">No.</th>
                <th style="width:32%">Nama Proyek</th>
                <th style="width:22%">Kategori</th>
                <th>Uraian Singkat</th>
              </tr>
            </thead>
            <tbody>
              <tr><td class="center">1</td><td>Business Intelligence &amp; Data Analytics</td><td>Web Apps</td><td>Sistem analitik dengan laporan interaktif, prediksi tren pasar, dan dashboard berbasis AI (September 2026).</td></tr>
              <tr><td class="center">2</td><td>Kamaniiya Hotel</td><td>Digital Marketing</td><td>Dukungan pemasaran digital untuk jaringan villa dan hotel Kamaniiya di Ubud &amp; Seminyak (Agustus 2026).</td></tr>
              <tr><td class="center">3</td><td>STP Mataram</td><td>Digital Marketing</td><td>Promosi digital untuk Sekolah Tinggi Pariwisata Mataram, Nusa Tenggara Barat (Agustus 2026).</td></tr>
              <tr><td class="center">4</td><td>Gili Wanders</td><td>Web Apps</td><td>Website pariwisata dengan informasi destinasi dan sistem booking online yang cepat serta responsif.</td></tr>
              <tr><td class="center">5</td><td>Website &amp; Sistem Informasi Klien</td><td>Web / Enterprise</td><td>Company profile, jurnal ilmiah, sekolah, kampus, instansi pemerintah, dan UMKM di Bali &mdash; seperti Oditurat Militer III-13 Denpasar, Denpasar Institute, dan Penerbit Yaguwipa.</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <p style="font-size:13px;color:var(--muted)">Daftar lengkap produk, paket, dan harga tersedia pada laman <b>Layanan</b> di www.indoapps.id.</p>
    </div>
  </section>

  <!-- ================= FAKTA MENARIK ================= -->
  <section class="section reveal" id="fakta-menarik" data-chapter="4" data-title="Fakta Menarik">
    <div class="card">
      <div class="sec-head">
        <span class="badge">Bagian 4</span>
        <h2 data-toc="FAKTA MENARIK PERUSAHAAN" data-num="4"><span class="num">4.</span>FAKTA MENARIK PERUSAHAAN</h2>
        <p class="sec-lead">Sisi menarik IndoApps yang jarang muncul pada profil perusahaan biasa &mdash; angka kunci, keunggulan, cara kerja tim, hingga kisah kolaborasi dengan dunia pendidikan.</p>
      </div>

      <h3 class="sub" id="angka-kunci" data-toc="4.1 Angka Kunci IndoApps" data-num="4.1"><span class="code">4.1</span> Angka Kunci IndoApps</h3>
      <div class="stats">
        <div class="stat"><b>2017</b><span>Jejak digital perusahaan</span></div>
        <div class="stat"><b>9</b><span>Kategori layanan digital</span></div>
        <div class="stat"><b>16</b><span>Produk siap pakai</span></div>
        <div class="stat"><b>22</b><span>Tim profesional</span></div>
      </div>
      <p>Selain angka di atas, IndoApps menyebut telah dipercaya oleh <strong>ratusan klien</strong> &mdash; mulai dari villa, kafe, dan restoran, hingga kampus, sekolah, jurnal ilmiah, BUMDes, bahkan instansi militer.</p>

      <h3 class="sub" id="keunggulan" data-toc="4.2 Mengapa Memilih IndoApps?" data-num="4.2"><span class="code">4.2</span> Mengapa Memilih IndoApps?</h3>
      <div class="grid-2">
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></div>
          <h4>Pengalaman Bertahun-tahun</h4>
          <p>Telah dipercaya ratusan klien untuk menangani berbagai skala proyek teknologi informasi.</p>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="3.4"/><path d="M21 21v-2a4 4 0 0 0-3-3.8"/></svg></div>
          <h4>Tim Profesional &amp; Ahli</h4>
          <p>Didukung konsultan, UI/UX designer, web &amp; apps developer, hingga IT support yang ahli di bidangnya.</p>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M7 10v4M17 10v4"/></svg></div>
          <h4>Harga Transparan</h4>
          <p>Struktur harga kompetitif dengan tiga pilihan paket dan tanpa biaya tersembunyi.</p>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 0-3.5 7.1L21 21z"/><path d="M9 11h6M9 14h4"/></svg></div>
          <h4>Dukungan After-Sales</h4>
          <p>Layanan pemeliharaan dan bantuan teknis prioritas setelah proyek selesai dikerjakan.</p>
        </div>
      </div>

      <h3 class="sub" id="proses-kerja" data-toc="4.3 Proses Kerja Lima Langkah" data-num="4.3"><span class="code">4.3</span> Proses Kerja Lima Langkah</h3>
      <p>Setiap proyek di IndoApps dikerjakan mengalir melalui lima tahap berikut:</p>
      <ol class="steps">
        <li><strong>Konsultasi</strong><br><span style="color:var(--muted);font-size:14px">Diskusi mendalam untuk memahami kebutuhan dan target bisnis klien.</span></li>
        <li><strong>Desain</strong><br><span style="color:var(--muted);font-size:14px">Pembuatan prototipe antarmuka UI/UX yang modern dan mudah digunakan.</span></li>
        <li><strong>Development</strong><br><span style="color:var(--muted);font-size:14px">Penulisan kode program dengan teknologi terkini sesuai kebutuhan proyek.</span></li>
        <li><strong>Testing</strong><br><span style="color:var(--muted);font-size:14px">Uji coba menyeluruh untuk memastikan kualitas, keamanan, dan kenyamanan pengguna.</span></li>
        <li><strong>Launch</strong><br><span style="color:var(--muted);font-size:14px">Peluncuran produk digital ke produksi disertai pendampingan pasca-peluncuran.</span></li>
      </ol>

      <h3 class="sub" id="hal-unik" data-toc="4.4 Hal Unik yang Menarik" data-num="4.4"><span class="code">4.4</span> Hal Unik yang Menarik</h3>
      <ul class="points">
        <li><strong>Semboyan yang selalu menemani.</strong> &ldquo;Indo Apps Solusindo Bergerak Memberi Solusi&rdquo; nama perusahaannya sendiri sudah mengandung kata <em>solusi</em>, menegaskan bahwa mereka menjual hasil, bukan sekadar kode program.</li>
        <li><strong>CEO sekaligus konsultan.</strong> Dr. I Nengah Laba tercatat sebagai Founder &amp; CEO sekaligus Lead Consultant pimpinan perusahaan langsung terlibat dalam merancang solusi klien.</li>
        <li><strong>Klien dari sektor yang tidak biasa.</strong> Tidak hanya UMKM dan hospitality, IndoApps juga dipercaya oleh <strong>Oditurat Militer III-13 Denpasar</strong>, kampus, sekolah, jurnal ilmiah, hingga BUMDes bukti kepercayaan lintas sektor.</li>
        <li><strong>Jembatan kampus dan industri.</strong> Menandatangani kerjasama strategis dengan FTI Universitas Undhira Bali pada 2 Juli 2024 yang mencakup magang, rekrutmen lulusan, sampai pengembangan pusat riset bersama (Centre of Excellence).</li>
        <li><strong>Ramah terhadap pelajar.</strong> IndoApps rutin menerima siswa PKL bahkan menggelar pertemuan bersama orang tua/wali siswa PKL pada 11 November 2026, sesuatu yang jarang dilakukan perusahaan teknologi.</li>
        <li><strong>Konsisten berbagi ilmu.</strong> Blog IndoApps memuat ratusan artikel wawasan teknologi: AI, big data, cybersecurity, low-code, hingga strategi karier digital.</li>
      </ul>

      <div class="quote">
        <strong>Ringkasan</strong>
        IndoApps membuktikan bahwa perusahaan teknologi lokal Bali mampu bersaing: layanan lengkap dari website sampai AI, harga transparan, proses kerja rapi, serta komitmen terhadap dunia pendidikan melalui kerjasama kampus dan program PKL.
      </div>
    </div>
  </section>

  <!-- ================= TIM PROFESIONAL ================= -->
  <section class="section reveal" id="tim" data-chapter="5" data-title="Tim Profesional">
    <div class="card">
      <div class="sec-head">
        <span class="badge">Bagian 5</span>
        <h2 data-toc="TIM PROFESIONAL" data-num="5"><span class="num">5.</span>TIM PROFESIONAL</h2>
        <p class="sec-lead">22 orang di balik layar yang mengubah ide klien menjadi aplikasi nyata &mdash; dari konsultan, desainer, developer, hingga dukungan teknis.</p>
      </div>

      <h3 class="sub" id="kenal-tim" data-toc="5.1 Kenal Timnya" data-num="5.1"><span class="code">5.1</span> Kenal Timnya</h3>
      <p>Berbeda dari perusahaan besar yang menyembunyikan wajah di balik merek, IndoApps menampilkan seluruh timnya secara terbuka pada laman <b>Our Team</b>. Di sana tercatat <strong>22 profil</strong> dengan <strong>8 jenis peran</strong> berbeda &mdash; membuktikan bahwa proyek digital dikerjakan oleh banyak tangan yang saling melengkapi, bukan oleh satu programmer saja.</p>
      <div class="stats">
        <div class="stat"><b>22</b><span>Anggota tim tercatat</span></div>
        <div class="stat"><b>8</b><span>Jenis peran berbeda</span></div>
        <div class="stat"><b>11</b><span>Web developer (terbanyak)</span></div>
        <div class="stat"><b>6</b><span>Peran desain (UI/UX)</span></div>
      </div>

      <h3 class="sub" id="peran-tim" data-toc="5.2 Sebaran Peran dalam Tim" data-num="5.2"><span class="code">5.2</span> Sebaran Peran dalam Tim</h3>
      <div class="table-wrap">
        <div class="table-scroll">
          <table class="data" data-fig-table>
            <caption>Sebaran Peran pada Tim PT IndoApps Solusindo</caption>
            <thead>
              <tr>
                <th class="center" style="width:52px">No.</th>
                <th style="width:24%">Peran</th>
                <th class="center" style="width:90px">Jumlah</th>
                <th>Uraian Singkat</th>
              </tr>
            </thead>
            <tbody>
              <tr><td class="center">1</td><td>Web Developer</td><td class="center">11</td><td>Membangun dan memelihara website, web application, serta integrasi API klien.</td></tr>
              <tr><td class="center">2</td><td>Web Designer</td><td class="center">4</td><td>Menyusun tampilan dan susunan halaman website sesuai identitas brand.</td></tr>
              <tr><td class="center">3</td><td>UI / UX Designer</td><td class="center">2</td><td>Merancang alur pengguna dan antarmuka aplikasi berdasarkan kebutuhan pengguna.</td></tr>
              <tr><td class="center">4</td><td>UI Expert</td><td class="center">1</td><td>Menjaga konsistensi kualitas antarmuka lintas proyek.</td></tr>
              <tr><td class="center">5</td><td>Apps Developer</td><td class="center">1</td><td>Mengembangkan aplikasi mobile Android dan iOS.</td></tr>
              <tr><td class="center">6</td><td>IT Support</td><td class="center">1</td><td>Menangani infrastruktur, hosting, dan bantuan teknis klien.</td></tr>
              <tr><td class="center">7</td><td>IT Polymath</td><td class="center">1</td><td>Satu orang yang menangani banyak peran teknis lintas bidang.</td></tr>
              <tr><td class="center">8</td><td>Lead Consultant</td><td class="center">1</td><td>Founder &amp; CEO yang langsung merancang solusi bersama klien.</td></tr>
              <tr><td class="center"><strong>&Sigma;</strong></td><td><strong>Total</strong></td><td class="center"><strong>22</strong></td><td>Seluruh anggota tim pada laman Our Team www.indoapps.id</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <h3 class="sub" id="galeri-tim" data-toc="5.3 Galeri Tim" data-num="5.3"><span class="code">5.3</span> Galeri Tim</h3>
      <p>Berikut 22 orang yang tercatat sebagai tim IndoApps:</p>
      <div class="team">
        <div class="team-card team-card--lead"><div class="team-ava">NL</div><div class="team-card__body"><h4>I Nengah Laba</h4><p>Lead Consultant &middot; Founder &amp; CEO</p></div></div>
        <div class="team-card"><div class="team-ava">GR</div><div class="team-card__body"><h4>I Gede Rendra Pratama</h4><p>UI / UX Designer</p></div></div>
        <div class="team-card"><div class="team-ava">PB</div><div class="team-card__body"><h4>I Putu Bagoes Natha Negara</h4><p>IT Support</p></div></div>
        <div class="team-card"><div class="team-ava">AP</div><div class="team-card__body"><h4>I Putu Andika Putra Pratama</h4><p>Web Designer</p></div></div>
        <div class="team-card"><div class="team-ava">TM</div><div class="team-card__body"><h4>Tantowi Maulana</h4><p>Web Designer</p></div></div>
        <div class="team-card"><div class="team-ava">GA</div><div class="team-card__body"><h4>I Gede Angga Pradita</h4><p>Web Developer</p></div></div>
        <div class="team-card"><div class="team-ava">RP</div><div class="team-card__body"><h4>I Gede Raditya Putra</h4><p>Web Developer</p></div></div>
        <div class="team-card"><div class="team-ava">KJ</div><div class="team-card__body"><h4>I Gede Komang Abi Yoga Januarta</h4><p>Web Developer</p></div></div>
        <div class="team-card"><div class="team-ava">DB</div><div class="team-card__body"><h4>Dewa Bagus Nyoman Ray Krisna Bangsawan</h4><p>UI Expert</p></div></div>
        <div class="team-card"><div class="team-ava">SE</div><div class="team-card__body"><h4>Komang Shinta Eswarama</h4><p>Web Developer</p></div></div>
        <div class="team-card"><div class="team-ava">BK</div><div class="team-card__body"><h4>I Gede Bagas Kayana Putra</h4><p>IT Polymath</p></div></div>
        <div class="team-card"><div class="team-ava">AB</div><div class="team-card__body"><h4>Putu Bagus Andika Bhaskara</h4><p>Web Designer</p></div></div>
        <div class="team-card"><div class="team-ava">LV</div><div class="team-card__body"><h4>Ni Putu Likayuni Viona</h4><p>Web Developer</p></div></div>
        <div class="team-card"><div class="team-ava">RA</div><div class="team-card__body"><h4>Ni Made Rai Ardia Anggreni</h4><p>Web Developer</p></div></div>
        <div class="team-card"><div class="team-ava">NM</div><div class="team-card__body"><h4>Nafiatul Muawanah</h4><p>Web Development</p></div></div>
        <div class="team-card"><div class="team-ava">DT</div><div class="team-card__body"><h4>Desi Ayu Trisnowati</h4><p>Web Development</p></div></div>
        <div class="team-card"><div class="team-ava">SW</div><div class="team-card__body"><h4>I Made Satria Wintara</h4><p>Web Developer</p></div></div>
        <div class="team-card"><div class="team-ava">NP</div><div class="team-card__body"><h4>I Made Nugraha Prabanatha</h4><p>Web Developer</p></div></div>
        <div class="team-card"><div class="team-ava">GP</div><div class="team-card__body"><h4>I Wayan Giri Oka Pradana</h4><p>Web Designer</p></div></div>
        <div class="team-card"><div class="team-ava">AK</div><div class="team-card__body"><h4>I Made Ananda Kusuma</h4><p>UI / UX Designer</p></div></div>
        <div class="team-card"><div class="team-ava">EE</div><div class="team-card__body"><h4>Naning Eka Indrawati</h4><p>Apps Developer</p></div></div>
        <div class="team-card"><div class="team-ava">AR</div><div class="team-card__body"><h4>Ayu Desi Relia Anggreni</h4><p>Web Developer</p></div></div>
      </div>

      <h3 class="sub" id="peran-unik" data-toc="5.4 Peran Paling Unik" data-num="5.4"><span class="code">5.4</span> Peran Paling Unik</h3>
      <div class="grid-3">
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.5 5.2 5.5.8-4 3.9.9 5.6L12 16l-4.9 2.5.9-5.6-4-3.9 5.5-.8z"/></svg></div>
          <h4>Lead Consultant</h4>
          <p>Jabatan yang dipegang langsung oleh Founder &amp; CEO &mdash; klien berdiskusi dengan orang nomor satu, bukan perantara.</p>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M2 12h4M18 12h4M5 5l3 3M16 16l3 3M19 5l-3 3M8 16l-3 3"/><circle cx="12" cy="12" r="3.4"/></svg></div>
          <h4>IT Polymath</h4>
          <p>Istilah langka: satu orang yang paham banyak bidang teknis sekaligus &mdash; bahasa yang jarang dipakai di perusahaan lain.</p>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M7 12h10"/></svg></div>
          <h4>UI Expert</h4>
          <p>Penjaga kualitas tampilan &mdash; memastikan setiap layar yang dibuat tetap rapi dan konsisten.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FAKTA UNIK & AKTIVITAS TERKINI ================= -->
  <section class="section reveal" id="unik" data-chapter="6" data-title="Fakta Unik &amp; Aktivitas Terkini">
    <div class="card">
      <div class="sec-head">
        <span class="badge">Bagian 6</span>
        <h2 data-toc="FAKTA UNIK &amp; AKTIVITAS TERKINI" data-num="6"><span class="num">6.</span>FAKTA UNIK &amp; AKTIVITAS TERKINI</h2>
        <p class="sec-lead">Hal-hal yang tidak biasa ditemukan pada profil perusahaan biasa &mdash; mulai dari fitur pelacakan proyek, klien lintas negara, sampai artikel teknologi yang terbit hampir tiap minggu.</p>
      </div>

      <h3 class="sub" id="tahukah-anda" data-toc="6.1 Tahukah Anda?" data-num="6.1"><span class="code">6.1</span> Tahukah Anda?</h3>
      <ul class="points">
        <li><strong>Kliennya sampai ke luar negeri.</strong> Salah satu klien tercatat adalah <em>Topi Inn</em> (topiinn.nl) yang berbasis di Belanda &mdash; bukti bahwa perusahaan lokal Denpasar dipercaya sampai ke Eropa.</li>
        <li><strong>Proyeknya bisa dilacak seperti paket ekspedisi.</strong> Situs IndoApps menyediakan fitur <strong>Lacak Pesanan</strong>: klien cukup memasukkan ID pesanan untuk melihat perkembangan proyeknya kapan saja.</li>
        <li><strong>Terbuka untuk siapa saja.</strong> Formulir pendaftaran <strong>mitra</strong> dan <strong>anggota tim</strong> tersedia bebas di situs resmi &mdash; tidak perlu kenalan dulu untuk bisa bekerja sama atau bergabung.</li>
        <li><strong>Rutin menulis artikel teknologi.</strong> Blog IndoApps membahas topik yang selalu kekinian: neuromorphic chips, big data, cybersecurity, low-code, hingga satellite internet &mdash; dengan tanggal terbit yang teratur.</li>
        <li><strong>Program PKL-nya melibatkan orang tua.</strong> Pada 11 November 2026 IndoApps menggelar pertemuan bersama orang tua/wali siswa PKL &mdash; langkah yang lazimnya hanya dilakukan oleh sekolah, bukan perusahaan teknologi.</li>
        <li><strong>Timnya terbuka secara publik.</strong> 22 nama, peran, hingga foto anggota tim ditampilkan di situs &mdash; transparansi yang jarang dilakukan perusahaan sejenis.</li>
      </ul>

      <h3 class="sub" id="artikel" data-toc="6.2 Artikel Terbaru di Blog" data-num="6.2"><span class="code">6.2</span> Artikel Terbaru di Blog IndoApps</h3>
      <div class="table-wrap">
        <div class="table-scroll">
          <table class="data" data-fig-table>
            <caption>Artikel Terbaru pada Blog PT IndoApps Solusindo</caption>
            <thead>
              <tr>
                <th class="center" style="width:52px">No.</th>
                <th>Judul Artikel</th>
                <th style="width:130px">Tanggal</th>
                <th style="width:24%">Topik</th>
              </tr>
            </thead>
            <tbody>
              <tr><td class="center">1</td><td>Smart Billing System: Mengembangkan Sistem Penagihan Digital yang Terintegrasi</td><td>18 Nov 2026</td><td>Riset &amp; Inovasi IT</td></tr>
              <tr><td class="center">2</td><td>Edge Functions: Mempercepat Aplikasi Web dengan Pemrosesan di Dekat Pengguna</td><td>17 Nov 2026</td><td>Teknologi</td></tr>
              <tr><td class="center">3</td><td>Neuromorphic Chips: Prosesor Cerdas yang Terinspirasi dari Otak Manusia</td><td>16 Nov 2026</td><td>Teknologi</td></tr>
              <tr><td class="center">4</td><td>Cybersecurity Analyst: Menjaga Keamanan Dunia Digital dan Melindungi Aset Bisnis</td><td>13 Nov 2026</td><td>Teknologi</td></tr>
              <tr><td class="center">5</td><td>Bootstrapping Strategy: Mengembangkan Start-Up Tanpa Bergantung pada Investor</td><td>12 Nov 2026</td><td>Strategi Bisnis</td></tr>
              <tr><td class="center">6</td><td>IndoApps Gelar Pertemuan Bersama Orang Tua/Wali Siswa PKL</td><td>11 Nov 2026</td><td>Karir</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <h3 class="sub" id="fitur-unik" data-toc="6.3 Cara Pesan & Lacak Proyek" data-num="6.3"><span class="code">6.3</span> Cara Pesan &amp; Lacak Proyek</h3>
      <p>Alur pemesanan di IndoApps dibuat sederhana dan transparan:</p>
      <ol class="steps">
        <li><strong>Pilih layanan &amp; produk</strong><br><span style="color:var(--muted);font-size:14px">Tentukan kategori layanan (misalnya Web Apps), pilih produknya (misalnya Company Profile), lalu ambil salah satu dari tiga paket yang tersedia.</span></li>
        <li><strong>Order Service</strong><br><span style="color:var(--muted);font-size:14px">Ajukan pesanan langsung melalui tombol <em>Order Service</em> pada situs resmi www.indoapps.id.</span></li>
        <li><strong>Konsultasi &amp; desain</strong><br><span style="color:var(--muted);font-size:14px">Tim konsultan mendalami kebutuhan bisnis, lalu membuat prototipe UI/UX sebelum pengembangan dimulai.</span></li>
        <li><strong>Lacak pesanan</strong><br><span style="color:var(--muted);font-size:14px">Cukup masukkan ID pesanan pada fitur <em>Lacak Pesanan</em> untuk memantau progres pekerjaan tanpa harus menunggu laporan manual.</span></li>
        <li><strong>Peluncuran &amp; pendampingan</strong><br><span style="color:var(--muted);font-size:14px">Produk diluncurkan ke produksi, dilanjutkan dengan dukungan after-sales berupa pemeliharaan dan bantuan teknis.</span></li>
      </ol>

      <div class="quote">
        <strong>Kenapa Ini Menarik?</strong>
        Banyak perusahaan jasa hanya memberi janji &ldquo;selesai tepat waktu&rdquo;, sedangkan IndoApps memberi klien akses untuk melihat sendiri perkembangan proyeknya. Transparansi semacam inilah yang membuat pelanggan kembali dan merekomendasikannya ke pihak lain.
      </div>
    </div>
  </section>

  <!-- ================= PROYEK MANDIRI & SOLUSI ================= -->
  <section class="section reveal" id="proyek-mandiri" data-chapter="7" data-title="Proyek Mandiri &amp; Solusi">
    <div class="card">
      <div class="sec-head">
        <span class="badge">Bagian 7</span>
        <h2 data-toc="PROYEK MANDIRI &amp; SOLUSI" data-num="7"><span class="num">7.</span>PROYEK MANDIRI &amp; SOLUSI</h2>
        <p class="sec-lead">Karya yang saya bangun secara mandiri di luar penugasan perusahaan &mdash; mulai dari masalah yang ditemukan, solusi yang dirancang, proses pengerjaan, hingga manfaat yang dihasilkan.</p>
      </div>

      <h3 class="sub" id="proyek-gambaran" data-toc="7.1 Gambaran Umum Proyek" data-num="7.1"><span class="code">7.1</span> Gambaran Umum Proyek</h3>
      <p><strong>Denpasar Institute</strong> adalah situs profil lembaga pusat kajian publik yang saya bangun secara mandiri dengan <strong>Laravel</strong>. Situs ini menyelesaikan masalah <strong>informasi program pelatihan yang tersebar dan sulit dihubungi calon peserta</strong> &mdash; kini delapan program, ketentuan teknis, hingga formulir kerjasama terdapat dalam satu situs yang rapi dan mudah ditemukan.</p>
      <table class="kv">
        <tr><th>Nama Proyek</th><td>Denpasar Institute &mdash; Pusat Kajian Publik</td></tr>
        <tr><th>Jenis Proyek</th><td>Web Apps</td></tr>
        <tr><th>Peran Saya</th><td>Front End Developer</td></tr>
        <tr><th>Teknologi</th><td>Laravel (PHP), SQLite, Blade</td></tr>
        <tr><th>Periode</th><td>Juli 2026 &ndash; Desember 2026</td></tr>
        <tr><th>Status</th><td>Selesai &mdash; online di GitHub Pages</td></tr>
        <tr><th>Link Website</th><td><a href="https://ramadityaade97-maker.github.io/pengembangan-sdm/?v=3" target="_blank" rel="noopener" title="Buka website Laravelstudy (Denpasar Institute)">ramadityaade97-maker.github.io/pengembangan-sdm &#8599;</a></td></tr>
      </table>

      <p style="margin-top:18px">
        <a class="btn btn--primary" href="https://ramadityaade97-maker.github.io/pengembangan-sdm/?v=3" target="_blank" rel="noopener" title="Buka website Laravelstudy (Denpasar Institute)">
          <span class="btn__label">Buka Website Laravelstudy</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
        </a>
      </p>

      <div class="works">
        <figure class="figure figure--work">
          <div class="fig-box fig-box--work">
            <img src="assets/images/karya/laravelstudy-beranda.png" alt="Tampilan halaman berada Denpasar Institute" loading="lazy" onerror="this.closest('figure').remove()">
          </div>
          <figcaption>Halaman beranda <b>Denpasar Institute</b> &mdash; ringkasan delapan program unggulan dan navigasi utama situs.</figcaption>
        </figure>
        <figure class="figure figure--work">
          <div class="fig-box fig-box--work">
            <img src="assets/images/karya/laravelstudy-tentang.png" alt="Tampilan section Tentang Kami Denpasar Institute" loading="lazy" onerror="this.closest('figure').remove()">
          </div>
          <figcaption>Section <b>Tentang Kami</b> &mdash; profil singkat lembaga beserta visi, misi, dan bidang yang dikerjakan.</figcaption>
        </figure>
        <figure class="figure figure--work">
          <div class="fig-box fig-box--work">
            <img src="assets/images/karya/laravelstudy-program.png" alt="Tampilan halaman program SOP Denpasar Institute" loading="lazy" onerror="this.closest('figure').remove()">
          </div>
          <figcaption>Halaman <b>Program &mdash; SOP</b> &mdash; detail satu program lengkap dengan acuan peraturan dan isi dokumen.</figcaption>
        </figure>
        <figure class="figure figure--work">
          <div class="fig-box fig-box--work">
            <img src="assets/images/karya/laravelstudy-kolaborasi.png" alt="Tampilan formulir pengajuan kolaborasi Denpasar Institute" loading="lazy" onerror="this.closest('figure').remove()">
          </div>
          <figcaption>Formulir <b>Ajukan Kolaborasi</b> &mdash; formulir kontak tervalidasi yang terhubung ke inbox pengajuan.</figcaption>
        </figure>
      </div>

      <figure class="figure figure--work" style="max-width:820px">
        <div class="fig-box fig-box--work">
          <img src="assets/images/karya/laravelstudy-berita.png" alt="Tampilan section Berita Terkini Denpasar Institute" loading="lazy" onerror="this.closest('figure').remove()">
        </div>
        <figcaption>Section <b>Berita Terkini</b> &mdash; daftar artikel perkembangan SDM dunia yang dapat disaring per kategori.</figcaption>
      </figure>

      <h3 class="sub" id="proyek-masalah" data-toc="7.2 Masalah &amp; Solusi" data-num="7.2"><span class="code">7.2</span> Masalah &amp; Solusi</h3>
      <p>Berikut masalah yang saya temukan beserta solusi yang saya bangun untuk mengatasinya:</p>
      <div class="table-wrap">
        <div class="table-scroll">
          <table class="data" data-fig-table>
            <caption>Masalah dan Solusi pada Denpasar Institute</caption>
            <thead>
              <tr>
                <th class="center" style="width:52px">No.</th>
                <th style="width:34%">Masalah</th>
                <th>Solusi yang Diterapkan</th>
              </tr>
            </thead>
            <tbody>
              <tr><td class="center">1</td><td>Informasi delapan program tersebar di banyak dokumen, calon peserta sulit menemukannya.</td><td>Satu halaman khusus untuk tiap program (SOP, diklat, lokakarya, training, dll.) dengan menu yang konsisten.</td></tr>
              <tr><td class="center">2</td><td>Calon peserta tidak tahu cara menghubungi lembaga, sehingga permintaan kerjasama sering tidak tersampaikan.</td><td>Formulir <em>Ajukan Kolaborasi</em> tervalidasi yang langsung tersimpan ke inbox pengajuan.</td></tr>
              <tr><td class="center">3</td><td>Formulir publik berisiko diisi berulang oleh bot atau pihak yang tidak bertanggung jawab.</td><td>Batas pengiriman 5 kali per menit per alamat IP, sehingga tetap ringan namun sulit disalahgunakan.</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="grid-2">
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg></div>
          <h4>Sebelum Ada Proyek</h4>
          <p>Calon peserta harus menelepon atau datang langsung hanya untuk menanyakan program; ringkasan kebutuhan sering tidak lengkap sehingga diskusi pertama berulang.</p>
        </div>
        <div class="mini-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></div>
          <h4>Sesudah Ada Proyek</h4>
          <p>Program dapat dibaca mandiri kapan saja, dan pengajuan masuk beserta ringkasannya &mdash; tim cukup membalas, bukan menanyakan ulang dari awal.</p>
        </div>
      </div>

      <h3 class="sub" id="proyek-proses" data-toc="7.3 Proses Pengerjaan" data-num="7.3"><span class="code">7.3</span> Proses Pengerjaan</h3>
      <p>Proyek ini saya kerjakan melalui tahap berikut:</p>
      <ol class="steps">
        <li><strong>Pengamatan</strong><br><span style="color:var(--muted);font-size:14px">Mengamati langsung masalah di lapangan dan mencatat kebutuhan pengguna.</span></li>
        <li><strong>Perencanaan &amp; Desain</strong><br><span style="color:var(--muted);font-size:14px">Menyusun alur kerja, struktur data, serta rancangan antarmuka sederhana.</span></li>
        <li><strong>Pengembangan</strong><br><span style="color:var(--muted);font-size:14px">Menulis kode program fitur utama sesuai rancangan yang telah dibuat.</span></li>
        <li><strong>Pengujian</strong><br><span style="color:var(--muted);font-size:14px">Menguji setiap fitur dan memperbaiki temuan agar berjalan sebagaimana mestinya.</span></li>
        <li><strong>Pemasaran &amp; Pemeliharaan</strong><br><span style="color:var(--muted);font-size:14px">Menerapkan hasil kepada pengguna sebenarnya dan melakukan perbaikan berkala.</span></li>
      </ol>

      <h3 class="sub" id="proyek-hasil" data-toc="7.4 Hasil &amp; Manfaat" data-num="7.4"><span class="code">7.4</span> Hasil &amp; Manfaat</h3>
      <div class="stats">
        <div class="stat"><b>8</b><span>Program terhubung</span></div>
        <div class="stat"><b>10</b><span>Rute halaman</span></div>
        <div class="stat"><b>5</b><span>Validasi &amp; pengaman form</span></div>
        <div class="stat"><b>1</b><span>Basis data SQLite</span></div>
      </div>
      <ul class="points">
        <li><strong>Manfaat utama.</strong> Calon peserta dapat memahami seluruh program lembaga tanpa perlu bertanya satu per satu, sehingga pertanyaan awal berkurang dan diskusi lebih fokus pada kebutuhan nyata.</li>
        <li><strong>Nilai tambah.</strong> Setiap pengajuan sudah terlampir ringkasan kebutuhan dan tersimpan rapi pada inbox yang hanya bisa dibuka oleh pengguna terautentikasi &mdash; data peserta tetap terjaga.</li>
        <li><strong>Pelajaran yang saya peroleh.</strong> Praktik langsung membangun rute, kontroler, dan tampilan Blade; menangani validasi serta pembatasan pengiriman; dan mengelola basis data SQLite beserta migrasinya.</li>
      </ul>

      <div class="quote">
        <strong>Catatan</strong>
        Tangkapan layar pada 7.1 diambil langsung dari project <code>laravelstudy</code> yang berjalan di localhost. Sisa teks dalam tanda kurung siku <code>[...]</code> &mdash; peran, periode, dan langkah pengerjaan &mdash; tinggal Anda lengkapi sesuai pengalaman pribadi.
      </div>
    </div>
  </section>

  <!-- ================= DESKRIPSI TUGAS ================= -->
  <section class="section reveal" id="deskripsi-tugas" data-chapter="8" data-title="Deskripsi Tugas">
    <div class="card">
      <div class="sec-head">
        <span class="badge">Bagian 8</span>
        <h2 data-toc="DESKRIPSI TUGAS" data-num="8"><span class="num">8.</span>DESKRIPSI TUGAS</h2>
        <p class="sec-lead">Dokumentasi pelaksanaan dua kegiatan praktik instalasi perangkat lunak pendukung pengembangan aplikasi web, yaitu instalasi XAMPP dan instalasi framework Laravel.</p>
      </div>

      <div class="illus-note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
        <span><strong>Keterangan gambar.</strong> Gambar yang dapat diverifikasi dari sumber resmi, tampilan lokal XAMPP/Laravel, atau hasil perintah nyata ditampilkan sebagai dokumentasi faktual. Langkah yang tidak dapat diambil sebagai tangkapan layar asli pada lingkungan ini ditampilkan sebagai ilustrasi representatif yang diberi label jelas pada gambar.</span>
      </div>

      <h3 class="sub" id="tugas-1-xampp" data-toc="8.1 Tugas 1: Instalasi XAMPP" data-num="8.1"><span class="code">8.1</span> Tugas 1 &mdash; Instalasi XAMPP</h3>
      <div class="task-card">
        <span class="task-card__eyebrow">Tugas 1</span>
        <h4>Instalasi XAMPP sebagai Lingkungan Pengembangan Web Lokal</h4>
        <p><strong>Pengertian.</strong> XAMPP adalah paket perangkat lunak gabungan yang memuat Apache, MySQL, PHP, dan Perl dalam satu berkas instalasi. Dengan paket ini, pengguna dapat menjalankan server web beserta sistem basis data pada komputer sendiri tanpa perlu memasang setiap komponen secara terpisah.</p>
        <p><strong>Fungsi.</strong> Dalam pengembangan website, XAMPP berperan menyediakan lingkungan server lokal. Apache melayani permintaan halaman web, PHP memproses logika aplikasi, MySQL/MariaDB menyimpan data, sementara phpMyAdmin memudahkan pengelolaan basis data melalui browser.</p>
        <p><strong>Tujuan.</strong> Instalasi ini dilakukan untuk menyiapkan lingkungan kerja yang mandiri, sehingga halaman web dan aplikasi PHP dapat dibuat, diuji, dan diperbaiki terlebih dahulu pada komputer lokal sebelum dipublikasikan ke server.</p>
        <table class="kv">
          <tr><th>Komponen utama</th><td>Apache, MySQL/MariaDB, PHP, phpMyAdmin</td></tr>
          <tr><th>Sistem operasi</th><td>Windows</td></tr>
          <tr><th>Hasil yang diharapkan</th><td>Server lokal aktif dan dapat diakses melalui <code>http://localhost/</code></td></tr>
        </table>
      </div>

      <h3 class="sub" id="langkah-xampp" data-toc="8.2 Langkah-Langkah Kerja Instalasi XAMPP" data-num="8.2"><span class="code">8.2</span> Langkah-Langkah Kerja Instalasi XAMPP</h3>
      <p>Proses instalasi XAMPP dilaksanakan melalui delapan langkah kerja berikut.</p>
      <ol class="steps steps--doc">
        <li><div class="work-step">
          <strong class="work-step__title">Mengunduh Installer XAMPP dari Website Resmi Apache Friends</strong>
          <p class="work-step__text">Mengunjungi situs resmi Apache Friends, memilih paket XAMPP untuk Windows, kemudian mengunduh berkas installernya. Pengunduhan dari sumber resmi dilakukan untuk memperoleh berkas yang aman dan sesuai dengan sistem operasi yang digunakan.</p>
          <figure class="figure figure--doc" data-fig-num="3.1">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/unduh-xampp.png" alt="Tangkapan layar halaman unduh XAMPP pada situs resmi Apache Friends" loading="lazy"></div>
            <figcaption>Proses Mengunduh XAMPP. (Sumber: apachefriends.org/download.html)</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Membuka File Installer XAMPP</strong>
          <p class="work-step__text">Berkas hasil unduhan dicari di folder Downloads, kemudian dibuka dengan cara klik dua kali. Apabila sistem meminta konfirmasi izin, pilih opsi untuk mengizinkan proses instalasi berjalan.</p>
          <figure class="figure figure--doc" data-fig-num="3.2">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/installer-xampp.svg" alt="Ilustrasi tampilan awal installer XAMPP" loading="lazy"></div>
            <figcaption>Membuka Installer XAMPP.</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Melakukan Proses Instalasi dan Memilih Komponen yang Diperlukan</strong>
          <p class="work-step__text">Mengikuti petunjuk wizard instalasi dengan menekan tombol lanjut, lalu mencentang komponen yang dibutuhkan, yaitu Apache, MySQL/MariaDB, PHP, dan phpMyAdmin. Komponen yang tidak diperlukan dapat dibatalkan centangnya agar proses instalasi lebih ringan.</p>
          <figure class="figure figure--doc" data-fig-num="3.3">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/proses-instalasi-xampp.svg" alt="Ilustrasi pemilihan komponen pada proses instalasi XAMPP" loading="lazy"></div>
            <figcaption>Proses Instalasi XAMPP.</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Menentukan Lokasi Penyimpanan Instalasi XAMPP</strong>
          <p class="work-step__text">Menentukan folder tujuan pemasangan, umumnya <code>C:\xampp</code>. Lokasi bawaan disarankan karena memudahkan pengaturan jalur akses PHP maupun Composer pada tahap instalasi berikutnya.</p>
          <figure class="figure figure--doc" data-fig-num="3.4">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/lokasi-instalasi-xampp.svg" alt="Ilustrasi penentuan folder lokasi instalasi XAMPP" loading="lazy"></div>
            <figcaption>Menentukan Lokasi Instalasi XAMPP.</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Menyelesaikan Proses Instalasi</strong>
          <p class="work-step__text">Menunggu proses penyalinan berkas hingga selesai, mencentang opsi pembukaan XAMPP Control Panel, kemudian menekan tombol selesai untuk menutup wizard instalasi.</p>
          <figure class="figure figure--doc" data-fig-num="3.5">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/selesai-instalasi-xampp.svg" alt="Ilustrasi layar akhir instalasi XAMPP" loading="lazy"></div>
            <figcaption>Menyelesaikan Instalasi XAMPP.</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Membuka XAMPP Control Panel</strong>
          <p class="work-step__text">XAMPP Control Panel dibuka melalui menu Start atau langsung dari folder instalasi. Panel ini digunakan untuk mengelola seluruh layanan yang terpasang, terutama Apache dan MySQL.</p>
          <figure class="figure figure--doc" data-fig-num="3.6">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/control-panel-xampp.svg" alt="Ilustrasi tampilan XAMPP Control Panel" loading="lazy"></div>
            <figcaption>Tampilan XAMPP Control Panel.</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Menjalankan Apache dan MySQL</strong>
          <p class="work-step__text">Tombol Start ditekan pada baris Apache dan MySQL. Perubahan status menjadi <em>Running</em> menandakan kedua layanan telah aktif. Apabila terjadi bentrok port, perlu dilakukan penyesuaian nomor port terlebih dahulu.</p>
          <figure class="figure figure--doc" data-fig-num="3.7">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/jalankan-apache-mysql.svg" alt="Ilustrasi Apache dan MySQL dalam status berjalan pada XAMPP Control Panel" loading="lazy"></div>
            <figcaption>Menjalankan Apache dan MySQL.</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Melakukan Pengujian Melalui Browser dengan Membuka Localhost</strong>
          <p class="work-step__text">Browser dibuka, kemudian alamat <code>http://localhost/</code> diketikkan pada bilah alamat. Munculnya halaman sambutan XAMPP menunjukkan bahwa instalasi dan konfigurasi server lokal telah berhasil.</p>
          <figure class="figure figure--doc" data-fig-num="3.8">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/pengujian-localhost.png" alt="Tangkapan layar halaman dashboard XAMPP pada localhost" loading="lazy"></div>
            <figcaption>Pengujian Localhost. (Tampilan nyata XAMPP Dashboard pada localhost)</figcaption>
          </figure>
        </div></li>
      </ol>

      <h3 class="sub" id="tugas-2-laravel" data-toc="8.3 Tugas 2: Instalasi Framework Laravel" data-num="8.3"><span class="code">8.3</span> Tugas 2 &mdash; Instalasi Framework Laravel</h3>
      <div class="task-card">
        <span class="task-card__eyebrow">Tugas 2</span>
        <h4>Instalasi Framework Laravel untuk Pengembangan Aplikasi Web</h4>
        <p><strong>Pengertian.</strong> Laravel adalah framework aplikasi web berbasis PHP yang menyediakan struktur kerja dan komponen siap pakai bagi pengembang. Framework ini menganut pola <em>Model-View-Controller</em> sehingga bagian logika, tampilan, dan data dapat dikelola secara terpisah dan teratur.</p>
        <p><strong>Fungsi.</strong> Laravel membantu proses pembangunan aplikasi web melalui fitur routing, controller, mesin template Blade, ORM Eloquent, migrasi basis data, validasi, dan pengelolaan autentikasi. Dengan fitur-fitur tersebut, pengembangan menjadi lebih cepat, konsisten, dan mudah dipelihara.</p>
        <p><strong>Tujuan.</strong> Instalasi Laravel dilakukan untuk menyiapkan kerangka kerja aplikasi di komputer lokal, sehingga proses pembuatan halaman, pengelolaan data, dan pengujian aplikasi dapat dilakukan sebelum aplikasi dipublikasikan.</p>
        <p><strong>Hubungan dengan PHP, Composer, dan XAMPP.</strong> Laravel ditulis menggunakan PHP sehingga memerlukan interpreter PHP yang tersedia melalui XAMPP. Composer berperan sebagai pengelola dependensi yang mengunduh Laravel beserta pustaka pendukungnya; Composer sendiri dijalankan memakai PHP dari XAMPP. Setelah project terbentuk, aplikasi Laravel dijalankan dengan perintah <code>php artisan serve</code> melalui PHP yang sama. Dengan demikian, urutan ketergantungannya adalah XAMPP menyediakan PHP, PHP menjalankan Composer, Composer memasang Laravel, dan Laravel dijalankan kembali oleh PHP.</p>
        <table class="kv">
          <tr><th>Bahasa pemrograman</th><td>PHP 8.2 (disediakan oleh XAMPP)</td></tr>
          <tr><th>Pengelola dependensi</th><td>Composer 2.x</td></tr>
          <tr><th>Framework</th><td>Laravel 12.x</td></tr>
          <tr><th>Editor kode</th><td>Visual Studio Code</td></tr>
          <tr><th>Alamat pengujian</th><td><code>http://127.0.0.1:8000</code></td></tr>
        </table>
      </div>

      <h3 class="sub" id="langkah-laravel" data-toc="8.4 Langkah-Langkah Kerja Instalasi Framework Laravel" data-num="8.4"><span class="code">8.4</span> Langkah-Langkah Kerja Instalasi Framework Laravel</h3>
      <p>Proses instalasi framework Laravel dilaksanakan melalui dua belas langkah kerja berikut.</p>
      <ol class="steps steps--doc">
        <li><div class="work-step">
          <strong class="work-step__title">Memastikan XAMPP Sudah Terinstal dan Berjalan</strong>
          <p class="work-step__text">XAMPP Control Panel dibuka dan status Apache serta MySQL diperiksa. Kedua layanan harus dalam keadaan aktif karena PHP yang disediakan XAMPP akan dipakai oleh Composer dan Laravel.</p>
          <figure class="figure figure--doc" data-fig-num="3.9">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/xampp-berjalan.svg" alt="Ilustrasi kondisi XAMPP yang sudah berjalan sebelum instalasi Laravel" loading="lazy"></div>
            <figcaption>Memastikan XAMPP Berjalan.</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Memastikan PHP Dapat Diakses Melalui Terminal</strong>
          <p class="work-step__text">Terminal Windows dibuka, kemudian perintah <code>php -v</code> dijalankan. Munculnya keterangan versi PHP menandakan bahwa interpreter PHP telah dikenali melalui variabel PATH sistem.</p>
          <figure class="figure figure--doc" data-fig-num="3.10">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/cek-versi-php.png" alt="Hasil perintah php -v yang menampilkan versi PHP terpasang" loading="lazy"></div>
            <figcaption>Memeriksa Versi PHP. (Hasil perintah nyata pada lingkungan kerja)</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Mengunduh Composer Setup dari Situs Resmi</strong>
          <p class="work-step__text">Buka situs resmi Composer di <code>https://getcomposer.org/download/</code>, lalu unduh berkas <code>Composer-Setup.exe</code> untuk Windows. Pengunduhan dari situs resmi memastikan berkas instalasi yang digunakan aman dan sesuai.</p>
          <figure class="figure figure--doc" data-fig-num="3.11">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/instalasi-composer.png" alt="Tangkapan layar halaman unduh Composer pada situs resmi getcomposer.org" loading="lazy"></div>
            <figcaption>Halaman Unduh Composer. (Sumber resmi: getcomposer.org/download/)</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Menjalankan Installer dan Memilih Lokasi PHP</strong>
          <p class="work-step__text">Berkas <code>Composer-Setup.exe</code> dijalankan, kemudian ikuti wizard instalasi. Pada tahap pemilihan <em>command-line PHP</em>, arahkan ke lokasi PHP milik XAMPP, misalnya <code>C:\xampp\php\php.exe</code>, lalu lanjutkan proses instalasi. Pemilihan PHP yang tepat memastikan Composer menggunakan PHP yang sama dengan lingkungan XAMPP.</p>
          <figure class="figure figure--doc" data-fig-num="3.12">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/composer-awal-install.png" alt="Foto asli tampilan awal proses instalasi Composer" loading="lazy"></div>
            <figcaption>Tampilan Awal Instalasi Composer. (Foto asli proses instalasi)</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Menyelesaikan Instalasi Composer</strong>
          <p class="work-step__text">Tunggu hingga proses instalasi selesai, kemudian tekan tombol <strong>Finish</strong> pada layar akhir. Setelah tahap ini, Composer telah terpasang dan perintah <code>composer</code> dapat digunakan melalui terminal.</p>
          <figure class="figure figure--doc" data-fig-num="3.13">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/composer-selesai-install.png" alt="Foto asli tampilan akhir instalasi Composer" loading="lazy"></div>
            <figcaption>Instalasi Composer Selesai. (Foto asli proses instalasi)</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Memeriksa Instalasi Composer Melalui Terminal</strong>
          <p class="work-step__text">Perintah <code>composer --version</code> dijalankan pada terminal. Informasi versi yang tampil mengonfirmasi bahwa Composer telah terpasang dan siap digunakan untuk mengunduh paket Laravel.</p>
          <figure class="figure figure--doc" data-fig-num="3.14">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/cek-composer.png" alt="Tangkapan layar terminal saat memeriksa versi Composer" loading="lazy"></div>
            <figcaption>Memeriksa Instalasi Composer. (Hasil perintah nyata pada lingkungan kerja)</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Membuka Folder htdocs pada Direktori XAMPP</strong>
          <p class="work-step__text">File Explorer digunakan untuk membuka folder <code>C:\xampp\htdocs</code>. Folder ini dipilih sebagai lokasi project karena secara langsung dapat dikenali oleh web server Apache maupun oleh perintah artisan.</p>
          <figure class="figure figure--doc" data-fig-num="3.15">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/folder-htdocs.svg" alt="Ilustrasi folder htdocs pada direktori instalasi XAMPP" loading="lazy"></div>
            <figcaption>Membuka Folder htdocs.</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Membuka Terminal pada Folder htdocs</strong>
          <p class="work-step__text">Terminal dibuka dengan lokasi kerja pada folder htdocs, misalnya melalui menu <em>Open in Terminal</em> pada File Explorer. Hal ini dilakukan agar project Laravel dibuat tepat di dalam folder tersebut.</p>
          <figure class="figure figure--doc" data-fig-num="3.16">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/terminal-htdocs.svg" alt="Ilustrasi terminal Windows yang dibuka pada folder htdocs" loading="lazy"></div>
            <figcaption>Membuka Terminal pada Folder htdocs.</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Membuat Project Laravel Menggunakan Composer</strong>
          <p class="work-step__text">Perintah <code>composer create-project laravel/laravel web-presentasi</code> dijalankan pada terminal. Perintah tersebut meminta Composer mengunduh kerangka Laravel dan membuat struktur folder project secara otomatis.</p>
          <figure class="figure figure--doc" data-fig-num="3.17">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/buat-project-laravel.png" alt="Contoh keluaran perintah Composer create-project untuk membuat project Laravel" loading="lazy"></div>
            <figcaption>Membuat Project Laravel. (Contoh perintah/keluaran Composer yang faktual)</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Menunggu Proses Instalasi Laravel Selesai</strong>
          <p class="work-step__text">Proses pengunduhan paket dan pembuatan kunci aplikasi ditunggu hingga selesai. Keberhasilan proses ditandai dengan pesan bahwa project berhasil dibuat dan seluruh dependensi terpasang.</p>
          <figure class="figure figure--doc" data-fig-num="3.18">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/proses-instalasi-laravel.png" alt="Contoh keluaran proses instalasi paket Laravel melalui Composer" loading="lazy"></div>
            <figcaption>Proses Instalasi Laravel. (Contoh keluaran Composer yang faktual)</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Membuka Folder Project Laravel Melalui Visual Studio Code</strong>
          <p class="work-step__text">Visual Studio Code dibuka, kemudian folder project Laravel dipilih melalui menu <em>Open Folder</em>. Struktur folder seperti app, config, resources, dan routes dapat langsung diperiksa pada panel editor.</p>
          <figure class="figure figure--doc" data-fig-num="3.19">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/buka-vscode.png" alt="Tangkapan layar Visual Studio Code saat membuka project Laravel" loading="lazy"></div>
            <figcaption>Membuka Project Laravel di Visual Studio Code. (Tangkapan layar nyata)</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Menjalankan Laravel Menggunakan Perintah php artisan serve</strong>
          <p class="work-step__text">Pada terminal Visual Studio Code, perintah <code>php artisan serve</code> dijalankan. Laravel akan mengaktifkan server pengembangan lokal dan menampilkan alamat yang dapat dipakai untuk mengakses aplikasi.</p>
          <figure class="figure figure--doc" data-fig-num="3.20">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/jalankan-laravel.png" alt="Tangkapan layar perintah php artisan serve pada terminal" loading="lazy"></div>
            <figcaption>Menjalankan Laravel. (Contoh keluaran nyata perintah artisan)</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Membuka Alamat Localhost yang Diberikan Laravel Melalui Browser</strong>
          <p class="work-step__text">Alamat <code>http://127.0.0.1:8000</code> yang ditampilkan terminal disalin ke bilah alamat browser. Halaman dimuat dari server pengembangan Laravel yang sedang berjalan.</p>
          <figure class="figure figure--doc" data-fig-num="3.21">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/buka-website-laravel.svg" alt="Ilustrasi alamat localhost Laravel dibuka pada browser" loading="lazy"></div>
            <figcaption>Membuka Website Laravel.</figcaption>
          </figure>
        </div></li>
        <li><div class="work-step">
          <strong class="work-step__title">Memastikan Halaman Awal Laravel Berhasil Ditampilkan</strong>
          <p class="work-step__text">Tampilan halaman awal Laravel diperiksa sebagai penanda akhir instalasi. Apabila halaman sambutan muncul tanpa pesan kesalahan, maka framework Laravel dinyatakan berhasil dipasang dan siap digunakan untuk pengembangan aplikasi.</p>
          <figure class="figure figure--doc" data-fig-num="3.22">
            <div class="fig-box fig-box--doc"><img src="assets/images/deskripsi-tugas/halaman-awal-laravel.png" alt="Tampilan halaman awal Laravel pada localhost" loading="lazy"></div>
            <figcaption>Tampilan Awal Laravel Berhasil Dibuka. (Tampilan nyata di browser lokal)</figcaption>
          </figure>
        </div></li>
      </ol>

      <div class="quote">
        <strong>Penomoran gambar</strong>
        Gambar 3.1 sampai Gambar 3.22 mengikuti konvensi penomoran Bab 3 pada laporan dokumentasi instalasi. Gambar yang bersumber dari halaman resmi, localhost XAMPP/Laravel, hasil perintah nyata, atau foto asli instalasi ditandai pada caption. Gambar yang tidak dapat diambil sebagai tangkapan layar asli pada lingkungan ini tetap ditampilkan sebagai ilustrasi representatif berlabel jelas.
      </div>
    </div>
  </section>

  </main>
</div><!-- /.main -->
<!-- ================= SEARCH MODAL ================= -->
<div class="search-modal" id="searchModal" role="dialog" aria-modal="true" aria-label="Pencarian bagian">
  <div class="search-box">
    <div class="search-box__head">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
      <input type="text" id="searchInput" placeholder="Cari judul bagian atau subbagian..." autocomplete="off">
      <span class="kbd">ESC</span>
    </div>
    <ul class="search-results" id="searchResults"></ul>
  </div>
</div>

<!-- ================= MODAL PROFIL PESERTA ================= -->
<div class="profile-modal" id="profileModal" role="dialog" aria-modal="true" aria-labelledby="profileName">
  <div class="profile-card">
    <div class="profile-card__head">
      <div class="profile-pic">
        <svg class="fallback" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8.5" r="3.6"/><path d="M4.8 20c0-4 3.2-6.6 7.2-6.6s7.2 2.6 7.2 6.6"/></svg>
        <img src="assets/images/foto-siswa.jpg" alt="Foto I Putu Gede Septyadi Ramaditya Nugraha" onerror="this.remove()">
      </div>
      <div class="profile-card__id">
        <h3 id="profileName">I Putu Gede Septyadi Ramaditya Nugraha</h3>
        <p>Rekayasa Perangkat Lunak &bull; SMK TI Bali Global Denpasar</p>
        <span class="profile-tag">Peserta Praktik Kerja Lapangan</span>
      </div>
      <button class="profile-close" id="btnCloseProfile" type="button" aria-label="Tutup profil" title="Tutup (Esc)">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>

    <div class="profile-card__body">
      <div class="profile-group">
        <div class="profile-group__title">Data Diri Peserta</div>
        <table class="kv">
          <tr><th>Nama Lengkap</th><td>I Putu Gede Septyadi Ramaditya Nugraha</td></tr>
          <tr><th>NIS</th><td>7501</td></tr>
          <tr><th>NISN</th><td>0097473985</td></tr>
          <tr><th>Jenis Kelamin</th><td>Laki - Laki</td></tr>
          <tr><th>Tempat, Tanggal Lahir</th><td>Denpasar, 9 September 2026 </td></tr>
          <tr><th>Alamat</th><td>Jl. Palapa No.9, Denpasar Selatan, Bali</td></tr>
          <tr><th>Telepon / Email</th><td>+6281916479962 &mdash; ramadityaade97@gmail.com</td></tr>
          <tr><th>Kelas</th><td>XII RPL 3</td></tr>
          <tr><th>Kompetensi Keahlian</th><td>Rekayasa Perangkat Lunak</td></tr>
          <tr><th>Nama Sekolah</th><td>SMK TI Bali Global Denpasar</td></tr>
        </table>
      </div>

      <div class="profile-group">
        <div class="profile-group__title">Penempatan Praktik Kerja Lapangan</div>
        <table class="kv">
          <tr><th>Instansi / Perusahaan</th><td>PT. Indo Apps Solusindo</td></tr>
          <tr><th>Alamat Instansi</th><td>Jl. Ganetri IV</td></tr>
          <tr><th>Bidang Penempatan</th><td>Front End Developer</td></tr>
          <tr><th>Periode PKL</th><td>24 Juli 2026 &ndash; 15 Desember 2026</td></tr>
          <tr><th>Tahun Pelajaran</th><td>2026 / 2027</td></tr>
          <tr><th>Pembimbing Industri</th><td>[NAMA PEMBIMBING]</td></tr>
          <tr><th>Guru Pembimbing Sekolah</th><td>I Wayan Sudarsa S.Kom.</td></tr>
        </table>
      </div>

      <div class="quote">
        <strong>Petunjuk Pengisian</strong>
        Foto profil sudah dipasang dari berkas <code>public/assets/images/foto-siswa.jpg</code>. Untuk mengganti dengan foto lain, timpa berkas tersebut; versi potret penuh tersimpan di <code>public/assets/images/foto-siswa-portrait.jpg</code> bila diperlukan untuk keperluan cetak. Lengkapi pula kolom pada tabel di atas yang masih berupa placeholder.
      </div>
    </div>

    <div class="profile-card__foot">
      <span class="profile-note">Profil ini ditampilkan untuk keperluan identifikasi dokumen laporan PKL.</span>
      <button class="btn btn--primary" id="btnCloseProfileBottom" type="button">Tutup Profil</button>
    </div>
  </div>
</div>

<!-- ================= PRESENTATION BAR ================= -->
<div class="present-hint" id="presentHint">Gunakan tombol panah kiri &amp; kanan untuk berpindah bagian &bull; Tekan Esc untuk keluar</div>
<div class="present-bar no-print" id="presentBar">
  <div class="present-bar__info">
    <div class="present-bar__step" id="presentStep">Bagian 1 / 1</div>
    <div class="present-bar__title" id="presentTitle">Sejarah Perusahaan</div>
  </div>
  <div class="present-bar__nav">
    <button class="pbtn" id="btnPrev" type="button" aria-label="Bagian sebelumnya" title="Sebelumnya (←)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button class="pbtn" id="btnNext" type="button" aria-label="Bagian berikutnya" title="Berikutnya (→)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
    </button>
    <button class="present-bar__exit" id="btnExitPresent" type="button">Keluar (Esc)</button>
  </div>
</div>
<script>
(function () {
  'use strict';

  document.documentElement.classList.add('js');

  var $  = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  var sidebar   = $('#sidebar');
  var overlay   = $('#overlay');
  var main      = $('#main');
  var crumb     = $('#crumbCurrent');

  var sections  = $$('.section');
  var navLinks  = $$('.nav-link[data-target], .nav-sub a[data-target]');

  /* =======================================================
     1. DAFTAR ISI OTOMATIS
     ======================================================= */
  /* Daftar isi manual tidak diperlukan lagi: halaman kini hanya memuat
     4 bagian profil perusahaan (sejarah, visi & misi, produk, fakta menarik). */
  var manualToc = [];

  function buildToc() {
    var toc = $('#tocMain');
    if (!toc) return;

    manualToc.forEach(function (m) {
      if (!document.getElementById(m.id)) return;
      toc.appendChild(makeTocItem(m.id, m.num, m.text, 1));
    });

    sections.forEach(function (sec) {
      $$('h2[data-toc], h3[data-toc]', sec).forEach(function (h) {
        if (!h.id) h.id = 'h-' + Math.random().toString(36).slice(2, 8);
        var level = h.tagName === 'H2' ? 1 : 2;
        toc.appendChild(makeTocItem(h.id, h.dataset.num || '', h.dataset.toc, level));
      });
    });
  }

  function makeTocItem(id, num, text, level) {
    var li = document.createElement('li');
    li.className = level === 1 ? 'lvl-1' : 'lvl-2';

    var a = document.createElement('a');
    a.href = '#' + id;

    var n = document.createElement('span');
    n.className = 'toc-num';
    n.textContent = num || (level === 1 ? '' : '');

    var t = document.createElement('span');
    t.className = 'toc-txt';
    t.textContent = text;

    var d = document.createElement('span');
    d.className = 'toc-dots';

    var p = document.createElement('span');
    p.className = 'toc-page';
    p.textContent = '\u2192';

    a.appendChild(n); a.appendChild(t); a.appendChild(d); a.appendChild(p);
    li.appendChild(a);
    return li;
  }

  /* =======================================================
     2. NOMOR GAMBAR, TABEL & DAFTAR LAMPIRAN
     ======================================================= */
  function buildFiguresAndTables() {
    var counters = {};

    $$('figure.figure').forEach(function (fig) {
      var cap = fig.querySelector('figcaption');
      if (!cap) return;
      var sec = fig.closest('.section');
      var ch = (sec && sec.dataset.chapter) ? sec.dataset.chapter : '';
      var key = ch || '_';
      var manual = fig.getAttribute('data-fig-num');
      var n;
      if (manual) {
        /* Nomor gambar laporan dapat ditentukan eksplisit, misalnya 3.1. */
        n = manual;
      } else {
        counters[key] = (counters[key] || 0) + 1;
        n = (ch ? ch + '.' : '') + counters[key];
      }

      /* Awalan berbeda mencegah id ganda dengan nomor gambar Bab 3 lainnya. */
      fig.id = (manual ? 'gambar-deskripsi-' : 'gambar-') + n.replace('.', '-');
      cap.insertAdjacentHTML('afterbegin', '<b>Gambar ' + n + ' &mdash; </b>');
    });

    var tCounters = {};
    $$('table.data').forEach(function (tbl) {
      var cap = tbl.querySelector('caption');
      if (!cap) return;
      var sec = tbl.closest('.section');
      var ch = (sec && sec.dataset.chapter) ? sec.dataset.chapter : '';
      var key = ch || '_';
      tCounters[key] = (tCounters[key] || 0) + 1;
      var n = (ch ? ch + '.' : '') + tCounters[key];

      var wrap = tbl.closest('.table-wrap') || tbl;
      wrap.id = 'tabel-' + n.replace('.', '-');
      cap.textContent = 'Tabel ' + n + ' \u2014 ' + cap.textContent;
    });
  }

  function buildMiniList(target, items, prefix) {
    var box = $(target);
    if (!box) return;
    box.innerHTML = '';
    if (!items.length) {
      var em = document.createElement('li');
      em.innerHTML = '<span style="color:var(--muted)">Belum ada data.</span>';
      box.appendChild(em);
      return;
    }
    items.forEach(function (it, i) {
      var li = document.createElement('li');
      var a = document.createElement('a');
      a.href = '#' + it.id;
      a.innerHTML = '<span class="n">' + prefix + (i + 1) + '.</span><span>' + it.text + '</span>';
      li.appendChild(a);
      box.appendChild(li);
    });
  }

  function buildListIndexes() {
    var figs = $$('figure.figure').map(function (f) {
      var c = f.querySelector('figcaption');
      return { id: f.id, text: c ? c.textContent.trim() : '' };
    }).filter(function (x) { return x.id && x.text; });

    var tbls = $$('table.data').map(function (t) {
      var c = t.querySelector('caption');
      var w = t.closest('.table-wrap') || t;
      return { id: w.id, text: c ? c.textContent.trim() : '' };
    }).filter(function (x) { return x.id && x.text; });

    var atts = $$('#lampiran h3.sub').map(function (h) {
      return { id: h.id, text: h.textContent.replace(/\s+/g, ' ').trim() };
    });

    buildMiniList('#tocFigures', figs, 'Gambar ');
    buildMiniList('#tocTables', tbls, 'Tabel ');
    buildMiniList('#tocAttachments', atts, 'Lampiran ');
  }

  /* =======================================================
     3. NAVIGASI: AKTIF, SUBMENU, SMOOTH SCROLL
     ======================================================= */
  function setActive(id) {
    navLinks.forEach(function (a) {
      var on = a.dataset.target === id;
      a.classList.toggle('is-active', on);
      if (on) {
        var group = a.closest('[data-group]');
        if (group && a.closest('.nav-sub')) {
          group.classList.add('is-open');
        }
      }
    });

    var el = document.getElementById(id);
    var sec = el && (el.classList.contains('section') ? el : (el.closest ? el.closest('.section') : null));
    if (sec && crumb) crumb.textContent = sec.dataset.title || 'Laporan PKL';
  }

  function currentSectionId() {
    var y = window.scrollY + 140;
    var active = sections[0];
    sections.forEach(function (s) {
      if (s.offsetTop <= y) active = s;
    });
    return active ? active.id : sections[0].id;
  }

  function currentSubId() {
    var y = window.scrollY + 150;
    var active = null;
    $$('h3.sub[id]').forEach(function (h) {
      if (h.closest('.section') && h.offsetTop <= y) active = h;
    });
    var secId = currentSectionId();
    if (active && active.closest('.section') && active.closest('.section').id === secId) return active.id;
    return secId;
  }

  var lastActive = '';
  function refreshActive() {
    var id = currentSubId();
    if (id !== lastActive) {
      lastActive = id;
      setActive(id);
    }
  }

  function goTo(id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    history.replaceState(null, '', '#' + id);
    closeDrawer();
    lastActive = id;
    setActive(id);
    if (document.body.classList.contains('presenting')) {
      syncPresent(id);
    }
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href^="#"]');
    if (!a) return;
    var id = a.getAttribute('href').slice(1);
    if (!id) return;
    var el = document.getElementById(id);
    if (!el) return;
    e.preventDefault();
    goTo(id);
  });

  /* accordion submenu */
  $$('.nav-item[data-group] > .nav-link').forEach(function (link) {
    link.addEventListener('click', function () {
      var item = link.parentElement;
      item.classList.toggle('is-open');
    });
  });

  /* =======================================================
     4. SIDEBAR (COLLAPSE + DRAWER)
     ======================================================= */
  function openDrawer() {
    sidebar.classList.add('is-open');
    overlay.classList.add('is-on');
  }
  function closeDrawer() {
    sidebar.classList.remove('is-open');
    overlay.classList.remove('is-on');
  }
  function isMobile() { return window.innerWidth <= 900; }

  $('#btnCollapse').addEventListener('click', function () {
    if (isMobile()) { closeDrawer(); return; }
    document.body.classList.toggle('sb-collapsed');
  });
  $('#btnMenu').addEventListener('click', openDrawer);
  overlay.addEventListener('click', closeDrawer);
  window.addEventListener('resize', function () {
    if (!isMobile()) closeDrawer();
  });

  /* =======================================================
     5. SCROLLSPY + REVEAL
     ======================================================= */

  var ticking = false;
  window.addEventListener('scroll', function () {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(function () {
      refreshActive();
      if (document.body.classList.contains('presenting')) syncPresent(currentSectionId());
      ticking = false;
    });
  }, { passive: true });

  function setupReveal() {
    if (!('IntersectionObserver' in window)) {
      $$('.section.reveal').forEach(function (s) { s.classList.add('is-in'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) {
          en.target.classList.add('is-in');
          io.unobserve(en.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });

    $$('.section.reveal').forEach(function (s) { io.observe(s); });
  }

  /* =======================================================
     6. PENCARIAN
     ======================================================= */
  var searchModal = $('#searchModal');
  var searchInput = $('#searchInput');
  var searchResults = $('#searchResults');
  var searchIndex = [];
  var cursor = 0;

  function buildSearchIndex() {
    manualToc.forEach(function (m) {
      if (document.getElementById(m.id)) {
        searchIndex.push({ id: m.id, text: m.text, cap: 'Halaman Awal' });
      }
    });
    sections.forEach(function (sec) {
      $$('h2[data-toc], h3[data-toc]', sec).forEach(function (h) {
        searchIndex.push({
          id: h.id,
          text: h.dataset.toc,
          cap: h.tagName === 'H2' ? 'Bagian' : 'Subbagian'
        });
      });
    });
  }

  function renderResults(q) {
    searchResults.innerHTML = '';
    cursor = 0;
    var list = searchIndex;

    if (q) {
      var needle = q.toLowerCase();
      list = searchIndex.filter(function (it) {
        return it.text.toLowerCase().indexOf(needle) > -1 ||
               it.cap.toLowerCase().indexOf(needle) > -1;
      });
    }

    if (!list.length) {
      searchResults.innerHTML = '<li><div class="search-empty">Tidak ada bagian yang cocok dengan pencarian.</div></li>';
      return;
    }

    list.slice(0, 30).forEach(function (it, i) {
      var li = document.createElement('li');
      var a = document.createElement('a');
      a.href = '#' + it.id;
      a.innerHTML = '<span class="r-cap">' + it.cap + '</span>' + escapeHtml(it.text);
      if (i === 0) a.classList.add('is-cursor');
      a.addEventListener('click', function (e) {
        e.preventDefault();
        closeSearch();
        goTo(it.id);
      });
      li.appendChild(a);
      searchResults.appendChild(li);
    });
  }

  function escapeHtml(s) {
    return s.replace(/[&<>"]/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
    });
  }

  function openSearch() {
    searchModal.classList.add('is-on');
    searchInput.value = '';
    renderResults('');
    setTimeout(function () { searchInput.focus(); }, 30);
  }
  function closeSearch() { searchModal.classList.remove('is-on'); }
  function moveCursor(step) {
    var items = $$('a', searchResults);
    if (!items.length) return;
    items.forEach(function (a) { a.classList.remove('is-cursor'); });
    cursor = (cursor + step + items.length) % items.length;
    items[cursor].classList.add('is-cursor');
    items[cursor].scrollIntoView({ block: 'nearest' });
  }

  $('#btnSearch').addEventListener('click', openSearch);
  $('#btnSearchTop').addEventListener('click', openSearch);
  searchModal.addEventListener('click', function (e) { if (e.target === searchModal) closeSearch(); });
  searchInput.addEventListener('input', function () { renderResults(searchInput.value.trim()); });
  searchInput.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowDown') { e.preventDefault(); moveCursor(1); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); moveCursor(-1); }
    else if (e.key === 'Enter') {
      e.preventDefault();
      var items = $$('a', searchResults);
      if (items[cursor]) items[cursor].click();
    }
  });

  /* =======================================================
     6b. MODAL PROFIL PESERTA
     ======================================================= */
  var profileModal = $('#profileModal');

  function openProfile() {
    closeSearch();
    profileModal.classList.add('is-on');
  }
  function closeProfile() {
    profileModal.classList.remove('is-on');
  }

  $('#btnProfile').addEventListener('click', openProfile);
  $('#btnCloseProfile').addEventListener('click', closeProfile);
  $('#btnCloseProfileBottom').addEventListener('click', closeProfile);
  profileModal.addEventListener('click', function (e) {
    if (e.target === profileModal) closeProfile();
  });

  /* =======================================================
     7. MODE PRESENTASI
     ======================================================= */
  var presentIndex = 0;

  function enterPresent() {
    if (document.body.classList.contains('presenting')) return;
    closeDrawer();
    closeSearch();
    closeProfile();
    document.body.classList.add('presenting');
    syncPresent(currentSectionId());
    window.scrollTo({ top: window.scrollY, behavior: 'auto' });
  }
  function exitPresent() {
    document.body.classList.remove('presenting');
  }
  function syncPresent(id) {
    var i = sections.findIndex(function (s) { return s.id === id; });
    if (i < 0) i = 0;
    presentIndex = i;
    updatePresentBar();
  }
  function updatePresentBar() {
    var sec = sections[presentIndex];
    if (!sec) return;
    $('#presentStep').textContent = 'Bagian ' + (presentIndex + 1) + ' / ' + sections.length;
    $('#presentTitle').textContent = sec.dataset.title || 'Laporan PKL';
    $('#btnPrev').disabled = presentIndex === 0;
    $('#btnNext').disabled = presentIndex === sections.length - 1;
  }
  function presentGo(delta) {
    var i = Math.min(sections.length - 1, Math.max(0, presentIndex + delta));
    if (i === presentIndex) return;
    presentIndex = i;
    updatePresentBar();
    sections[i].scrollIntoView({ behavior: 'smooth', block: 'start' });
    history.replaceState(null, '', '#' + sections[i].id);
    setActive(sections[i].id);
    lastActive = sections[i].id;
  }

  $('#btnPresent').addEventListener('click', enterPresent);
  $('#btnExitPresent').addEventListener('click', exitPresent);
  $('#btnPrev').addEventListener('click', function () { presentGo(-1); });
  $('#btnNext').addEventListener('click', function () { presentGo(1); });

  /* =======================================================
     8. PRINT
     ======================================================= */
  $('#btnPrint').addEventListener('click', function () {
    var wasPresent = document.body.classList.contains('presenting');
    if (wasPresent) exitPresent();
    setTimeout(function () {
      window.print();
      if (wasPresent) setTimeout(enterPresent, 300);
    }, 60);
  });

  /* =======================================================
     9. KEYBOARD
     ======================================================= */
  document.addEventListener('keydown', function (e) {
    var typing = e.target && (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA');

    if (e.key === 'Escape') {
      if (profileModal.classList.contains('is-on')) { closeProfile(); return; }
      if (searchModal.classList.contains('is-on')) { closeSearch(); return; }
      if (document.body.classList.contains('presenting')) { exitPresent(); return; }
      closeDrawer();
      return;
    }

    if (typing) return;

    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      openSearch();
      return;
    }

    if (e.key === '/' ) { e.preventDefault(); openSearch(); return; }

    if (e.key.toLowerCase() === 'p' && !e.ctrlKey && !e.metaKey && !e.altKey) {
      e.preventDefault();
      document.body.classList.contains('presenting') ? exitPresent() : enterPresent();
      return;
    }

    if (document.body.classList.contains('presenting')) {
      if (e.key === 'ArrowRight') { e.preventDefault(); presentGo(1); }
      else if (e.key === 'ArrowLeft') { e.preventDefault(); presentGo(-1); }
      else if (e.key === 'Home') { e.preventDefault(); presentGo(-sections.length); }
      else if (e.key === 'End') { e.preventDefault(); presentGo(sections.length); }
    }
  });

  /* =======================================================
     10. INISIALISASI
     ======================================================= */
  buildToc();
  buildFiguresAndTables();
  buildListIndexes();
  buildSearchIndex();
  setupReveal();
  refreshActive();
  updatePresentBar();

  if (location.hash) {
    var target = document.getElementById(location.hash.slice(1));
    if (target) setTimeout(function () { target.scrollIntoView({ block: 'start' }); }, 60);
  }
})();
</script>
</body>
</html>
