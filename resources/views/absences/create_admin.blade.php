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
                                <h5 class="text-16">Add Leave (admin)</h5>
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
                                        <h6 class="mb-4 text-15 grow">Ajouter une absence pour un employé</h6>
                                        <form action="{{ route('absences.store.admin') }}" method="POST">
                                            @csrf
                                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                                <div class="xl:col-span-6">
                                                    <label for="user_id" class="block mb-2">Employé</label>
                                                    <select name="user_id" class="form-input w-full" required>
                                                        <option value="">Sélectionner</option>
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="xl:col-span-6">
                                                    <label for="date" class="block mb-2">Date</label>
                                                    <input type="date" name="date" class="form-input w-full" required>
                                                </div>

                                                <div class="xl:col-span-6">
                                                    <label for="duree" class="block mb-2">Durée</label>
                                                    <select name="duree" class="form-input w-full" required>
                                                        <option value="journee_entiere">Journée entière</option>
                                                        <option value="demi_journee">Demi-journée</option>
                                                    </select>
                                                </div>

                                                <div class="xl:col-span-6">
                                                    <label for="periode" class="block mb-2">Période</label>
                                                    <select name="periode" class="form-input w-full">
                                                        <option value="">--</option>
                                                        <option value="matin">Matin</option>
                                                        <option value="apres_midi">Après-midi</option>
                                                    </select>
                                                </div>

                                                <div class="xl:col-span-6">
                                                    <label for="type" class="block mb-2">Type</label>
                                                    <select name="type" class="form-input w-full" required>
                                                        <option value="consultation_medicale">Consultation médicale</option>
                                                        <option value="urgence">Urgence</option>
                                                        <option value="autre">Autre</option>
                                                    </select>
                                                </div>

                                                <div class="xl:col-span-6">
                                                    <label for="heure_debut" class="block mb-2">Heure de début</label>
                                                    <input type="time" name="heure_debut" class="form-input w-full">
                                                </div>

                                                <div class="xl:col-span-6">
                                                    <label for="heure_fin" class="block mb-2">Heure de fin</label>
                                                    <input type="time" name="heure_fin" class="form-input w-full">
                                                </div>

                                                <div class="xl:col-span-12">
                                                    <label for="motif" class="block mb-2">Motif</label>
                                                    <textarea name="motif" class="form-input w-full" rows="3"></textarea>
                                                </div>
                                            </div>

                                            <div class="flex justify-end gap-2 mt-4">
                                                <button type="reset" class="btn bg-white text-red-500">Reset</button>
                                                <button type="submit" class="btn bg-custom-500 text-white">Ajouter</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div><!--end col-->
                            <div class="xl:col-span-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="mb-4 text-15">Leave Information (2023)</h6>
                                        <div>
                                            <table class="w-full mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            Medical Leave</td>
                                                        <th
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            04</th>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            Casual Leave</td>
                                                        <th
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            08</th>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            Sick Leave</td>
                                                        <th
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            03</th>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            Annual Leave</td>
                                                        <th
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            12</th>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            Use Leave</td>
                                                        <th
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            09</th>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            Remaining Leave</td>
                                                        <th
                                                            class="px-3.5 py-2.5 first:pl-0 last:pr-0 border-y border-transparent">
                                                            18</th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <footer
                    class="ltr:md:left-vertical-menu rtl:md:right-vertical-menu group-data-[sidebar-size=md]:ltr:md:left-vertical-menu-md group-data-[sidebar-size=md]:rtl:md:right-vertical-menu-md group-data-[sidebar-size=sm]:ltr:md:left-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:md:right-vertical-menu-sm absolute right-0 bottom-0 px-4 h-14 group-data-[layout=horizontal]:ltr:left-0  group-data-[layout=horizontal]:rtl:right-0 left-0 border-t py-3 flex items-center dark:border-zink-600">
                    <div
                        class="group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl w-full">
                        <div
                            class="grid items-center grid-cols-1 text-center lg:grid-cols-2 text-slate-400 dark:text-zink-200 ltr:lg:text-left rtl:lg:text-right">
                            <div>
                                <script>
                                    document.write(new Date().getFullYear())
                                </script>
                            </div>
                            <div class="hidden lg:block">
                                <div class="ltr:text-right rtl:text-left">

                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    @endsection
