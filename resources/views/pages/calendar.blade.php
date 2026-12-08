<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calendar | TaskFlow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --panel: #2d2f34;
    --cell: #24262a;
    --line: #4b4e54;
    --blue: #3b82f6;
    --High: #fb7185;
    --Medium: #fbbf24;
    --Low: #4ade80;
}
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
body { background: #202124; color: #fff; padding: 30px; }
.container { max-width: 1150px; margin: auto; }
:focus-visible { outline: 2px solid #93c5fd; outline-offset: 2px; }

.header { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
.btn, .back-button {
    display: inline-flex; align-items: center; justify-content: center;
    background: var(--panel); color: #fff; border: 1px solid var(--line);
    border-radius: 10px; text-decoration: none; cursor: pointer; font-size: 14px;
}
.btn { padding: 8px 14px; }
.back-button { width: 44px; height: 44px; border-radius: 12px; }
.btn:hover, .back-button:hover { background: var(--blue); border-color: var(--blue); }

.summary { background: var(--panel); border-left: 4px solid var(--blue); padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; }
.layout { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; align-items: start; }
.box { background: var(--panel); padding: 20px; border-radius: 15px; }
.box h3 { color: var(--blue); margin-bottom: 12px; }

.month-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 15px; }
.nav { display: flex; gap: 6px; }
.weekdays, .grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 8px; }
.weekdays { text-align: center; color: var(--blue); font-weight: 600; margin-bottom: 8px; }

.day {
    display: block; min-width: 0; min-height: 95px; padding: 8px; text-align: left;
    background: var(--cell); color: #fff; font-size: 14px; cursor: pointer;
    border: 2px solid transparent; border-radius: 12px;
}
.day:hover, .day.selected { border-color: var(--blue); }
.day.today { background: #1e3a5f; }
.day b { display: block; margin-bottom: 4px; }

.chip {
    display: block; margin-top: 4px; padding: 3px 6px; font-size: 11px;
    background: #3d4046; border-left: 3px solid var(--blue); border-radius: 6px;
    overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
}
.more { display: block; margin-top: 4px; font-size: 11px; color: #aaa; }

.task { background: var(--cell); border-left: 4px solid var(--blue); padding: 12px; border-radius: 10px; margin-bottom: 10px; }
.task strong, .task small { display: block; overflow-wrap: anywhere; }
.task small { margin-top: 4px; color: #bbb; }

.mark { display: grid; gap: 8px; margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--line); }
.mark label { font-size: 13px; color: #ccc; }
select {
    width: 100%; padding: 9px 10px; font-size: 14px; color: #fff;
    background: #202124; border: 1px solid var(--line); border-radius: 8px;
}
.btn.primary { background: var(--blue); border-color: var(--blue); }
.btn.primary:hover { background: #2563eb; }
.btn.small { padding: 4px 10px; font-size: 12px; margin-top: 8px; }
.btn:disabled, select:disabled { opacity: .5; cursor: not-allowed; }

.High { border-left-color: var(--High); }
.Medium { border-left-color: var(--Medium); }
.Low { border-left-color: var(--Low); }
.done { opacity: .5; text-decoration: line-through; }
.note { color: #999; font-size: 13px; margin-top: 8px; }

@media (max-width: 850px) { .layout { grid-template-columns: 1fr; } }
@media (max-width: 560px) {
    body { padding: 16px; }
    .day { min-height: 64px; padding: 5px; }
    .chip { font-size: 10px; }
}
</style>
</head>

<body>
<div class="container">

    <div class="header">
        <a href="{{ route('dashboard') }}" class="back-button" title="Back to Dashboard" aria-label="Back to Dashboard">&#8592;</a>
        <h1>TaskFlow Calendar</h1>
    </div>

    <div class="summary" id="summary" role="status"></div>

    <div class="layout">

        <section class="box">
            <div class="month-bar">
                <h2 id="monthTitle"></h2>
                <div class="nav">
                    <button type="button" class="btn" id="prev">Prev</button>
                    <button type="button" class="btn" id="today">Today</button>
                    <button type="button" class="btn" id="next">Next</button>
                </div>
            </div>
            <div class="weekdays" id="weekdays"></div>
            <div class="grid" id="grid"></div>
        </section>

        <section class="box">
            <h3 id="dayTitle"></h3>
            <div id="dayList"></div>

            <form class="mark" id="markForm">
                <label for="markTask">Mark a deadline on this day</label>
                <select id="markTask"></select>
                <button type="submit" class="btn primary" id="markBtn">Mark deadline</button>
            </form>
            <p class="note">Only tasks with a deadline appear on the calendar.</p>
        </section>

    </div>
</div>

<script src="{{ asset('js/taskflow-store.js') }}"></script>
<script>
(function () {
    "use strict";

    const store = window.TaskFlowStore;
    const $ = id => document.getElementById(id);

    if (!store) {
        $("summary").textContent = "Could not load {{ asset('js/taskflow-store.js') }}.";
        return;
    }

    const el = (tag, cls, text) => {
        const node = document.createElement(tag);
        if (cls) node.className = cls;
        if (text !== undefined) node.textContent = text;
        return node;
    };
    const pad = n => String(n).padStart(2, "0");
    const stamp = d => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    const firstOf = d => new Date(d.getFullYear(), d.getMonth(), 1);
    const isDone = t => t.status === "Completed";
    const shortDate = day => store.parseDay(day).toLocaleDateString(undefined, { month: "short", day: "numeric" });
    const longDate = day => store.parseDay(day).toLocaleDateString(
        undefined, { weekday: "long", month: "long", day: "numeric", year: "numeric" });

    let view = firstOf(new Date());   /* month on screen */
    let selected = store.today();     /* day shown in the side panel */

    /* { "2026-11-14": [task, ...] } for tasks that have a deadline */
    function tasksByDay() {
        const map = {};
        store.all().forEach(t => { if (t.dueDate) (map[t.dueDate] = map[t.dueDate] || []).push(t); });
        return map;
    }

    function render() {
        const tasks = tasksByDay();
        const today = store.today();
        const grid = $("grid");

        $("monthTitle").textContent = view.toLocaleDateString(undefined, { month: "long", year: "numeric" });
        grid.replaceChildren();

        for (let i = 0; i < view.getDay(); i++) grid.append(el("div"));

        const total = new Date(view.getFullYear(), view.getMonth() + 1, 0).getDate();

        for (let d = 1; d <= total; d++) {
            const day = stamp(new Date(view.getFullYear(), view.getMonth(), d));
            const list = tasks[day] || [];
            const cell = el("button", "day" + (day === today ? " today" : "") + (day === selected ? " selected" : ""));

            cell.type = "button";
            cell.setAttribute("aria-label", `${longDate(day)}, ${list.length} task${list.length === 1 ? "" : "s"}`);
            cell.append(el("b", "", d));
            list.slice(0, 3).forEach(t => cell.append(el("span", `chip ${t.priority}` + (isDone(t) ? " done" : ""), t.title)));
            if (list.length > 3) cell.append(el("span", "more", `+${list.length - 3} more`));
            cell.addEventListener("click", () => { selected = day; render(); });
            grid.append(cell);
        }

        renderDay(tasks[selected] || []);
        fillMarkList();

        const open = t => !isDone(t);
        const overdue = Object.keys(tasks).filter(d => d < today)
            .reduce((n, d) => n + tasks[d].filter(open).length, 0);
        $("summary").textContent = `Today: ${(tasks[today] || []).filter(open).length} due • ${overdue} overdue`;
    }

    function renderDay(list) {
        const box = $("dayList");

        $("dayTitle").textContent = longDate(selected);
        box.replaceChildren();

        if (!list.length) {
            box.append(el("p", "note", "No tasks due on this day."));
            return;
        }

        list.forEach(t => {
            const card = el("div", `task ${t.priority}` + (isDone(t) ? " done" : ""));

            card.append(el("strong", "", t.title), el("small", "", `${t.priority} priority • ${t.status}`));
            if (t.description) card.append(el("small", "", t.description));

            const remove = el("button", "btn small", "Remove deadline");

            remove.type = "button";
            remove.addEventListener("click", () => setDeadline(t.id, ""));
            card.append(remove);
            box.append(card);
        });
    }

    /* Open tasks that are not already due on the selected day */
    function fillMarkList() {
        const select = $("markTask");
        const keep = select.value;
        const choices = store.all()
            .filter(t => !isDone(t) && t.dueDate !== selected)
            .sort((a, b) => a.title.localeCompare(b.title));

        select.replaceChildren(...choices.map(t => {
            const option = el("option", "", `${t.title} (${t.dueDate ? "due " + shortDate(t.dueDate) : "no deadline"})`);

            option.value = t.id;
            return option;
        }));

        if (!choices.length) select.append(el("option", "", "No open tasks to mark"));
        if (choices.some(t => t.id === keep)) select.value = keep;
        select.disabled = $("markBtn").disabled = !choices.length;
    }

    function setDeadline(id, day) {
        try {
            store.update(id, { dueDate: day });
        } catch (error) {
            alert(error.message);
        }
    }

    $("markForm").addEventListener("submit", event => {
        event.preventDefault();
        setDeadline($("markTask").value, selected);
    });

    const move = step => { view = new Date(view.getFullYear(), view.getMonth() + step, 1); render(); };

    $("prev").onclick = () => move(-1);
    $("next").onclick = () => move(1);
    $("today").onclick = () => { selected = store.today(); view = firstOf(new Date()); render(); };

    $("weekdays").append(...[0, 1, 2, 3, 4, 5, 6].map(i =>
        el("div", "", new Date(2024, 0, 7 + i).toLocaleDateString(undefined, { weekday: "short" }))));

    store.subscribe(render);
    render();
})();
</script>
</body>
</html>
