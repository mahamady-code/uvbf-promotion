<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Générer un lien d'invitation
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Inviter un nouvel utilisateur</h3>
                <p class="text-sm text-gray-600 mb-6">
                    Copiez le lien ci-dessous et envoyez-le à la personne que vous souhaitez inviter. <br>
                    <strong class="text-red-500">Ce lien est sécurisé et expirera dans 3 jours.</strong>
                </p>

                <div class="flex items-center gap-4">
                    <input type="text" readonly value="{{ $link }}" id="inviteLink" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50 text-gray-600 p-3">
                    <button onclick="copyLink()" class="px-6 py-3 bg-[#006837] text-white font-bold rounded-md hover:bg-green-800 transition shadow-lg">
                        Copier
                    </button>
                </div>
                
                <p id="copyMsg" class="text-sm text-green-600 mt-3 font-bold hidden">Lien copié dans le presse-papier !</p>
            </div>
        </div>
    </div>

    <script>
        function copyLink() {
            var copyText = document.getElementById("inviteLink");
            copyText.select();
            copyText.setSelectionRange(0, 99999); /* For mobile devices */
            navigator.clipboard.writeText(copyText.value);
            
            document.getElementById("copyMsg").classList.remove("hidden");
            setTimeout(() => {
                document.getElementById("copyMsg").classList.add("hidden");
            }, 3000);
        }
    </script>
</x-app-layout>
