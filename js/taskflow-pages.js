/* TaskFlow shared store (localStorage).
   API: all, add, update, remove, subscribe, parseDay */
(function () {
    "use strict";

    const KEY = "taskflow.tasks.v1";
    const PRIORITIES = ["High", "Medium", "Low"];
    const STATUSES = ["Pending", "In Progress", "Completed"];
    const listeners = new Set();

    function read() {
        try {
            const data = JSON.parse(localStorage.getItem(KEY));
            return Array.isArray(data) ? data : [];
        } catch (e) {
            return [];
        }
    }

    function write(tasks) {
        try {
            localStorage.setItem(KEY, JSON.stringify(tasks));
        } catch (e) {
            throw new Error("Hindi ma-save. Puno o naka-block ang browser storage.");
        }
        notify();
    }

    function notify() {
        listeners.forEach(fn => { try { fn(); } catch (e) { console.error(e); } });
    }

    function clean(input, base) {
        const t = Object.assign({}, base, input);
        t.title = String(t.title || "").trim();
        t.description = String(t.description || "").trim();
        t.dueDate = String(t.dueDate || "").trim();
        if (!t.title) throw new Error("Kailangan ng task title.");
        if (t.dueDate && !/^\d{4}-\d{2}-\d{2}$/.test(t.dueDate)) {
            throw new Error("Invalid deadline. Gamitin ang YYYY-MM-DD.");
        }
        if (!PRIORITIES.includes(t.priority)) t.priority = "Medium";
        if (!STATUSES.includes(t.status)) t.status = "Pending";
        return t;
    }

    window.TaskFlowStore = {
        PRIORITIES, STATUSES,

        all() { return read(); },

        add(input) {
            const task = clean(input, {});
            task.id = Date.now().toString(36) + Math.random().toString(36).slice(2, 7);
            task.createdAt = new Date().toISOString();
            const tasks = read();
            tasks.push(task);
            write(tasks);
            return task;
        },

        update(id, patch) {
            const tasks = read();
            const i = tasks.findIndex(t => t.id === id);
            if (i < 0) throw new Error("Hindi nahanap ang task.");
            tasks[i] = clean(patch, tasks[i]);
            tasks[i].id = id;
            write(tasks);
            return tasks[i];
        },

        remove(id) { write(read().filter(t => t.id !== id)); },

        subscribe(fn) { listeners.add(fn); },

        /* "YYYY-MM-DD" -> local Date (avoids timezone shift) */
        parseDay(str) {
            const [y, m, d] = String(str).split("-").map(Number);
            return new Date(y, (m || 1) - 1, d || 1);
        }
    };

    /* Sync across tabs */
    window.addEventListener("storage", e => { if (e.key === KEY) notify(); });
})();
