<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Task Management | TaskFlow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="{{ asset('js/taskflow-store.js') }}" defer></script>

<style>
:root{
  --bg:#202124;--panel:#2d2f34;--field:#3d4046;
  --line:#41444b;--text:#f5f7fb;--muted:#aab1bd;
  --blue:#3b82f6;--blue2:#2563eb;--green:#22c55e;
  --red:#ef4444;--amber:#f5b84b;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins,sans-serif}
body{background:var(--bg);color:var(--text);min-height:100vh;font-size:14px}
button,input,textarea,select{font:inherit}
button{cursor:pointer}
.topbar{display:flex;align-items:center;gap:15px;padding:18px 4%;background:var(--panel);border-bottom:1px solid var(--line)}
.back{display:grid;place-items:center;width:42px;height:42px;flex-shrink:0;border:1px solid #50535b;border-radius:12px;color:white;text-decoration:none;transition:.2s}
.back:hover{background:var(--blue);border-color:var(--blue);transform:translateX(-3px)}
.heading h1{font-size:clamp(20px,2.5vw,27px);font-weight:700}
.heading p,.muted{color:var(--muted);font-size:12px}
.layout{display:grid;grid-template-columns:minmax(290px,350px) minmax(0,1fr);gap:22px;max-width:1400px;margin:28px auto;padding:0 3% 40px;align-items:start}
.card,.stat,.task{background:var(--panel);border:1px solid var(--line);border-radius:14px}
.card{padding:22px}
.form-card{position:sticky;top:18px}
.section-title{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:17px}
h2{font-size:17px;font-weight:600}
.form-card label{display:block;color:var(--muted);font-size:12px;font-weight:500;margin:14px 0 6px}
.required{color:#ff8585}
input,textarea,select{width:100%;padding:11px 12px;border:1px solid var(--line);border-radius:9px;background:var(--field);color:white;font-size:13px}
input::placeholder,textarea::placeholder{color:#8b929e}
input:focus,textarea:focus,select:focus{outline:2px solid var(--blue);border-color:transparent}
input[type=date]{color-scheme:dark}
textarea{min-height:85px;resize:vertical}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.error{min-height:16px;color:#ff8585;font-size:11px;margin-top:5px}
.actions{display:flex;gap:9px;margin-top:19px}
.btn{flex:1;padding:11px;border:1px solid transparent;border-radius:9px;background:var(--blue);color:white;font-size:13px;font-weight:600;transition:.2s}
.btn:hover{background:var(--blue2);transform:translateY(-1px)}
.btn.ghost{background:var(--field);border-color:var(--line)}
.btn:disabled{opacity:.6;cursor:wait}
.editing{display:none;padding:9px 11px;margin-bottom:12px;border-radius:8px;background:#26364f;color:#b8d2ff;font-size:12px}
.form-card.is-edit .editing{display:block}
.content{min-width:0}
.progress-card{display:flex;align-items:center;gap:18px;margin-bottom:13px;padding:15px 18px;background:var(--panel);border:1px solid var(--line);border-radius:13px}
.progress-info{flex:1;min-width:0}
.progress-info strong{font-size:14px}
.progress-info p{font-size:11px;color:var(--muted);margin-top:3px}
.progress-percent{font-size:21px;font-weight:700;color:#76a9ff}
.progress-track{height:7px;background:#454951;border-radius:20px;margin-top:10px;overflow:hidden}
.progress-fill{height:100%;width:0;background:var(--blue);border-radius:20px;transition:width .3s}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px}
.stat{padding:13px 14px;min-width:0}
.stat strong{display:block;font-size:22px}
.stat span{display:block;color:var(--muted);font-size:11px;margin-top:3px}
.stat:nth-child(2) strong{color:#f5b84b}
.stat:nth-child(3) strong{color:#74aaff}
.stat:nth-child(4) strong{color:#52d594}
.tools{display:flex;align-items:center;gap:9px;flex-wrap:wrap;margin-bottom:14px}
.tools input{flex:1;min-width:180px}
.chips{display:flex;gap:6px;flex-wrap:wrap}
.chip{padding:8px 12px;border:1px solid var(--line);border-radius:30px;background:transparent;color:var(--muted);font-size:11px;transition:.2s}
.chip:hover{border-color:var(--blue);color:white}
.chip[aria-pressed=true]{background:var(--blue);border-color:var(--blue);color:white}
.list{display:grid;gap:10px}
.task{display:grid;grid-template-columns:4px minmax(0,1fr) auto;gap:13px;padding:14px 14px 14px 0;overflow:hidden}
.bar{background:var(--amber)}
.task.High .bar{background:#ff6b6b}
.task.Low .bar{background:#4fc38a}
.task.Completed .name{text-decoration:line-through;color:var(--muted)}
.task-body{min-width:0}
.name{font-weight:600;overflow-wrap:anywhere}
.desc{margin-top:4px;color:var(--muted);font-size:12px;line-height:1.5;overflow-wrap:anywhere;white-space:pre-wrap}
.meta{display:flex;align-items:center;flex-wrap:wrap;gap:7px;margin-top:9px}
.tag{padding:4px 9px;border:1px solid var(--line);border-radius:20px;background:var(--field);font-size:11px;color:#e0e4eb}
.tag.High{color:#ff9292}
.tag.Medium{color:#ffd078}
.tag.Low{color:#77dda9}
.tag.late{background:#442b2e;border-color:#a94444;color:#ff9b9b}
.meta select{width:auto;max-width:145px;padding:5px 8px;border-radius:20px;font-size:11px;margin:0}
.side{display:flex;align-items:center;gap:7px}
.mini{padding:7px 12px;border:1px solid var(--line);border-radius:8px;background:var(--field);color:white;font-size:11px}
.mini.edit{background:#176b40;border-color:#188c4c}
.mini.del{background:#8e3030;border-color:#a93c3c}
.mini:hover{filter:brightness(1.2)}
.empty{text-align:center;padding:40px 15px;border:1px dashed #555b66;border-radius:13px;color:var(--muted)}
.empty strong{display:block;color:white;margin-bottom:5px}
.toast{position:fixed;bottom:24px;left:50%;z-index:10;transform:translate(-50%,15px);padding:11px 18px;border-radius:10px;background:#24563c;color:white;opacity:0;pointer-events:none;transition:.2s;max-width:90%}
.toast.show{opacity:1;transform:translate(-50%,0)}
.toast.bad{background:#7d3030}
.banner{margin:15px 3%;padding:12px;border:1px solid #a94444;border-radius:9px;background:#442b2e;color:#ffd0d0}
[hidden]{display:none!important}
:focus-visible{outline:2px solid #9cc0ff;outline-offset:3px}
@media(max-width:900px){.layout{grid-template-columns:1fr}.form-card{position:static}}
@media(max-width:600px){
  .topbar{padding:14px 16px}
  .layout{margin:18px auto;gap:15px}
  .card{padding:17px}
  .stats{grid-template-columns:repeat(2,minmax(0,1fr))}
  .tools input{flex-basis:100%}
  .chips{width:100%}
  .chip{flex:1;padding:8px 5px}
  .task{grid-template-columns:4px minmax(0,1fr);gap:10px}
  .side{grid-column:2}
  .side button{flex:1;max-width:110px}
}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{transition:none!important}}
</style>
</head>

<body>

<header class="topbar">
  <a href="{{ route('dashboard') }}" class="back" title="Back to Dashboard" aria-label="Back to Dashboard">
    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <path d="M19 12H5"/>
      <path d="m12 19-7-7 7-7"/>
    </svg>
  </a>
  <div class="heading">
    <h1>Task Management</h1>
    <p>Organize your assignments and stay on track.</p>
  </div>
</header>

<div id="banner" class="banner" hidden></div>

<main class="layout">

  <section class="card form-card" id="formCard">
    <div class="section-title">
      <h2 id="formTitle">Add a New Task</h2>
    </div>

    <div class="editing" id="editing">You are editing a saved task.</div>

    <form id="taskForm" novalidate>
      <label for="title">Task Title <b class="required">*</b></label>
      <input id="title" type="text" maxlength="120" placeholder="e.g. Finish project report" autocomplete="off" required>
      <div class="error" id="titleErr" role="alert"></div>

      <label for="desc">Description</label>
      <textarea id="desc" maxlength="1000" placeholder="Add details, notes, or links..."></textarea>

      <div class="form-row">
        <div>
          <label for="priority">Priority</label>
          <select id="priority">
            <option>High</option>
            <option selected>Medium</option>
            <option>Low</option>
          </select>
        </div>
        <div>
          <label for="status">Status</label>
          <select id="status">
            <option>Pending</option>
            <option>In Progress</option>
            <option>Completed</option>
          </select>
        </div>
      </div>

      <label for="due">Deadline</label>
      <input id="due" type="date">

      <div class="actions">
        <button type="button" class="btn ghost" id="resetBtn">Clear</button>
        <button type="submit" class="btn" id="saveBtn">Save Task</button>
      </div>
    </form>
  </section>

  <section class="content" aria-label="Your tasks">

    <div class="progress-card">
      <div class="progress-info">
        <strong>Overall Progress</strong>
        <p id="progressText">0 of 0 tasks completed</p>
        <div class="progress-track">
          <div class="progress-fill" id="progressFill"></div>
        </div>
      </div>
      <div class="progress-percent" id="progressPercent">0%</div>
    </div>

    <div class="stats" id="stats"></div>

    <div class="tools">
      <input id="search" type="search" placeholder="Search tasks..." aria-label="Search tasks">
      <div class="chips" id="chips"></div>
    </div>

    <div class="list" id="list" aria-live="polite"></div>
  </section>

</main>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script>
window.addEventListener("DOMContentLoaded",()=>{
"use strict";

const S=window.TaskFlowStore,$=id=>document.getElementById(id);
if(!S){
  $("banner").hidden=false;
  $("banner").textContent="Unable to load taskflow-store.js. Check the script path.";
  return;
}

const f={title:$("title"),desc:$("desc"),priority:$("priority"),status:$("status"),due:$("due")};
let editId=null,filter="All",query="",timer;

function toast(message,bad=false){
  const t=$("toast");
  t.textContent=message;
  t.className="toast show"+(bad?" bad":"");
  clearTimeout(timer);
  timer=setTimeout(()=>t.className="toast",2300);
}

function node(tag,cls,text){
  const e=document.createElement(tag);
  if(cls)e.className=cls;
  if(text!==undefined)e.textContent=text;
  return e;
}

function today(){
  const d=new Date(),p=n=>String(n).padStart(2,"0");
  return `${d.getFullYear()}-${p(d.getMonth()+1)}-${p(d.getDate())}`;
}

function fmt(date){
  return S.parseDay(date).toLocaleDateString(undefined,{month:"short",day:"numeric",year:"numeric"});
}

function reset(){
  editId=null;
  $("taskForm").reset();
  f.priority.value="Medium";
  f.status.value="Pending";
  $("titleErr").textContent="";
  $("formCard").classList.remove("is-edit");
  $("formTitle").textContent="Add a New Task";
  $("saveBtn").textContent="Save Task";
  $("resetBtn").textContent="Clear";
}

function editTask(t){
  editId=t.id;
  f.title.value=t.title||"";
  f.desc.value=t.description||"";
  f.priority.value=t.priority||"Medium";
  f.status.value=t.status||"Pending";
  f.due.value=t.dueDate||"";
  $("titleErr").textContent="";
  $("formCard").classList.add("is-edit");
  $("formTitle").textContent="Edit Task";
  $("saveBtn").textContent="Update Task";
  $("resetBtn").textContent="Cancel";
  $("formCard").scrollIntoView({behavior:"smooth",block:"start"});
  f.title.focus();
}

$("taskForm").addEventListener("submit",e=>{
  e.preventDefault();
  if(!f.title.value.trim()){
    $("titleErr").textContent="Please enter a task title.";
    f.title.focus();
    return;
  }

  const data={
    title:f.title.value,
    description:f.desc.value,
    priority:f.priority.value,
    status:f.status.value,
    dueDate:f.due.value
  };

  const btn=$("saveBtn");
  btn.disabled=true;

  try{
    if(editId){
      if(!S.update(editId,data))throw new Error("Task not found.");
      toast("Task successfully updated!");
    }else{
      S.add(data);
      toast("Task successfully saved!");
    }
    reset();
    render();
  }catch(err){
    toast(err.message||"Unable to save task.",true);
  }finally{
    btn.disabled=false;
  }
});

$("resetBtn").addEventListener("click",reset);
f.title.addEventListener("input",()=>$("titleErr").textContent="");

["All","Pending","In Progress","Completed"].forEach(name=>{
  const b=node("button","chip",name);
  b.type="button";
  b.dataset.filter=name;
  b.setAttribute("aria-pressed",String(name==="All"));
  b.addEventListener("click",()=>{filter=name;render();});
  $("chips").append(b);
});

$("search").addEventListener("input",e=>{
  query=e.target.value.trim().toLowerCase();
  render();
});

function render(){
  let all;
  try{
    all=S.all();
    if(!Array.isArray(all))all=[];
  }catch(err){
    $("banner").hidden=false;
    $("banner").textContent="Unable to read tasks: "+err.message;
    return;
  }

  $("banner").hidden=true;

  const completed=all.filter(t=>t.status==="Completed").length;
  const pending=all.filter(t=>t.status==="Pending").length;
  const progress=all.length?Math.round(completed/all.length*100):0;

  $("progressText").textContent=`${completed} of ${all.length} tasks completed`;
  $("progressPercent").textContent=progress+"%";
  $("progressFill").style.width=progress+"%";

  const stats=[
    ["Total Tasks",all.length],
    ["Pending",pending],
    ["In Progress",all.filter(t=>t.status==="In Progress").length],
    ["Completed",completed]
  ];

  $("stats").replaceChildren(...stats.map(([label,value])=>{
    const box=node("div","stat");
    box.append(node("strong","",value),node("span","",label));
    return box;
  }));

  document.querySelectorAll(".chip").forEach(b=>{
    b.setAttribute("aria-pressed",String(b.dataset.filter===filter));
  });

  const overdue=t=>t.dueDate&&t.dueDate<today()&&t.status!=="Completed";

  const rows=all
    .filter(t=>filter==="All"||t.status===filter)
    .filter(t=>!query||((t.title||"")+" "+(t.description||"")).toLowerCase().includes(query))
    .sort((a,b)=>(a.dueDate||"9999").localeCompare(b.dueDate||"9999"));

  if(!rows.length){
    const empty=node("div","empty");
    empty.append(
      node("strong","",all.length?"No matching tasks":"Your task list is empty"),
      node("span","",all.length?"Try another search or filter.":"Fill out the form to add your first task.")
    );
    $("list").replaceChildren(empty);
    return;
  }

  $("list").replaceChildren(...rows.map(t=>{
    const card=node("article","task "+(t.priority||"Medium")+(t.status==="Completed"?" Completed":""));
    card.append(node("div","bar"));

    const body=node("div","task-body");
    body.append(node("div","name",t.title||"Untitled task"));

    if(t.description)body.append(node("div","desc",t.description));

    const meta=node("div","meta");
    meta.append(node("span","tag "+(t.priority||"Medium"),(t.priority||"Medium")+" priority"));

    const deadline=t.dueDate
      ?(overdue(t)?"Overdue · ":"Due · ")+fmt(t.dueDate)
      :"No deadline";

    meta.append(node("span","tag"+(overdue(t)?" late":""),deadline));

    const select=node("select");
    select.setAttribute("aria-label","Status of "+t.title);

    ["Pending","In Progress","Completed"].forEach(value=>{
      const option=node("option","",value);
      option.value=value;
      option.selected=value===t.status;
      select.append(option);
    });

    select.addEventListener("change",()=>{
      try{
        if(!S.update(t.id,{status:select.value}))throw new Error("Task not found.");
        toast("Status updated!");
        render();
      }catch(err){
        toast(err.message,true);
        render();
      }
    });

    meta.append(select);
    body.append(meta);

    const side=node("div","side");
    const edit=node("button","mini edit","Edit");
    edit.type="button";
    edit.addEventListener("click",()=>editTask(t));

    const del=node("button","mini del","Delete");
    del.type="button";
    del.addEventListener("click",()=>{
      if(!confirm(`Delete "${t.title}"?`))return;
      try{
        if(!S.remove(t.id))throw new Error("Task not found.");
        if(editId===t.id)reset();
        toast("Task deleted.");
        render();
      }catch(err){
        toast(err.message,true);
      }
    });

    side.append(edit,del);
    card.append(body,side);
    return card;
  }));
}

S.subscribe(render);
render();

});
</script>
</body>
</html>
