<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penilaian Tugas Pemrograman</title>
    
    @vite('resources/css/app.css')

    <style>
        @keyframes slideIn {
            0% { opacity: 0; transform: translateY(24px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in { animation: slideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        @keyframes pulse-bg {
            0%, 100% { background-color: #A78BFA; }
            50%       { background-color: #C4B5FD; }
        }
        .animate-pulse-bg { animation: pulse-bg 1.2s ease-in-out infinite; }
    </style>
</head>
<body class="antialiased">

    <div class="min-h-screen bg-[#FEF2E8] flex items-center justify-center p-6 font-mono">
        <div class="bg-white border-[4px] border-black shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] p-8 max-w-lg w-full">

            <!-- Header -->
            <div class="border-b-[4px] border-black pb-6 mb-8 relative">
                <div class="absolute -top-12 -right-4 bg-[#FF5C00] text-white border-[3px] border-black px-4 py-1 font-bold rotate-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                    Studi Kasus
                </div>
                <h2 class="text-4xl font-black uppercase tracking-tighter text-black">Penilaian Kelayakan Tugas</h2>
                <div class="flex gap-2 mt-3">
                    <span class="bg-[#4ADE80] border-[2px] border-black px-3 py-1 text-xs font-bold shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">SISTEM PENDUKUNG KEPUTUSAN</span>
                </div>
            </div>

            <!-- Form -->
            <form action="/grade" method="POST" class="space-y-6" id="submissionForm"
                  oninvalid="event.preventDefault()" onsubmit="handleSubmit(event)">
                @csrf

                <!-- Test Case -->
                <div class="space-y-2">
                    <label for="test_cases" class="block text-sm font-black uppercase tracking-widest text-black">Test Case Lolos (%)</label>
                    <input type="number"
                           id="test_cases"
                           name="test_cases"
                           placeholder="85"
                           min="0"
                           max="100"
                           class="w-full bg-white border-[3px] border-black px-4 py-3 text-black font-bold focus:outline-none focus:bg-[#FFFAD1] transition-colors placeholder-gray-400 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]"
                           required
                           oninput="clearError('test_cases-error')">
                    <p id="test_cases-error" class="text-[11px] font-bold text-red-600 hidden mt-1">⚠ Wajib diisi (0-100)</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Clean Code -->
                    <div class="space-y-2">
                        <label for="clean_code" class="block text-xs font-black uppercase text-black">Kode Rapi?</label>
                        <select id="clean_code"
                                name="clean_code"
                                class="w-full bg-white border-[3px] border-black px-3 py-3 font-bold focus:outline-none shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] appearance-none">
                            <option value="ya">Ya</option>
                            <option value="tidak">Tidak</option>
                        </select>
                    </div>

                    <!-- On Time -->
                    <div class="space-y-2">
                        <label for="on_time" class="block text-xs font-black uppercase text-black">Tepat Waktu?</label>
                        <select id="on_time"
                                name="on_time"
                                class="w-full bg-white border-[3px] border-black px-3 py-3 font-bold focus:outline-none shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] appearance-none">
                            <option value="ya">Ya</option>
                            <option value="tidak">Tidak</option>
                        </select>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        id="submitBtn"
                        class="w-full bg-[#A78BFA] hover:bg-[#C4B5FD] text-black font-black py-4 border-[3px] border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] transition-all active:shadow-none active:translate-x-1 active:translate-y-1 uppercase tracking-widest">
                    Nilai Tugas ⚡
                </button>
            </form>

            <!-- Result Box -->
            @if(session('status'))
                <div class="mt-10 animate-slide-in">
                    <div class="p-6 bg-white border-[3px] border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-500 mb-2 underline decoration-[#FF5C00] decoration-2">Hasil Keputusan</p>
                        <p class="text-2xl font-black {{ session('color') }} drop-shadow-[1px_1px_0px_#000]">
                            {{ session('status') }}
                        </p>
                        
                        @if(session('description'))
                            <p class="text-xs font-bold text-gray-600 mt-2">
                                {{ session('description') }}
                            </p>
                        @endif
                    </div>

                    @if(session('breakdown'))
                        <div class="mt-4 border-[3px] border-black bg-[#FAFAFA] shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
                            <div class="border-b-[2px] border-black px-4 py-2 bg-[#F0F0F0]">
                                <p class="text-[9px] font-black uppercase tracking-[0.2em] text-gray-600">Breakdown Keputusan</p>
                            </div>
                            <div class="divide-y-[2px] divide-black">
                                @foreach(session('breakdown') as $item)
                                    <div class="flex items-center justify-between px-4 py-3">
                                        <span class="text-[11px] font-bold text-black">{{ $item['label'] }}</span>
                                        <span class="text-[10px] font-black px-3 py-1 border-[2px] border-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]
                                            {{ $item['pass'] ? 'bg-[#4ADE80]' : 'bg-[#F87171]' }}">
                                            {{ $item['pass'] ? '✓ MEMENUHI' : '✗ TIDAK' }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <a href="/grade/reset"
                       class="mt-4 block w-full text-center bg-[#E5E7EB] hover:bg-[#D1D5DB] text-black font-black py-3 border-[3px] border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] transition-all active:shadow-none active:translate-x-1 active:translate-y-1 uppercase tracking-widest text-xs">
                        ↺ Ulangi Penilaian
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        function handleSubmit(e) {
            let isValid = true;
            
            const testCasesInput = document.getElementById('test_cases');
            const testCasesVal = parseInt(testCasesInput.value, 10);
            if (isNaN(testCasesVal) || testCasesVal < 0 || testCasesVal > 100) {
                document.getElementById('test_cases-error').classList.remove('hidden');
                if(isValid) testCasesInput.focus();
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                return;
            }

            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.textContent = 'Memproses...';
            btn.classList.add('animate-pulse-bg', 'opacity-80', 'cursor-not-allowed');
        }

        function clearError(id) {
            document.getElementById(id).classList.add('hidden');
        }
    </script>

</body>
</html>