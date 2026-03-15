@extends('layouts.app')

@section('content')
    @php $emp = $user->employee; @endphp



    <body
        class="text-base bg-body-bg text-body font-public dark:text-zink-100 dark:bg-zink-800 group-data-[skin=bordered]:bg-body-bordered group-data-[skin=bordered]:dark:bg-zink-700">
        <div class="group-data-[sidebar-size=sm]:min-h-sm group-data-[sidebar-size=sm]:relative">



            <div class="relative min-h-screen group-data-[sidebar-size=sm]:min-h-sm">

                <div
                    class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
                    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

                        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                            <div class="grow">
                                <h5 class="text-16">Account Settings</h5>
                            </div>
                            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                                <li
                                    class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                                    <a href="#!" class="text-slate-400 dark:text-zink-200">Pages</a>
                                </li>
                                <li class="text-slate-700 dark:text-zink-100">
                                    Account Settings
                                </li>
                            </ul>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-4 text-15">User Edit</h6>

                                {{-- Tabs Header --}}
                                <ul class="flex flex-wrap w-full text-sm font-medium text-center border-b border-slate-200 dark:border-zink-500 nav-tabs"
                                    id="editUserTabs">
                                    <li class="group active">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="tab-account"
                                            class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 -mb-[1px]">
                                            <i data-lucide="user-2" class="inline-block mr-1 size-4"></i> <span
                                                class="align-middle">Account</span>
                                        </a>
                                    </li>
                                    <li class="group">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="tab-employee"
                                            class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 -mb-[1px]">
                                            <i data-lucide="briefcase" class="inline-block mr-1 size-4"></i> <span
                                                class="align-middle">Employee</span>
                                        </a>
                                    </li>
                                    <li class="group">
                                        <a href="javascript:void(0);" data-tab-toggle data-target="tab-security"
                                            class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 -mb-[1px]">
                                            <i data-lucide="lock" class="inline-block mr-1 size-4"></i> <span
                                                class="align-middle">Security</span>
                                        </a>
                                    </li>
                                </ul>

                                {{-- FORM: Account + Employee --}}
                                <form action="{{ route('users.update', $user->id) }}" method="POST" class="mt-5">
                                    @csrf
                                    @method('PUT')

                                    @if ($errors->any())
                                        <div class="p-3 mb-4 text-sm text-red-700 bg-red-50 rounded">
                                            <ul class="list-disc ms-4">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <div class="tab-content">
                                        {{-- Account --}}
                                        <div class="block tab-pane" id="tab-account">
                                            <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">Name</label>
                                                    <input name="name" value="{{ old('name', $user->name) }}"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                                        required>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">First
                                                        Name</label>
                                                    <input name="first_name"
                                                        value="{{ old('first_name', $user->first_name) }}"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">Email</label>
                                                    <input type="email" name="email"
                                                        value="{{ old('email', $user->email) }}"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                                        required>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">Birth Day</label>
                                                    <input type="date" name="birth_day"
                                                        value="{{ old('birth_day', optional($user->birth_day)->format('Y-m-d')) }}"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                                </div>

                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">User
                                                        Status</label>
                                                    <select name="status"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                                        @foreach (['active', 'inactive', 'suspended'] as $st)
                                                            <option value="{{ $st }}"
                                                                @selected(old('status', $user->status ?? 'active') === $st)>{{ $st }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="xl:col-span-12">
                                                    <label class="inline-block mb-2 text-base font-medium">Roles</label>
                                                    <div class="flex flex-wrap gap-3">
                                                        @php $checkedRoles = old('roles', $user->roles->pluck('name')->toArray()); @endphp
                                                        @foreach ($roles as $role)
                                                            <label class="flex items-center gap-2">
                                                                <input name="roles[]" type="checkbox"
                                                                    value="{{ $role->name }}"
                                                                    class="size-4 cursor-pointer border rounded-sm bg-slate-100 border-slate-200 dark:bg-zink-600 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500"
                                                                    {{ in_array($role->name, $checkedRoles) ? 'checked' : '' }}>
                                                                <span>{{ $role->name }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Employee --}}
                                        <div class="hidden tab-pane" id="tab-employee">
                                            <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">Employee
                                                        Number</label>
                                                    <input name="employee_number"
                                                        value="{{ old('employee_number', $emp->employee_number ?? '') }}"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                                        required>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">Position</label>
                                                    <input name="position"
                                                        value="{{ old('position', $emp->position ?? '') }}"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                                </div>

                                                <div class="xl:col-span-6">
                                                    <label
                                                        class="inline-block mb-2 text-base font-medium">Department</label>
                                                    <select name="department"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                                        @foreach (['Atelier', 'IT', 'HR', 'Logistique'] as $d)
                                                            <option value="{{ $d }}"
                                                                @selected(old('department', $emp->department ?? '') === $d)>{{ $d }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">Site</label>
                                                    <select name="site"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                                        @foreach (['Toulouse', 'Dubai', 'UK'] as $s)
                                                            <option value="{{ $s }}"
                                                                @selected(old('site', $emp->site ?? 'Toulouse') === $s)>{{ $s }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">Contract
                                                        Type</label>
                                                    <select name="contract_type"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                                        @foreach (['CDI', 'CDD', 'Stage', 'Alternance', 'Freelance'] as $ct)
                                                            <option value="{{ $ct }}"
                                                                @selected(old('contract_type', $emp->contract_type ?? 'CDI') === $ct)>{{ $ct }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">Employee
                                                        Status</label>
                                                    <select name="emp_status"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                                        @foreach (['active', 'suspended', 'terminated'] as $st)
                                                            <option value="{{ $st }}"
                                                                @selected(old('emp_status', $emp->status ?? 'active') === $st)>{{ $st }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">Hire
                                                        Date</label>
                                                    <input type="date" name="hire_date"
                                                        value="{{ old('hire_date', optional($emp->hire_date ?? null)->format('Y-m-d')) }}"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">End Date</label>
                                                    <input type="date" name="end_date"
                                                        value="{{ old('end_date', optional($emp->end_date ?? null)->format('Y-m-d')) }}"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500">
                                                </div>

                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">Salary
                                                        (Brut)</label>
                                                    <input type="number" step="0.01" name="salary_base"
                                                        value="{{ old('salary_base', $emp->salary_base ?? '') }}"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                                        placeholder="e.g. 2500.00">
                                                </div>
                                                <div class="xl:col-span-6">
                                                    <label class="inline-block mb-2 text-base font-medium">Hourly
                                                        Rate</label>
                                                    <input type="number" step="0.01" name="hourly_rate"
                                                        value="{{ old('hourly_rate', $emp->hourly_rate ?? '') }}"
                                                        class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                                        placeholder="e.g. 12.50">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex justify-end mt-6 gap-x-4">
                                        <button type="submit"
                                            class="text-white btn bg-custom-500 border-custom-500 hover:bg-custom-600 focus:bg-custom-600 focus:ring focus:ring-custom-100 dark:ring-custom-400/20">
                                            Save Changes
                                        </button>
                                        <a href="{{ route('users.index') }}"
                                            class="text-red-500 bg-red-100 btn hover:text-white hover:bg-red-600 focus:text-white focus:bg-red-600 focus:ring focus:ring-red-100 dark:bg-red-500/20 dark:text-red-500 dark:hover:bg-red-500 dark:hover:text-white">
                                            Cancel
                                        </a>
                                    </div>
                                </form>

                                {{-- Security (password) – form مستقل --}}
                                <div class="hidden tab-pane mt-8" id="tab-security">
                                    <form action="{{ route('users.password.update', $user->id) }}" method="POST"
                                        class="max-w-xl">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label class="inline-block mb-2 text-base font-medium">New Password</label>
                                            <div class="relative">
                                                <input type="password" id="new_password" name="password"
                                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 pr-10"
                                                    placeholder="••••••••" required>
                                                <button type="button" onclick="togglePassword('new_password', this)"
                                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                                    <i data-lucide="eye" class="size-4"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="inline-block mb-2 text-base font-medium">Confirm Password</label>
                                            <div class="relative">
                                                <input type="password" id="new_password_confirmation"
                                                    name="password_confirmation"
                                                    class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 pr-10"
                                                    placeholder="••••••••" required>
                                                <button type="button"
                                                    onclick="togglePassword('new_password_confirmation', this)"
                                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                                    <i data-lucide="eye" class="size-4"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <button
                                            class="text-white btn bg-custom-500 border-custom-500 hover:bg-custom-600">Update
                                            Password</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- container-fluid -->
                </div>
                <!-- End Page-content -->
            </div>

        </div>
        {{-- Tabs + toggle password JS --}}
        <script>
            // تبويبات بسيطة
            document.querySelectorAll('[data-tab-toggle]').forEach(link => {
                link.addEventListener('click', () => {
                    const targetId = link.getAttribute('data-target');
                    link.closest('ul').querySelectorAll('li').forEach(li => li.classList.remove('active'));
                    link.closest('li').classList.add('active');
                    document.querySelectorAll('.tab-pane').forEach(p => {
                        p.classList.add('hidden');
                        p.classList.remove('block');
                    });
                    document.getElementById(targetId).classList.remove('hidden');
                    document.getElementById(targetId).classList.add('block');
                });
            });

            // عرض/إخفاء كلمة السر
            function togglePassword(fieldId, btn) {
                const input = document.getElementById(fieldId);
                const icon = btn.querySelector("i");
                if (input.type === "password") {
                    input.type = "text";
                    icon.setAttribute("data-lucide", "eye-off");
                } else {
                    input.type = "password";
                    icon.setAttribute("data-lucide", "eye");
                }
                if (window.lucide) lucide.createIcons();
            }
        </script>
    @endsection
