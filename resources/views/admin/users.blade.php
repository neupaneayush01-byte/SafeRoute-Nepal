<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Management | SafeRoute Nepal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF9FD]">

<header class="bg-white border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <img src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                 alt="SafeRoute Nepal"
                 class="h-10 w-10 object-contain">
            <span class="font-bold text-lg text-[#001938]">
                SafeRoute Nepal
            </span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-[#001938] hover:bg-slate-50">
                Log out
            </button>
        </form>
    </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-8">

    <a href="{{ route('dashboard') }}"
       class="text-sm text-[#006B5A] hover:underline">
        ← Back to Dashboard
    </a>

    <div class="mt-5">
        <p class="text-sm font-medium text-[#006B5A]">ADMINISTRATION</p>
        <h1 class="text-2xl font-bold text-[#001938] mt-1">
            User Management
        </h1>
        <p class="text-sm text-slate-500 mt-2">
            View and manage registered SafeRoute Nepal users.
        </p>
    </div>

    <!-- Statistics -->
    <section class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-8">

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Registered Users</p>
            <h2 class="text-3xl font-bold text-[#001938] mt-2">
                {{ \App\Models\User::count() }}
            </h2>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Registered Moderators</p>
            <h2 class="text-3xl font-bold text-[#006B5A] mt-2">
                {{ \App\Models\User::where('role', 'moderator')->count() }}
            </h2>
        </div>

    </section>

    <!-- Search and Filter -->
    <section class="mt-6 bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

        <h2 class="font-semibold text-[#001938] mb-4">
            Search and Filter Users
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <input
                id="user-search"
                type="text"
                value="{{ $search }}"
                placeholder="Search by name or email..."
                autocomplete="off"
                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#006B5A]"
            >

            <select
                id="role-filter"
                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#006B5A]"
            >
                <option value="">All Roles</option>
                <option value="user" {{ $role === 'user' ? 'selected' : '' }}>User</option>
                <option value="moderator" {{ $role === 'moderator' ? 'selected' : '' }}>Moderator</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Administrator</option>
            </select>

            <button
                id="reset-search"
                type="button"
                class="rounded-xl border border-slate-200 px-4 py-3 text-sm text-[#001938] hover:bg-slate-50"
            >
                Reset Filters
            </button>

        </div>

        <p id="search-status" class="text-xs text-slate-500 mt-3" aria-live="polite">
            Showing {{ $users->total() }} matching accounts.
        </p>

    </section>

    <!-- Registered Users -->
    <section class="mt-6 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-[#001938]">
                    Registered Users
                </h2>
                <p id="result-count" class="text-sm text-slate-500 mt-1">
                    Showing {{ $users->total() }} matching accounts.
                </p>
            </div>

            <span id="loading-indicator"
                  class="hidden text-xs text-[#006B5A]"
                  aria-live="polite">
                Searching...
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Name</th>
                        <th class="px-5 py-4 font-semibold">Email</th>
                        <th class="px-5 py-4 font-semibold">Role</th>
                        <th class="px-5 py-4 font-semibold">Registered</th>
                    </tr>
                </thead>

                <tbody id="users-table-body" class="divide-y divide-slate-100">

                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4 font-medium text-[#001938]">
                                {{ $user->name }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $user->email }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium
                                    {{ $user->role === 'admin'
                                        ? 'bg-purple-100 text-purple-700'
                                        : ($user->role === 'moderator'
                                            ? 'bg-emerald-100 text-emerald-700'
                                            : 'bg-slate-100 text-slate-600') }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-slate-500">
                                {{ $user->created_at?->format('d M Y') ?? 'N/A' }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-400">
                                No users found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        <!-- Pagination -->
        <div id="pagination-container" class="p-5 border-t border-slate-200">
            {{ $users->links() }}
        </div>

    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('user-search');
    const roleFilter = document.getElementById('role-filter');
    const resetButton = document.getElementById('reset-search');
    const tableBody = document.getElementById('users-table-body');
    const paginationContainer = document.getElementById('pagination-container');
    const resultCount = document.getElementById('result-count');
    const searchStatus = document.getElementById('search-status');
    const loadingIndicator = document.getElementById('loading-indicator');

    let debounceTimer;
    let currentController = null;

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function getRoleStyle(role) {
        if (role === 'admin') {
            return 'bg-purple-100 text-purple-700';
        }

        if (role === 'moderator') {
            return 'bg-emerald-100 text-emerald-700';
        }

        return 'bg-slate-100 text-slate-600';
    }

    function renderUsers(users) {

        if (!users.length) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="px-5 py-8 text-center text-slate-400">
                        No users match your search.
                    </td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = users.map(user => `
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-4 font-medium text-[#001938]">
                    ${escapeHTML(user.name)}
                </td>

                <td class="px-5 py-4 text-slate-600">
                    ${escapeHTML(user.email)}
                </td>

                <td class="px-5 py-4">
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium ${getRoleStyle(user.role)}">
                        ${escapeHTML(user.role.charAt(0).toUpperCase() + user.role.slice(1))}
                    </span>
                </td>

                <td class="px-5 py-4 text-slate-500">
                    ${escapeHTML(user.created_at)}
                </td>
            </tr>
        `).join('');
    }

    async function fetchUsers(page = 1) {

        if (currentController) {
            currentController.abort();
        }

        const requestController = new AbortController();
        currentController = requestController;

        const params = new URLSearchParams({
            search: searchInput.value.trim(),
            role: roleFilter.value,
            page: page
        });

        loadingIndicator.classList.remove('hidden');
        searchStatus.textContent = 'Updating results...';

        try {

            const response = await fetch(
                `{{ route('admin.users.index') }}?${params.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: requestController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Unable to fetch users.');
            }

            const data = await response.json();

            renderUsers(data.users);

            resultCount.textContent =
                `Showing ${data.users.length} of ${data.total} matching accounts.`;

            searchStatus.textContent =
                `Found ${data.total} matching accounts.`;

            paginationContainer.innerHTML = data.pagination;

            // Update browser URL without reloading the page.
            const url = new URL(window.location.href);

            if (searchInput.value.trim()) {
                url.searchParams.set('search', searchInput.value.trim());
            } else {
                url.searchParams.delete('search');
            }

            if (roleFilter.value) {
                url.searchParams.set('role', roleFilter.value);
            } else {
                url.searchParams.delete('role');
            }

            if (page > 1) {
                url.searchParams.set('page', page);
            } else {
                url.searchParams.delete('page');
            }

            window.history.replaceState({}, '', url);

        } catch (error) {

            if (error.name !== 'AbortError') {
                searchStatus.textContent = 'Unable to load users. Please try again.';
                console.error(error);
            }

        } finally {

            // Only the latest request controls the loading indicator.
            if (currentController === requestController) {
                loadingIndicator.classList.add('hidden');
                currentController = null;
            }

        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {
            fetchUsers();
        }, 500);
    });

    roleFilter.addEventListener('change', function () {
        clearTimeout(debounceTimer);
        fetchUsers();
    });

    resetButton.addEventListener('click', function () {
        clearTimeout(debounceTimer);
        searchInput.value = '';
        roleFilter.value = '';
        fetchUsers();
    });

    paginationContainer.addEventListener('click', function (event) {
        const link = event.target.closest('a');

        if (!link) {
            return;
        }

        const url = new URL(link.href);

        if (url.origin !== window.location.origin) {
            return;
        }

        event.preventDefault();

        const page = Number(url.searchParams.get('page')) || 1;

        fetchUsers(page);
    });

});
</script>

</body>
</html>
