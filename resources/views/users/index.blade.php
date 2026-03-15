@extends('layouts.app')


@section('content')

    <body
        class="text-base bg-body-bg text-body font-public dark:text-zink-100 dark:bg-zink-800 group-data-[skin=bordered]:bg-body-bordered group-data-[skin=bordered]:dark:bg-zink-700">
        <div class="group-data-[sidebar-size=sm]:min-h-sm group-data-[sidebar-size=sm]:relative">


            <div class="relative min-h-screen group-data-[sidebar-size=sm]:min-h-sm">

                <div
                    class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
                    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

                        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                            <div class="grow">
                                <h5 class="text-16">List View</h5>
                            </div>
                            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                                <li
                                    class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                                    <a href="#!" class="text-slate-400 dark:text-zink-200">Users</a>
                                </li>
                                <li class="text-slate-700 dark:text-zink-100">
                                    List View
                                </li>
                            </ul>
                        </div>
                        <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
                            <div class="xl:col-span-12">
                                <div class="card" id="usersTable">
                                    <div class="card-body">
                                        <div class="flex items-center">
                                            <h6 class="text-15 grow">Users List</h6>
                                            <div class="shrink-0">
                                                <button data-modal-target="addUserModal" type="button"
                                                    class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20"><i
                                                        data-lucide="plus" class="inline-block size-4"></i> <span
                                                        class="align-middle">Add User</span></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="!py-3.5 card-body border-y border-dashed border-slate-200 dark:border-zink-500">
                                        <form action="#!">
                                            <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                                                <div class="relative xl:col-span-2">
                                                    <input type="text"
                                                        class="ltr:pl-8 rtl:pr-8 search form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                                        placeholder="Search for name, email, phone number etc..."
                                                        autocomplete="on">
                                                    <i data-lucide="search"
                                                        class="inline-block size-4 absolute ltr:left-2.5 rtl:right-2.5 top-2.5 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-600"></i>
                                                </div><!--end col-->
                                                <div class="xl:col-span-2">
                                                    <select
                                                        class="form-select border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                                        data-choices="" id="choices-single-default">
                                                        <option value="">Select Status</option>
                                                        <option value="Verified">Verified</option>
                                                        <option value="Waiting">Waiting</option>
                                                        <option value="Rejected">Rejected</option>
                                                        <option value="Hidden">Hidden</option>
                                                    </select>
                                                </div><!--end col-->
                                                <div class="xl:col-span-3 xl:col-start-10">
                                                    <div class="flex gap-2 xl:justify-end">
                                                        <div>
                                                            <button type="button"
                                                                class="bg-white border-dashed text-custom-500 btn border-custom-500 hover:text-custom-500 hover:bg-custom-50 hover:border-custom-600 focus:text-custom-600 focus:bg-custom-50 focus:border-custom-600 active:text-custom-600 active:bg-custom-50 active:border-custom-600 dark:bg-zink-700 dark:ring-custom-400/20 dark:hover:bg-custom-800/20 dark:focus:bg-custom-800/20 dark:active:bg-custom-800/20"><i
                                                                    data-lucide="download" class="inline-block size-4"></i>
                                                                <span class="align-middle">Import</span></button>
                                                        </div>
                                                        <button
                                                            class="flex items-center justify-center size-[37.5px] p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20"><i
                                                                data-lucide="sliders-horizontal"
                                                                class="size-4"></i></button>
                                                    </div>
                                                </div><!--end col-->
                                            </div><!--end grid-->
                                        </form>
                                    </div>
                                    <div class="card-body">
                                        <div class="-mx-5 -mb-5 overflow-x-auto">
                                            <table
                                                class="w-full border-separate table-custom border-spacing-y-1 whitespace-nowrap">
                                                <thead class="text-left">
                                                    <tr
                                                        class="relative rounded-md bg-slate-100 dark:bg-zink-600 after:absolute ltr:after:border-l-2 rtl:after:border-r-2 ltr:after:left-0 rtl:after:right-0 after:top-0 after:bottom-0 after:border-transparent [&.active]:after:border-custom-500 [&.active]:bg-slate-100 dark:[&.active]:bg-zink-600">
                                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold">
                                                            <div class="flex items-center h-full">
                                                                <input id="CheckboxAll"
                                                                    class="size-4 bg-white border border-slate-200 checked:bg-none dark:bg-zink-700 dark:border-zink-500 rounded-sm appearance-none arrow-none relative after:absolute after:content-['\eb7b'] after:top-0 after:left-0 after:font-remix after:leading-none after:opacity-0 checked:after:opacity-100 after:text-custom-500 checked:border-custom-500 dark:after:text-custom-500 dark:checked:border-custom-800 cursor-pointer"
                                                                    type="checkbox">
                                                            </div>
                                                        </th>
                                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold sort"
                                                            data-sort="name">Name</th>
                                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold sort"
                                                            data-sort="roles">Roles</th>
                                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold sort"
                                                            data-sort="email">Email</th>

                                                        {{-- أعمدة الموظف --}}
                                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold sort"
                                                            data-sort="emp-number">Employee #</th>
                                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold sort"
                                                            data-sort="dept-site">Department / Site</th>
                                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold sort"
                                                            data-sort="emp-status">Emp. Status</th>

                                                        {{-- معلومات إضافية --}}
                                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold sort"
                                                            data-sort="created-at">Created</th>

                                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold">Action
                                                        </th>
                                                    </tr>
                                                </thead>

                                                <tbody class="list">
                                                    @foreach ($users as $idx => $user)
                                                        @php $emp = optional($user->employee); @endphp
                                                        <tr
                                                            class="relative rounded-md after:absolute ltr:after:border-l-2 rtl:after:border-r-2 ltr:after:left-0 rtl:after:right-0 after:top-0 after:bottom-0 after:border-transparent [&.active]:after:border-custom-500 [&.active]:bg-slate-100 dark:[&.active]:bg-zink-600">
                                                            <td class="px-3.5 py-2.5 first:pl-5 last:pr-5">
                                                                <div class="flex items-center h-full">
                                                                    {{-- اجعل الـid فريد باستخدام الفهرس --}}
                                                                    <input id="Checkbox{{ $idx }}"
                                                                        class="size-4 bg-white border border-slate-200 checked:bg-none dark:bg-zink-700 dark:border-zink-500 rounded-sm appearance-none arrow-none relative after:absolute after:content-['\eb7b'] after:top-0 after:left-0 after:font-remix after:leading-none after:opacity-0 checked:after:opacity-100 after:text-custom-500 checked:border-custom-500 dark:after:text-custom-500 dark:checked:border-custom-800 cursor-pointer"
                                                                        type="checkbox">
                                                                </div>
                                                            </td>

                                                            <td class="px-3.5 py-2.5 first:pl-5 last:pr-5">
                                                                <div class="flex items-center gap-2">
                                                                    <div
                                                                        class="flex items-center justify-center font-medium rounded-full size-10 shrink-0 bg-slate-200 text-slate-800 dark:text-zink-50 dark:bg-zink-600">
                                                                        <img src="assets/images/avatar-2.png" alt=""
                                                                            class="h-10 rounded-full">
                                                                    </div>
                                                                    <div class="grow">
                                                                        <h6 class="mb-1"><a
                                                                                href="{{ route('users.show', $user->id) }}"
                                                                                class="name">{{ $user->first_name }}
                                                                                {{ $user->name }}</a></h6>
                                                                        <p class="text-slate-500 dark:text-zink-200">
                                                                            {{-- مثال: منصب الموظف إن وجد --}}
                                                                            {{ $emp->position ?? '—' }}
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </td>

                                                            <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 roles">
                                                                @forelse($user->roles as $role)
                                                                    <span
                                                                        class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-custom-100 border-custom-200 text-custom-500 dark:bg-custom-500/20 dark:border-custom-500/20 mr-1">
                                                                        {{ $role->name }}
                                                                    </span>
                                                                @empty
                                                                    <span class="text-slate-400">—</span>
                                                                @endforelse
                                                            </td>

                                                            <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 email">
                                                                {{ $user->email }}</td>

                                                            {{-- Employee #: --}}
                                                            <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 emp-number">
                                                                {{ $emp->employee_number ?? '—' }}
                                                            </td>

                                                            {{-- Department / Site --}}
                                                            <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 dept-site">
                                                                {{ $emp->department ?? '—' }} @if ($emp && $emp->site)
                                                                    · {{ $emp->site }}
                                                                @endif
                                                            </td>

                                                            {{-- Employee Status --}}
                                                            <td class="px-3.5 py-2.5 first:pl-5 last:pr-5">
                                                                @php
                                                                    $st = $emp->status ?? null;
                                                                    $stateClass = match ($st) {
                                                                        'active'
                                                                            => 'bg-green-100 text-green-600 dark:bg-green-500/20',
                                                                        'suspended'
                                                                            => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20',
                                                                        'terminated'
                                                                            => 'bg-red-100 text-red-600 dark:bg-red-500/20',
                                                                        default
                                                                            => 'bg-slate-100 text-slate-600 dark:bg-zink-500/20',
                                                                    };
                                                                    $stateText = $st ?? '—';
                                                                @endphp
                                                                <span
                                                                    class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent inline-flex items-center emp-status {{ $stateClass }}">
                                                                    {{ $stateText }}
                                                                </span>
                                                            </td>

                                                            {{-- Created (formatted) --}}
                                                            <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 created-at">
                                                                {{ optional($user->created_at)->format('Y-m-d') }}
                                                            </td>

                                                            {{-- Actions --}}
                                                            <td class="px-3.5 py-2.5 first:pl-5 last:pr-5">
                                                                <div class="relative dropdown">
                                                                    <button
                                                                        class="flex items-center justify-center size-[30px] dropdown-toggle p-0 text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20"
                                                                        id="usersAction{{ $idx }}"
                                                                        data-bs-toggle="dropdown">
                                                                        <i data-lucide="more-horizontal"
                                                                            class="size-3"></i>
                                                                    </button>
                                                                    <ul class="absolute z-50 hidden py-2 mt-1 ltr:text-left rtl:text-right list-none bg-white rounded-md shadow-md dropdown-menu min-w-[10rem] dark:bg-zink-600"
                                                                        aria-labelledby="usersAction{{ $idx }}">
                                                                        <li>
                                                                            <a href="{{ route('users.show', $user->id) }}"
                                                                                class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200">
                                                                                <i data-lucide="eye"
                                                                                    class="inline-block size-3 ltr:mr-1 rtl:ml-1"></i>
                                                                                <span class="align-middle">Overview</span>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="{{ route('users.edit', $user->id) }}"
                                                                                class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200">
                                                                                <i data-lucide="file-edit"
                                                                                    class="inline-block size-3 ltr:mr-1 rtl:ml-1"></i>
                                                                                <span class="align-middle">Edit</span>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <form
                                                                                action="{{ route('users.destroy', $user->id) }}"
                                                                                method="POST" class="block">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="w-full text-left block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200">
                                                                                    <i data-lucide="trash-2"
                                                                                        class="inline-block size-3 ltr:mr-1 rtl:ml-1"></i>
                                                                                    <span
                                                                                        class="align-middle">Delete</span>
                                                                                </button>
                                                                            </form>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>

                                            <div class="noresult" style="display: none">
                                                <div class="py-6 text-center">
                                                    <i data-lucide="search"
                                                        class="w-6 h-6 mx-auto text-sky-500 fill-sky-100 dark:fill-sky-500/20"></i>
                                                    <h5 class="mt-2">Sorry! No Result Found</h5>
                                                    <p class="mb-0 text-slate-500 dark:text-zink-200">We've searched more
                                                        than 199+ users We did not find any users for your search.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-center mt-8 md:flex-row">
                                            <div class="mb-4 grow md:mb-0">
                                                <p class="text-slate-500 dark:text-zink-200">show
                                                    <b>{{ $users->firstItem() }}</b> to <b>{{ $users->lastItem() }}</b>
                                                    from <b>{{ $users->total() }}</b> users
                                                </p>
                                            </div>
                                            <div class="pagination-links">
                                                {{ $users->links('pagination::tailwind') }}
                                            </div>
                                        </div>
                                    </div>
                                </div><!--end card-->
                            </div><!--end col-->
                        </div><!--end grid-->

                    </div>
                    <!-- container-fluid -->
                </div>

            </div>

        </div>
        <!-- end main content -->

        <div id="addUserModal" modal-center=""
            class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
            <div class="w-screen md:w-[40rem] bg-white shadow rounded-md dark:bg-zink-600 flex flex-col h-full">
                <div class="flex items-center justify-between p-4 border-b dark:border-zink-300/20">
                    <h5 class="text-16">Add User</h5>
                    <button data-modal-close="addUserModal"
                        class="transition-all duration-200 ease-linear text-slate-400 hover:text-red-500">
                        <i data-lucide="x" class="size-5"></i>
                    </button>
                </div>
                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf

                        {{-- رسائل الأخطاء --}}
                        @if ($errors->any())
                            <div class="p-3 mb-4 text-sm text-red-700 bg-red-50 rounded">
                                <ul class="list-disc ms-4">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- ======= معلومات الحساب (User) ======= --}}
                        <h6 class="mb-3 font-semibold">Account Information</h6>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="mb-3">
                                <label for="first_name" class="inline-block mb-2 text-base font-medium">First Name</label>
                                <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                    placeholder="Enter first name">
                            </div>

                            <div class="mb-3">
                                <label for="name" class="inline-block mb-2 text-base font-medium">Name (Full)</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                    placeholder="Enter full name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="inline-block mb-2 text-base font-medium">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                placeholder="Enter email" required>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            {{-- Password --}}
                            <div class="mb-3">
                                <label for="password" class="inline-block mb-2 text-base font-medium">Password</label>
                                <div class="relative">
                                    <input type="password" id="password" name="password"
                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500 pr-10"
                                        placeholder="Enter password" required>
                                    <button type="button" onclick="togglePassword('password', this)"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                                        <i data-lucide="eye" class="size-4"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Confirm Password --}}
                            <div class="mb-3">
                                <label for="password_confirmation" class="inline-block mb-2 text-base font-medium">Confirm
                                    Password</label>
                                <div class="relative">
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500 pr-10"
                                        placeholder="Confirm password" required>
                                    <button type="button" onclick="togglePassword('password_confirmation', this)"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                                        <i data-lucide="eye" class="size-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="mb-3">
                                <label for="birth_day" class="inline-block mb-2 text-base font-medium">Birth Day</label>
                                <input type="date" id="birth_day" name="birth_day" value="{{ old('birth_day') }}"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                            </div>
                            <div class="mb-3">
                                <label for="status" class="inline-block mb-2 text-base font-medium">User Status</label>
                                <select id="status" name="status"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                    @foreach (['active', 'inactive', 'suspended'] as $st)
                                        <option value="{{ $st }}" @selected(old('status', 'active') === $st)>
                                            {{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="inline-block mb-2 text-base font-medium">Roles</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($roles as $role)
                                    <div class="flex items-center gap-2">
                                        <input id="role_{{ $role->id }}" name="roles[]"
                                            class="size-4 cursor-pointer border rounded-sm bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500"
                                            type="checkbox" value="{{ $role->name }}" @checked(collect(old('roles', []))->contains($role->name))>
                                        <label for="role_{{ $role->id }}"
                                            class="align-middle">{{ $role->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <hr class="my-4 border-slate-200 dark:border-zink-500/40">

                        {{-- ======= بيانات الموظف (Employee) ======= --}}
                        <h6 class="mb-3 font-semibold">Employee Information</h6>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="mb-3">
                                <label for="employee_number" class="inline-block mb-2 text-base font-medium">Employee
                                    Number</label>
                                <input type="text" id="employee_number" name="employee_number"
                                    value="{{ old('employee_number') }}"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                    placeholder="EMP-0001" required>
                            </div>
                            <div class="mb-3">
                                <label for="site" class="inline-block mb-2 text-base font-medium">Site</label>
                                <select id="site" name="site"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                    @foreach (['Toulouse', 'Dubai', 'UK'] as $s)
                                        <option value="{{ $s }}" @selected(old('site', 'Toulouse') === $s)>
                                            {{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="mb-3">
                                <label for="department" class="inline-block mb-2 text-base font-medium">Department</label>
                                <select id="department" name="department"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                    @foreach (['Atelier', 'IT', 'HR', 'Logistique'] as $d)
                                        <option value="{{ $d }}" @selected(old('department') === $d)>
                                            {{ $d }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="position" class="inline-block mb-2 text-base font-medium">Position</label>
                                <input type="text" id="position" name="position" value="{{ old('position') }}"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="mb-3">
                                <label for="contract_type" class="inline-block mb-2 text-base font-medium">Contract
                                    Type</label>
                                <select id="contract_type" name="contract_type"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                    @foreach (['CDI', 'CDD', 'Stage', 'Alternance', 'Freelance'] as $ct)
                                        <option value="{{ $ct }}" @selected(old('contract_type', 'CDI') === $ct)>
                                            {{ $ct }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="emp_status" class="inline-block mb-2 text-base font-medium">Employee
                                    Status</label>
                                <select id="emp_status" name="emp_status"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                    @foreach (['active', 'suspended', 'terminated'] as $st)
                                        <option value="{{ $st }}" @selected(old('emp_status', 'active') === $st)>
                                            {{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="mb-3">
                                <label for="hire_date" class="inline-block mb-2 text-base font-medium">Hire Date</label>
                                <input type="date" id="hire_date" name="hire_date" value="{{ old('hire_date') }}"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                            </div>
                            <div class="mb-3">
                                <label for="end_date" class="inline-block mb-2 text-base font-medium">End Date</label>
                                <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="mb-3">
                                <label for="salary_base" class="inline-block mb-2 text-base font-medium">Salary
                                    (Brut)</label>
                                <input type="number" step="0.01" id="salary_base" name="salary_base"
                                    value="{{ old('salary_base') }}"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                    placeholder="e.g. 2500.00">
                            </div>
                            <div class="mb-3">
                                <label for="hourly_rate" class="inline-block mb-2 text-base font-medium">Hourly
                                    Rate</label>
                                <input type="number" step="0.01" id="hourly_rate" name="hourly_rate"
                                    value="{{ old('hourly_rate') }}"
                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                    placeholder="e.g. 12.50">
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 mt-4">
                            <button type="reset" data-modal-close="addUserModal"
                                class="text-red-500 transition-all duration-200 ease-linear bg-white border-white btn hover:text-red-600 focus:text-red-600 active:text-red-600 dark:bg-zink-500 dark:border-zink-500">
                                Cancel
                            </button>
                            <button type="submit"
                                class="text-white transition-all duration-200 ease-linear btn bg-custom-500 border-custom-500 hover:bg-custom-600 focus:bg-custom-600 focus:ring focus:ring-custom-100 dark:ring-custom-400/20">
                                Add User
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        <!--end add user-->

        <div id="deleteModal" modal-center=""
            class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4">
            <div class="w-screen md:w-[25rem] bg-white shadow rounded-md dark:bg-zink-600">
                <div class="max-h-[calc(theme('height.screen')_-_180px)] overflow-y-auto px-6 py-8">
                    <div class="float-right">
                        <button data-modal-close="deleteModal"
                            class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500">
                            <i data-lucide="x" class="size-5"></i>
                        </button>
                    </div>
                    <img src="data:image/png;base64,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"
                        alt="" class="block h-12 mx-auto">
                    <h5 class="text-xl font-medium mb-2.5 text-center text-slate-800 dark:text-slate-200">Are you sure?
                    </h5>
                    <p id="confirmationMessage" class="text-center text-slate-500 dark:text-slate-400"></p>
                    <div class="flex justify-center mt-8 space-x-3">
                        <button type="button" data-modal-close="deleteModal"
                            class="btn inline-flex justify-center text-center bg-white dark:bg-zink-500 border-slate-100 dark:border-zink-400 dark:hover:bg-zink-400 dark:hover:border-zink-400 hover:bg-slate-100 hover:border-slate-100 focus:ring focus:ring-slate-100 focus:border-slate-100 text-slate-800 dark:text-slate-200">Cancel</button>
                        <form id="deleteForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="btn inline-flex justify-center text-center bg-red-500 border-red-500 text-white hover:bg-red-600 hover:border-red-600 focus:ring focus:ring-red-100 focus:border-red-500">Yes,
                                Delete It!</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--end delete user-->


        <div class="fixed items-center hidden bottom-6 right-12 h-header group-data-[navbar=hidden]:flex">
            <button data-drawer-target="customizerButton" type="button"
                class="inline-flex items-center justify-center w-12 h-12 p-0 transition-all duration-200 ease-linear rounded-md shadow-lg text-sky-50 bg-sky-500">
                <i data-lucide="settings" class="inline-block w-5 h-5"></i>
            </button>
        </div>


        <script>
            function openDeleteModal(userId, userName) {
                console.log('userId:', userId);
                console.log('userName:', userName);

                const form = document.getElementById('deleteForm');
                form.action = `/users/${userId}`;
                console.log('Form action set to:', form.action);

                const confirmationMessage = document.getElementById('confirmationMessage');
                confirmationMessage.innerHTML =
                    `Do you really want to delete ${userName}'s records? This process cannot be undone.`;
                console.log('Confirmation message set to:', confirmationMessage.innerHTML);

                const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                deleteModal.show();
                console.log('Modal should be displayed now.');
            }
        </script>

        <script>
            function togglePassword(fieldId, btn) {
                const input = document.getElementById(fieldId);
                const icon = btn.querySelector("i");

                if (input.type === "password") {
                    input.type = "text";
                    icon.setAttribute("data-lucide", "eye-off"); // يغيّر الأيقونة
                } else {
                    input.type = "password";
                    icon.setAttribute("data-lucide", "eye");
                }

                // إعادة تفعيل أيقونات lucide
                if (window.lucide) {
                    lucide.createIcons();
                }
            }
        </script>

    @endsection
