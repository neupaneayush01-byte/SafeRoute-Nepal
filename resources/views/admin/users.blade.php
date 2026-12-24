<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.favicon')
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
            View and manage registered SafeRoute Nepal accounts.
        </p>
    </div>

    <!-- Session Messages -->
    @if (session('success'))
        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
             role="status">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
             role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
             role="alert">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Statistics -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-8">

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Registered Accounts</p>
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

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Active Accounts</p>
            <h2 class="text-3xl font-bold text-emerald-600 mt-2">
                {{ \App\Models\User::where('is_active', true)->count() }}
            </h2>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Suspended Accounts</p>
            <h2 class="text-3xl font-bold text-red-600 mt-2">
                {{ \App\Models\User::where('is_active', false)->count() }}
            </h2>
        </div>

    </section>

    <!-- Search and Filter -->
    <section class="mt-6 bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

        <h2 class="font-semibold text-[#001938] mb-4">
            Search and Filter Accounts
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

    <!-- Registered Accounts -->
    <section class="mt-6 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-[#001938]">
                    Registered Accounts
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
                        <th class="px-5 py-4 font-semibold">Account Status</th>
                        <th class="px-5 py-4 font-semibold">Registered</th>
                        <th class="px-5 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="users-table-body" class="divide-y divide-slate-100">

                    @forelse ($users as $user)
                        @php
                            $isSuperAdmin = $user->isSuperAdmin();
                        @endphp

                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4 font-medium text-[#001938]">
                                {{ $user->name }}

                                @if ($isSuperAdmin)
                                    <span class="ml-2 inline-flex rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-800">
                                        Super Admin
                                    </span>
                                @endif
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

                            <td class="px-5 py-4">
                                @if ($user->isActive())
                                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                        Suspended
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-slate-500">
                                {{ $user->created_at?->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex flex-col gap-2 min-w-40">

                                    @if ($isSuperAdmin)

                                        <span class="text-xs text-amber-700 font-medium">
                                            Protected Account
                                        </span>

                                    @else

                                        <form method="POST"
                                              action="{{ route('users.update-role', $user) }}"
                                              class="flex flex-col gap-2">

                                            @csrf
                                            @method('PATCH')

                                            <select
                                                name="role"
                                                aria-label="Select role for {{ $user->name }}"
                                                class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#006B5A]"
                                            >
                                                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>
                                                    User
                                                </option>

                                                <option value="moderator" {{ $user->role === 'moderator' ? 'selected' : '' }}>
                                                    Moderator
                                                </option>

                                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>
                                                    Administrator
                                                </option>
                                            </select>

                                            <button
                                                type="submit"
                                                class="rounded-lg bg-[#006B5A] px-3 py-2 text-xs font-medium text-white hover:bg-[#005447]"
                                                onclick="return confirm('Are you sure you want to update this user role?');"
                                            >
                                                Update Role
                                            </button>

                                        </form>

                                        <form method="POST"
                                              action="{{ route('admin.users.update-status', $user) }}"
                                              onsubmit="return confirm('{{ $user->isActive() ? 'Are you sure you want to suspend this account?' : 'Are you sure you want to activate this account?' }}');">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                   name="is_active"
                                                   value="{{ $user->isActive() ? '0' : '1' }}">

                                            @if ($user->isActive())
                                                <button type="submit"
                                                        class="w-full rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-700 hover:bg-red-100">
                                                    Suspend Account
                                                </button>
                                            @else
                                                <button type="submit"
                                                        class="w-full rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-medium text-emerald-700 hover:bg-emerald-100">
                                                    Activate Account
                                                </button>
                                            @endif

                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-400">
                                No accounts found.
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
    const resultCount = document.getElementById('result-count');
    const searchStatus = document.getElementById('search-status');
    const loadingIndicator = document.getElementById('loading-indicator');
    const paginationContainer = document.getElementById('pagination-container');

    const superAdminEmail = 'neupaneayush01@gmail.com';
    const roleUpdateUrl = @json(url('/users'));
    const statusUpdateUrl = @json(url('/admin/users'));

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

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
                    <td colspan="6" class="px-5 py-8 text-center text-slate-400">
                        No users match your search.
                    </td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = users.map(user => {

            const isSuperAdmin =
                String(user.email).trim().toLowerCase() === superAdminEmail;

            const roleOptions = [
                { value: 'user', label: 'User' },
                { value: 'moderator', label: 'Moderator' },
                { value: 'admin', label: 'Administrator' }
            ];

            const optionsHTML = roleOptions.map(option => `
                <option value="${option.value}" ${user.role === option.value ? 'selected' : ''}>
                    ${option.label}
                </option>
            `).join('');

            const isActive = Boolean(user.is_active);

            const statusHTML = isActive
                ? `<span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700">Active</span>`
                : `<span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">Suspended</span>`;

            let actionHTML;

            if (isSuperAdmin) {

                actionHTML = `
                    <span class="text-xs text-amber-700 font-medium">
                        Protected Account
                    </span>
                `;

            } else {

                const nextStatus = isActive ? '0' : '1';

                const statusButton = isActive
                    ? `<button type="submit" class="w-full rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-700 hover:bg-red-100">Suspend Account</button>`
                    : `<button type="submit" class="w-full rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-medium text-emerald-700 hover:bg-emerald-100">Activate Account</button>`;

                actionHTML = `
                    <div class="flex flex-col gap-2 min-w-40">

                        <form method="POST"
                              action="${roleUpdateUrl}/${Number(user.id)}/role"
                              onsubmit="return confirm('Are you sure you want to update this user role?');">

                            <input type="hidden" name="_token" value="${escapeHTML(csrfToken)}">
                            <input type="hidden" name="_method" value="PATCH">

                            <select name="role"
                                    aria-label="Select role for ${escapeHTML(user.name)}"
                                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#006B5A]">
                                ${optionsHTML}
                            </select>

                            <button type="submit"
                                    class="mt-2 w-full rounded-lg bg-[#006B5A] px-3 py-2 text-xs font-medium text-white hover:bg-[#005447]">
                                Update Role
                            </button>
                        </form>

                        <form method="POST"
                              action="${statusUpdateUrl}/${Number(user.id)}/status"
                              onsubmit="return confirm('${isActive ? 'Are you sure you want to suspend this account?' : 'Are you sure you want to activate this account?'}');">

                            <input type="hidden" name="_token" value="${escapeHTML(csrfToken)}">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="is_active" value="${nextStatus}">

                            ${statusButton}

                        </form>

                    </div>
                `;
            }

            return `
                <tr class="hover:bg-slate-50">

                    <td class="px-5 py-4 font-medium text-[#001938]">
                        ${escapeHTML(user.name)}
                        ${isSuperAdmin ? '<span class="ml-2 inline-flex rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-800">Super Admin</span>' : ''}
                    </td>

                    <td class="px-5 py-4 text-slate-600">
                        ${escapeHTML(user.email)}
                    </td>

                    <td class="px-5 py-4">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium ${getRoleStyle(user.role)}">
                            ${escapeHTML(user.role.charAt(0).toUpperCase() + user.role.slice(1))}
                        </span>
                    </td>

                    <td class="px-5 py-4">
                        ${statusHTML}
                    </td>

                    <td class="px-5 py-4 text-slate-500">
                        ${escapeHTML(user.created_at)}
                    </td>

                    <td class="px-5 py-4">
                        ${actionHTML}
                    </td>

                </tr>
            `;
        }).join('');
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
