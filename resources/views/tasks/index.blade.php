<x-layouts::app.sidebar :title="$title ?? 'Projects'">
    <flux:main>
        <div id="projects-view">
            <h3>Projects</h3>
            <form id="add-project" style="display:flex; gap:.4rem; margin-bottom:.6rem;">
                <input name="name" placeholder="New project name" required style="flex:1;">
                <button type="submit">Add</button>
            </form>
            <div id="projects">
                @forelse ($projects as $project)
                    <div class="item {{ $project->id === $selectedProjectId ? 'active' : '' }}" data-id="{{ $project->id }}">
                        {{ $project->name }}
                    </div>
                @empty
                    <p id="empty-projects">No projects yet. Create one above.</p>
                @endforelse
            </div>
        </div>

        <div id="project-detail" style="display:none; margin-top:1.2rem;">
            <button type="button" id="back-to-projects">Back to projects</button>
            <h3 id="project-title"></h3>

            <form id="add-task" style="display:flex; gap:.4rem; margin-bottom:.6rem;">
                <input name="name" placeholder="Task name" required style="flex:1;">
                <button type="submit">Add Task</button>
            </form>

            <div id="tasks"></div>
        </div>
    </flux:main>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
    <script>
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf };
        const projectsView = document.getElementById('projects-view');
        const detailView = document.getElementById('project-detail');
        const projectsEl = document.getElementById('projects');
        const tasksEl = document.getElementById('tasks');
        const titleEl = document.getElementById('project-title');
        let currentProjectId = null;

        const requestJson = async (url, options = {}) => {
            const res = await fetch(url, { headers, ...options });
            const body = await res.json().catch(() => ({}));
            if (!res.ok) {
                alert(body.message || `Error ${res.status}`);
                return null;
            }
            return body;
        };

        const renderTasks = (tasks = []) => {
            tasksEl.innerHTML = tasks.map((t, i) => `
                <div class="item task" data-id="${t.id}" style="display:flex; gap:.4rem; align-items:center; margin-bottom:.35rem;">
                    <span>#${i + 1}</span>
                    <input type="text" class="task-name" value="${t.name}" style="flex:1;">
                    <button type="button" class="save-task">Save</button>
                    <button type="button" class="delete-task">Delete</button>
                </div>
            `).join('');
        };

        const openProject = async (id) => {
            const res = await requestJson(`/projects/${id}`, { method: 'GET' });
            if (!res?.data) return;
            currentProjectId = res.data.id;
            titleEl.textContent = res.data.name;
            renderTasks(res.data.tasks || []);
            projectsView.style.display = 'none';
            detailView.style.display = 'block';
        };

        document.getElementById('back-to-projects').addEventListener('click', () => {
            currentProjectId = null;
            detailView.style.display = 'none';
            projectsView.style.display = 'block';
        });

        projectsEl.addEventListener('click', (e) => {
            const el = e.target.closest('.item');
            if (el?.dataset.id) openProject(el.dataset.id);
        });

        document.getElementById('add-project').addEventListener('submit', async (e) => {
            e.preventDefault();
            const input = e.target.name;
            const res = await requestJson('/projects', {
                method: 'POST',
                body: JSON.stringify({ name: input.value.trim() }),
            });
            if (!res?.data) return;
            document.getElementById('empty-projects')?.remove();
            projectsEl.insertAdjacentHTML('beforeend', `<div class="item" data-id="${res.data.id}">${res.data.name}</div>`);
            input.value = '';
            await openProject(res.data.id);
        });

        document.getElementById('add-task').addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!currentProjectId) return;
            const input = e.target.name;
            const res = await requestJson('/tasks', {
                method: 'POST',
                body: JSON.stringify({ name: input.value.trim(), project_id: currentProjectId }),
            });
            if (!res?.data) return;
            input.value = '';
            await openProject(currentProjectId);
        });

        tasksEl.addEventListener('click', async (e) => {
            const row = e.target.closest('.task');
            if (!row) return;
            const id = row.dataset.id;

            if (e.target.classList.contains('save-task')) {
                const name = row.querySelector('.task-name').value.trim();
                await requestJson(`/tasks/${id}`, { method: 'PATCH', body: JSON.stringify({ name }) });
            }

            if (e.target.classList.contains('delete-task')) {
                const res = await requestJson(`/tasks/${id}`, { method: 'DELETE' });
                if (res) row.remove();
            }
        });

        if (typeof Sortable !== 'undefined') {
            new Sortable(tasksEl, {
                animation: 150,
                async onEnd() {
                    const ordered_ids = [...tasksEl.children].map((el) => Number(el.dataset.id));
                    tasksEl.querySelectorAll('.task span:first-child').forEach((s, i) => s.textContent = `#${i + 1}`);
                    await requestJson('/tasks/reorder', { method: 'POST', body: JSON.stringify({ ordered_ids }) });
                },
            });
        }
    </script>
    @endpush
</x-layouts::app.sidebar>
