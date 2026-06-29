<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950">
    <main class="mx-auto flex w-full max-w-6xl flex-col gap-6 px-4 py-6 sm:px-6 lg:px-8">
        <header class="flex flex-col gap-4 border-b border-zinc-200 pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-700">Laravel REST API</p>
                <h1 class="text-3xl font-semibold tracking-normal text-zinc-950">Mini Blog</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-sm">
                <span id="session-label" class="rounded-full border border-zinc-300 px-3 py-1 text-zinc-600">No session</span>
                <button id="logout-button" type="button" class="hidden rounded-md bg-zinc-900 px-3 py-2 font-medium text-white hover:bg-zinc-700">
                    Log out
                </button>
            </div>
        </header>

        <section id="alert" class="hidden rounded-md border px-4 py-3 text-sm"></section>

        <section class="grid gap-5 lg:grid-cols-[320px_minmax(0,1fr)]">
            <aside class="flex flex-col gap-4">
                <form id="auth-form" class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm">
                    <div class="mb-4 flex rounded-md bg-zinc-100 p-1">
                        <button id="login-tab" type="button" class="flex-1 rounded px-3 py-2 text-sm font-medium">Login</button>
                        <button id="register-tab" type="button" class="flex-1 rounded px-3 py-2 text-sm font-medium">Register</button>
                    </div>

                    <div id="name-field" class="mb-3 hidden">
                        <label for="name" class="mb-1 block text-sm font-medium text-zinc-700">Name</label>
                        <input id="name" name="name" type="text" autocomplete="name" class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="mb-1 block text-sm font-medium text-zinc-700">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="mb-1 block text-sm font-medium text-zinc-700">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    </div>

                    <button type="submit" class="w-full rounded-md bg-emerald-700 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                        Enter
                    </button>
                </form>

                <form id="post-form" class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm">
                    <h2 class="mb-3 text-lg font-semibold">New post</h2>
                    <input id="post-title" name="title" type="text" placeholder="Title" required class="mb-3 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <textarea id="post-content" name="content" rows="5" placeholder="Content" required class="mb-3 w-full resize-y rounded-md border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"></textarea>
                    <button type="submit" class="w-full rounded-md bg-zinc-900 px-3 py-2 text-sm font-semibold text-white hover:bg-zinc-700">
                        Publish
                    </button>
                </form>
            </aside>

            <section class="min-w-0">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <h2 class="text-xl font-semibold">Posts</h2>
                    <button id="refresh-button" type="button" class="rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm font-medium hover:bg-zinc-100">
                        Refresh
                    </button>
                </div>

                <div id="posts" class="grid gap-4"></div>
                <div id="empty-state" class="hidden rounded-lg border border-dashed border-zinc-300 bg-white p-8 text-center text-zinc-600">
                    There are no posts to show.
                </div>
            </section>
        </section>
    </main>

    <template id="post-template">
        <article class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
            <div class="mb-3 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <h3 class="post-title text-xl font-semibold text-zinc-950"></h3>
                    <p class="post-meta mt-1 text-sm text-zinc-500"></p>
                </div>
                <div class="flex shrink-0 flex-wrap gap-2">
                    <button type="button" class="like-button rounded-md border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm font-medium text-emerald-800 hover:bg-emerald-100"></button>
                    <button type="button" class="delete-button rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">Delete</button>
                </div>
            </div>
            <p class="post-content whitespace-pre-line text-sm leading-6 text-zinc-700"></p>
            <div class="mt-4 border-t border-zinc-100 pt-4">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <p class="comment-count text-sm font-medium text-zinc-700"></p>
                    <button type="button" class="comments-button text-sm font-medium text-emerald-700 hover:text-emerald-900">View comments</button>
                </div>
                <div class="comments-panel hidden">
                    <div class="comments-list mb-3 grid gap-2"></div>
                    <form class="comment-form flex flex-col gap-2 sm:flex-row">
                        <input name="content" type="text" placeholder="Add a comment" required class="min-w-0 flex-1 rounded-md border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        <button type="submit" class="rounded-md bg-zinc-900 px-3 py-2 text-sm font-semibold text-white hover:bg-zinc-700">Comment</button>
                    </form>
                </div>
            </div>
        </article>
    </template>

    <script>
        const state = {
            mode: 'login',
            token: localStorage.getItem('mini_blog_token'),
            user: JSON.parse(localStorage.getItem('mini_blog_user') || 'null'),
            likedPosts: new Set(JSON.parse(localStorage.getItem('mini_blog_liked_posts') || '[]')),
        };

        const els = {
            alert: document.getElementById('alert'),
            authForm: document.getElementById('auth-form'),
            loginTab: document.getElementById('login-tab'),
            registerTab: document.getElementById('register-tab'),
            nameField: document.getElementById('name-field'),
            sessionLabel: document.getElementById('session-label'),
            logoutButton: document.getElementById('logout-button'),
            postForm: document.getElementById('post-form'),
            posts: document.getElementById('posts'),
            emptyState: document.getElementById('empty-state'),
            refreshButton: document.getElementById('refresh-button'),
            template: document.getElementById('post-template'),
        };

        function setMode(mode) {
            state.mode = mode;
            els.nameField.classList.toggle('hidden', mode !== 'register');
            els.loginTab.className = tabClasses(mode === 'login');
            els.registerTab.className = tabClasses(mode === 'register');
        }

        function tabClasses(active) {
            return active
                ? 'flex-1 rounded bg-white px-3 py-2 text-sm font-medium shadow-sm'
                : 'flex-1 rounded px-3 py-2 text-sm font-medium text-zinc-600';
        }

        function syncSession() {
            if (state.token && state.user) {
                els.sessionLabel.textContent = `${state.user.name} (${state.user.email || 'active token'})`;
                els.sessionLabel.className = 'rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-emerald-800';
                els.logoutButton.classList.remove('hidden');
            } else {
                els.sessionLabel.textContent = 'No session';
                els.sessionLabel.className = 'rounded-full border border-zinc-300 px-3 py-1 text-zinc-600';
                els.logoutButton.classList.add('hidden');
            }
        }

        function persistSession(payload) {
            state.token = payload.token;
            state.user = payload.data;
            localStorage.setItem('mini_blog_token', state.token);
            localStorage.setItem('mini_blog_user', JSON.stringify(state.user));
            syncSession();
        }

        function clearSession() {
            state.token = null;
            state.user = null;
            state.likedPosts.clear();
            localStorage.removeItem('mini_blog_token');
            localStorage.removeItem('mini_blog_user');
            localStorage.removeItem('mini_blog_liked_posts');
            syncSession();
            els.posts.innerHTML = '';
            els.emptyState.classList.remove('hidden');
        }

        function persistLikes() {
            localStorage.setItem('mini_blog_liked_posts', JSON.stringify([...state.likedPosts]));
        }

        function showAlert(message, type = 'info') {
            els.alert.textContent = message;
            els.alert.classList.remove('hidden');
            els.alert.className = type === 'error'
                ? 'rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700'
                : 'rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800';
        }

        async function api(path, options = {}) {
            const response = await fetch(`/api${path}`, {
                ...options,
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    ...(state.token ? { Authorization: `Bearer ${state.token}` } : {}),
                    ...(options.headers || {}),
                },
            });

            if (response.status === 204) {
                return null;
            }

            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(payload.message || 'The operation could not be completed.');
            }

            return payload;
        }

        async function loadPosts() {
            if (!state.token) {
                els.emptyState.classList.remove('hidden');
                showAlert('Log in or register to load posts.');
                return;
            }

            try {
                const payload = await api('/posts');
                renderPosts(payload.data || []);
            } catch (error) {
                showAlert(error.message, 'error');
            }
        }

        function renderPosts(posts) {
            els.posts.innerHTML = '';
            els.emptyState.classList.toggle('hidden', posts.length > 0);

            posts.forEach((post) => {
                const node = els.template.content.firstElementChild.cloneNode(true);
                const canDelete = state.user && post.user_id === state.user.id;
                const liked = state.likedPosts.has(post.id);

                node.querySelector('.post-title').textContent = post.title;
                node.querySelector('.post-meta').textContent = `${post.author?.name || 'Author'} · ${formatDate(post.created_at)}`;
                node.querySelector('.post-content').textContent = post.content;
                node.querySelector('.comment-count').textContent = `${post.comments_count ?? 0} comments · ${post.likes_count ?? 0} likes`;

                const likeButton = node.querySelector('.like-button');
                likeButton.textContent = liked ? 'Unlike' : 'Like';
                likeButton.addEventListener('click', () => toggleLike(post.id, liked));

                const deleteButton = node.querySelector('.delete-button');
                deleteButton.classList.toggle('hidden', !canDelete);
                deleteButton.addEventListener('click', () => deletePost(post.id));

                const commentsPanel = node.querySelector('.comments-panel');
                node.querySelector('.comments-button').addEventListener('click', async () => {
                    commentsPanel.classList.toggle('hidden');
                    if (!commentsPanel.classList.contains('hidden')) {
                        await loadComments(post.id, node);
                    }
                });

                node.querySelector('.comment-form').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const input = event.currentTarget.elements.content;
                    await createComment(post.id, input.value, node);
                    input.value = '';
                });

                els.posts.appendChild(node);
            });
        }

        async function loadComments(postId, node) {
            try {
                const payload = await api(`/posts/${postId}/comments`);
                const list = node.querySelector('.comments-list');
                const comments = payload.data || [];

                list.innerHTML = comments.length
                    ? comments.map((comment) => `
                        <div class="rounded-md bg-zinc-50 p-3 text-sm">
                            <p class="font-medium text-zinc-800">${escapeHtml(comment.author?.name || 'Usuario')}</p>
                            <p class="mt-1 text-zinc-700">${escapeHtml(comment.content)}</p>
                        </div>
                    `).join('')
                    : '<p class="text-sm text-zinc-500">There are no comments yet.</p>';
            } catch (error) {
                showAlert(error.message, 'error');
            }
        }

        async function createComment(postId, content, node) {
            try {
                await api(`/posts/${postId}/comments`, {
                    method: 'POST',
                    body: JSON.stringify({ content }),
                });
                await loadComments(postId, node);
                await loadPosts();
            } catch (error) {
                showAlert(error.message, 'error');
            }
        }

        async function toggleLike(postId, liked) {
            try {
                await api(`/posts/${postId}/likes`, { method: liked ? 'DELETE' : 'POST' });
                liked ? state.likedPosts.delete(postId) : state.likedPosts.add(postId);
                persistLikes();
                await loadPosts();
            } catch (error) {
                showAlert(error.message, 'error');
            }
        }

        async function deletePost(postId) {
            if (!confirm('Delete this post?')) {
                return;
            }

            try {
                await api(`/posts/${postId}`, { method: 'DELETE' });
                await loadPosts();
            } catch (error) {
                showAlert(error.message, 'error');
            }
        }

        function formatDate(value) {
            if (!value) {
                return 'No date';
            }

            return new Intl.DateTimeFormat('en-US', {
                dateStyle: 'short',
                timeStyle: 'short',
            }).format(new Date(value));
        }

        function escapeHtml(value) {
            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        els.loginTab.addEventListener('click', () => setMode('login'));
        els.registerTab.addEventListener('click', () => setMode('register'));
        els.logoutButton.addEventListener('click', clearSession);
        els.refreshButton.addEventListener('click', loadPosts);

        els.authForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const form = event.currentTarget;
            const data = Object.fromEntries(new FormData(form));
            const path = state.mode === 'register' ? '/register' : '/login';

            if (state.mode !== 'register') {
                delete data.name;
            }

            try {
                const payload = await api(path, {
                    method: 'POST',
                    body: JSON.stringify(data),
                });
                persistSession(payload);
                form.reset();
                showAlert('Session started successfully.');
                await loadPosts();
            } catch (error) {
                showAlert(error.message, 'error');
            }
        });

        els.postForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const form = event.currentTarget;
            const data = Object.fromEntries(new FormData(form));

            try {
                await api('/posts', {
                    method: 'POST',
                    body: JSON.stringify(data),
                });
                form.reset();
                await loadPosts();
            } catch (error) {
                showAlert(error.message, 'error');
            }
        });

        setMode(state.mode);
        syncSession();
        loadPosts();
    </script>
</body>
</html>
