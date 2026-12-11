<x-layout.app
    title="Política de Cookies - HelpdeskPro.dev"
    description="Política de cookies de HelpdeskPro.dev. Información sobre el uso de cookies y tecnologías similares según LSSI-CE y RGPD."
    ogTitle="Política de Cookies - HelpdeskPro.dev"
    ogDescription="Política de cookies y tecnologías de seguimiento de HelpdeskPro.dev"
>
    <main class="w-full lg:max-w-4xl max-w-[335px] mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Política de Cookies</h1>

        <p class="mb-6 text-[#706f6c]">Esta web utiliza cookies y tecnologías similares para garantizar su funcionamiento, analizar el uso y mejorar la experiencia. Conforme al <strong>Art. 22.2 LSSI-CE</strong> y <strong>RGPD</strong>, le informamos:</p>

        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4">1. ¿Qué son las cookies?</h2>
            <p class="mb-4">Pequeños archivos de texto que se almacenan en su dispositivo al visitar una web. Permiten recordar preferencias, identificar sesiones y analizar navegación.</p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4">2. Tipos de cookies que usamos</h2>

            <h3 class="text-lg font-medium mb-3">A) Cookies técnicas / necesarias (exentas de consentimiento)</h3>
            <table class="w-full text-sm mb-6 border-collapse">
                <thead>
                    <tr class="border-b border-[#e3e3e0]">
                        <th class="text-left py-2 px-3">Nombre</th>
                        <th class="text-left py-2 px-3">Proveedor</th>
                        <th class="text-left py-2 px-3">Finalidad</th>
                        <th class="text-left py-2 px-3">Caducidad</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-[#e3e3e0]">
                        <td class="py-2 px-3 font-mono">laravel_session</td>
                        <td class="py-2 px-3">Propia</td>
                        <td class="py-2 px-3">Identificar sesión de usuario autenticado</td>
                        <td class="py-2 px-3">Sesión (al cerrar navegador)</td>
                    </tr>
                    <tr class="border-b border-[#e3e3e0]">
                        <td class="py-2 px-3 font-mono">XSRF-TOKEN</td>
                        <td class="py-2 px-3">Propia</td>
                        <td class="py-2 px-3">Protección CSRF (seguridad formularios)</td>
                        <td class="py-2 px-3">Sesión</td>
                    </tr>
                    <tr class="border-b border-[#e3e3e0]">
                        <td class="py-2 px-3 font-mono">cookie_consent</td>
                        <td class="py-2 px-3">Propia</td>
                        <td class="py-2 px-3">Recordar preferencias de consentimiento</td>
                        <td class="py-2 px-3">1 año</td>
                    </tr>
                </tbody>
            </table>

            <h3 class="text-lg font-medium mb-3">B) Cookies de análisis (requieren consentimiento)</h3>
            <p class="mb-3">Actualmente <strong>no usamos</strong> Google Analytics, Matomo ni similares. Si se añaden en el futuro, se solicitará consentimiento previo.</p>

            <h3 class="text-lg font-medium mb-3">C) Cookies de terceros / marketing</h3>
            <p class="mb-3">No usamos cookies de publicidad, remarketing ni redes sociales.</p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4">3. Banner de Consentimiento (LSSI Art. 22.2)</h2>
            <p class="mb-4">Al acceder por primera vez, verá un banner que le permite:</p>
            <ul class="list-disc list-inside mb-4 space-y-2">
                <li><strong>Aceptar todas</strong> las cookies (técnicas + análisis si las hubiera).</li>
                <li><strong>Rechazar no necesarias</strong> (solo técnicas).</li>
                <li><strong>Configurar</strong> preferencias granularmente.</li>
            </ul>
            <p class="mb-4">Su preferencia se guarda en la cookie <code class="bg-gray-100 px-1 rounded">cookie_consent</code> (1 año). Puede cambiarla en cualquier momento desde el enlace "Cookies" en el footer.</p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4">4. Cómo gestionar/eliminar cookies</h2>
            <p class="mb-4">Puede permitir, bloquear o eliminar cookies desde su navegador:</p>
            <ul class="list-disc list-inside mb-4 space-y-2">
                <li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener" class="underline">Chrome</a></li>
                <li><a href="https://support.mozilla.org/es/kb/habilitar-y-deshabilitar-cookies" target="_blank" rel="noopener" class="underline">Firefox</a></li>
                <li><a href="https://support.apple.com/es-es/guide/safari/sfri11471/mac" target="_blank" rel="noopener" class="underline">Safari</a></li>
                <li><a href="https://support.microsoft.com/es-es/microsoft-edge/eliminar-cookies-en-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" target="_blank" rel="noopener" class="underline">Edge</a></li>
            </ul>
            <p class="text-sm text-[#706f6c]">Si bloquea cookies técnicas, el sitio puede no funcionar correctamente.</p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4">5. Actualizaciones</h2>
            <p class="mb-4">Esta política se revisa periódicamente. Cambios sustanciales se notificarán mediante banner.</p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4">6. Contacto</h2>
            <p class="mb-2">Dudas sobre esta política: <strong>arturojimenezaparicio@gmail.com</strong></p>
        </section>

        <hr class="my-8 border-[#e3e3e0]">
        <p class="text-sm text-[#706f6c]">Última actualización: {{ date('d/m/Y') }}</p>
    </main>
</x-layout.app>