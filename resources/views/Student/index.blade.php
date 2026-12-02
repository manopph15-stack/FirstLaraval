<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f8f6">
    <title>ข้อมูลนักเรียน | Student Space</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f8f6] font-sans text-slate-900 antialiased">
    <header class="border-b border-slate-200/80 bg-white/80 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-4 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-xl bg-emerald-700 text-white">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 9.5 12 5l9 4.5-9 4.5-9-4.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M6.5 11.5v4.2c3.4 2.5 7.6 2.5 11 0v-4.2M21 10v5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <span class="block text-sm font-bold tracking-tight sm:text-base">Student Space</span>
                    <span class="hidden text-xs text-slate-500 sm:block">ระบบจัดการข้อมูลนักเรียน</span>
                </span>
            </a>

            <div class="flex items-center gap-3">
                <span class="hidden text-sm text-slate-600 sm:inline">สวัสดี, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:border-emerald-300 hover:text-emerald-800 sm:px-4">
                        ออกจากระบบ
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl space-y-8 px-5 py-8 sm:px-8 sm:py-12">
        <section class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold tracking-wide text-emerald-700">จัดการข้อมูล</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">ข้อมูลนักเรียน</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">
                    เพิ่ม แก้ไข และลบข้อมูลนักเรียนได้จากตารางนี้
                </p>
            </div>
            <div class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-100 bg-white px-4 py-2 text-sm font-medium text-slate-600 shadow-sm">
                <span class="size-2 rounded-full bg-emerald-500"></span>
                ทั้งหมด {{ $students->total() }} รายการ
            </div>
        </section>

        @if (session('status'))
            <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                กรุณาตรวจสอบข้อมูลที่กรอก แล้วลองอีกครั้ง
            </div>
        @endif

        @php
            $isCreateSubmission = old('student_record') === null;
        @endphp

        <section class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-6 flex items-start gap-4">
                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-emerald-700">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">เพิ่มข้อมูลนักเรียน</h2>
                    <p class="mt-1 text-sm text-slate-500">กรอกข้อมูลให้ครบทุกช่องก่อนบันทึก</p>
                </div>
            </div>

            <form method="POST" action="{{ route('students.store') }}" class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @csrf
                <div>
                    <label for="student_id" class="mb-2 block text-sm font-semibold text-slate-700">รหัสนักศึกษา</label>
                    <input id="student_id" name="student_id" type="text" maxlength="50" required value="{{ $isCreateSubmission ? old('student_id') : '' }}" placeholder="เช่น 65001" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                    @if ($isCreateSubmission)
                        @error('student_id')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
                <div>
                    <label for="full_name" class="mb-2 block text-sm font-semibold text-slate-700">ชื่อนามสกุล</label>
                    <input id="full_name" name="full_name" type="text" maxlength="255" required value="{{ $isCreateSubmission ? old('full_name') : '' }}" placeholder="กรอกชื่อนามสกุล" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                    @if ($isCreateSubmission)
                        @error('full_name')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
                <div>
                    <label for="department" class="mb-2 block text-sm font-semibold text-slate-700">แผนกวิชา</label>
                    <input id="department" name="department" type="text" maxlength="255" required value="{{ $isCreateSubmission ? old('department') : '' }}" placeholder="เช่น เทคโนโลยีสารสนเทศ" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                    @if ($isCreateSubmission)
                        @error('department')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
                <div>
                    <label for="grade_level" class="mb-2 block text-sm font-semibold text-slate-700">ระดับชั้น</label>
                    <input id="grade_level" name="grade_level" type="text" maxlength="100" required value="{{ $isCreateSubmission ? old('grade_level') : '' }}" placeholder="เช่น ปวช. 1/1" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10">
                    @if ($isCreateSubmission)
                        @error('grade_level')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
                <div class="md:col-span-2 xl:col-span-4">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-900/10 transition hover:-translate-y-0.5 hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        บันทึกข้อมูล
                    </button>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:px-7">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">รายชื่อนักเรียน</h2>
                    <p class="mt-1 text-sm text-slate-500">กด “แก้ไข” เพื่อปรับข้อมูล หรือเลือก “ลบ” เพื่อนำรายการออก</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] border-collapse text-left">
                    <thead class="bg-slate-50 text-xs font-bold tracking-wide text-slate-500 uppercase">
                        <tr>
                            <th scope="col" class="px-5 py-4 sm:px-7">รหัสนักศึกษา</th>
                            <th scope="col" class="px-5 py-4">ชื่อนามสกุล</th>
                            <th scope="col" class="px-5 py-4">แผนกวิชา</th>
                            <th scope="col" class="px-5 py-4">ระดับชั้น</th>
                            <th scope="col" class="px-5 py-4 text-right sm:px-7">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($students as $student)
                            @php
                                $isEditingThisStudent = (string) old('student_record') === (string) $student->getKey();
                            @endphp
                            <tr class="align-top transition hover:bg-slate-50/70">
                                <td class="px-5 py-5 font-semibold whitespace-nowrap text-slate-900 sm:px-7">{{ $student->student_id }}</td>
                                <td class="px-5 py-5 text-sm text-slate-700">{{ $student->full_name }}</td>
                                <td class="px-5 py-5 text-sm text-slate-700">{{ $student->department }}</td>
                                <td class="px-5 py-5 text-sm text-slate-700">{{ $student->grade_level }}</td>
                                <td class="px-5 py-5 sm:px-7">
                                    <div class="flex justify-end gap-2">
                                        <details class="relative">
                                            <summary class="cursor-pointer list-none rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-100">
                                                แก้ไข
                                            </summary>
                                            <div class="absolute right-0 z-10 mt-2 w-[min(22rem,calc(100vw-3rem))] rounded-2xl border border-slate-200 bg-white p-5 text-left shadow-xl">
                                                <h3 class="font-bold text-slate-900">แก้ไขข้อมูลนักเรียน</h3>
                                                <form method="POST" action="{{ route('students.update', $student) }}" class="mt-4 space-y-4">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="student_record" value="{{ $student->getKey() }}">
                                                    <div>
                                                        <label for="student_id_{{ $student->getKey() }}" class="mb-1.5 block text-xs font-semibold text-slate-600">รหัสนักศึกษา</label>
                                                        <input id="student_id_{{ $student->getKey() }}" name="student_id" type="text" maxlength="50" required value="{{ $isEditingThisStudent ? old('student_id', $student->student_id) : $student->student_id }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                                                        @error('student_id')
                                                            @if ($isEditingThisStudent)
                                                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                                            @endif
                                                        @enderror
                                                    </div>
                                                    <div>
                                                        <label for="full_name_{{ $student->getKey() }}" class="mb-1.5 block text-xs font-semibold text-slate-600">ชื่อนามสกุล</label>
                                                        <input id="full_name_{{ $student->getKey() }}" name="full_name" type="text" maxlength="255" required value="{{ $isEditingThisStudent ? old('full_name', $student->full_name) : $student->full_name }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                                                        @error('full_name')
                                                            @if ($isEditingThisStudent)
                                                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                                            @endif
                                                        @enderror
                                                    </div>
                                                    <div>
                                                        <label for="department_{{ $student->getKey() }}" class="mb-1.5 block text-xs font-semibold text-slate-600">แผนกวิชา</label>
                                                        <input id="department_{{ $student->getKey() }}" name="department" type="text" maxlength="255" required value="{{ $isEditingThisStudent ? old('department', $student->department) : $student->department }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                                                        @error('department')
                                                            @if ($isEditingThisStudent)
                                                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                                            @endif
                                                        @enderror
                                                    </div>
                                                    <div>
                                                        <label for="grade_level_{{ $student->getKey() }}" class="mb-1.5 block text-xs font-semibold text-slate-600">ระดับชั้น</label>
                                                        <input id="grade_level_{{ $student->getKey() }}" name="grade_level" type="text" maxlength="100" required value="{{ $isEditingThisStudent ? old('grade_level', $student->grade_level) : $student->grade_level }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                                                        @error('grade_level')
                                                            @if ($isEditingThisStudent)
                                                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                                            @endif
                                                        @enderror
                                                    </div>
                                                    <button type="submit" class="w-full rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-800">
                                                        บันทึกการแก้ไข
                                                    </button>
                                                </form>
                                            </div>
                                        </details>

                                        <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('ยืนยันลบข้อมูลนักศึกษานี้หรือไม่?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                                                ลบ
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-14 text-center">
                                    <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-slate-100 text-slate-500">
                                        <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </span>
                                    <p class="mt-4 font-semibold text-slate-800">ยังไม่มีข้อมูลนักเรียน</p>
                                    <p class="mt-1 text-sm text-slate-500">กรอกแบบฟอร์มด้านบนเพื่อเพิ่มรายการแรก</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($students->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-7">
                    {{ $students->links() }}
                </div>
            @endif
        </section>
    </main>
</body>
</html>