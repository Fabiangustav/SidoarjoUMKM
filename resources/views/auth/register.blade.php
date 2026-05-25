<x-guest-layout>

    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-800">
            Buat Akun
        </h2>

        <p class="text-gray-500 text-sm mt-1">
            Daftar ke Sidoarjo.UMKM Marketplace
        </p>
    </div>

    {{-- ERROR --}}
    <div id="firebase-error"
        class="hidden mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
    </div>

    {{-- REGISTER FORM --}}
    <div class="space-y-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Nama Lengkap
            </label>

            <input id="name" type="text" placeholder="Nama lengkap"
                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#00A651]">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Email
            </label>

            <input id="email" type="email" placeholder="email@contoh.com"
                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#00A651]">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Password
            </label>

            <input id="password" type="password" placeholder="••••••••"
                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#00A651]">
        </div>

        <button id="btn-register"
            class="w-full bg-[#00A651] text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition flex items-center justify-center gap-2">

            <span id="btn-register-text">
                Daftar
            </span>

            <svg id="btn-register-spinner" class="hidden animate-spin h-4 w-4 text-white"
                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">

                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                </circle>

                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z">
                </path>

            </svg>

        </button>

    </div>

    {{-- DIVIDER --}}
    <div class="flex items-center my-5">

        <div class="flex-1 border-t border-gray-200"></div>

        <span class="mx-3 text-xs text-gray-400">
            atau
        </span>

        <div class="flex-1 border-t border-gray-200"></div>

    </div>

    {{-- GOOGLE REGISTER --}}
    <button id="btn-google"
        class="w-full border border-gray-300 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-50 transition flex items-center justify-center gap-3">

        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" class="w-5 h-5">

        Daftar dengan Google

    </button>

    <p class="text-center text-sm text-gray-500 mt-6">

        Sudah punya akun?

        <a href="{{ route('login') }}" class="text-[#00A651] font-semibold hover:underline">

            Login sekarang

        </a>

    </p>

    {{-- FORM SUBMIT KE LARAVEL --}}
    <form id="firebase-register-form" method="POST" action="{{ route('register') }}" class="hidden">

        @csrf

        <input type="hidden" name="firebase_token" id="firebase_token">

        <input type="hidden" name="name" id="form_name">

        <input type="hidden" name="email" id="form_email">

        <input type="hidden" name="provider" id="form_provider" value="email">

    </form>

    {{-- FIREBASE --}}
    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js";

        import {
            getAuth,
            createUserWithEmailAndPassword,
            updateProfile,
            GoogleAuthProvider,
            signInWithPopup
        }
        from "https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js";

        const firebaseConfig = {

            apiKey: "{{ env('FIREBASE_API_KEY') }}",
            authDomain: "{{ env('FIREBASE_AUTH_DOMAIN') }}",
            projectId: "{{ env('FIREBASE_PROJECT_ID') }}",
            storageBucket: "{{ env('FIREBASE_STORAGE_BUCKET') }}",
            messagingSenderId: "{{ env('FIREBASE_MESSAGING_SENDER_ID') }}",
            appId: "{{ env('FIREBASE_APP_ID') }}"

        };

        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);

        function showError(msg) {

            const el = document.getElementById('firebase-error');

            el.textContent = msg;

            el.classList.remove('hidden');
        }

        function setLoading(loading) {

            document.getElementById('btn-register-text').textContent =
                loading ? 'Memproses...' : 'Daftar';

            document.getElementById('btn-register-spinner')
                .classList.toggle('hidden', !loading);

            document.getElementById('btn-register').disabled = loading;
        }

        function submitToLaravel(token, name, email, provider = 'email') {

            document.getElementById('firebase_token').value = token;

            document.getElementById('form_name').value = name;

            document.getElementById('form_email').value = email;

            document.getElementById('form_provider').value = provider;

            document.getElementById('firebase-register-form').submit();
        }

        // REGISTER EMAIL
        document.getElementById('btn-register')
            .addEventListener('click', async () => {

                const name = document.getElementById('name').value;

                const email = document.getElementById('email').value;

                const password = document.getElementById('password').value;

                if (!name || !email || !password) {

                    return showError('Semua field wajib diisi.');
                }

                setLoading(true);

                try {

                    const result =
                        await createUserWithEmailAndPassword(
                            auth,
                            email,
                            password
                        );

                    await updateProfile(result.user, {
                        displayName: name
                    });

                    const token = await result.user.getIdToken();

                    submitToLaravel(token, name, email, 'email');

                } catch (e) {

                    setLoading(false);

                    const msgs = {

                        'auth/email-already-in-use': 'Email sudah digunakan.',

                        'auth/invalid-email': 'Format email tidak valid.',

                        'auth/weak-password': 'Password minimal 6 karakter.',
                    };

                    showError(msgs[e.code] || e.message);
                }
            });

        // GOOGLE REGISTER
        document.getElementById('btn-google')
            .addEventListener('click', async () => {

                const provider = new GoogleAuthProvider();

                try {

                    const result =
                        await signInWithPopup(auth, provider);

                    const token =
                        await result.user.getIdToken();

                    submitToLaravel(
                        token,
                        result.user.displayName,
                        result.user.email,
                        'google'
                    );

                } catch (e) {

                    showError(
                        'Register Google gagal: ' + e.message
                    );
                }
            });
    </script>

</x-guest-layout>
