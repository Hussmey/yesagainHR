@extends('layouts.app')


@section('content')
    @php
        $overtimeEnabled = \App\Models\AppSetting::get('overtime_enabled', false);
    @endphp

    @php
        $monthMinutes = $heures->sum(function ($h) {
            return (int) $h->minutes_avant_0830 + (int) $h->minutes_pause_midi + (int) $h->minutes_apres_1700;
        });
        $monthH = intdiv($monthMinutes, 60);
        $monthM = $monthMinutes % 60;
    @endphp
    <style>
        .flatpickr-day.samedi {
            background-color: #fff9c4 !important;
            color: #000 !important;
            border-radius: 50%;
        }

        .flatpickr-day.dimanche {
            background-color: #eeeeee !important;
            color: #999 !important;
            pointer-events: none;
            opacity: 0.5;
        }

        .flatpickr-day.ferie {
            background-color: #ffe082 !important;
            color: #000 !important;
            border-radius: 50%;
        }
    </style>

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
                                            <h6 class="text-15 grow">Heures List</h6>
                                            <div class="shrink-0">
                                                <button data-modal-target="addHeuresModal" type="button"
                                                    class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20"><i
                                                        data-lucide="plus" class="inline-block size-4"></i> <span
                                                        class="align-middle">Add New Heures</span></button>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between mt-4 gap-3">
                                            <a type="button" href="{{ route('heures.calendar') }}"
                                                class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                                Calendar
                                            </a>

                                            <div class="flex items-center gap-3">
                                                <span class="text-sm text-slate-600">Overtime</span>
                                                <label class="inline-flex items-center cursor-pointer">
                                                    <input id="otSwitch" type="checkbox" class="sr-only"
                                                        {{ $overtimeEnabled ? 'checked' : '' }}>
                                                    <span class="w-10 h-6 bg-slate-300 rounded-full relative transition">
                                                        <span
                                                            class="dot absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full transition"></span>
                                                    </span>
                                                </label>
                                                <span id="otState"
                                                    class="text-sm {{ $overtimeEnabled ? 'text-green-600' : 'text-slate-500' }}">
                                                    {{ $overtimeEnabled ? 'Ouvert' : 'Fermé' }}
                                                </span>
                                            </div>
                                        </div>

                                    </div>
                                    <div
                                        class="!py-3.5 card-body border-y border-dashed border-slate-200 dark:border-zink-500">
                                        <form method="GET" action="{{ route('heures.index') }}" id="filter-date-form">
                                            <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
                                                <div class="relative xl:col-span-2">
                                                    <select name="user_id" id="userFilter"
                                                        class="form-select border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-white">
                                                        <option value="">Tous les employés</option>
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}"
                                                                {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                                                {{ $user->first_name ?? '' }} {{ $user->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="xl:col-span-2">
                                                    <input type="text" name="date"
                                                        class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                                        id="filter-datepicker" placeholder="Choisir une date"
                                                        value="{{ request('date') }}" autocomplete="off">
                                                </div>
                                                <div class="xl:col-span-3 xl:col-start-10">
                                                    <div class="flex gap-2 xl:justify-end">
                                                        <div>
                                                            <button
                                                                class="flex items-center justify-center p-2 text-red-500 btn bg-white border-red-500 hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:bg-zink-700 dark:ring-red-400/20 dark:hover:bg-red-500/20 dark:focus:bg-red-500/20 dark:active:bg-red-500/20"
                                                                type="button"
                                                                onclick="window.location.href='{{ route('heures.index') }}'">
                                                                <i data-lucide="folder-sync" class="size-4 mr-2"></i>
                                                                <span>Rafraîchir la page</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div
                                        class="card-body bg-body-bg text-body dark:bg-zink-800 dark:text-zink-100 md:bg-transparent md:text-inherit group-data-[skin=bordered]:bg-body-bordered group-data-[skin=bordered]:dark:bg-zink-700">
                                        <div class="-mx-5 -mb-5 overflow-x-auto">
                                            @if ($heures->isEmpty())
                                                <div class="noresult py-6 text-center">
                                                    <i data-lucide="search"
                                                        class="w-6 h-6 mx-auto text-sky-500 fill-sky-100 dark:fill-sky-500/20"></i>
                                                    <h5 class="mt-2">Désolé ! Aucun résultat trouvé.</h5>
                                                    <p class="mb-0 text-slate-500 dark:text-zink-200">Nous avons effectué
                                                        une
                                                        recherche parmi plusieurs transactions. Nous n'avons trouvé aucun
                                                        Lami
                                                        correspondant à votre recherche.</p>
                                                </div>
                                            @else
                                                <div class="grid grid-cols-1 gap-4 mt-2 md:hidden ">
                                                    @foreach ($heures as $heure)
                                                        @php
                                                            $total = is_numeric($heure->heures_totales)
                                                                ? $heure->heures_totales
                                                                : 0;
                                                            $h = floor($total);
                                                            $m = round(($total - $h) * 60);
                                                        @endphp

                                                        <div class="card bg-white dark:bg-zink-700 p-4 shadow rounded-lg">
                                                            <div class="flex items-center gap-4">
                                                                <img src="assets/images/avatar-2.png" alt="Avatar"
                                                                    class="rounded-full w-12 h-12">
                                                                <div>
                                                                    <h5 class="text-base font-semibold">
                                                                        {{ $heure->user->name }}</h5>
                                                                    <p class="text-sm text-slate-500 dark:text-zink-200">
                                                                        {{ $heure->date }}</p>
                                                                </div>
                                                            </div>

                                                            <div class="mt-4 text-sm text-slate-600 dark:text-zink-100">
                                                                <p>{{ $heure->minutes_avant_0830 }} min avant 08:30</p>
                                                                <p>{{ $heure->minutes_pause_midi }} min pause midi</p>
                                                                <p>{{ $heure->minutes_apres_1700 }} min après 17:00</p>
                                                                @if ($heure->est_samedi)
                                                                    <p class="text-green-600">Samedi</p>
                                                                @endif
                                                                @if ($heure->est_jour_ferie)
                                                                    <p class="text-blue-600">Jour férié</p>
                                                                @endif
                                                                <p class="font-bold mt-1">Total : {{ $h }} h :
                                                                    {{ $m }} min</p>
                                                                <p class="text-xs text-slate-500 mt-1">Taux :
                                                                    {{ $heure->taux }}%</p>
                                                            </div>

                                                            <div class="mt-4 flex gap-3">
                                                                <a href="{{ route('heures.edit', $heure->id) }}"
                                                                    class="text-custom-500 border border-custom-500 px-3 py-1 rounded hover:bg-custom-500 hover:text-white text-sm">Modifier</a>
                                                                <form method="POST"
                                                                    action="{{ route('heures.destroy', $heure->id) }}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="text-red-500 border border-red-500 px-3 py-1 rounded hover:bg-red-500 hover:text-white text-sm">Supprimer</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="hidden md:block">
                                                    <table
                                                        class="w-full border-separate table-custom border-spacing-y-1 whitespace-nowrap">
                                                        <thead class="text-left">
                                                            <tr
                                                                class="relative rounded-md bg-slate-100 dark:bg-zink-600 after:absolute ltr:after:border-l-2 rtl:after:border-r-2 ltr:after:left-0 rtl:after:right-0 after:top-0 after:bottom-0 after:border-transparent [&.active]:after:border-custom-500 [&.active]:bg-slate-100 dark:[&.active]:bg-zink-600">
                                                                <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold sort"
                                                                    data-sort="user-id">Employé</th>
                                                                <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold sort"
                                                                    data-sort="name">Date</th>
                                                                <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold sort"
                                                                    data-sort="location">Heures</th>
                                                                <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold sort"
                                                                    data-sort="email"> Total mois</th>
                                                                <th
                                                                    class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold">
                                                                    Action
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="list">

                                                            @foreach ($heures as $heure)
                                                                <tr
                                                                    class="relative rounded-md after:absolute ltr:after:border-l-2 rtl:after:border-r-2 ltr:after:left-0 rtl:after:right-0 after:top-0 after:bottom-0 after:border-transparent [&.active]:after:border-custom-500 [&.active]:bg-slate-100 dark:[&.active]:bg-zink-600">
                                                                    <td class="px-3.5 py-2.5 first:pl-5 last:pr-5">
                                                                        <div class="flex items-center gap-2">
                                                                            <div
                                                                                class="flex items-center justify-center font-medium rounded-full size-10 shrink-0 bg-slate-200 text-slate-800 dark:text-zink-50 dark:bg-zink-600">
                                                                                <img src="assets/images/avatar-2.png"
                                                                                    alt=""
                                                                                    class="h-10 rounded-full">
                                                                            </div>
                                                                            <div class="grow">
                                                                                <h6 class="mb-1"><a href="#!"
                                                                                        class="name">{{ $heure->user->first_name }}
                                                                                        {{ $heure->user->name }}</a>
                                                                                </h6>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 email">
                                                                        {{ $heure->date }}</td>
                                                                    <td class="px-3.5 py-2.5 first:pl-5 last:pr-5">
                                                                        {{ $heure->minutes_avant_0830 }} min avant
                                                                        08:30<br>
                                                                        {{ $heure->minutes_pause_midi }} min pause midi<br>
                                                                        {{ $heure->minutes_apres_1700 }} min après
                                                                        17:00<br>
                                                                        @if ($heure->est_samedi)
                                                                            <span class="text-green-600">Samedi</span><br>
                                                                        @endif
                                                                        @if ($heure->est_jour_ferie)
                                                                            <span class="text-blue-600">Jour
                                                                                férié</span><br>
                                                                        @endif
                                                                        @php
                                                                            $total = is_numeric($heure->heures_totales)
                                                                                ? $heure->heures_totales
                                                                                : 0;
                                                                            $h = floor($total);
                                                                            $m = round(($total - $h) * 60);
                                                                        @endphp
                                                                        <strong class="text-slate-700">
                                                                            Total : {{ $h }} h :
                                                                            {{ $m }}
                                                                            min
                                                                        </strong>

                                                                    </td>
                                                                    <td
                                                                        class="px-3.5 py-2.5 first:pl-5 last:pr-5 joining-date">
                                                                        {{ $monthH }} h :
                                                                        {{ sprintf('%02d', $monthM) }} min
                                                                        <span class="text-slate-500">({{ $monthMinutes }}
                                                                            min)</span>
                                                                    </td>
                                                                    <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 ">
                                                                        <div class="flex gap-2">
                                                                            <a href="{{ route('heures.edit', $heure->id) }}"
                                                                                class="flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 dark:bg-zink-600 dark:text-zink-200 text-slate-500 hover:text-custom-500 dark:hover:text-custom-500 hover:bg-custom-100 dark:hover:bg-custom-500/20"><i
                                                                                    data-lucide="pencil"
                                                                                    class="size-4"></i></a>
                                                                            <form
                                                                                action="{{ route('heures.destroy', $heure->id) }}"
                                                                                method="POST" class="block">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <a type="button"
                                                                                    data-modal-target="deleteModal"
                                                                                    onclick="openDeleteModal({{ $heure->id }}, '{{ $heure->date }}')"
                                                                                    class="flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-slate-100 dark:bg-zink-600 dark:text-zink-200 text-slate-500 hover:text-red-500 dark:hover:text-red-500 hover:bg-red-100 dark:hover:bg-red-500/20"><i
                                                                                        data-lucide="trash-2"
                                                                                        class="size-4"></i></a>
                                                                            </form>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex flex-col items-center mt-8 md:flex-row">
                                            <div class="mb-4 grow md:mb-0">
                                                <p class="text-slate-500 dark:text-zink-200">
                                                    Affichage
                                                    <b>{{ $heures->firstItem() }}</b> à
                                                    <b>{{ $heures->lastItem() }}</b>
                                                    de <b>{{ $heures->total() }}</b> nombre total d'entrées
                                                </p>
                                            </div>
                                            <div class="pagination-links">
                                                {{ $heures->links('pagination::tailwind') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="addHeuresModal" modal-center=""
            class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
            <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600">
                <div class="flex items-center justify-between p-4 border-b dark:border-zink-300/20">
                    <h5 class="text-16">Ajouter des Heures Supplémentaires</h5>
                    <button data-modal-close="addHeuresModal"
                        class="transition-all duration-200 ease-linear text-slate-400 hover:text-red-500">
                        <i data-lucide="x" class="size-5"></i>
                    </button>
                </div>

                <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                    <form action="{{ route('heures.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="inline-block mb-2 text-base font-medium">Employé</label>
                            <select name="user_id" required class="form-select w-full dark:bg-zink-700 dark:text-white">
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}" @selected(old('user_id') == $u->id)>
                                        {{ $u->first_name }} {{ $u->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="inline-block mb-2 text-base font-medium">Date</label>
                            <input type="text" name="date" id="create-datepicker" required
                                class="form-input border-slate-200 dark:border-zink-500 dark:bg-zink-700 dark:text-zink-100 focus:border-custom-500"
                                placeholder="Choisir une date" data-date-format="Y-m-d" readonly
                                value="{{ old('date') }}">
                            @error('date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="inline-block mb-2 text-base font-medium">Avant 08:30 (minutes)</label>
                                <input type="number" name="minutes_avant_0830" min="0" max="180"
                                    step="1" value="{{ old('minutes_avant_0830', 0) }}"
                                    class="form-input w-full calc-mins">
                                @error('minutes_avant_0830')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="inline-block mb-2 text-base font-medium">Pause midi (12:30–14:00)</label>
                                <input type="number" name="minutes_pause_midi" min="0" max="90"
                                    step="1" value="{{ old('minutes_pause_midi', 0) }}"
                                    class="form-input w-full calc-mins">
                                @error('minutes_pause_midi')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="inline-block mb-2 text-base font-medium">Après 17:00 (minutes)</label>
                                <input type="number" name="minutes_apres_1700" min="0" max="300"
                                    step="1" value="{{ old('minutes_apres_1700', 0) }}"
                                    class="form-input w-full calc-mins">
                                @error('minutes_apres_1700')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-2 text-sm text-slate-600 dark:text-zink-200" id="sumBox">
                            Total: <span id="totalMinutes">0</span> min = <span id="totalHours">0.00</span> h
                        </div>

                        {{-- Taux --}}
                        <div class="mb-3 mt-3">
                            <label class="inline-block mb-2 text-base font-medium">Taux</label>
                            <select name="taux" class="form-select w-full dark:bg-zink-700 dark:text-white" required>
                                @foreach ([25, 50, 100] as $tx)
                                    <option value="{{ $tx }}" @selected(old('taux', 25) == $tx)>{{ $tx }}%
                                    </option>
                                @endforeach
                            </select>
                            @error('taux')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Samedi / Férié --}}
                        <div class="mb-3 flex items-center gap-6">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="est_samedi" value="1"
                                    class="form-checkbox text-custom-500" @checked(old('est_samedi'))>
                                <span class="ml-2">Jour de samedi</span>
                            </label>

                            <label class="inline-flex items-center">
                                <input type="checkbox" name="est_jour_ferie" value="1"
                                    class="form-checkbox text-custom-500" @checked(old('est_jour_ferie'))>
                                <span class="ml-2">Jour férié</span>
                            </label>
                        </div>
                        @error('est_samedi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @error('est_jour_ferie')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        {{-- Commentaire --}}
                        <div class="mb-3">
                            <label class="inline-block mb-2 text-base font-medium">Commentaire</label>
                            <textarea name="commentaire" rows="2"
                                class="form-input w-full dark:bg-zink-700 dark:text-white focus:border-custom-500" placeholder="Optionnel...">{{ old('commentaire') }}</textarea>

                            @error('commentaire')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-2 mt-4">
                            <button type="reset" data-modal-close="addHeuresModal"
                                class="text-red-500 bg-white border-white btn">Annuler</button>
                            <button type="submit" class="text-white btn bg-custom-500 border-custom-500">Ajouter</button>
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
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const calendarEl = document.getElementById('calendar');
                const localeSelect = document.getElementById('locale-select');
                const weekNumberCheckbox = document.getElementById('weekNumberCalendar');
                const businessCheckbox = document.getElementById('businessCalendar');

                let calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    height: 'auto',
                    timeZone: 'Europe/Paris',
                    locale: (localeSelect?.value || 'fr'),
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                    },
                    weekNumbers: !!(weekNumberCheckbox && weekNumberCheckbox.checked),
                    businessHours: (businessCheckbox && businessCheckbox.checked) ? {
                        daysOfWeek: [1, 2, 3, 4, 5],
                        startTime: '08:00',
                        endTime: '18:30'
                    } : false,
                    nowIndicator: true,
                    eventSources: [{
                        url: "{{ route('heures.events') }}",
                        method: 'GET'
                    }],
                    eventTimeFormat: {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    },
                    dayMaxEvents: true,
                });

                calendar.render();

                if (localeSelect) localeSelect.addEventListener('change', function() {
                    calendar.setOption('locale', this.value);
                });

                if (weekNumberCheckbox) weekNumberCheckbox.addEventListener('change', function() {
                    calendar.setOption('weekNumbers', this.checked);
                });

                if (businessCheckbox) businessCheckbox.addEventListener('change', function() {
                    calendar.setOption('businessHours', this.checked ? {
                        daysOfWeek: [1, 2, 3, 4, 5],
                        startTime: '08:00',
                        endTime: '18:30'
                    } : false);
                });
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // --- حساب المجموع ---
                const inputs = document.querySelectorAll('.calc-mins');
                const totalMinEl = document.getElementById('totalMinutes');
                const totalHoursEl = document.getElementById('totalHours');

                function recalc() {
                    let total = 0;
                    inputs.forEach(i => total += parseInt(i.value || 0, 10));
                    totalMinEl.textContent = total;
                    totalHoursEl.textContent = (total / 60).toFixed(2);
                }
                inputs.forEach(i => i.addEventListener('input', recalc));
                recalc(); // أول مرة

                // --- أيام العطل (نفس القائمة المستخدمة في onDayCreate) ---
                const joursFeries = [
                    "2025-01-01", "2025-04-21", "2025-05-01", "2025-05-08", "2025-05-29",
                    "2025-06-09", "2025-07-14", "2025-08-15", "2025-11-01", "2025-11-11", "2025-12-25"
                ];

                // --- Flatpickr مع وضع الـcheckbox تلقائيًا ---
                const chkSamedi = document.querySelector('input[name="est_samedi"]');
                const chkFerie = document.querySelector('input[name="est_jour_ferie"]');

                flatpickr("#create-datepicker", {
                    dateFormat: "Y-m-d",
                    maxDate: "today",
                    defaultDate: "{{ old('date') }}",
                    disable: [
                        function(date) {
                            return date.getDay() === 0;
                        } // منع الأحد
                    ],
                    onChange: function(selectedDates) {
                        if (!selectedDates.length) return;
                        const d = selectedDates[0];
                        const y = d.toISOString().split("T")[0];
                        // السبت؟
                        if (chkSamedi) chkSamedi.checked = (d.getDay() === 6);
                        // يوم عطلة؟
                        if (chkFerie) chkFerie.checked = joursFeries.includes(y);
                    },
                    onDayCreate: function(dObj, dStr, fp, dayElem) {
                        const date = dayElem.dateObj;
                        const day = date.getDay();
                        const dateStr = date.toISOString().split("T")[0];
                        if (day === 6) dayElem.classList.add("samedi");
                        if (day === 0) dayElem.classList.add("dimanche");
                        if (joursFeries.includes(dateStr)) dayElem.classList.add("ferie");
                    }
                });
            });
        </script>


        <script>
            function openDeleteModal(heureId, heureDate) {
                console.log('heureId:', heureId);
                console.log('heureDate:', heureDate);

                const form = document.getElementById('deleteForm');
                form.action = `/heures/${heureId}`;
                console.log('Form action set to:', form.action);

                const confirmationMessage = document.getElementById('confirmationMessage');
                confirmationMessage.innerHTML =
                    `Do you really want to delete ${heureDate}'s records? This process cannot be undone.`;
                console.log('Confirmation message set to:', confirmationMessage.innerHTML);

                const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                deleteModal.show();
                console.log('Modal should be displayed now.');
            }
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                flatpickr("#filter-datepicker", {
                    dateFormat: "Y-m-d",
                    maxDate: "today",
                    onClose: function() {
                        document.getElementById('filter-date-form').submit();
                    }
                });

                const userSelect = document.getElementById('userFilter');
                if (userSelect) {
                    userSelect.addEventListener('change', function() {
                        document.getElementById('filter-date-form').submit();
                    });
                }
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const sw = document.getElementById('otSwitch');
                const lbl = document.getElementById('otState');
                const wrap = sw.nextElementSibling;
                const dot = wrap.querySelector('.dot');

                const paint = () => {
                    if (sw.checked) {
                        wrap.style.background = '#4ade80';
                        dot.style.transform = 'translateX(1.0rem)';
                        lbl.textContent = 'Ouvert';
                        lbl.className = 'text-sm text-green-600';
                    } else {
                        wrap.style.background = '#cbd5e1';
                        dot.style.transform = 'translateX(0)';
                        lbl.textContent = 'Fermé';
                        lbl.className = 'text-sm text-slate-500';
                    }
                };
                paint();

                sw.addEventListener('change', async () => {
                    paint();
                    try {
                        await fetch(`{{ route('settings.overtime.toggle') }}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': `{{ csrf_token() }}`,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                enabled: sw.checked
                            })
                        });
                    } catch (e) {
                        alert('Erreur réseau');
                        sw.checked = !sw.checked;
                        paint();
                    }
                });
            });
        </script>
    @endsection
