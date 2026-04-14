<footer class="site-footer text-slate-300 mt-16 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid gap-12 lg:grid-cols-4">
            <div>
                <a href="{{ url('/') }}" class="flex items-center gap-3 mb-4 text-lg font-semibold text-white">
                    <div class="w-10 h-10 bg-orange-500 rounded-lg flex items-center justify-center">RS</div>
                    {{ $systemSettings['site_name'] ?? 'RS Orange Tech' }}
                </a>
                <p class="text-sm leading-relaxed text-slate-400">
                    Building next-level Adobe Commerce experiences with performance-first development, support, and digital transformation.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400 mb-4">Company</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="#services" class="hover:text-white transition">Services</a></li>
                    <li><a href="#about" class="hover:text-white transition">About</a></li>
                    <li><a href="#contact" class="hover:text-white transition">Contact</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition">Login</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400 mb-4">Solutions</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="#" class="hover:text-white transition">Commerce Migration</a></li>
                    <li><a href="#" class="hover:text-white transition">Performance Optimization</a></li>
                    <li><a href="#" class="hover:text-white transition">Custom Development</a></li>
                    <li><a href="#" class="hover:text-white transition">Managed Support</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400 mb-4">Contact</h3>
                <p class="text-sm text-slate-400">Email: <a href="mailto:{{ $systemSettings['site_email'] ?? 'hello@rsorangetech.com' }}" class="text-white hover:text-orange-400">{{ $systemSettings['site_email'] ?? 'hello@rsorangetech.com' }}</a></p>
                <p class="text-sm text-slate-400 mt-3">Phone: <a href="tel:{{ $systemSettings['support_phone'] ?? '+1 234 567 890' }}" class="text-white hover:text-orange-400">{{ $systemSettings['support_phone'] ?? '+1 234 567 890' }}</a></p>
                <div class="mt-6 flex items-center gap-3">
                    <a href="#" class="text-slate-400 hover:text-white transition">LinkedIn</a>
                    <a href="#" class="text-slate-400 hover:text-white transition">Twitter</a>
                </div>
            </div>
        </div>

        <div class="mt-12 border-t border-slate-800 pt-8 text-sm text-slate-500">
            <p style="text-align: center;">{{ $systemSettings['copyright'] ?? '© ' . date('Y') . ' Your Company. All rights reserved.' }}</p>
        </div>
    </div>
</footer>
