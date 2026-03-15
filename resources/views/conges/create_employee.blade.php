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
                                <h5 class="text-16">Add Leave (Employee)</h5>
                            </div>
                            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                                <li
                                    class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                                    <a href="#!" class="text-slate-400 dark:text-zink-200">Leaves Manage</a>
                                </li>
                                <li class="text-slate-700 dark:text-zink-100">
                                    Add Leave (Employee)
                                </li>
                            </ul>
                        </div>
                        <div class="grid grid-cols-1 xl:grid-cols-12 gap-x-5">
                            <div class="xl:col-span-9">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="mb-4 text-15 grow">Demande de congé</h6>
                                        <form method="POST" action="{{ route('conges.store.employee') }}">
                                            @csrf

                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                                <div>
                                                    <label class="block mb-1">Date début</label>
                                                    <input type="date" name="date_debut" id="date_debut"
                                                        class="form-input w-full" required>
                                                </div>
                                                <div>
                                                    <label class="block mb-1">Date fin</label>
                                                    <input type="date" name="date_fin" id="date_fin"
                                                        class="form-input w-full" required>
                                                </div>
                                                <div>
                                                    <label class="block mb-1">Nombre de jours</label>
                                                    <input type="number" name="nb_jours" id="nb_jours"
                                                        class="form-input w-full" required>
                                                </div>
                                                <div>
                                                    <label class="block mb-1">Type</label>
                                                    <select name="type" class="form-input w-full" required>
                                                        <option value="payés_annuel">Payés annuel</option>
                                                        <option value="maladie">Maladie</option>
                                                        <option value="sans_solde">Sans solde</option>
                                                        <option value="autre">Autre</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="block mb-1">Motif (facultatif)</label>
                                                <textarea name="motif" rows="3" class="form-input w-full"></textarea>
                                            </div>

                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('conges.index') }}"
                                                    class="btn bg-gray-200 text-gray-700">Annuler</a>
                                                <button class="btn bg-custom-500 text-white">Soumettre</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div><!--end col-->
                            <div class="xl:col-span-3">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <h6 class="mb-4 text-15">Leave Information ({{ $year ?? now()->year }})</h6>
                                        <div>
                                            <table class="w-full mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            Payés annuel</td>
                                                        <th
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            {{ $types['payés_annuel'] ?? 0 }}</th>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            Maladie</td>
                                                        <th
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            {{ $types['maladie'] ?? 0 }}</th>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            Sans solde</td>
                                                        <th
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            {{ $types['sans_solde'] ?? 0 }}</th>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            Autre</td>
                                                        <th
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            {{ $types['autre'] ?? 0 }}</th>
                                                    </tr>

                                                    <tr>
                                                        <td
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent font-semibold">
                                                            Total demandes</td>
                                                        <th
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent font-semibold">
                                                            {{ $totalRequests ?? 0 }}</th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div><!--end col-->
                        </div><!--end grid-->

                    </div>
                    <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                <footer
                    class="ltr:md:left-vertical-menu rtl:md:right-vertical-menu group-data-[sidebar-size=md]:ltr:md:left-vertical-menu-md group-data-[sidebar-size=md]:rtl:md:right-vertical-menu-md group-data-[sidebar-size=sm]:ltr:md:left-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:md:right-vertical-menu-sm absolute right-0 bottom-0 px-4 h-14 group-data-[layout=horizontal]:ltr:left-0  group-data-[layout=horizontal]:rtl:right-0 left-0 border-t py-3 flex items-center dark:border-zink-600">
                    <div
                        class="group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl w-full">
                        <div
                            class="grid items-center grid-cols-1 text-center lg:grid-cols-2 text-slate-400 dark:text-zink-200 ltr:lg:text-left rtl:lg:text-right">
                            <div>
                                <script>
                                    document.write(new Date().getFullYear())
                                </script> StarCode Kh
                            </div>
                            <div class="hidden lg:block">
                                <div class="ltr:text-right rtl:text-left">
                                    Design & Develop by StarCode Kh
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const dateDebutInput = document.getElementById('date_debut');
                const dateFinInput = document.getElementById('date_fin');
                const nbJoursInput = document.getElementById('nb_jours');

                function calculateDays() {
                    const debut = new Date(dateDebutInput.value);
                    const fin = new Date(dateFinInput.value);

                    if (!isNaN(debut) && !isNaN(fin) && fin >= debut) {
                        const diffTime = Math.abs(fin - debut);
                        const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24)) + 1; // +1 لتشمل يوم البداية
                        nbJoursInput.value = diffDays;
                    } else {
                        nbJoursInput.value = '';
                    }
                }

                dateDebutInput.addEventListener('change', calculateDays);
                dateFinInput.addEventListener('change', calculateDays);
            });
        </script>
    @endsection
