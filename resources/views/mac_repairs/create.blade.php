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
                                <h5 class="text-16">Enregistrement de réparation Mac</h5>
                            </div>
                            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                                <li
                                    class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                                    <a href="#!" class="text-slate-400 dark:text-zink-200">Enregistrement de réparation
                                        Mac
                                    </a>
                                </li>
                                <li class="text-slate-700 dark:text-zink-100">
                                    Enregistrement de réparation Mac
                                </li>
                            </ul>
                        </div>
                        <div class="grid grid-cols-1 xl:grid-cols-12 gap-x-5">
                            <div class="xl:col-span-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="mb-4 text-15 grow">Enregistrement de réparation Mac</h6>
                                        <form method="POST" action="{{ route('mac-repairs.store') }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-4">
                                                <label class="block mb-1">Code du Mac (scanné)</label>
                                                <input type="text" name="mac_code" required class="form-input w-full">
                                            </div>

                                            <div class="mb-4">
                                                <label class="block mb-1">État</label>
                                                <select name="status" required class="form-input w-full"
                                                    onchange="toggleFaultyFields(this.value)">
                                                    <option value="repaired">✔️ Réparé</option>
                                                    <option value="battery_change">🔋 Réparé (batterie à changer)</option>
                                                    <option value="not_repaired">❌ Non réparé</option>
                                                </select>
                                            </div>

                                            <div id="faulty-fields" class="mb-4 hidden">
                                                <label class="block mb-1">Lieu de l'appareil défectueux</label>
                                                <select name="faulty_location" class="form-input w-full">
                                                    <option value="">—</option>
                                                    <option value="dubai">Dubai</option>
                                                    <option value="toulouse">Toulouse</option>
                                                </select>
                                            </div>

                                            <div class="mb-4">
                                                <label class="block mb-1">صور لوحة المفاتيح</label>
                                                <input type="file" name="photos[]" accept="image/*" multiple
                                                    capture="environment" class="form-input w-full">
                                                <small class="text-gray-500">يمكنك التقاط صورة مباشرة بالكاميرا أو اختيار من
                                                    الصور.</small>
                                            </div>

                                            <div class="flex justify-end">
                                                <button class="btn bg-custom-500 text-white">Enregistrer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div><!--end col-->
                        </div><!--end grid-->

                    </div>
                    <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

        <script>
            function toggleFaultyFields(value) {
                const faultyFields = document.getElementById('faulty-fields');
                if (value === 'not_repaired') {
                    faultyFields.classList.remove('hidden');
                } else {
                    faultyFields.classList.add('hidden');
                }
            }
        </script>
    @endsection
