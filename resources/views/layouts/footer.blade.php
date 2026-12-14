<!-- Footer -->
<footer class="mt-auto bg-slate-900 text-slate-300 border-t border-slate-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3">

            <div class="text-sm text-center sm:text-left">
                <span class="font-semibold text-white">
                    {{ config('app.name', 'LKP UNSADA') }}
                </span>
                <span class="mx-1 text-slate-500">|</span>
                <span>
                    &copy; {{ date('Y') }} Universitas Darma Persada.
                </span>
            </div>

            <div class="text-xs text-slate-400 text-center sm:text-right">
                Sistem Informasi LKP UNSADA
            </div>

        </div>
    </div>
</footer>