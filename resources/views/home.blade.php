<x-layout>
    <div class="h-[calc(100vh-4rem)] flex flex-col md:grid md:grid-cols-2">
        <div class="flex flex-col justify-center p-6 md:p-12 order-1 md:order-none">
            <div class="space-y-8">
                <div class="space-y-4">
                    <h2 class="text-xl font-semibold text-gray-900">
                        Rastrear usando código de rastreamento
                    </h2>
                    <form action="{{ route('freight.tracking') }}" method="GET" class="flex items-center space-x-2">
                        <div class="relative w-full max-w-md">
                            <input type="text" name="tracking_code" placeholder="Código de rastreamento"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <button type="submit"
                                class="absolute inset-y-0 right-0 px-4 py-2 text-white bg-indigo-500 rounded-r-md hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500">Consultar</button>
                        </div>
                    </form>
                </div>

                <div class="space-y-4">
                    <h2 class="text-xl font-semibold text-gray-900">
                        Histórico de encomendas do Cliente
                    </h2>
                    <form action="{{ route('freight.history') }}" method="GET">
                        <div class="relative w-full max-w-md">
                            <input type="tel" name="phone" placeholder="Número de telefone"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                oninput="applyPhoneMask(this)" maxlength="15">
                            <button type="submit"
                                class="absolute inset-y-0 right-0 px-4 py-2 text-white bg-indigo-500 rounded-r-md hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500">Consultar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-center bg-gray-100 overflow-hidden">
            <img src="/entrega.webp" alt="Placeholder" class="object-cover w-full h-full">
        </div>
    </div>
    <script>
        applyPhoneMask = function(input) {
            let phone = input.value;
            phone = phone.replace(/\D/g, "");

            if (phone.length > 0) {
                phone = "(" + phone;
            }
            if (phone.length > 3) {
                phone = phone.slice(0, 3) + ") " + phone.slice(3);
            }
            if (phone.length > 10) {
                phone = phone.slice(0, 10) + "-" + phone.slice(10);
            }

            input.value = phone.slice(0, 15);
        }
    </script>
</x-layout>
