<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f8f6">
    <title>Student Space | ยินดีต้อนรับ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f8f6] font-sans text-slate-900 antialiased">
    <div class="relative isolate min-h-screen overflow-hidden">
        <div class="pointer-events-none absolute -right-36 -top-40 -z-10 size-[34rem] rounded-full bg-emerald-200/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-48 -left-40 -z-10 size-[32rem] rounded-full bg-cyan-100/70 blur-3xl"></div>

        <header class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-6 sm:px-10 lg:px-12">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Student Space หน้าหลัก">
                <span class="grid size-11 place-items-center rounded-2xl bg-emerald-700 text-white shadow-lg shadow-emerald-900/15">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 9.5 12 5l9 4.5-9 4.5-9-4.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M6.5 11.5v4.2c3.4 2.5 7.6 2.5 11 0v-4.2M21 10v5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <span class="block text-base font-bold tracking-tight">Student Space</span>
                    <span class="block text-xs text-slate-500">พื้นที่จัดการข้อมูลนักเรียน</span>
                </span>
            </a>

            @auth
                <div class="flex items-center gap-3">
                    <a href="{{ route('students.index') }}" class="hidden rounded-full px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-white sm:inline-flex">
                        หน้าข้อมูลนักเรียน
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-300 hover:text-emerald-800">
                            ออกจากระบบ
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-0.5 hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                    เข้าสู่ระบบ
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            @endauth
        </header>

        <main class="mx-auto grid max-w-7xl items-center gap-14 px-6 pb-20 pt-10 sm:px-10 sm:pb-28 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20 lg:px-12 lg:pt-16">
            <section class="max-w-2xl">
                <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-emerald-200/80 bg-white/80 px-4 py-2 text-sm font-medium text-emerald-800 shadow-sm">
                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    เรียบง่าย เป็นระเบียบ ใช้งานสะดวก
                </div>

                <h1 class="text-4xl leading-[1.12] font-bold tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">
                    จัดการข้อมูลนักเรียน
                    <span class="mt-2 block text-emerald-700">เริ่มต้นได้ที่นี่</span>
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                    เข้าสู่พื้นที่ของคุณเพื่อดูข้อมูลนักเรียนและเริ่มต้นใช้งานได้อย่างมั่นใจ
                </p>

                <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:items-center">
                    @auth
                        <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-700 px-7 py-3.5 text-base font-semibold text-white shadow-xl shadow-emerald-900/15 transition hover:-translate-y-0.5 hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                            ไปหน้าข้อมูลนักเรียน
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-700 px-7 py-3.5 text-base font-semibold text-white shadow-xl shadow-emerald-900/15 transition hover:-translate-y-0.5 hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                            เข้าสู่ระบบเพื่อเริ่มใช้งาน
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    @endauth
                    <span class="px-2 text-sm text-slate-500">ปลอดภัยด้วยบัญชีผู้ใช้ของคุณ</span>
                </div>

                <div class="mt-12 flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-slate-200/80 pt-7 text-sm text-slate-600">
                    <span class="inline-flex items-center gap-2">
                        <svg class="size-5 text-emerald-700" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        เข้าถึงได้ทุกอุปกรณ์
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="size-5 text-emerald-700" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3 5 6v5c0 4.5 2.9 8.2 7 10 4.1-1.8 7-5.5 7-10V6l-7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        มีระบบยืนยันตัวตน
                    </span>
                </div>
            </section>

            <section class="relative mx-auto w-full max-w-xl" aria-label="ข้อมูลเกี่ยวกับระบบ">
                <div class="absolute -left-5 top-12 size-24 rounded-3xl bg-amber-200/70 blur-2xl sm:-left-8"></div>
                <div class="absolute -right-4 bottom-8 size-32 rounded-full bg-emerald-300/50 blur-3xl"></div>

                <div class="relative overflow-hidden rounded-[2rem] border border-white/80 bg-white/85 p-6 shadow-2xl shadow-slate-900/10 backdrop-blur-xl sm:p-9">
                    <div class="flex items-start justify-between gap-5">
                        <div>
                            <p class="text-sm font-semibold tracking-wide text-emerald-700">ยินดีต้อนรับ</p>
                            <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">พื้นที่ของคุณ</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-500">เริ่มต้นจากการเข้าสู่ระบบด้วยบัญชีที่ลงทะเบียนไว้</p>
                        </div>
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-emerald-700">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM4 21a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </div>

                    <div class="mt-8 rounded-3xl bg-linear-to-br from-emerald-800 via-emerald-700 to-teal-700 p-6 text-white sm:p-7">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-emerald-100">เข้าใช้งานอย่างปลอดภัย</p>
                                <p class="mt-2 text-xl font-bold">บัญชีของคุณ พร้อมแล้ว</p>
                            </div>
                            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-white/15 ring-1 ring-white/20">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M7 10V7a5 5 0 0 1 10 0v3m-11 0h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12 14v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </span>
                        </div>
                        <div class="mt-7 flex items-center gap-3 border-t border-white/15 pt-5 text-sm text-emerald-50">
                            <span class="grid size-8 place-items-center rounded-full bg-white/15">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            ข้อมูลบัญชีจะถูกตรวจสอบก่อนเข้าใช้งาน
                        </div>
                    </div>

                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                            <p class="text-sm font-semibold text-slate-800">เข้าสู่ระบบ</p>
                            <p class="mt-1 text-xs leading-5 text-slate-500">ใช้อีเมลและรหัสผ่านของคุณ</p>
                        </div>
                        <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                            <p class="text-sm font-semibold text-slate-800">พร้อมใช้งาน</p>
                            <p class="mt-1 text-xs leading-5 text-slate-500">ระบบจะพาคุณไปยังหน้าข้อมูล</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-5 left-8 -z-10 h-12 w-4/5 rounded-full bg-emerald-900/10 blur-xl"></div>
            </section>
        </main>

        <footer class="mx-auto max-w-7xl px-6 pb-7 text-center text-xs text-slate-400 sm:px-10 lg:px-12">
            Student Space · พื้นที่จัดการข้อมูลนักเรียน
        </footer>
    </div>
</body>
</html>
