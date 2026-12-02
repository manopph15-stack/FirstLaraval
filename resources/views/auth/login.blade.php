<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f8f6">
    <title>เข้าสู่ระบบ | Student Space</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f8f6] font-sans text-slate-900 antialiased">
    <main class="relative isolate flex min-h-screen items-center justify-center overflow-hidden px-5 py-12 sm:px-8">
        <div class="pointer-events-none absolute -left-32 -top-40 -z-10 size-[30rem] rounded-full bg-emerald-200/60 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-48 -right-32 -z-10 size-[32rem] rounded-full bg-cyan-100/70 blur-3xl"></div>

        <div class="grid w-full max-w-5xl overflow-hidden rounded-[2rem] border border-white/80 bg-white/90 shadow-2xl shadow-slate-900/10 backdrop-blur-xl lg:grid-cols-[0.9fr_1.1fr]">
            <section class="hidden flex-col justify-between bg-linear-to-br from-emerald-800 via-emerald-700 to-teal-700 p-10 text-white lg:flex">
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-white">
                    <span class="grid size-11 place-items-center rounded-2xl bg-white/15 ring-1 ring-white/20">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M3 9.5 12 5l9 4.5-9 4.5-9-4.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M6.5 11.5v4.2c3.4 2.5 7.6 2.5 11 0v-4.2M21 10v5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="text-lg font-bold tracking-tight">Student Space</span>
                </a>

                <div class="py-12">
                    <span class="mb-6 grid size-14 place-items-center rounded-2xl bg-white/15 ring-1 ring-white/20">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M7 10V7a5 5 0 0 1 10 0v3m-11 0h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 14v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <h1 class="text-3xl leading-tight font-bold tracking-tight">ยินดีต้อนรับกลับมา</h1>
                    <p class="mt-4 max-w-sm leading-7 text-emerald-50/85">
                        เข้าสู่ระบบเพื่อไปยังพื้นที่ข้อมูลนักเรียนของคุณ
                    </p>
                </div>

                <p class="text-sm text-emerald-100/75">Student Space · ใช้งานง่ายและปลอดภัย</p>
            </section>

            <section class="p-6 sm:p-10 lg:p-12">
                <div class="mx-auto max-w-md">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-emerald-800">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="m14 18-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        กลับหน้าหลัก
                    </a>

                    <div class="mt-9">
                        <p class="text-sm font-semibold tracking-wide text-emerald-700">บัญชีผู้ใช้</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">เข้าสู่ระบบ</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">กรอกอีเมลและรหัสผ่านเพื่อเข้าใช้งาน</p>
                    </div>

                    <form class="mt-8 space-y-5" method="POST" action="{{ route('login.store') }}">
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">อีเมล</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                required
                                autofocus
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                                placeholder="you@example.com"
                                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                            >
                            @error('email')
                                <p id="email-error" class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between gap-4">
                                <label for="password" class="block text-sm font-semibold text-slate-700">รหัสผ่าน</label>
                            </div>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                                placeholder="กรอกรหัสผ่านของคุณ"
                            >
                        </div>

                        <label for="remember" class="inline-flex cursor-pointer items-center gap-3 text-sm text-slate-600">
                            <input id="remember" name="remember" type="checkbox" value="1" class="size-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                            จดจำการเข้าสู่ระบบ
                        </label>

                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-0.5 hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                            เข้าสู่ระบบ
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </form>

                    <p class="mt-7 text-center text-xs leading-5 text-slate-400">
                        บัญชีของคุณจะถูกตรวจสอบก่อนเข้าใช้งาน
                    </p>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
