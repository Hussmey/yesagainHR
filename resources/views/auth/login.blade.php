@extends('layouts.app')


@section('content')

    <body
        class="flex items-center justify-center min-h-screen px-4 py-16 bg-cover bg-auth-pattern dark:bg-auth-pattern-dark dark:text-zink-100 font-public">

        <div class="mb-0 border-none shadow-none xl:w-1/3 card bg-white/70 dark:bg-zink-500/70">
            <div class="grid grid-cols-1 gap-0 lg:grid-cols-12 ">
                <div class="lg:col-span-5">
                    <div class="!px-12 !py-12 card-body">

                        <div class="text-center">
                            <h4 class="mb-2 text-purple-500 dark:text-purple-500">Welcome Back !</h4>
                            <p class="text-slate-500 dark:text-zink-200">Sign in to continue to Yesagain.</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}" class="mt-10" id="signInForm">
                            @csrf
                            <div class="hidden px-4 py-3 mb-3 text-sm text-green-500 border border-green-200 rounded-md bg-green-50 dark:bg-green-400/20 dark:border-green-500/50"
                                id="successAlert">
                                You have <b>successfully</b> signed in.
                            </div>
                            <div class="mb-3">
                                <label for="email" class="inline-block mb-2 text-base font-medium"> Email</label>
                                <input type="email" id="email"
                                    class="form-input dark:bg-zink-600/50 border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                    placeholder="Enter email" name="email" value="{{ old('email') }}" required
                                    autocomplete="email" autofocus>

                                <div id="username-error" class="hidden mt-1 text-sm text-red-500">Please enter a valid email
                                    address.</div>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="inline-block mb-2 text-base font-medium">Password</label>
                                <input type="password" id="password"
                                    class="form-input dark:bg-zink-600/50 border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                    placeholder="Enter password" name="password" required autocomplete="current-password">
                                <div id="password-error" class="hidden mt-1 text-sm text-red-500">Password must be at least
                                    8 characters long and contain both letters and numbers.</div>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <input id="remember"
                                        class="border rounded-sm appearance-none size-4 bg-slate-100 border-slate-200 dark:bg-zink-600/50 dark:border-zink-500 checked:bg-custom-500 checked:border-custom-500 dark:checked:bg-custom-500 dark:checked:border-custom-500 checked:disabled:bg-custom-400 checked:disabled:border-custom-400"
                                        type="checkbox" name="remember" value=""
                                        {{ old('remember') ? 'checked' : '' }}>
                                    <label for="remember"
                                        class="inline-block text-base font-medium align-middle cursor-pointer">Remember
                                        me</label>
                                </div>
                                <div id="remember-error" class="hidden mt-1 text-sm text-red-500">Please check the "Remember
                                    me" before submitting the form.</div>
                            </div>
                            <div class="mt-10">
                                <button type="submit"
                                    class="w-full text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Sign
                                    In</button>
                            </div>

                            <div
                                class="relative text-center my-9 before:absolute before:top-3 before:left-0 before:right-0 before:border-t before:border-t-slate-200 dark:before:border-t-zink-500">
                                <h5
                                    class="inline-block px-2 py-0.5 text-sm bg-white text-slate-500 dark:bg-zink-600 dark:text-zink-200 rounded relative">
                                    Forgot Your Password?</h5>
                            </div>

                            <!-- <div class="flex flex-wrap justify-center gap-2">
                                                @if (Route::has('password.request'))
    <a class="btn btn-link" href="{{ route('password.request') }}">
                                                        {{ __('Forgot Your Password?') }}
                                                    </a>
    @endif
                                            </div>

                                            <div class="mt-10 text-center">
                                                <p class="mb-0 text-slate-500 dark:text-zink-200">Don't have an account ? <a
                                                        href="{{ route('register') }}"
                                                        class="font-semibold underline transition-all duration-150 ease-linear text-slate-500 dark:text-zink-200 hover:text-custom-500 dark:hover:text-custom-500">
                                                        SignUp</a> </p>
                                            </div>-->
                        </form>
                    </div>
                </div>
                <div class="mx-2 mt-2 mb-2 border-none shadow-none lg:col-span-7 card bg-white/60 dark:bg-zink-500/60">
                    <div class="!px-10 !pt-10 h-full !pb-0 card-body flex flex-col">
                        <!-- YesAgain Animated Logo Section -->
                        <div class="mt-auto flex items-center justify-center h-full">
                            <div class="logo-container">
                                <div class="animated-logo">
                                    <span class="yes">yes</span><span class="again">again</span>
                                </div>
                                <div class="logo-tagline">
                                    <p>Your Journey Continues Here</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>


    <style>
        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            min-height: 300px;
        }

        .animated-logo {
            font-size: 4rem;
            font-weight: bold;
            letter-spacing: -0.05em;
            margin-bottom: 1rem;
            opacity: 0;
            transform: translateY(30px) scale(0.9);
            animation: logoFadeIn 2s ease-out 0.5s forwards;
        }

        .animated-logo .yes {
            color: #FFB74D;
            text-shadow: 0 4px 20px rgba(255, 183, 77, 0.3);
            display: inline-block;
            animation: bounceIn 1.5s ease-out 1s both;
        }

        .animated-logo .again {
            color: #1B2951;
            text-shadow: 0 4px 20px rgba(27, 41, 81, 0.3);
            display: inline-block;
            animation: bounceIn 1.5s ease-out 1.3s both;
        }

        .logo-tagline {
            opacity: 0;
            transform: translateY(20px);
            animation: taglineFadeIn 1s ease-out 2.5s forwards;
        }

        .logo-tagline p {
            color: #64748b;
            font-size: 1.1rem;
            font-weight: 300;
            text-align: center;
            margin: 0;
        }

        /* Dark mode support */
        .dark .animated-logo .again {
            color: #94a3b8;
            text-shadow: 0 4px 20px rgba(148, 163, 184, 0.3);
        }

        .dark .logo-tagline p {
            color: #cbd5e1;
        }

        /* Animations */
        @keyframes logoFadeIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3) translateY(20px);
            }

            50% {
                opacity: 1;
                transform: scale(1.05) translateY(-10px);
            }

            70% {
                transform: scale(0.95) translateY(5px);
            }

            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes taglineFadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Hover effects */
        .animated-logo:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
        }

        .animated-logo .yes:hover {
            color: #FF9800;
            transition: color 0.3s ease;
        }

        .animated-logo .again:hover {
            color: #334155;
            transition: color 0.3s ease;
        }

        .dark .animated-logo .again:hover {
            color: #f1f5f9;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .animated-logo {
                font-size: 3rem;
            }

            .logo-container {
                min-height: 250px;
            }

            .logo-tagline p {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .animated-logo {
                font-size: 2.5rem;
            }

            .logo-container {
                min-height: 200px;
            }
        }

        /* Subtle floating animation for continuous movement */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animated-logo {
            animation: logoFadeIn 2s ease-out 0.5s forwards, float 4s ease-in-out 3s infinite;
        }
    </style>

    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            const logo = document.querySelector('.animated-logo');

            if (logo) {
                // Add click effect
                logo.addEventListener('click', function() {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 150);
                });

                // Add particle effect on hover (optional)
                logo.addEventListener('mouseenter', function() {
                    createSparkles(this);
                });
            }
        });

        function createSparkles(element) {
            for (let i = 0; i < 3; i++) {
                setTimeout(() => {
                    const sparkle = document.createElement('div');
                    sparkle.innerHTML = '✨';
                    sparkle.style.position = 'absolute';
                    sparkle.style.pointerEvents = 'none';
                    sparkle.style.fontSize = '1rem';
                    sparkle.style.opacity = '0';
                    sparkle.style.animation = 'sparkle 1s ease-out forwards';

                    const rect = element.getBoundingClientRect();
                    sparkle.style.left = (rect.left + Math.random() * rect.width) + 'px';
                    sparkle.style.top = (rect.top + Math.random() * rect.height) + 'px';

                    document.body.appendChild(sparkle);

                    setTimeout(() => sparkle.remove(), 1000);
                }, i * 200);
            }
        }

        // Add sparkle animation
        const style = document.createElement('style');
        style.textContent = `
@keyframes sparkle {
    0% {
        opacity: 0;
        transform: translateY(0) scale(0);
    }
    50% {
        opacity: 1;
        transform: translateY(-20px) scale(1);
    }
    100% {
        opacity: 0;
        transform: translateY(-40px) scale(0);
    }
}
`;
        document.head.appendChild(style);
    </script>
@endsection
