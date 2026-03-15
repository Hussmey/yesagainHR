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
                                <h5 class="text-16">Ecommerce</h5>
                            </div>
                            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                                <li
                                    class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                                    <a href="#!" class="text-slate-400 dark:text-zink-200">Dashboards</a>
                                </li>
                                <li class="text-slate-700 dark:text-zink-100">
                                    Ecommerce
                                </li>
                            </ul>
                        </div>
                        <div class="grid grid-cols-12 2xl:grid-cols-12 gap-x-5">
                            <div class="relative col-span-12 overflow-hidden card 2xl:col-span-8 bg-slate-900">
                                <div class="absolute inset-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-100" version="1.1"
                                        xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev/svgjs"
                                        width="1440" height="560" preserveaspectratio="none" viewbox="0 0 1440 560">
                                        <g mask="url(&quot;#SvgjsMask1000&quot;)" fill="none">
                                            <use xlink:href="#SvgjsSymbol1007" x="0" y="0"></use>
                                            <use xlink:href="#SvgjsSymbol1007" x="720" y="0"></use>
                                        </g>
                                        <defs>
                                            <mask id="SvgjsMask1000">
                                                <rect width="1440" height="560" fill="#ffffff"></rect>
                                            </mask>
                                            <path d="M-1 0 a1 1 0 1 0 2 0 a1 1 0 1 0 -2 0z" id="SvgjsPath1003"></path>
                                            <path d="M-3 0 a3 3 0 1 0 6 0 a3 3 0 1 0 -6 0z" id="SvgjsPath1004"></path>
                                            <path d="M-5 0 a5 5 0 1 0 10 0 a5 5 0 1 0 -10 0z" id="SvgjsPath1001"></path>
                                            <path d="M2 -2 L-2 2z" id="SvgjsPath1005"></path>
                                            <path d="M6 -6 L-6 6z" id="SvgjsPath1002"></path>
                                            <path d="M30 -30 L-30 30z" id="SvgjsPath1006"></path>
                                        </defs>
                                        <symbol id="SvgjsSymbol1007">
                                            <use xlink:href="#SvgjsPath1001" x="30" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="30" y="90" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="30" y="150" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1003" x="30" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="30" y="270" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="30" y="330" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="30" y="390" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1003" x="30" y="450" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="30" y="510" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="30" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="90" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1003" x="90" y="90" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="90" y="150" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="90" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1004" x="90" y="270" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1003" x="90" y="330" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="90" y="390" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="90" y="450" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="90" y="510" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="90" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="150" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="150" y="90" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="150" y="150" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="150" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="150" y="270" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1006" x="150" y="330" stroke="rgba(32, 43, 61, 1)"
                                                stroke-width="3"></use>
                                            <use xlink:href="#SvgjsPath1004" x="150" y="390" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="150" y="450" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="150" y="510" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="150" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="210" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="210" y="90" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1006" x="210" y="150" stroke="rgba(32, 43, 61, 1)"
                                                stroke-width="3"></use>
                                            <use xlink:href="#SvgjsPath1002" x="210" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="210" y="270" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="210" y="330" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="210" y="390" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="210" y="450" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1006" x="210" y="510" stroke="rgba(32, 43, 61, 1)"
                                                stroke-width="3"></use>
                                            <use xlink:href="#SvgjsPath1003" x="210" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="270" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="270" y="90" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="270" y="150" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="270" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="270" y="270" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="270" y="330" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1006" x="270" y="390" stroke="rgba(32, 43, 61, 1)"
                                                stroke-width="3"></use>
                                            <use xlink:href="#SvgjsPath1002" x="270" y="450" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="270" y="510" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="270" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="330" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1006" x="330" y="90" stroke="rgba(32, 43, 61, 1)"
                                                stroke-width="3"></use>
                                            <use xlink:href="#SvgjsPath1002" x="330" y="150" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="330" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1006" x="330" y="270" stroke="rgba(32, 43, 61, 1)"
                                                stroke-width="3"></use>
                                            <use xlink:href="#SvgjsPath1001" x="330" y="330" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="330" y="390" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="330" y="450" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1003" x="330" y="510" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="330" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1004" x="390" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="390" y="90" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="390" y="150" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="390" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="390" y="270" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="390" y="330" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="390" y="390" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1003" x="390" y="450" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="390" y="510" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="390" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="450" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1004" x="450" y="90" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="450" y="150" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="450" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="450" y="270" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="450" y="330" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="450" y="390" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="450" y="450" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="450" y="510" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="450" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="510" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1003" x="510" y="90" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="510" y="150" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="510" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="510" y="270" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1004" x="510" y="330" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1006" x="510" y="390" stroke="rgba(32, 43, 61, 1)"
                                                stroke-width="3"></use>
                                            <use xlink:href="#SvgjsPath1001" x="510" y="450" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="510" y="510" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="510" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="570" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="570" y="90" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="570" y="150" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="570" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="570" y="270" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="570" y="330" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1006" x="570" y="390" stroke="rgba(32, 43, 61, 1)"
                                                stroke-width="3"></use>
                                            <use xlink:href="#SvgjsPath1005" x="570" y="450" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="570" y="510" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="570" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="630" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="630" y="90" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="630" y="150" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="630" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="630" y="270" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1006" x="630" y="330" stroke="rgba(32, 43, 61, 1)"
                                                stroke-width="3"></use>
                                            <use xlink:href="#SvgjsPath1002" x="630" y="390" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1006" x="630" y="450" stroke="rgba(32, 43, 61, 1)"
                                                stroke-width="3"></use>
                                            <use xlink:href="#SvgjsPath1001" x="630" y="510" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="630" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="690" y="30" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="690" y="90" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="690" y="150" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1002" x="690" y="210" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1005" x="690" y="270" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1001" x="690" y="330" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1003" x="690" y="390" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1003" x="690" y="450" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                            <use xlink:href="#SvgjsPath1006" x="690" y="510" stroke="rgba(32, 43, 61, 1)"
                                                stroke-width="3"></use>
                                            <use xlink:href="#SvgjsPath1003" x="690" y="570" stroke="rgba(32, 43, 61, 1)">
                                            </use>
                                        </symbol>
                                    </svg>
                                </div>
                                <div class="relative card-body">
                                    <div class="grid items-center grid-cols-12">
                                        <div class="col-span-12 lg:col-span-8 2xl:col-span-7">
                                            <h5 class="mb-3 font-normal tracking-wide text-slate-200">
                                                Bienvenue {{ Auth::user()->name }} 🎉
                                            </h5>
                                            <p class="mb-5 text-slate-400">
                                                Ce tableau de bord RH regroupe toutes les informations des employés :
                                                heures supplémentaires, absences, congés et documents.
                                                Il vous offre une vue claire et centralisée pour un meilleur suivi.
                                            </p>
                                        </div>

                                        <div
                                            class="hidden col-span-12 2xl:col-span-3 lg:col-span-2 lg:col-start-11 2xl:col-start-10 lg:block">
                                            <img src="assets/images/dashboard.png" alt=""
                                                class="h-40 ltr:2xl:ml-auto rtl:2xl:mr-auto">
                                        </div>
                                    </div>
                                </div>
                            </div><!--end col-->
                            <div class="col-span-12 card 2xl:col-span-4 2xl:row-span-2">
                                <div class="card-body">
                                    <div class="flex items-center mb-3">
                                        <h6 class="grow text-15">Order Statistics</h6>
                                    </div>

                                    <div id="orderChart" class="apex-charts"
                                        data-chart-colors='["bg-purple-500", "bg-sky-500"]'
                                        data-overtime='@json($overtimeHours)'
                                        data-leaves='@json($leavesByMonth)' data-year='{{ $year }}'
                                        dir="ltr"></div>
                                </div>

                            </div><!--end col-->
                            <div class="col-span-12 card md:col-span-6 lg:col-span-3 2xl:col-span-2">
                                <div class="text-center card-body">
                                    <div
                                        class="flex items-center justify-center mx-auto rounded-full size-14 bg-custom-100 text-custom-500 dark:bg-custom-500/20">
                                        <i data-lucide="wallet-2"></i>
                                    </div>
                                    <h5 class="mt-4 mb-2">
                                        <span class="counter-value" data-target="{{ $totalRevenue }}">0</span>
                                    </h5>
                                    <p class="text-slate-500 dark:text-zink-200">Total Users</p>
                                </div>
                            </div><!--end col-->

                            <div class="col-span-12 card md:col-span-6 lg:col-span-3 2xl:col-span-2">
                                <div class="text-center card-body">
                                    <div
                                        class="flex items-center justify-center mx-auto text-purple-500 bg-purple-100 rounded-full size-14 dark:bg-purple-500/20">
                                        <i data-lucide="package"></i>
                                    </div>
                                    <h5 class="mt-4 mb-2">
                                        <span class="counter-value" data-target="{{ $totalOrders }}">0</span>
                                    </h5>
                                    <p class="text-slate-500 dark:text-zink-200">Overtime (Year h)</p>
                                </div>
                            </div><!--end col-->

                            <div class="col-span-12 card md:col-span-6 lg:col-span-3 2xl:col-span-2">
                                <div class="text-center card-body">
                                    <div
                                        class="flex items-center justify-center mx-auto text-green-500 bg-green-100 rounded-full size-14 dark:bg-green-500/20">
                                        <i data-lucide="truck"></i>
                                    </div>
                                    <h5 class="mt-4 mb-2">
                                        <span class="counter-value" data-target="{{ $delivered }}">0</span>
                                    </h5>
                                    <p class="text-slate-500 dark:text-zink-200">Overtime (This Month h)</p>
                                </div>
                            </div><!--end col-->

                            <div class="col-span-12 card md:col-span-6 lg:col-span-3 2xl:col-span-2">
                                <div class="text-center card-body">
                                    <div
                                        class="flex items-center justify-center mx-auto text-red-500 bg-red-100 rounded-full size-14 dark:bg-red-500/20">
                                        <i data-lucide="package-x"></i>
                                    </div>
                                    <h5 class="mt-4 mb-2">
                                        <span class="counter-value" data-target="{{ $cancelled }}">0</span>
                                    </h5>
                                    <p class="text-slate-500 dark:text-zink-200">Total Leaves (Year)</p>
                                </div>
                            </div><!--end col-->

                            <div class="col-span-12 card 2xl:col-span-8">
                                <div class="card-body">
                                    <div class="flex flex-col gap-4 mb-4 md:mb-3 md:items-center md:flex-row">
                                        <h6 class="grow text-15">Sales Revenue Overview</h6>
                                        <div class="relative">
                                            <i data-lucide="calendar-range"
                                                class="absolute size-4 ltr:left-3 rtl:right-3 top-3 text-slate-500 dark:text-zink-200"></i>
                                            <input type="text"
                                                class="ltr:pl-10 rtl:pr-10 form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                                data-provider="flatpickr" data-date-format="d M, Y"
                                                data-range-date="true" readonly="readonly" placeholder="Select Date">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-12 gap-4 mb-3">
                                        <div class="col-span-12 md:col-span-6 lg:col-span-3">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="flex items-center justify-center rounded-md size-12 text-sky-500 bg-sky-50 shrink-0 dark:bg-sky-500/10">
                                                    <i data-lucide="bar-chart"></i>
                                                </div>
                                                <div class="grow">
                                                    <p class="mb-1 text-slate-500 dark:text-zink-200">Total Sales</p>
                                                    <h5 class="text-15">$<span class="counter-value"
                                                            data-target="1517.36">0</span>k</h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-12 md:col-span-6 lg:col-span-3">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="flex items-center justify-center text-green-500 rounded-md size-12 bg-green-50 shrink-0 dark:bg-green-500/10">
                                                    <i data-lucide="trending-up"></i>
                                                </div>
                                                <div class="grow">
                                                    <p class="mb-1 text-slate-500 dark:text-zink-200">Total Profit</p>
                                                    <h5 class="text-15">$<span class="counter-value"
                                                            data-target="746.84">0</span>k</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="salesRevenueOverview" class="apex-charts"
                                        data-chart-colors='["bg-custom-500", "bg-custom-400", "bg-custom-300"]'
                                        dir="ltr"></div>
                                </div>
                            </div><!--end col-->
                            <div class="col-span-12 2xl:col-span-4">
                                <div class="grid grid-cols-12 gap-x-5">
                                    <div class="col-span-12 card lg:col-span-6 2xl:col-span-12">
                                        <div class="card-body">
                                            <div class="flex items-center mb-3">
                                                <h6 class="grow text-15">Types de Congés</h6>
                                            </div>
                                            <div class="grid grid-cols-12">
                                                <div class="col-span-12 md:col-span-6 2xl:col-span-7">
                                                    <div id="congesTypesChart" class="apex-charts"
                                                        data-chart-colors='["bg-sky-500", "bg-purple-500", "bg-green-500", "bg-yellow-500"]'
                                                        dir="ltr"></div>
                                                </div>
                                                <div class="col-span-12 md:col-span-6 2xl:col-span-5">
                                                    <ul class="flex flex-col gap-3">
                                                        <li class="flex items-center gap-2">
                                                            <div class="size-3 bg-sky-500 shrink-0 clip-triangle"></div>
                                                            <p class="text-sky-500">Payés Annuel</p>
                                                        </li>
                                                        <li class="flex items-center gap-2">
                                                            <div class="size-3 bg-purple-500 shrink-0 clip-triangle"></div>
                                                            <p class="text-purple-500">Maladie</p>
                                                        </li>
                                                        <li class="flex items-center gap-2">
                                                            <div class="size-3 bg-green-500 shrink-0 clip-triangle"></div>
                                                            <p class="text-green-500">Sans Solde</p>
                                                        </li>
                                                        <li class="flex items-center gap-2">
                                                            <div class="size-3 bg-yellow-500 shrink-0 clip-triangle"></div>
                                                            <p class="text-yellow-500">Autre</p>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                    </div><!--end col-->
                                    <div class="col-span-12 card lg:col-span-6 2xl:col-span-12">
                                        <div class="card-body">
                                            <div class="flex items-center mb-2">
                                                <h5 class="grow"><span class="counter-value"
                                                        data-target="1596">0</span></h5>
                                                <span
                                                    class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-white border-red-100 text-red-500 dark:bg-zink-700 dark:border-red-900"><i
                                                        data-lucide="trending-down"
                                                        class="inline-block size-3 ltr:mr-1 rtl:ml-1"></i> 6.8%</span>
                                            </div>
                                            <h6 class="mb-0">Monthly Orders Goal (20000+)</h6>
                                            <div>
                                                <div class="flex items-center justify-between mt-5 mb-2">
                                                    <p class="text-slate-500 dark:text-zink-200">Total Orders</p>
                                                    <h6 class="mb-0 text-custom-500">85%</h6>
                                                </div>
                                                <div class="w-full bg-slate-200 rounded-full h-2.54 dark:bg-zink-600">
                                                    <div class="bg-custom-500 h-2.5 rounded-full" style="width: 85%">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                </div><!--end grid-->
                            </div><!--end col-->
                        </div><!--end grid-->
                    </div>
                    <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                @include('layouts-shares.footer')
            </div>

        </div>
        <!-- end main content -->

        <div class="fixed items-center hidden bottom-6 right-12 h-header group-data-[navbar=hidden]:flex">
            <button data-drawer-target="customizerButton" type="button"
                class="inline-flex items-center justify-center w-12 h-12 p-0 transition-all duration-200 ease-linear rounded-md shadow-lg text-sky-50 bg-sky-500">
                <i data-lucide="settings" class="inline-block w-5 h-5"></i>
            </button>
        </div>

        <div id="customizerButton" drawer-end=""
            class="fixed inset-y-0 flex flex-col w-full transition-transform duration-300 ease-in-out transform bg-white shadow ltr:right-0 rtl:left-0 md:w-96 z-drawer show dark:bg-zink-600">
            <div class="flex justify-between p-4 border-b border-slate-200 dark:border-zink-500">
                <div class="grow">
                    <h5 class="mb-1 text-16">starcode Theme Customizer</h5>
                    <p class="font-normal text-slate-500 dark:text-zink-200">Choose your themes & layouts etc.</p>
                </div>
                <div class="shrink-0">
                    <button data-drawer-close="customizerButton"
                        class="transition-all duration-150 ease-linear text-slate-500 hover:text-slate-800 dark:text-zink-200 dark:hover:text-zink-50"><i
                            data-lucide="x" class="w-4 h-4"></i></button>
                </div>
            </div>
            <div class="h-full p-6 overflow-y-auto">
                <div>
                    <h5 class="mb-3 underline capitalize text-15">Choose Layouts</h5>
                    <div class="grid grid-cols-1 mb-5 gap-7 sm:grid-cols-2">
                        <div class="relative">
                            <input id="layout-one" name="dataLayout"
                                class="absolute w-4 h-4 border rounded-full appearance-none cursor-pointer ltr:right-2 rtl:left-2 top-2 vertical-menu-btn bg-slate-100 border-slate-300 checked:bg-custom-500 checked:border-custom-500 dark:bg-zink-400 dark:border-zink-500"
                                type="radio" value="vertical" checked="">
                            <label
                                class="block w-full h-24 p-0 overflow-hidden border rounded-lg cursor-pointer border-slate-200 dark:border-zink-500"
                                for="layout-one">
                                <span class="flex h-full gap-0">
                                    <span class="shrink-0">
                                        <span
                                            class="flex flex-col h-full gap-1 p-1 ltr:border-r rtl:border-l border-slate-200 dark:border-zink-500">
                                            <span class="block p-1 px-2 mb-2 rounded bg-slate-100 dark:bg-zink-400"></span>
                                            <span class="block p-1 px-2 pb-0 bg-slate-100 dark:bg-zink-500"></span>
                                            <span class="block p-1 px-2 pb-0 bg-slate-100 dark:bg-zink-500"></span>
                                            <span class="block p-1 px-2 pb-0 bg-slate-100 dark:bg-zink-500"></span>
                                        </span>
                                    </span>
                                    <span class="grow">
                                        <span class="flex flex-col h-full">
                                            <span class="block h-3 bg-slate-100 dark:bg-zink-500"></span>
                                            <span class="block h-3 mt-auto bg-slate-100 dark:bg-zink-500"></span>
                                        </span>
                                    </span>
                                </span>
                            </label>
                            <h5 class="mt-2 text-center text-15">Vertical</h5>
                        </div>

                        <div class="relative">
                            <input id="layout-two" name="dataLayout"
                                class="absolute w-4 h-4 border rounded-full appearance-none cursor-pointer ltr:right-2 rtl:left-2 top-2 vertical-menu-btn bg-slate-100 border-slate-300 checked:bg-custom-500 checked:border-custom-500 dark:bg-zink-400 dark:border-zink-500"
                                type="radio" value="horizontal">
                            <label
                                class="block w-full h-24 p-0 overflow-hidden border rounded-lg cursor-pointer border-slate-200 dark:border-zink-500"
                                for="layout-two">
                                <span class="flex flex-col h-full gap-1">
                                    <span class="flex items-center gap-1 p-1 bg-slate-100 dark:bg-zink-500">
                                        <span class="block p-1 ml-1 bg-white rounded dark:bg-zink-500"></span>
                                        <span class="block p-1 px-2 pb-0 bg-white dark:bg-zink-500 ms-auto"></span>
                                        <span class="block p-1 px-2 pb-0 bg-white dark:bg-zink-500"></span>
                                    </span>
                                    <span class="block p-1 bg-slate-100 dark:bg-zink-500"></span>
                                    <span class="block p-1 mt-auto bg-slate-100 dark:bg-zink-500"></span>
                                </span>
                            </label>
                            <h5 class="mt-2 text-center text-15">Horizontal</h5>
                        </div>
                    </div>

                    <div id="semi-dark">
                        <div class="flex items-center">
                            <div class="relative inline-block w-10 mr-2 align-middle transition duration-200 ease-in">
                                <input type="checkbox" name="customDefaultSwitch" value="dark"
                                    id="customDefaultSwitch"
                                    class="absolute block w-5 h-5 transition duration-300 ease-linear border-2 rounded-full appearance-none cursor-pointer border-slate-200 bg-white/80 peer/published checked:bg-white checked:right-0 checked:border-custom-500 arrow-none dark:border-zink-500 dark:bg-zink-500 dark:checked:bg-zink-400 checked:bg-none">
                                <label for="customDefaultSwitch"
                                    class="block h-5 overflow-hidden transition duration-300 ease-linear border rounded-full cursor-pointer border-slate-200 bg-slate-200 peer-checked/published:bg-custom-500 peer-checked/published:border-custom-500 dark:border-zink-500 dark:bg-zink-600"></label>
                            </div>
                            <label for="customDefaultSwitch" class="inline-block text-base font-medium">Semi Dark
                                (Sidebar & Header)</label>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <!-- data-skin="" -->
                    <h5 class="mb-3 underline capitalize text-15">Skin Layouts</h5>
                    <div class="grid grid-cols-1 mb-5 gap-7 sm:grid-cols-2">
                        <div class="relative">
                            <input id="layoutSkitOne" name="dataLayoutSkin"
                                class="absolute w-4 h-4 border rounded-full appearance-none cursor-pointer ltr:right-2 rtl:left-2 top-2 vertical-menu-btn bg-slate-100 border-slate-300 checked:bg-custom-500 checked:border-custom-500 dark:bg-zink-400 dark:border-zink-500"
                                type="radio" value="default">
                            <label
                                class="block w-full h-24 p-0 overflow-hidden border rounded-lg cursor-pointer border-slate-200 dark:border-zink-500 bg-slate-50 dark:bg-zink-600"
                                for="layoutSkitOne">
                                <span class="flex h-full gap-0">
                                    <span class="shrink-0">
                                        <span
                                            class="flex flex-col h-full gap-1 p-1 ltr:border-r rtl:border-l border-slate-200 dark:border-zink-500">
                                            <span class="block p-1 px-2 mb-2 rounded bg-slate-100 dark:bg-zink-400"></span>
                                            <span class="block p-1 px-2 pb-0 bg-slate-100 dark:bg-zink-500"></span>
                                            <span class="block p-1 px-2 pb-0 bg-slate-100 dark:bg-zink-500"></span>
                                            <span class="block p-1 px-2 pb-0 bg-slate-100 dark:bg-zink-500"></span>
                                        </span>
                                    </span>
                                    <span class="grow">
                                        <span class="flex flex-col h-full">
                                            <span class="block h-3 bg-slate-100 dark:bg-zink-500"></span>
                                            <span class="block h-3 mt-auto bg-slate-100 dark:bg-zink-500"></span>
                                        </span>
                                    </span>
                                </span>
                            </label>
                            <h5 class="mt-2 text-center text-15">Default</h5>
                        </div>

                        <div class="relative">
                            <input id="layoutSkitTwo" name="dataLayoutSkin"
                                class="absolute w-4 h-4 border rounded-full appearance-none cursor-pointer ltr:right-2 rtl:left-2 top-2 vertical-menu-btn bg-slate-100 border-slate-300 checked:bg-custom-500 checked:border-custom-500 dark:bg-zink-400 dark:border-zink-500"
                                type="radio" value="bordered" checked="">
                            <label
                                class="block w-full h-24 p-0 overflow-hidden border rounded-lg cursor-pointer border-slate-200 dark:border-zink-500"
                                for="layoutSkitTwo">
                                <span class="flex h-full gap-0">
                                    <span class="shrink-0">
                                        <span
                                            class="flex flex-col h-full gap-1 p-1 ltr:border-r rtl:border-l border-slate-200 dark:border-zink-500">
                                            <span class="block p-1 px-2 mb-2 rounded bg-slate-100 dark:bg-zink-400"></span>
                                            <span class="block p-1 px-2 pb-0 bg-slate-100 dark:bg-zink-500"></span>
                                            <span class="block p-1 px-2 pb-0 bg-slate-100 dark:bg-zink-500"></span>
                                            <span class="block p-1 px-2 pb-0 bg-slate-100 dark:bg-zink-500"></span>
                                        </span>
                                    </span>
                                    <span class="grow">
                                        <span class="flex flex-col h-full">
                                            <span class="block h-3 border-b border-slate-200 dark:border-zink-500"></span>
                                            <span
                                                class="block h-3 mt-auto border-t border-slate-200 dark:border-zink-500"></span>
                                        </span>
                                    </span>
                                </span>
                            </label>
                            <h5 class="mt-2 text-center text-15">Bordered</h5>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <!-- data-mode="" -->
                    <h5 class="mb-3 underline capitalize text-15">Light & Dark</h5>
                    <div class="flex gap-3">
                        <button type="button" id="dataModeOne" name="dataMode" value="light"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500 active">Light
                            Mode</button>
                        <button type="button" id="dataModeTwo" name="dataMode" value="dark"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500">Dark
                            Mode</button>
                    </div>
                </div>

                <div class="mt-6">
                    <!-- dir="ltr" -->
                    <h5 class="mb-3 underline capitalize text-15">LTR & RTL</h5>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" id="diractionOne" name="dir" value="ltr"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500 active">LTR
                            Mode</button>
                        <button type="button" id="diractionTwo" name="dir" value="rtl"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500">RTL
                            Mode</button>
                    </div>
                </div>

                <div class="mt-6">
                    <!-- data-content -->
                    <h5 class="mb-3 underline capitalize text-15">Content Width</h5>
                    <div class="flex gap-3">
                        <button type="button" id="datawidthOne" name="datawidth" value="fluid"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500 active">Fluid</button>
                        <button type="button" id="datawidthTwo" name="datawidth" value="boxed"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500">Boxed</button>
                    </div>
                </div>

                <div class="mt-6" id="sidebar-size">
                    <!-- data-sidebar-size="" -->
                    <h5 class="mb-3 underline capitalize text-15">Sidebar Size</h5>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" id="sidebarSizeOne" name="sidebarSize" value="lg"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500 active">Default</button>
                        <button type="button" id="sidebarSizeTwo" name="sidebarSize" value="md"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500">Compact</button>
                        <button type="button" id="sidebarSizeThree" name="sidebarSize" value="sm"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500">Small
                            (Icon)</button>
                    </div>
                </div>

                <div class="mt-6" id="navigation-type">
                    <!-- data-navbar="" -->
                    <h5 class="mb-3 underline capitalize text-15">Navigation Type</h5>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" id="navbarTwo" name="navbar" value="sticky"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500 active">Sticky</button>
                        <button type="button" id="navbarOne" name="navbar" value="scroll"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500">Scroll</button>
                        <button type="button" id="navbarThree" name="navbar" value="bordered"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500">Bordered</button>
                        <button type="button" id="navbarFour" name="navbar" value="hidden"
                            class="transition-all duration-200 ease-linear bg-white border-dashed text-slate-500 btn border-slate-200 hover:text-slate-500 hover:bg-slate-50 hover:border-slate-200 [&.active]:text-custom-500 [&.active]:bg-custom-50 [&.active]:border-custom-200 dark:bg-zink-600 dark:text-zink-200 dark:border-zink-400 dark:hover:bg-zink-600 dark:hover:text-zink-100 dark:hover:border-zink-400 dark:[&.active]:bg-custom-500/10 dark:[&.active]:border-custom-500/30 dark:[&.active]:text-custom-500">Hidden</button>
                    </div>
                </div>

                <div class="mt-6" id="sidebar-color">
                    <!-- data-sidebar="" light, dark, brand, modern-->
                    <h5 class="mb-3 underline capitalize text-15">Sizebar Colors</h5>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" id="sidebarColorOne" name="sidebarColor" value="light"
                            class="flex items-center justify-center w-10 h-10 bg-white border rounded-md border-slate-200 group active"><i
                                data-lucide="check"
                                class="w-5 h-5 hidden group-[.active]:inline-block text-slate-600"></i></button>
                        <button type="button" id="sidebarColorTwo" name="sidebarColor" value="dark"
                            class="flex items-center justify-center w-10 h-10 border rounded-md border-zink-900 bg-zink-900 group"><i
                                data-lucide="check"
                                class="w-5 h-5 hidden group-[.active]:inline-block text-white"></i></button>
                        <button type="button" id="sidebarColorThree" name="sidebarColor" value="brand"
                            class="flex items-center justify-center w-10 h-10 border rounded-md border-custom-800 bg-custom-800 group"><i
                                data-lucide="check"
                                class="w-5 h-5 hidden group-[.active]:inline-block text-white"></i></button>
                        <button type="button" id="sidebarColorFour" name="sidebarColor" value="modern"
                            class="flex items-center justify-center w-10 h-10 border rounded-md border-purple-950 bg-gradient-to-t from-red-400 to-purple-500 group"><i
                                data-lucide="check"
                                class="w-5 h-5 hidden group-[.active]:inline-block text-white"></i></button>
                    </div>
                </div>

                <div class="mt-6">
                    <!-- data-topbar="" light, dark, brand, modern-->
                    <h5 class="mb-3 underline capitalize text-15">Topbar Colors</h5>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" id="topbarColorOne" name="topbarColor" value="light"
                            class="flex items-center justify-center w-10 h-10 bg-white border rounded-md border-slate-200 group active"><i
                                data-lucide="check"
                                class="w-5 h-5 hidden group-[.active]:inline-block text-slate-600"></i></button>
                        <button type="button" id="topbarColorTwo" name="topbarColor" value="dark"
                            class="flex items-center justify-center w-10 h-10 border rounded-md border-zink-900 bg-zink-900 group"><i
                                data-lucide="check"
                                class="w-5 h-5 hidden group-[.active]:inline-block text-white"></i></button>
                        <button type="button" id="topbarColorThree" name="topbarColor" value="brand"
                            class="flex items-center justify-center w-10 h-10 border rounded-md border-custom-800 bg-custom-800 group"><i
                                data-lucide="check"
                                class="w-5 h-5 hidden group-[.active]:inline-block text-white"></i></button>
                    </div>
                </div>

            </div>
            <div class="flex items-center justify-between gap-3 p-4 border-t border-slate-200 dark:border-zink-500">
                <button type="button" id="reset-layout"
                    class="w-full transition-all duration-200 ease-linear text-slate-500 btn bg-slate-200 border-slate-200 hover:text-slate-600 hover:bg-slate-300 hover:border-slate-300 focus:text-slate-600 focus:bg-slate-300 focus:border-slate-300 focus:ring focus:ring-slate-100">Reset</button>
                <a href="#!"
                    class="w-full text-white transition-all duration-200 ease-linear bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100">Buy
                    Now</a>
            </div>
        </div>

        <!-- end sidebar setting -->

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var el = document.querySelector("#orderChart");
                if (!el) return;

                var overtime = JSON.parse(el.dataset.overtime || '[]'); // ساعات إضافية (بالساعات)
                var leaves = JSON.parse(el.dataset.leaves || '[]');

                var options = {
                    series: [{
                            name: 'Overtime (h)',
                            data: overtime
                        },
                        {
                            name: 'Leaves (count)',
                            data: leaves
                        }
                    ],
                    chart: {
                        type: 'line',
                        height: 310,
                        toolbar: {
                            show: false
                        },
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 2
                    },
                    colors: getChartColorsArray("orderChart"),
                    dataLabels: {
                        enabled: false
                    },
                    grid: {
                        show: true,
                        padding: {
                            top: -20,
                            right: 0
                        }
                    },
                    markers: {
                        hover: {
                            sizeOffset: 4
                        }
                    },
                    xaxis: {
                        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov',
                            'Dec'
                        ],
                    }
                };

                var chart = new ApexCharts(el, options);
                chart.render();
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                @php
                    $series = [$congesByType['payés_annuel'] ?? 0, $congesByType['maladie'] ?? 0, $congesByType['sans_solde'] ?? 0, $congesByType['autre'] ?? 0];
                @endphp

                const congesSeries = @json($series);
                const congesLabels = ['Payés Annuel', 'Maladie', 'Sans Solde', 'Autre'];

                const congesEl = document.querySelector('#congesTypesChart');
                if (!congesEl || typeof ApexCharts === 'undefined') return;

                const options = {
                    series: congesSeries,
                    chart: {
                        type: 'radialBar',
                        height: 240,
                        toolbar: {
                            show: false
                        }
                    },
                    labels: congesLabels,
                    colors: ['#0ea5e9', '#a855f7', '#22c55e', '#f59e0b'],
                    plotOptions: {
                        radialBar: {
                            dataLabels: {
                                name: {
                                    fontSize: '12px'
                                },
                                value: {
                                    fontSize: '14px'
                                },
                                total: {
                                    show: true,
                                    label: 'Total',
                                    formatter: (w) => w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                }
                            }
                        }
                    },
                    grid: {
                        show: true,
                        padding: {
                            top: -8,
                            bottom: -15,
                            left: 0,
                            right: 0
                        }
                    }
                };

                new ApexCharts(congesEl, options).render();
            });
        </script>
    @endsection
