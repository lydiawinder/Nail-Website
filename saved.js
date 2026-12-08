// Saved Pics page: drag & drop upload, save site pictures, remove pictures.
// Waits for the page: XHTML pages ignore the script tag's defer.
document.addEventListener('DOMContentLoaded', function () {
    const page = document.querySelector('.saved-page');
    const zone = document.getElementById('dropZone');
    const grid = document.getElementById('savedGrid');
    const status = document.getElementById('savedStatus');
    const fileInput = document.getElementById('fileInput');
    const csrf = page.dataset.csrf;

    function render(pictures) {
        grid.innerHTML = '';
        if (!pictures.length) {
            status.textContent = status.textContent || 'No saved pictures yet. Drop some above!';
            return;
        }
        pictures.forEach(function (p) {
            const fig = document.createElement('figure');
            const img = document.createElement('img');
            img.src = p.path;
            img.alt = 'Saved picture';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'remove-btn';
            btn.textContent = 'Remove';
            btn.addEventListener('click', function () {
                send({ action: 'delete', id: p.id });
            });
            fig.append(img, btn);
            grid.appendChild(fig);
        });
    }

    async function send(fields, files) {
        const body = new FormData();
        body.append('csrf', csrf);
        Object.keys(fields).forEach(function (k) { body.append(k, fields[k]); });
        (files || []).forEach(function (f) { body.append('files[]', f); });
        status.textContent = '';
        try {
            const res = await fetch('pictures.php', { method: 'POST', body: body });
            const data = await res.json();
            if (!res.ok) {
                status.textContent = data.error || 'Something went wrong.';
                return;
            }
            status.textContent = (data.errors || []).join(' ');
            render(data.pictures);
        } catch (err) {
            status.textContent = 'Could not reach the server.';
        }
    }

    async function load() {
        const res = await fetch('pictures.php');
        if (res.status === 401) { window.location = 'login.php'; return; }
        render((await res.json()).pictures);
    }

    // A picture dragged from another tab arrives as a URL; keep the Images/... part.
    function sitePathFromDrop(dt) {
        const text = dt.getData('text/uri-list') || dt.getData('text/plain') || '';
        const url = text.split('\n')[0].trim();
        try {
            const u = new URL(url);
            if (u.origin !== window.location.origin) { return null; }
            const m = u.pathname.match(/Images\/[^/]+$/);
            return m ? decodeURIComponent(m[0]) : null;
        } catch (e) {
            return null;
        }
    }

    ['dragenter', 'dragover'].forEach(function (ev) {
        zone.addEventListener(ev, function (e) {
            e.preventDefault();
            zone.classList.add('drag-over');
        });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
        zone.addEventListener(ev, function () { zone.classList.remove('drag-over'); });
    });

    zone.addEventListener('drop', function (e) {
        e.preventDefault();
        const files = Array.from(e.dataTransfer.files).filter(function (f) {
            return f.type.startsWith('image/');
        });
        if (files.length) {
            send({ action: 'upload' }, files);
            return;
        }
        const path = sitePathFromDrop(e.dataTransfer);
        if (path) {
            send({ action: 'add_site', path: path });
        } else {
            status.textContent = 'Drop an image file, or a picture from the Inspiration page.';
        }
    });

    document.getElementById('browseBtn').addEventListener('click', function () { fileInput.click(); });
    fileInput.addEventListener('change', function () {
        if (fileInput.files.length) {
            send({ action: 'upload' }, Array.from(fileInput.files));
            fileInput.value = '';
        }
    });

    load();
});
