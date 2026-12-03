<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>itgeekssetup.online</title>
<meta name="description" content="Free, simple guides to mounting a TV on the wall safely.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
<style>
/* VOICE everyday learning: calm, friendly, practical
   IDEA a well-made installation manual: numbered pages, clear drawings, plain words
   PICTURE three drawn illustrations: a mounted TV in a room, wall types in section, viewing height
   COLOUR pale sky ground, deep purple bands, light blue fields and highlights
   TYPE Manrope for headings + Source Sans 3 for reading
   LAYOUT charcoal header band, wide intro with picture, guides as long readable columns */

:root{color-scheme:light dark;
--bg:light-dark(#f6f9fe,#17132b);
--panel:light-dark(#ffffff,#221c3b);
--ink:light-dark(#2a2142,#ece8f7);
--soft:light-dark(#5b5478,#bab3d3);
--line:light-dark(#d8ddf0,#3a3159);
--band:light-dark(#4a2c84,#2b1a50);
--bandink:#f5f2fc;
--grey:light-dark(#dff0fb,#1e2946);
--accent:light-dark(#6d44bb,#b89ef2);
--sky:#bfe3f8}
:root[data-theme=light]{color-scheme:light}
:root[data-theme=dark]{color-scheme:dark}
*{box-sizing:border-box;min-width:0}
html{scroll-padding-top:24px}
body{margin:0;background:var(--bg);color:var(--ink);font:17px/1.65 "Source Sans 3",system-ui,sans-serif;overflow-x:clip}
img{max-width:100%;height:auto;display:block}
a{color:inherit;text-underline-offset:3px}
a:focus-visible,button:focus-visible,summary:focus-visible{outline:3px solid var(--soft);outline-offset:3px;border-radius:4px}
h1,h2,h3{font-family:Manrope,system-ui,sans-serif;line-height:1.1;letter-spacing:-.02em;text-wrap:balance;margin:0 0 .5em}
h1{font-size:clamp(32px,5vw,50px);font-weight:800}
h2{font-size:clamp(25px,3vw,32px);font-weight:700;margin-top:1.6em}
h3{font-size:20px;font-weight:700;margin-top:1.4em}
p,ul,ol{margin:0 0 1em}
li{margin-bottom:.4em}
.wrap{max-width:1180px;margin:0 auto}
.band{padding-block:clamp(28px,4vw,64px);padding-left:max(5vw,16px);padding-right:max(5vw,16px)}

/* header */
.top{background:var(--band);color:var(--bandink);padding:14px max(5vw,16px)}
.top .wrap{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 24px}
.logo{font:800 20px Manrope,sans-serif;text-decoration:none;display:flex;align-items:center;gap:10px;white-space:nowrap}
.logo svg{width:30px;height:30px}
.nav{display:flex;flex-wrap:wrap;gap:4px}
.nav a{text-decoration:none;padding:10px 12px;border-radius:6px;font-weight:600;font-size:16px}
.nav a:hover{background:#ffffff1c}
.nav a[aria-current]{background:#ffffff26}

/* intro */
.intro{background:var(--grey)}
.intro .wrap{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.15fr);gap:clamp(24px,4vw,56px);align-items:center}
.lead{font-size:clamp(18px,2vw,20px);color:var(--soft);max-width:34em}
.pic{border-radius:10px;overflow:hidden;background:var(--panel);border:1px solid var(--line)}
.btns{display:flex;flex-wrap:wrap;gap:12px;margin-top:20px}
.btn{display:inline-flex;align-items:center;min-height:46px;padding:0 20px;border-radius:8px;font-weight:700;text-decoration:none;background:var(--band);color:var(--bandink);border:2px solid var(--band)}
.btn.alt{background:transparent;color:var(--band);border-color:var(--band)}
.btn:hover{opacity:.88}

/* page head (inner pages) */
.phead{background:var(--grey)}
.phead p{color:var(--soft);font-size:19px;max-width:40em;margin:0}

/* cards of guides */
.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.card{background:var(--panel);border:1px solid var(--line);border-radius:10px;padding:22px;text-decoration:none;display:flex;flex-direction:column;gap:6px}
.card{border-top:4px solid var(--sky)}
.card:hover{border-color:var(--accent)}
.card .n{font:800 15px Manrope,sans-serif;color:var(--accent)}
.card h3{margin:0;font-size:19px}
.card p{margin:0;color:var(--soft);font-size:16px}

/* article layout */
.doc .wrap{display:grid;grid-template-columns:230px minmax(0,1fr);gap:48px;align-items:start}
.toc{position:sticky;top:20px;font-size:15px;border-left:3px solid var(--sky);padding-left:16px}
.toc b{display:block;margin-bottom:8px;font-family:Manrope,sans-serif}
.toc a{display:block;text-decoration:none;color:var(--soft);padding:5px 0}
.toc a:hover{color:var(--accent)}
.body{max-width:44em}
.body>section{padding-bottom:12px;border-bottom:1px solid var(--line);margin-bottom:28px}
.body>section:last-child{border-bottom:0}
.body>section>h2:first-child{margin-top:0}
.tip{background:var(--panel);border:1px solid var(--line);border-left:4px solid var(--accent);border-radius:6px;padding:14px 18px;margin:0 0 1.2em}
.tip p:last-child{margin:0}
.warn{border-left-color:var(--band);background:var(--grey)}
figure{margin:8px 0 24px}
figcaption{font-size:15px;color:var(--soft);margin-top:8px}
.tbl{overflow-x:auto;margin-bottom:1.2em}
table{border-collapse:collapse;width:100%;font-size:16px;background:var(--panel)}
th,td{text-align:left;padding:10px 12px;border-bottom:1px solid var(--line);vertical-align:top}
td:first-child{white-space:nowrap}
th{font-family:Manrope,sans-serif;font-size:15px;background:var(--grey)}
a{color:inherit}
.body a,.phead a,.formwrap a{color:var(--accent)}
.steps{counter-reset:s;list-style:none;padding:0}
.steps li{counter-increment:s;position:relative;padding-left:48px;margin-bottom:16px}
.steps li::before{content:counter(s);position:absolute;left:0;top:0;width:32px;height:32px;border-radius:50%;background:var(--band);color:var(--bandink);display:grid;place-items:center;font:700 15px Manrope,sans-serif}
.steps b{display:block}

/* split sections */
.two{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:clamp(24px,4vw,56px);align-items:center}
.dark{background:var(--band);color:var(--bandink)}
.dark p{color:#ddd5f3}
.dark .checks li::before{color:var(--sky)}
.dark .btn{background:var(--sky);color:#2a2142;border-color:var(--sky)}
.checks{list-style:none;padding:0}
.checks li{padding-left:30px;position:relative}
.checks li::before{content:"";position:absolute;left:4px;top:.45em;width:12px;height:7px;border-left:2.5px solid currentColor;border-bottom:2.5px solid currentColor;transform:rotate(-45deg)}

/* faq */
details{background:var(--panel);border:1px solid var(--line);border-radius:8px;margin-bottom:10px}
summary{cursor:pointer;padding:16px 20px;font:700 18px Manrope,sans-serif;list-style:none;display:flex;justify-content:space-between;gap:16px}
summary::after{content:"+";font-size:22px;line-height:1;color:var(--soft)}
details[open] summary::after{content:"–"}
details>div{padding:0 20px 8px}

/* contact */
.info{background:var(--panel);border:1px solid var(--line);border-radius:10px;padding:24px}
.info dt{font-weight:700;font-family:Manrope,sans-serif}
.info dd{margin:0 0 14px;color:var(--soft)}

/* footer */
.foot{background:var(--band);color:#ddd5f3;font-size:15px}
.foot .wrap{display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:32px}
.foot b{color:var(--bandink);font-family:Manrope,sans-serif;display:block;margin-bottom:10px}
.foot a{display:block;text-decoration:none;padding:4px 0}
.foot a:hover{color:#fff}
.foot .small{grid-column:1/-1;border-top:1px solid #ffffff22;padding-top:18px;font-size:14px}

@media(max-width:900px){.doc .wrap{grid-template-columns:minmax(0,1fr)}.toc{position:static;border-left:0;padding:0;display:flex;flex-wrap:wrap;gap:4px 16px}.toc b{width:100%}.grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:700px){.intro .wrap,.two{grid-template-columns:minmax(0,1fr)}.foot .wrap{grid-template-columns:minmax(0,1fr)}.grid{grid-template-columns:minmax(0,1fr)}.nav a{padding:8px 10px;font-size:15px}}
@media(prefers-reduced-motion:no-preference){.card{transition:border-color .2s}}

/* contact form */
.form{display:grid;gap:16px;background:var(--panel);border:1px solid var(--line);border-radius:10px;padding:24px}
.form label{font-weight:700;font-family:Manrope,sans-serif;font-size:15px;display:block;margin-bottom:6px}
.form input,.form textarea{width:100%;font:16px/1.4 "Source Sans 3",sans-serif;padding:12px 14px;border:1.5px solid var(--line);border-radius:8px;background:var(--bg);color:var(--ink)}
.form input:focus,.form textarea:focus{outline:3px solid var(--sky);border-color:var(--accent)}
.form textarea{min-height:150px;resize:vertical}
.form button{justify-self:start;cursor:pointer;font-size:16px;font-family:inherit}
.hp{position:absolute;left:-9999px}
.msg{border-radius:8px;padding:14px 18px;margin-bottom:16px;border:1px solid var(--line)}
.msg.ok{background:var(--grey)}
.msg.err{background:light-dark(#f6ecfb,#2e1f45);border-color:var(--accent)}
.btn:disabled{opacity:.5;cursor:not-allowed}

.page{display:none}.page.on{display:block}
</style>
</head>
<body>
<header class="top"><div class="wrap">
<a class="logo" href="#home"><svg viewBox="0 0 32 32" aria-hidden="true"><rect x="3" y="6" width="26" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M12 27h8M16 22v5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>itgeekssetup.online</a>
<nav class="nav" aria-label="Main"><a href="#home">Home</a><a href="#guide">Guides</a><a href="/mytvguide.php">my tv guide</a><a href="#safety">Safety</a><a href="#faq">FAQ</a><a href="#about">About</a><a href="#contact">Contact</a></nav>
</div></header>
<main><div class="page" id="home" data-title="itgeekssetup.online">

<section class="intro band"><div class="wrap">
<div>
<h1>Mount your TV with confidence</h1>
<p class="lead">Putting a TV on the wall looks simple, but a few small decisions make the difference between a screen that sits perfectly for years and one that wobbles, tilts or worse. These free guides walk you through it in plain language.</p>
<div class="btns"><a class="btn" href="#guides">Start with the guides</a><a class="btn alt" href="#safety">Read the safety basics</a></div>
</div>
<div class="pic"><img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA4MDAgNTYwIiByb2xlPSJpbWciIGFyaWEtbGFiZWw9IkEgZmxhdC1zY3JlZW4gVFYgbW91bnRlZCBvbiBhIGxpdmluZyByb29tIHdhbGwgYWJvdmUgYSBsb3cgY2FiaW5ldCwgd2l0aCBjYWJsZXMgaGlkZGVuIGluIGEgd2FsbCBjaGFubmVsIj4KICA8ZGVmcz4KICAgIDxsaW5lYXJHcmFkaWVudCBpZD0id2FsbCIgeDE9IjAiIHkxPSIwIiB4Mj0iMSIgeTI9IjEiPjxzdG9wIG9mZnNldD0iMCIgc3RvcC1jb2xvcj0iI2U4ZjNmYyIvPjxzdG9wIG9mZnNldD0iMSIgc3RvcC1jb2xvcj0iI2NmZTVmNiIvPjwvbGluZWFyR3JhZGllbnQ+CiAgICA8bGluZWFyR3JhZGllbnQgaWQ9ImZsb29yIiB4MT0iMCIgeTE9IjAiIHgyPSIwIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjOGE2Y2MwIi8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjNmE0ZWEzIi8+PC9saW5lYXJHcmFkaWVudD4KICAgIDxsaW5lYXJHcmFkaWVudCBpZD0ic2NyZWVuIiB4MT0iMCIgeTE9IjAiIHgyPSIxIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjM2IzNTYwIi8+PHN0b3Agb2Zmc2V0PSIuNTUiIHN0b3AtY29sb3I9IiMxZTFhMzMiLz48c3RvcCBvZmZzZXQ9IjEiIHN0b3AtY29sb3I9IiMyYjI2NDUiLz48L2xpbmVhckdyYWRpZW50PgogICAgPGxpbmVhckdyYWRpZW50IGlkPSJnbGFyZSIgeDE9IjAiIHkxPSIwIiB4Mj0iMSIgeTI9IjAiPjxzdG9wIG9mZnNldD0iMCIgc3RvcC1jb2xvcj0iI2ZmZiIgc3RvcC1vcGFjaXR5PSIuMTQiLz48c3RvcCBvZmZzZXQ9IjEiIHN0b3AtY29sb3I9IiNmZmYiIHN0b3Atb3BhY2l0eT0iMCIvPjwvbGluZWFyR3JhZGllbnQ+CiAgICA8bGluZWFyR3JhZGllbnQgaWQ9ImxpZ2h0IiB4MT0iMCIgeTE9IjAiIHgyPSIwIiB5Mj0iMSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjZmZmIiBzdG9wLW9wYWNpdHk9Ii41NSIvPjxzdG9wIG9mZnNldD0iMSIgc3RvcC1jb2xvcj0iI2ZmZiIgc3RvcC1vcGFjaXR5PSIwIi8+PC9saW5lYXJHcmFkaWVudD4KICAgIDxsaW5lYXJHcmFkaWVudCBpZD0id29vZCIgeDE9IjAiIHkxPSIwIiB4Mj0iMCIgeTI9IjEiPjxzdG9wIG9mZnNldD0iMCIgc3RvcC1jb2xvcj0iIzViM2Y5MSIvPjxzdG9wIG9mZnNldD0iMSIgc3RvcC1jb2xvcj0iIzQ2MzA3YSIvPjwvbGluZWFyR3JhZGllbnQ+CiAgPC9kZWZzPgogIDxyZWN0IHdpZHRoPSI4MDAiIGhlaWdodD0iNTYwIiBmaWxsPSJ1cmwoI3dhbGwpIi8+CiAgPCEtLSB3aW5kb3cgbGlnaHQgb24gd2FsbCAtLT4KICA8cG9seWdvbiBwb2ludHM9IjU2MCwwIDgwMCwwIDgwMCw0MjAgNjkwLDQyMCIgZmlsbD0idXJsKCNsaWdodCkiIG9wYWNpdHk9Ii42Ii8+CiAgPCEtLSBza2lydGluZyBhbmQgZmxvb3IgLS0+CiAgPHJlY3QgeT0iNDMwIiB3aWR0aD0iODAwIiBoZWlnaHQ9IjEzMCIgZmlsbD0idXJsKCNmbG9vcikiLz4KICA8cmVjdCB5PSI0MjAiIHdpZHRoPSI4MDAiIGhlaWdodD0iMTIiIGZpbGw9IiNmNGY4ZmQiLz4KICA8ZyBzdHJva2U9IiM3YTVkYjMiIHN0cm9rZS13aWR0aD0iMiIgb3BhY2l0eT0iLjYiPgogICAgPGxpbmUgeDE9IjAiIHkxPSI0NzAiIHgyPSI4MDAiIHkyPSI0NzAiLz48bGluZSB4MT0iMCIgeTE9IjUxNSIgeDI9IjgwMCIgeTI9IjUxNSIvPgogIDwvZz4KICA8IS0tIHNoYWRvdyBvZiBUViAtLT4KICA8cmVjdCB4PSIyMTQiIHk9Ijk2IiB3aWR0aD0iMzc2IiBoZWlnaHQ9IjIxOCIgcng9IjYiIGZpbGw9IiMwMDAiIG9wYWNpdHk9Ii4xMiIvPgogIDwhLS0gVFYgLS0+CiAgPHJlY3QgeD0iMjA0IiB5PSI4NCIgd2lkdGg9IjM3NiIgaGVpZ2h0PSIyMTgiIHJ4PSI2IiBmaWxsPSIjMTYxMzJhIi8+CiAgPHJlY3QgeD0iMjEyIiB5PSI5MiIgd2lkdGg9IjM2MCIgaGVpZ2h0PSIyMDIiIHJ4PSIzIiBmaWxsPSJ1cmwoI3NjcmVlbikiLz4KICA8cG9seWdvbiBwb2ludHM9IjIxMiw5MiA0MjAsOTIgMzAwLDI5NCAyMTIsMjk0IiBmaWxsPSJ1cmwoI2dsYXJlKSIvPgogIDxjaXJjbGUgY3g9IjM5MiIgY3k9IjI5OCIgcj0iMS44IiBmaWxsPSIjYTljOWU2Ii8+CiAgPCEtLSBjYWJsZSBjaGFubmVsIC0tPgogIDxyZWN0IHg9IjM4NCIgeT0iMzAyIiB3aWR0aD0iMTgiIGhlaWdodD0iMTE4IiByeD0iMyIgZmlsbD0iI2VlZjVmYyIgc3Ryb2tlPSIjYjlkNWVjIi8+CiAgPGxpbmUgeDE9IjM5MyIgeTE9IjMwNiIgeDI9IjM5MyIgeTI9IjQxNiIgc3Ryb2tlPSIjZDRlNmY1Ii8+CiAgPCEtLSBjYWJpbmV0IC0tPgogIDxyZWN0IHg9IjIwMCIgeT0iNDA0IiB3aWR0aD0iMzg0IiBoZWlnaHQ9IjEyIiByeD0iMyIgZmlsbD0iIzNjMmE2MyIvPgogIDxyZWN0IHg9IjIxMCIgeT0iNDE2IiB3aWR0aD0iMzY0IiBoZWlnaHQ9IjcwIiBmaWxsPSJ1cmwoI3dvb2QpIi8+CiAgPHJlY3QgeD0iMjEwIiB5PSI0ODYiIHdpZHRoPSIzNjQiIGhlaWdodD0iMTAiIGZpbGw9IiMwMDAiIG9wYWNpdHk9Ii4xOCIvPgogIDxnIHN0cm9rZT0iIzJlMjE1MCIgc3Ryb2tlLXdpZHRoPSIyIj48bGluZSB4MT0iMzMxIiB5MT0iNDIwIiB4Mj0iMzMxIiB5Mj0iNDgyIi8+PGxpbmUgeDE9IjQ1MyIgeTE9IjQyMCIgeDI9IjQ1MyIgeTI9IjQ4MiIvPjwvZz4KICA8ZyBmaWxsPSIjYmZlM2Y4Ij48cmVjdCB4PSIyODQiIHk9IjQ0NyIgd2lkdGg9IjMwIiBoZWlnaHQ9IjQiIHJ4PSIyIi8+PHJlY3QgeD0iMzc3IiB5PSI0NDciIHdpZHRoPSIzMCIgaGVpZ2h0PSI0IiByeD0iMiIvPjxyZWN0IHg9IjUwMCIgeT0iNDQ3IiB3aWR0aD0iMzAiIGhlaWdodD0iNCIgcng9IjIiLz48L2c+CiAgPHJlY3QgeD0iMjIyIiB5PSI0ODYiIHdpZHRoPSI4IiBoZWlnaHQ9IjE4IiBmaWxsPSIjMmUyMTUwIi8+PHJlY3QgeD0iNTU0IiB5PSI0ODYiIHdpZHRoPSI4IiBoZWlnaHQ9IjE4IiBmaWxsPSIjMmUyMTUwIi8+CiAgPCEtLSBzb3VuZGJhciAtLT4KICA8cmVjdCB4PSIzMjAiIHk9IjM4OCIgd2lkdGg9IjE0NiIgaGVpZ2h0PSIxNiIgcng9IjgiIGZpbGw9IiMyNDFjM2UiLz4KICA8IS0tIGJvb2tzIGFuZCB2YXNlIG9uIGNhYmluZXQgLS0+CiAgPHJlY3QgeD0iMjMyIiB5PSIzNzQiIHdpZHRoPSIxMCIgaGVpZ2h0PSIzMCIgZmlsbD0iIzhmYmZlMyIvPjxyZWN0IHg9IjI0MyIgeT0iMzY4IiB3aWR0aD0iMTIiIGhlaWdodD0iMzYiIGZpbGw9IiNiNThmZTYiLz48cmVjdCB4PSIyNTYiIHk9IjM3OCIgd2lkdGg9IjkiIGhlaWdodD0iMjYiIGZpbGw9IiM2ZDQ0YmIiLz4KICA8cGF0aCBkPSJNNTMwIDQwNCBxLTEyIC0yMiA0IC00MCBoMTQgcTE2IDE4IDQgNDB6IiBmaWxsPSIjYTdkM2YxIi8+CiAgPHBhdGggZD0iTTU0MSAzNjQgcS02IC0zMCAtMjIgLTQ0IE01NDEgMzY0IHEyIC0zNCAxOCAtNTAgTTU0MSAzNjQgcS0xNCAtMTggLTM0IC0xNiIgc3Ryb2tlPSIjNWIzZjkxIiBzdHJva2Utd2lkdGg9IjMiIGZpbGw9Im5vbmUiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIvPgogIDwhLS0gcGxhbnQgLS0+CiAgPHBhdGggZD0iTTg0IDUyMCBsMTAgLTc4IGg1NiBsMTAgNzh6IiBmaWxsPSIjNWIzZjkxIi8+CiAgPHBhdGggZD0iTTk0IDQ0MiBoNTYgbC0zIDEyIGgtNTB6IiBmaWxsPSIjNDYzMDdhIi8+CiAgPGcgZmlsbD0iIzdmYjZkZiI+CiAgICA8cGF0aCBkPSJNMTIwIDQ0MiBxLTQwIC02MCAtNzAgLTcwIHEzMCAzMCA2MiA3MnoiLz4KICAgIDxwYXRoIGQ9Ik0xMjIgNDQyIHExMCAtOTAgLTEwIC0xNTAgcTMwIDYwIDE4IDE1MHoiLz4KICAgIDxwYXRoIGQ9Ik0xMjQgNDQyIHE0MCAtNzAgODAgLTg0IHEtMzAgMzQgLTcyIDg2eiIvPgogIDwvZz4KICA8ZyBmaWxsPSIjNmE5ZmNmIj4KICAgIDxwYXRoIGQ9Ik0xMjIgNDQyIHEtMjYgLTkwIC02MCAtMTIwIHE0MCA0MCA2NiAxMjJ6Ii8+CiAgICA8cGF0aCBkPSJNMTI0IDQ0MiBxMjQgLTgwIDU2IC0xMTIgcS0yNCA1MCAtNTAgMTE0eiIvPgogIDwvZz4KICA8IS0tIGZsb29yIGxhbXAgLS0+CiAgPGxpbmUgeDE9IjcwNiIgeTE9IjIwMCIgeDI9IjcwNiIgeTI9IjUwMCIgc3Ryb2tlPSIjM2IyYTVlIiBzdHJva2Utd2lkdGg9IjUiLz4KICA8ZWxsaXBzZSBjeD0iNzA2IiBjeT0iNTAyIiByeD0iMzAiIHJ5PSI3IiBmaWxsPSIjM2IyYTVlIi8+CiAgPHBhdGggZD0iTTY3MiAyMDAgbDEwIC02NCBoNDggbDEwIDY0eiIgZmlsbD0iI2Y1ZjJmYyIgc3Ryb2tlPSIjYTdkM2YxIi8+CiAgPGVsbGlwc2UgY3g9IjcwNiIgY3k9IjIwMCIgcng9IjM0IiByeT0iNSIgZmlsbD0iI2Q4ZTlmNyIvPgogIDwhLS0gbGV2ZWwgbGluZSBoaW50IC0tPgogIDxnIHN0cm9rZT0iIzhhNmNjMCIgc3Ryb2tlLXdpZHRoPSIxLjUiIHN0cm9rZS1kYXNoYXJyYXk9IjUgNiI+PGxpbmUgeDE9IjE1MCIgeTE9IjE5MyIgeDI9IjE5NiIgeTI9IjE5MyIvPjxsaW5lIHgxPSI1ODgiIHkxPSIxOTMiIHgyPSI2NDAiIHkyPSIxOTMiLz48L2c+Cjwvc3ZnPgo=" width="800" height="560" alt="A TV mounted neatly on a living room wall above a low cabinet, with cables hidden in a wall channel"></div>
</div></section>

<section class="band"><div class="wrap">
<h2 style="margin-top:0">Six guides, start to finish</h2>
<p style="color:var(--soft);max-width:40em">Read them in order if this is your first time, or jump straight to the part you're stuck on.</p>
<div class="grid"><a class="card" href="#choose"><span class="n">Guide 1</span><h3>Choosing the right mount</h3><p>Fixed, tilting or full-motion? Match the mount to your room, your TV and how you watch.</p></a><a class="card" href="#wall"><span class="n">Guide 2</span><h3>Know your wall</h3><p>Drywall, brick, concrete or hollow block. What's behind the paint decides everything.</p></a><a class="card" href="#height"><span class="n">Guide 3</span><h3>Getting the height right</h3><p>Why eye level matters, and a simple way to find the perfect spot.</p></a><a class="card" href="#tools"><span class="n">Guide 4</span><h3>Tools and preparation</h3><p>A short list of what you need and the checks to do before drilling.</p></a><a class="card" href="#mount"><span class="n">Guide 5</span><h3>Mounting step by step</h3><p>From marking the wall to hanging the screen, one calm step at a time.</p></a><a class="card" href="#cables"><span class="n">Guide 6</span><h3>Hiding the cables</h3><p>Neat, safe ways to tidy wires so the wall looks finished.</p></a></div>
</div></section>

<section class="band dark"><div class="wrap two">
<div>
<h2 style="margin-top:0">Who this site is for</h2>
<p>Maybe you've just bought a new TV. Maybe you're moving house, or you're simply tired of the screen sitting on a stand. Whether you plan to do the job yourself or hire someone, knowing the basics helps you make better choices and ask the right questions.</p>
<a class="btn" href="#about">More about us</a>
</div>
<ul class="checks">
<li>Clear, jargon-free explanations</li>
<li>Advice for drywall, brick and concrete homes</li>
<li>Honest about when to call a professional</li>
<li>Independent and not tied to any TV brand</li>
</ul>
</div></section>

<section class="band"><div class="wrap two">
<div>
<h2 style="margin-top:0">Three things to check before you drill</h2>
<p>Most mounting problems come from skipping one of these. Take ten minutes now and save yourself a lot of trouble later.</p>
</div>
<ol class="steps">
<li><b>Your TV's weight and VESA size</b>It's on the back of the TV or in the manual. Your mount must support both.</li>
<li><b>What your wall is made of</b>The wall type decides which screws and anchors will hold.</li>
<li><b>Hidden pipes and wires</b>Use a detector, and avoid drilling straight above or below sockets and switches.</li>
</ol>
</div></section>

</div><div class="page" id="guides" data-title="Guides | itgeekssetup.online">
<section class="phead band"><div class="wrap"><h1>The guides</h1><p>Everything you need to know about putting a TV on the wall, in the order you'll need it.</p></div></section>
<section class="doc band"><div class="wrap">
<nav class="toc" aria-label="Guides on this page"><b>On this page</b><a href="#choose">1. Choosing the right mount</a><a href="#wall">2. Know your wall</a><a href="#height">3. Getting the height right</a><a href="#tools">4. Tools and preparation</a><a href="#mount">5. Mounting step by step</a><a href="#cables">6. Hiding the cables</a></nav>
<div class="body">

<section id="choose">
<h2>1. Choosing the right mount</h2>
<p>Before you look at mounts, look at your TV. On the back you'll find four screw holes arranged in a square or rectangle. The distance between them, in millimetres, is called the <strong>VESA pattern</strong>, for example 200 × 200 or 400 × 300. Your mount needs to fit that pattern and be rated for more than your TV's weight.</p>
<div class="tbl"><table>
<thead><tr><th>Type</th><th>What it does</th><th>Good for</th></tr></thead>
<tbody>
<tr><td><strong>Fixed</strong></td><td>Holds the TV flat against the wall, like a picture frame.</td><td>Rooms where you always sit straight in front of the screen.</td></tr>
<tr><td><strong>Tilting</strong></td><td>Lets you angle the screen up or down a little.</td><td>TVs mounted slightly higher, or rooms with window glare.</td></tr>
<tr><td><strong>Full-motion</strong></td><td>An arm that pulls out, swivels and tilts.</td><td>Corners, open-plan rooms, or watching from more than one spot.</td></tr>
<tr><td><strong>Ceiling</strong></td><td>Hangs the TV from above on a pole.</td><td>Shops, offices, or rooms with no usable wall.</td></tr>
</tbody></table></div>
<div class="tip"><p><strong>A simple rule:</strong> choose a mount rated comfortably above your TV's weight. Full-motion arms put extra strain on the wall when extended, so give them more headroom and a stronger fixing.</p></div>
</section>

<section id="wall">
<h2>2. Know your wall</h2>
<p>The wall matters more than the mount. A strong bracket held by the wrong fixings can still fail. Knock on the wall: a hollow sound usually means drywall or plasterboard, and a dull, solid sound usually means brick or concrete.</p>
<figure><img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA5MDAgNDAwIiByb2xlPSJpbWciIGFyaWEtbGFiZWw9IkNyb3NzLXNlY3Rpb25zIG9mIHRocmVlIGNvbW1vbiB3YWxsIHR5cGVzOiBkcnl3YWxsIG92ZXIgYSB0aW1iZXIgc3R1ZCwgc29saWQgYnJpY2sgb3IgY29uY3JldGUsIGFuZCBob2xsb3cgYmxvY2siPgogIDxkZWZzPgogICAgPHBhdHRlcm4gaWQ9ImJyaWNrIiB3aWR0aD0iNjAiIGhlaWdodD0iMzAiIHBhdHRlcm5Vbml0cz0idXNlclNwYWNlT25Vc2UiPgogICAgICA8cmVjdCB3aWR0aD0iNjAiIGhlaWdodD0iMzAiIGZpbGw9IiM5Zjg2Y2YiLz4KICAgICAgPHBhdGggZD0iTTAgMEg2ME0wIDE1SDYwTTMwIDBWMTVNMCAxNVYzME02MCAxNVYzMCIgc3Ryb2tlPSIjZDhlOWY3IiBzdHJva2Utd2lkdGg9IjMiLz4KICAgIDwvcGF0dGVybj4KICAgIDxwYXR0ZXJuIGlkPSJncmFpbiIgd2lkdGg9IjEwIiBoZWlnaHQ9IjQwIiBwYXR0ZXJuVW5pdHM9InVzZXJTcGFjZU9uVXNlIj4KICAgICAgPHJlY3Qgd2lkdGg9IjEwIiBoZWlnaHQ9IjQwIiBmaWxsPSIjZDljM2E1Ii8+CiAgICAgIDxwYXRoIGQ9Ik0zIDAgcTIgMjAgMCA0MCIgc3Ryb2tlPSIjYzRhYjhhIiBmaWxsPSJub25lIi8+CiAgICA8L3BhdHRlcm4+CiAgPC9kZWZzPgogIDxyZWN0IHdpZHRoPSI5MDAiIGhlaWdodD0iNDAwIiBmaWxsPSIjZjRmOGZkIi8+CiAgPGcgZm9udC1mYW1pbHk9Ik1hbnJvcGUsQXJpYWwsc2Fucy1zZXJpZiIgZmlsbD0iIzJhMjE0MiI+CiAgICA8IS0tIDEgZHJ5d2FsbCArIHN0dWQgLS0+CiAgICA8ZyB0cmFuc2Zvcm09InRyYW5zbGF0ZSg0MCw0MCkiPgogICAgICA8cmVjdCB4PSIwIiB5PSIwIiB3aWR0aD0iMjQwIiBoZWlnaHQ9IjI1MCIgZmlsbD0iI2UzZjBmYSIvPgogICAgICA8cmVjdCB4PSIwIiB5PSIwIiB3aWR0aD0iMjIiIGhlaWdodD0iMjUwIiBmaWxsPSIjZmZmZmZmIiBzdHJva2U9IiNjNWQ4ZWMiLz4KICAgICAgPHJlY3QgeD0iMjIiIHk9IjYwIiB3aWR0aD0iOTAiIGhlaWdodD0iMTMwIiBmaWxsPSJ1cmwoI2dyYWluKSIgc3Ryb2tlPSIjOGE2Y2MwIi8+CiAgICAgIDwhLS0gbGFnIGJvbHQgLS0+CiAgICAgIDxyZWN0IHg9Ii0yNiIgeT0iMTIwIiB3aWR0aD0iMTAiIGhlaWdodD0iMjAiIGZpbGw9IiMzYjJhNWUiLz4KICAgICAgPHJlY3QgeD0iLTE2IiB5PSIxMjYiIHdpZHRoPSIxMDAiIGhlaWdodD0iOCIgZmlsbD0iIzNlMzQ2NiIvPgogICAgICA8cGF0aCBkPSJNODQgMTI2IGwxMiA0IGwtMTIgNHoiIGZpbGw9IiMzZTM0NjYiLz4KICAgICAgPGcgc3Ryb2tlPSIjMmUyMTUwIiBzdHJva2Utd2lkdGg9IjEuNCI+PGxpbmUgeDE9IjMwIiB5MT0iMTI2IiB4Mj0iMjYiIHkyPSIxMzQiLz48bGluZSB4MT0iNDQiIHkxPSIxMjYiIHgyPSI0MCIgeTI9IjEzNCIvPjxsaW5lIHgxPSI1OCIgeTE9IjEyNiIgeDI9IjU0IiB5Mj0iMTM0Ii8+PGxpbmUgeDE9IjcyIiB5MT0iMTI2IiB4Mj0iNjgiIHkyPSIxMzQiLz48L2c+CiAgICAgIDx0ZXh0IHg9IjEyMCIgeT0iOTgiIGZvbnQtc2l6ZT0iMTMiIGZpbGw9IiM1YjU0NzgiPlRpbWJlciBzdHVkPC90ZXh0PgogICAgICA8dGV4dCB4PSIxMjAiIHk9IjI0MCIgZm9udC1zaXplPSIxMyIgZmlsbD0iIzViNTQ3OCI+SG9sbG93IGNhdml0eTwvdGV4dD4KICAgICAgPHRleHQgeD0iMCIgeT0iMjkwIiBmb250LXNpemU9IjE4IiBmb250LXdlaWdodD0iODAwIj5Ecnl3YWxsIG9uIHN0dWRzPC90ZXh0PgogICAgICA8dGV4dCB4PSIwIiB5PSIzMTQiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM1YjU0NzgiPkJvbHQgaW50byB0aGUgc3R1ZCw8L3RleHQ+CiAgICAgIDx0ZXh0IHg9IjAiIHk9IjMzMyIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzViNTQ3OCI+bmV2ZXIganVzdCB0aGUgYm9hcmQuPC90ZXh0PgogICAgPC9nPgogICAgPCEtLSAyIHNvbGlkIGJyaWNrIC0tPgogICAgPGcgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoMzMwLDQwKSI+CiAgICAgIDxyZWN0IHg9IjAiIHk9IjAiIHdpZHRoPSIyMiIgaGVpZ2h0PSIyNTAiIGZpbGw9IiNlZWY1ZmMiIHN0cm9rZT0iI2M1ZDhlYyIvPgogICAgICA8cmVjdCB4PSIyMiIgeT0iMCIgd2lkdGg9IjIwMCIgaGVpZ2h0PSIyNTAiIGZpbGw9InVybCgjYnJpY2spIi8+CiAgICAgIDxyZWN0IHg9Ii0yNiIgeT0iMTIwIiB3aWR0aD0iMTAiIGhlaWdodD0iMjAiIGZpbGw9IiMzYjJhNWUiLz4KICAgICAgPHJlY3QgeD0iLTE2IiB5PSIxMjQiIHdpZHRoPSIxMDQiIGhlaWdodD0iMTIiIHJ4PSIyIiBmaWxsPSIjY2ZlNWY2IiBzdHJva2U9IiM2YTRlYTMiLz4KICAgICAgPHJlY3QgeD0iLTE2IiB5PSIxMjciIHdpZHRoPSIxMTAiIGhlaWdodD0iNiIgZmlsbD0iIzNlMzQ2NiIvPgogICAgICA8dGV4dCB4PSIwIiB5PSIyOTAiIGZvbnQtc2l6ZT0iMTgiIGZvbnQtd2VpZ2h0PSI4MDAiPkJyaWNrIG9yIGNvbmNyZXRlPC90ZXh0PgogICAgICA8dGV4dCB4PSIwIiB5PSIzMTQiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM1YjU0NzgiPk1hc29ucnkgYml0IGFuZCB3YWxsPC90ZXh0PgogICAgICA8dGV4dCB4PSIwIiB5PSIzMzMiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM1YjU0NzgiPnBsdWdzIG9yIHNsZWV2ZSBhbmNob3JzLjwvdGV4dD4KICAgIDwvZz4KICAgIDwhLS0gMyBob2xsb3cgYmxvY2sgLS0+CiAgICA8ZyB0cmFuc2Zvcm09InRyYW5zbGF0ZSg2MjAsNDApIj4KICAgICAgPHJlY3QgeD0iMCIgeT0iMCIgd2lkdGg9IjIyIiBoZWlnaHQ9IjI1MCIgZmlsbD0iI2VlZjVmYyIgc3Ryb2tlPSIjYzVkOGVjIi8+CiAgICAgIDxyZWN0IHg9IjIyIiB5PSIwIiB3aWR0aD0iMjAwIiBoZWlnaHQ9IjI1MCIgZmlsbD0iI2E1OWFjNiIvPgogICAgICA8cmVjdCB4PSI0NCIgeT0iMjAiIHdpZHRoPSI2MCIgaGVpZ2h0PSI5MCIgcng9IjQiIGZpbGw9IiNlM2YwZmEiLz4KICAgICAgPHJlY3QgeD0iMTI2IiB5PSIyMCIgd2lkdGg9IjYwIiBoZWlnaHQ9IjkwIiByeD0iNCIgZmlsbD0iI2UzZjBmYSIvPgogICAgICA8cmVjdCB4PSI0NCIgeT0iMTQwIiB3aWR0aD0iNjAiIGhlaWdodD0iOTAiIHJ4PSI0IiBmaWxsPSIjZTNmMGZhIi8+CiAgICAgIDxyZWN0IHg9IjEyNiIgeT0iMTQwIiB3aWR0aD0iNjAiIGhlaWdodD0iOTAiIHJ4PSI0IiBmaWxsPSIjZTNmMGZhIi8+CiAgICAgIDxyZWN0IHg9Ii0yNiIgeT0iMTIwIiB3aWR0aD0iMTAiIGhlaWdodD0iMjAiIGZpbGw9IiMzYjJhNWUiLz4KICAgICAgPHJlY3QgeD0iLTE2IiB5PSIxMjciIHdpZHRoPSI3MCIgaGVpZ2h0PSI2IiBmaWxsPSIjM2UzNDY2Ii8+CiAgICAgIDxwYXRoIGQ9Ik00NCAxMjIgbDE0IC0xMCB2MzYgbC0xNCAtMTB6IiBmaWxsPSIjNmQ0NGJiIi8+CiAgICAgIDx0ZXh0IHg9IjAiIHk9IjI5MCIgZm9udC1zaXplPSIxOCIgZm9udC13ZWlnaHQ9IjgwMCI+SG9sbG93IGJsb2NrPC90ZXh0PgogICAgICA8dGV4dCB4PSIwIiB5PSIzMTQiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM1YjU0NzgiPk5lZWRzIGFuY2hvcnMgbWFkZSBmb3I8L3RleHQ+CiAgICAgIDx0ZXh0IHg9IjAiIHk9IjMzMyIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzViNTQ3OCI+aG9sbG93IG1hc29ucnkuPC90ZXh0PgogICAgPC9nPgogIDwvZz4KPC9zdmc+Cg==" width="900" height="400" alt="Cross-sections of drywall on a timber stud, a solid brick wall and a hollow block wall, each with the right type of fixing"><figcaption>The same TV needs a different fixing in each of these walls.</figcaption></figure>
<h3>Drywall or plasterboard</h3>
<p>The board itself is not strong enough to hold a TV. Find the wooden or metal studs behind it with a stud finder and fix the mount into them. Studs are often about 40 cm or 60 cm apart. If you can't line up with studs, use anchors specially rated for TV loads, and check the rating carefully.</p>
<h3>Brick or concrete</h3>
<p>Solid walls are usually very strong. Use a hammer drill with a masonry bit, then the wall plugs or sleeve anchors that suit your wall. Drill slowly and keep the drill level so the hole stays clean.</p>
<h3>Hollow block</h3>
<p>Hollow concrete blocks look solid from the outside but have empty pockets inside. Ordinary plugs can spin loose here. Use anchors made for hollow masonry, or fix into the solid parts of the block.</p>
<div class="tip warn"><p><strong>Not sure what your wall is?</strong> Stop and find out before buying fixings. A local handyman or builder can usually tell you in a minute.</p></div>
</section>

<section id="height">
<h2>3. Getting the height right</h2>
<p>The most common mistake is mounting a TV too high. It looks fine when you stand back and admire it, but after an hour on the sofa your neck will tell you otherwise.</p>
<figure><img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA5MDAgNDQwIiByb2xlPSJpbWciIGFyaWEtbGFiZWw9IlNpZGUgdmlldyBvZiBhIHNlYXRlZCB2aWV3ZXIgd2hvc2UgZXllIGxpbmUgbWVldHMgdGhlIGNlbnRyZSBvZiBhIHdhbGwtbW91bnRlZCBUViwgYWJvdXQgMTAwIHRvIDExMCBjbSBhYm92ZSB0aGUgZmxvb3IiPgogIDxyZWN0IHdpZHRoPSI5MDAiIGhlaWdodD0iNDQwIiBmaWxsPSIjZjRmOGZkIi8+CiAgPHJlY3QgeT0iMzgwIiB3aWR0aD0iOTAwIiBoZWlnaHQ9IjYwIiBmaWxsPSIjOGE2Y2MwIi8+CiAgPHJlY3QgeD0iODIwIiB5PSIwIiB3aWR0aD0iODAiIGhlaWdodD0iMzgwIiBmaWxsPSIjZGZmMGZiIi8+CiAgPCEtLSBUViBzaWRlIHByb2ZpbGUgb24gd2FsbCAtLT4KICA8cmVjdCB4PSI4MDYiIHk9IjEyOCIgd2lkdGg9IjE0IiBoZWlnaHQ9IjQwIiBmaWxsPSIjNWIzZjkxIi8+CiAgPHJlY3QgeD0iNzkwIiB5PSI1OCIgd2lkdGg9IjE2IiBoZWlnaHQ9IjE4MCIgcng9IjMiIGZpbGw9IiMxZTFhMzMiLz4KICA8IS0tIHNvZmEgLS0+CiAgPGcgZmlsbD0iIzZhOWZjZiI+CiAgICA8cmVjdCB4PSI5MCIgeT0iMjQwIiB3aWR0aD0iNjAiIGhlaWdodD0iMTQwIiByeD0iMTQiLz4KICAgIDxyZWN0IHg9IjEyMCIgeT0iMjkwIiB3aWR0aD0iMjIwIiBoZWlnaHQ9IjU2IiByeD0iMTIiIGZpbGw9IiM3YTVkYjMiLz4KICAgIDxyZWN0IHg9IjExMCIgeT0iMzQwIiB3aWR0aD0iMjQwIiBoZWlnaHQ9IjMwIiByeD0iOCIvPgogIDwvZz4KICA8cmVjdCB4PSIxMjAiIHk9IjM3MCIgd2lkdGg9IjEwIiBoZWlnaHQ9IjEyIiBmaWxsPSIjM2IyYTVlIi8+PHJlY3QgeD0iMzMwIiB5PSIzNzAiIHdpZHRoPSIxMCIgaGVpZ2h0PSIxMiIgZmlsbD0iIzNiMmE1ZSIvPgogIDwhLS0gcGVyc29uIC0tPgogIDxnIGZpbGw9IiM0YTJjODQiPgogICAgPGNpcmNsZSBjeD0iMjE0IiBjeT0iMTY4IiByPSIyMiIvPgogICAgPHBhdGggZD0iTTE5MCAxOTYgcTI0IC0xMCA0OCAwIGw4IDk2IGgtNjR6Ii8+CiAgICA8cGF0aCBkPSJNMTgyIDI5MiBoMTIwIHExNiAwIDE2IDE2IHY2IGgtMTM2eiIvPgogICAgPHBhdGggZD0iTTMwMiAzMDAgaDE4IHY3NCBoLTE4eiIvPgogICAgPHBhdGggZD0iTTI5NiAzNzAgaDQwIHYxMCBoLTQweiIvPgogIDwvZz4KICA8Y2lyY2xlIGN4PSIyMjYiIGN5PSIxNjQiIHI9IjMiIGZpbGw9IiNmNGY4ZmQiLz4KICA8IS0tIGV5ZSBsaW5lIC0tPgogIDxsaW5lIHgxPSIyMzIiIHkxPSIxNjQiIHgyPSI3ODYiIHkyPSIxNDgiIHN0cm9rZT0iIzJhMjE0MiIgc3Ryb2tlLXdpZHRoPSIyLjUiIHN0cm9rZS1kYXNoYXJyYXk9IjEwIDgiLz4KICA8Y2lyY2xlIGN4PSI3OTAiIGN5PSIxNDgiIHI9IjYiIGZpbGw9IiMyYTIxNDIiLz4KICA8IS0tIGhlaWdodCBtYXJrZXIgLS0+CiAgPGcgc3Ryb2tlPSIjMmEyMTQyIiBzdHJva2Utd2lkdGg9IjIiPgogICAgPGxpbmUgeDE9Ijc0MCIgeTE9IjE0OCIgeDI9Ijc0MCIgeTI9IjM3OCIvPgogICAgPGxpbmUgeDE9IjczMCIgeTE9IjE0OCIgeDI9Ijc1MCIgeTI9IjE0OCIvPjxsaW5lIHgxPSI3MzAiIHkxPSIzNzgiIHgyPSI3NTAiIHkyPSIzNzgiLz4KICA8L2c+CiAgPCEtLSBkaXN0YW5jZSBtYXJrZXIgLS0+CiAgPGcgc3Ryb2tlPSIjNWI1NDc4IiBzdHJva2Utd2lkdGg9IjIiPgogICAgPGxpbmUgeDE9IjIxNCIgeTE9IjQxMCIgeDI9Ijc5MCIgeTI9IjQxMCIvPgogICAgPGxpbmUgeDE9IjIxNCIgeTE9IjQwMiIgeDI9IjIxNCIgeTI9IjQxOCIvPjxsaW5lIHgxPSI3OTAiIHkxPSI0MDIiIHgyPSI3OTAiIHkyPSI0MTgiLz4KICA8L2c+CiAgPGcgZm9udC1mYW1pbHk9Ik1hbnJvcGUsQXJpYWwsc2Fucy1zZXJpZiIgZmlsbD0iIzJhMjE0MiI+CiAgICA8cmVjdCB4PSI2MTAiIHk9IjIzNiIgd2lkdGg9IjEyMiIgaGVpZ2h0PSI1NCIgZmlsbD0iI2Y0ZjhmZCIvPgogICAgPHRleHQgeD0iNzI1IiB5PSIyNTgiIGZvbnQtc2l6ZT0iMTciIGZvbnQtd2VpZ2h0PSI4MDAiIHRleHQtYW5jaG9yPSJlbmQiPjEwMOKAkzExMCBjbTwvdGV4dD4KICAgIDx0ZXh0IHg9IjcyNSIgeT0iMjgwIiBmb250LXNpemU9IjE0IiB0ZXh0LWFuY2hvcj0iZW5kIiBmaWxsPSIjNWI1NDc4Ij5mbG9vciB0byBzY3JlZW4gY2VudHJlPC90ZXh0PgogICAgPHRleHQgeD0iNDIwIiB5PSIxMzgiIGZvbnQtc2l6ZT0iMTUiIGZvbnQtd2VpZ2h0PSI3MDAiPkV5ZSBsZXZlbCBtZWV0cyB0aGUgbWlkZGxlIG9mIHRoZSBzY3JlZW48L3RleHQ+CiAgICA8cmVjdCB4PSI0MTAiIHk9IjM5OCIgd2lkdGg9IjE3MCIgaGVpZ2h0PSIyNCIgZmlsbD0iIzhhNmNjMCIvPgogICAgPHRleHQgeD0iNDk1IiB5PSI0MTYiIGZvbnQtc2l6ZT0iMTQiIGZvbnQtd2VpZ2h0PSI3MDAiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGZpbGw9IiNmZmZmZmYiPlZpZXdpbmcgZGlzdGFuY2U8L3RleHQ+CiAgPC9nPgo8L3N2Zz4K" width="900" height="440" alt="Side view of a seated person whose eye line meets the centre of a wall-mounted TV, about 100 to 110 cm above the floor"><figcaption>When you're seated, your eyes should line up with the middle of the screen, or just below it.</figcaption></figure>
<h3>An easy way to find your height</h3>
<ol>
<li>Sit where you normally watch.</li>
<li>Ask someone to measure from the floor to your eye level. For most sofas it's about 100–110 cm.</li>
<li>That's roughly where the centre of the screen should be.</li>
<li>Work out where the bracket goes using the gap between the TV's centre and its mounting holes.</li>
</ol>
<h3>How far away should you sit?</h3>
<p>As a rough guide, for a 4K TV sit about 1 to 1.5 times the screen size away. A 55-inch TV works well from about 1.4 to 2.1 metres. For an HD screen you can sit a little further back.</p>
<div class="tip"><p><strong>Bedrooms are different.</strong> If you watch lying down, a slightly higher TV with a gentle downward tilt is more comfortable.</p></div>
<p>Thinking about going above a fireplace? It's usually too high for comfortable viewing, and heat and smoke can shorten the TV's life. Check your TV maker's advice first.</p>
</section>

<section id="tools">
<h2>4. Tools and preparation</h2>
<p>Gather everything before you start. Stopping halfway to look for a drill bit is how mistakes happen.</p>
<ul>
<li>Drill (a hammer drill for brick or concrete) and the right bits</li>
<li>Stud finder and a pipe and cable detector</li>
<li>Spirit level, at least 60 cm long if you can</li>
<li>Tape measure and pencil</li>
<li>Screwdriver and socket or spanner set</li>
<li>Masking tape, to mark the wall and catch dust</li>
<li>A helper, because lifting a TV onto a bracket takes two people</li>
</ul>
<h3>Before you drill</h3>
<ol>
<li>Read the mount's instructions all the way through.</li>
<li>Check all the screws and parts are in the box.</li>
<li>Scan the wall for pipes, wires and studs, and mark them.</li>
<li>Lay the TV face down on a soft blanket, on a table, ready for the brackets.</li>
</ol>
</section>

<section id="mount">
<h2>5. Mounting step by step</h2>
<p>Every mount is a little different, so treat these as the general shape of the job and follow your own instructions for the details.</p>
<ol class="steps">
<li><b>Attach the arms to the TV.</b>Screw the vertical brackets to the back of the TV using the screws that fit snugly. Don't force them, and don't over-tighten.</li>
<li><b>Mark the wall plate position.</b>Hold the wall plate where your height measurement says it should go. Use the level, then mark the holes in pencil.</li>
<li><b>Drill the holes.</b>Drill pilot holes for wood, or full-size holes for masonry. Clear the dust out of masonry holes before adding plugs.</li>
<li><b>Fix the wall plate.</b>Screw it to the wall, checking it's level before the final turn. Give it a firm tug. It shouldn't move at all.</li>
<li><b>Hang the TV.</b>With a helper, lift the TV and hook the arms onto the wall plate. Lock any safety screws or catches.</li>
<li><b>Check and adjust.</b>Step back, check it's level, and test any tilt or swivel gently. Connect your cables before pushing it close to the wall.</li>
</ol>
<div class="tip warn"><p>If anything creaks, shifts or feels loose, take the TV down and check the fixings before using it.</p></div>
</section>

<section id="cables">
<h2>6. Hiding the cables</h2>
<p>A neatly mounted TV with cables dangling below it never quite looks finished. Here are the usual options, from simplest to most involved.</p>
<h3>Cable covers</h3>
<p>Plastic channels that stick or screw onto the wall and hide the wires inside. They're cheap, easy to fit and can be painted to match the wall.</p>
<h3>Furniture placement</h3>
<p>Placing a cabinet or console directly below the TV hides a short drop of cable and gives you somewhere for the set-top box and soundbar.</p>
<h3>In-wall kits</h3>
<p>Some kits let you pass low-voltage cables like HDMI through the wall. Ordinary power cords should not run inside walls, and building rules on this vary.</p>
<div class="tip"><p><strong>Want a socket behind the TV?</strong> Adding or moving a power outlet is a job for a qualified electrician, not a DIY project.</p></div>
</section>

</div>
</div></section>

</div><div class="page" id="safety" data-title="Safety | itgeekssetup.online">
<section class="phead band"><div class="wrap"><h1>Safety first</h1><p>A TV falling off a wall can cause serious injury, especially to children. These basics apply to every installation.</p></div></section>
<section class="band"><div class="wrap two" style="align-items:start">
<div>
<h2 style="margin-top:0">Before the job</h2>
<ul class="checks">
<li>Check the TV's weight and make sure the mount is rated above it.</li>
<li>Find out what your wall is made of and use the right fixings for it.</li>
<li>Scan for pipes and electric cables before drilling.</li>
<li>Turn off power to the area if you're working near sockets.</li>
<li>Wear safety glasses when drilling, especially into masonry.</li>
</ul>
</div>
<div>
<h2 style="margin-top:0">During the job</h2>
<ul class="checks">
<li>Always have a second person to lift and hang the TV.</li>
<li>Use a stable ladder or step, never a chair.</li>
<li>Use only the screws and parts that suit your TV and wall.</li>
<li>Don't over-tighten screws into the back of the TV.</li>
<li>Lock any safety catches on the mount.</li>
</ul>
</div>
</div></section>

<section class="band dark"><div class="wrap two" style="align-items:start">
<div>
<h2 style="margin-top:0">After the job</h2>
<p>Check the mount every few months. Screws can loosen over time, especially on full-motion arms that get moved often. Give the TV a gentle push. It should feel solid with no wobble.</p>
<p>Keep cables out of reach of small children and pets, and never let children hang on or pull a swivel arm.</p>
</div>
<div>
<h2 style="margin-top:0">When to call a professional</h2>
<ul class="checks">
<li>You can't tell what your wall is made of</li>
<li>The TV is very large or heavy</li>
<li>You want a new power outlet behind the TV</li>
<li>You're mounting above a fireplace or on a ceiling</li>
<li>You simply don't feel confident, which is a good enough reason</li>
</ul>
</div>
</div></section>

</div><div class="page" id="faq" data-title="FAQ | itgeekssetup.online">
<section class="phead band"><div class="wrap"><h1>Common questions</h1><p>Quick answers to the questions people ask most. For the full detail, see the guides.</p></div></section><section class="band"><div class="wrap" style="max-width:860px"><details><summary>Can I mount a TV on drywall without studs?</summary><div><p>It's possible with heavy-duty anchors rated for TV loads, but fixing into studs is much safer. For larger TVs or full-motion arms, always use studs or ask a professional.</p></div></details><details><summary>How do I find out my TV's VESA size?</summary><div><p>Check the manual or the maker's website, or measure the distance between the four mounting holes on the back in millimetres, side to side and then top to bottom.</p></div></details><details><summary>How high should my TV be?</summary><div><p>For most living rooms, the centre of the screen should sit at seated eye level, usually about 100–110 cm from the floor. See Guide 3 for an easy way to measure.</p></div></details><details><summary>Will mounting a TV damage my wall?</summary><div><p>You'll leave a few screw holes. These are easy to fill and paint over if you move. The bigger risk is using the wrong fixings, which can crack plaster or pull out.</p></div></details><details><summary>Can I mount a TV above a fireplace?</summary><div><p>You can, but it's usually too high for comfort, and heat can harm the TV. Check your TV maker's guidance and consider a pull-down mount if you go ahead.</p></div></details><details><summary>Do I need a full-motion mount?</summary><div><p>Only if you'll actually move the screen. If you always watch from the same spot, a fixed or tilting mount is simpler, slimmer and puts less strain on the wall.</p></div></details><details><summary>How long does it take?</summary><div><p>Allow two to three hours for a first attempt, including measuring and tidying cables. Rushing is where most mistakes happen.</p></div></details><details><summary>Do you sell TVs or mounts?</summary><div><p>No. We don't sell televisions, hardware, mounting brackets, software subscriptions or extended warranty plans. We offer installation assistance and setup guidance only.</p></div></details><details><summary>Are you part of Samsung, LG, Sony or another brand?</summary><div><p>No. itgeekssetup.online is an independent third-party service provider. We are not affiliated with or endorsed by any TV maker, brand or streaming platform. For warranty claims or device-specific help, please contact the brand's official support.</p></div></details><p style="margin-top:24px">Didn't find your answer? <a href="#contact">Send us your question</a>.</p></div></section>
</div><div class="page" id="about" data-title="About | itgeekssetup.online">
<section class="phead band"><div class="wrap"><h1>About us</h1><p>A small, independent project with one aim: helping people mount their TVs safely and well.</p></div></section>
<section class="band"><div class="wrap two" style="align-items:start">
<div>
<h2 style="margin-top:0">Why this site exists</h2>
<p>itgeekssetup.online is an independent third-party service provider offering help with TV wall mounting, cable management, soundbar installation and home-entertainment setup.</p>
<p>We also wanted a calm, plain-English place to learn the basics: how to choose a mount, understand your wall, pick a sensible height and do the job safely. That's why our guides are free for everyone, whether or not you use our services.</p>
</div>
<div>
<h2 style="margin-top:0">What we promise</h2>
<ul class="checks">
<li>We don't sell TVs, hardware, brackets, subscriptions or warranty plans.</li>
<li>We're not connected to any TV brand or streaming service.</li>
<li>We keep our advice simple and general.</li>
<li>We'll always tell you when a job needs a professional.</li>
</ul>
</div>
</div></section>
<section class="band dark"><div class="wrap">
<h2 style="margin-top:0">A note on our advice</h2>
<p style="max-width:44em">Every TV, mount and wall is different. Our guides explain the general principles, but your product's instructions always come first. If anything here doesn't match what your manual says, follow the manual.</p>
<a class="btn" href="#contact">Get in touch</a>
</div></section>

</div><div class="page" id="contact" data-title="Contact | itgeekssetup.online">
<section class="phead band"><div class="wrap"><h1>Contact</h1><p>Have a question, spotted a mistake, or have an idea for a new guide? We'd love to hear from you.</p></div></section>
<section class="band"><div class="wrap two" style="align-items:start">
<div>
<h2 style="margin-top:0">How to reach us</h2>
<p>We read every message and try to reply within a few working days. Please note that we can't inspect walls, recommend specific installers or give advice on a particular product.</p>
<p>If your question is urgent, such as a mount that feels loose, take the TV down safely and contact a qualified installer.</p>
</div>
<dl class="info">
<dt>Managed by</dt><dd>IT GEEKS DIGITAL</dd>
<dt>Address</dt><dd>Prime Towers D 108, Phase 8, 160055 Mohali</dd>
<dt>Business hours</dt><dd>Monday to Friday, 9am–6pm IST</dd>
</dl>
</div></section>

</div><div class="page" id="privacy" data-title="Privacy policy | itgeekssetup.online">
<section class="phead band"><div class="wrap"><h1>Privacy policy</h1><p>How we handle information when you visit this site. In short: we collect as little as possible.</p></div></section><section class="band"><div class="wrap" style="max-width:860px"><h2>What we collect</h2><p>We don't ask you to create an account and we don't run advertising. If you contact us, we receive the details you choose to send, such as your name, email address and message.</p><h2>How we use it</h2><p>We use your message only to reply to you. We don't sell, rent or share your details with anyone for marketing.</p><h2>Website hosting</h2><p>Like most websites, our hosting provider may keep basic technical logs, such as IP addresses and browser type, to keep the site secure and working.</p><h2>How long we keep it</h2><p>We keep messages only as long as needed to answer them, then delete them.</p><h2>Your choices</h2><p>You can ask us at any time to see or delete any information we hold about you. Use the details on our contact page.</p><h2>Changes</h2><p>If we change this policy, we'll update this page and the date below.</p><p style="color:var(--soft);margin-top:32px">Last updated: November 2026</p></div></section>
</div><div class="page" id="terms" data-title="Terms of use | itgeekssetup.online">
<section class="phead band"><div class="wrap"><h1>Terms of use</h1><p>Please read these terms before using the information on this site.</p></div></section><section class="band"><div class="wrap" style="max-width:860px"><h2>Educational use only</h2><p>Everything on this site is general information to help you understand TV mounting. It isn't professional advice for your specific home, wall or product.</p><h2>Your responsibility</h2><p>Mounting a TV involves real risks, including damage to property and personal injury. You are responsible for deciding whether you can do the work safely. Always follow the instructions supplied with your TV and mount, and use a qualified professional if you're unsure.</p><h2>Our services</h2><p>itgeekssetup.online offers technical installation assistance and setup guidance only. We don't sell televisions, hardware, mounting brackets, software subscriptions or extended warranty plans, and we don't endorse any brand. See our <a href="#disclaimer">disclaimer</a> for full details.</p><h2>Accuracy</h2><p>We work hard to keep our guides accurate and up to date, but we can't guarantee they are complete or free from errors.</p><h2>Limitation of liability</h2><p>To the extent allowed by law, we are not liable for any loss, damage or injury that results from using the information on this site.</p><h2>Content</h2><p>The text and images on this site belong to us. You're welcome to share links to our pages, but please don't copy whole guides without permission.</p><h2>Changes to these terms</h2><p>We may update these terms from time to time. The latest version will always be on this page.</p><p style="color:var(--soft);margin-top:32px">Last updated: November 2026</p></div></section>
</div><div class="page" id="cookies" data-title="Cookie policy | itgeekssetup.online">
<section class="phead band"><div class="wrap"><h1>Cookie policy</h1><p>What cookies are, and how this site uses them.</p></div></section><section class="band"><div class="wrap" style="max-width:860px"><h2>What are cookies?</h2><p>Cookies are small text files that websites store in your browser to remember information between visits.</p><h2>Cookies on this site</h2><p>This site does not use advertising or tracking cookies. We load fonts from Google Fonts, which may receive basic technical information such as your IP address when the page loads.</p><h2>If this changes</h2><p>If we ever add analytics or other cookies, we'll update this page and ask for your consent where required.</p><h2>Managing cookies</h2><p>You can block or delete cookies at any time in your browser settings. The site will continue to work normally.</p><p style="color:var(--soft);margin-top:32px">Last updated: November 2026</p></div></section>
</div><div class="page" id="disclaimer" data-title="Disclaimer | itgeekssetup.online">
<section class="phead band"><div class="wrap"><h1>Disclaimer</h1><p>Please read this disclaimer before using itgeekssetup.online or requesting our services.</p></div></section><section class="band"><div class="wrap" style="max-width:860px"><h2>Who we are</h2><p>The website www.itgeekssetup.online is managed by IT GEEKS DIGITAL.</p><p>itgeekssetup.online is an independent third-party service provider offering general TV wall mounting, cable management, soundbar installation and home-entertainment setup assistance.</p><h2>No brand affiliation</h2><p>itgeekssetup.online is not affiliated with, endorsed by or officially connected to any television manufacturer, brand, streaming platform or service provider, including but not limited to Samsung&reg;, LG&reg;, Sony&reg;, Vizio&reg;, Roku&reg; or Amazon&reg;.</p><p>All product names, logos and trademarks remain the property of their respective owners and are used strictly for identification and informational purposes.</p><h2>What our services include</h2><p>Services provided by itgeekssetup.online are limited to technical installation assistance and setup guidance.</p><p>itgeekssetup.online does not sell televisions, hardware, mounting brackets, software subscriptions or extended warranty plans, and does not represent any brand's official support team.</p><h2>Information on this website</h2><p>Any references to installation steps, troubleshooting information or mounting guidance on this website are intended for general informational purposes only.</p><p>For device-specific instructions, warranty claims or hardware-related matters, please consult the official brand website and support channels.</p><h2>Your agreement</h2><p>By using this website or requesting services from itgeekssetup.online, you acknowledge and agree to this disclaimer.</p><h2>Contact</h2><p>IT GEEKS DIGITAL<br>Prime Towers D 108, Phase 8, 160055 Mohali<br>Hours: Mon–Fri, 9am–6pm IST</p><p style="color:var(--soft);margin-top:32px">Last updated: November 2026</p></div></section>
</div></main>
<footer class="foot band"><div class="wrap">
<div><b>itgeekssetup.online</b><p>Independent help with TV wall mounting, cable management, soundbar installation and home-entertainment setup. Not affiliated with any TV manufacturer or brand.</p></div>
<div><b>Learn</b><a href="#guides">All guides</a><a href="#safety">Safety first</a><a href="#faq">Common questions</a></div>
<div><b>Site</b><a href="#about">About us</a><a href="#contact">Contact</a><a href="#privacy">Privacy policy</a><a href="#terms">Terms of use</a><a href="#cookies">Cookie policy</a><a href="#disclaimer">Disclaimer</a></div>
<p class="small">&copy; <span id="yr">2026</span> itgeekssetup.online, managed by IT GEEKS DIGITAL. itgeekssetup.online is an independent third-party service provider and is not affiliated with, endorsed by or connected to any television manufacturer, brand or streaming platform. All trademarks belong to their owners. Guidance on this site is for general information only. <a href="#disclaimer" style="display:inline;text-decoration:underline">Read the full disclaimer</a>.</p>
</div></footer>
<script>{const y=document.getElementById('yr');if(y)y.textContent=new Date().getFullYear();}</script>
<script>{
const pages=[...document.querySelectorAll('.page')];
const show=()=>{
 const h=decodeURIComponent(location.hash.slice(1))||'home';
 let el=document.getElementById(h);
 let pg=el&&el.classList.contains('page')?el:(el?el.closest('.page'):null);
 if(!pg){pg=document.getElementById('home');el=null}
 pages.forEach(p=>p.classList.toggle('on',p===pg));
 document.title=pg.dataset.title;
 document.querySelectorAll('.nav a').forEach(a=>{a.getAttribute('href')==='#'+pg.id?a.setAttribute('aria-current','page'):a.removeAttribute('aria-current')});
 if(el&&el!==pg)el.scrollIntoView();else window.scrollTo(0,0);
};
window.addEventListener('hashchange',show);show();
}</script>
</body>
</html>
